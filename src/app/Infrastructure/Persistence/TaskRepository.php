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
        if (!$model instanceof RegisteredTask) {
            return null;
        }

        return new RegisteredTask(
            Id::fromInt($model->getId()),
            Title::fromString($model->getTitle()),
            Description::fromString($model->getDescription()),
            TaskStatus::tryFrom($model->getStatus())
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
        $model = EloquentTaskModel::find($id->asInt());

        if ($model) {
            $model->delete();
        }
    }
}
