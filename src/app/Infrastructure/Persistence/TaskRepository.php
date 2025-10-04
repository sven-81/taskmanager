<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Task\Entities\InsertTask;
use App\Domain\Task\Entities\RegisteredTask;
use App\Domain\Task\Entities\Tasks;
use App\Domain\Task\Repositories\TaskRepositoryPort;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use App\Infrastructure\Persistence\Models\Task as EloquentTaskModel;


class TaskRepository implements TaskRepositoryPort
{

    public function findById(Id $id): ?RegisteredTask
    {
        $model = EloquentTaskModel::find($id->asInt());
        if (!$model) {
            return null;
        }

        return new RegisteredTask(
            Id::fromInt($model->id),
            Title::fromString($model->title),
            Description::fromString($model->description),
            TaskStatus::tryFrom($model->status)
        );
    }


    public function getAll(): Tasks
    {
        $model = EloquentTaskModel::all();

        $tasks = Tasks::create();

        $model->each(function ($model) use ($tasks) {
            if ($model->description !== null) {
                $description = Description::fromString($model->description);
            } else {
                $description = null;
            }

            $tasks->add(
                new RegisteredTask(
                    Id::fromInt($model->id),
                    Title::fromString($model->title),
                    $description,
                    TaskStatus::tryFrom($model->status)
                )
            );
        });

        return $tasks;
    }


    public function create(InsertTask $task): void
    {
        EloquentTaskModel::create(
            [
                'title' => $task->getTitle()->asString(),
                'description' => $task->getDescription()?->asString(),
                'status' => $task->getStatus()->value,
            ]
        );
    }


    public function delete(Id $id): void
    {
        $task = EloquentTaskModel::findOrFail($id->asInt());
        $task->delete();
    }


    public function changeStatus(Id $id, TaskStatus $taskStatus): void
    {
        EloquentTaskModel::where('id', $id->asInt())
            ->update([
                'status' => $taskStatus->value,
            ]);
    }
}
