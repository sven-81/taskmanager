<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Task\Entities\Task;
use App\Domain\Task\Entities\Tasks;
use App\Domain\Task\Repositories\TaskRepositoryPort;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\Title;
use App\Infrastructure\Persistence\Models\Task as EloquentTaskModel;


class TaskRepository implements TaskRepositoryPort
{

    public function findById(string $id): ?Task
    {
        // TODO: Implement findById() method.
        return null;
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
                new Task(
                    Id::fromInt($model->id),
                    Title::fromString($model->title),
                    $description
                )
            );
        });

        return $tasks;
    }


    public function save(Task $task): void
    {
        // TODO: Implement save() method.
    }
}
