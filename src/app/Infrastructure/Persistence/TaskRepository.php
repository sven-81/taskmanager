<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Task\Entities\Task;
use App\Domain\Task\Repositories\TaskRepositoryPort;
use App\Infrastructure\Persistence\Models\Task as EloquentTaskModel;


class TaskRepository implements TaskRepositoryPort
{

    public function findById(string $id): ?Task
    {
        // TODO: Implement findById() method.
        return null;
    }


    public function getAll(): array
    {
        $model = EloquentTaskModel::all();

        #todo VO
        return $model->map(function ($model) {
            return [
                'id' => $model->id,
                'title' => $model->title,
                'description' => $model->description,
            ];
        })->toArray();
    }


    public function save(Task $task): void
    {
        // TODO: Implement save() method.
    }
}
