<?php

declare(strict_types=1);

namespace App\Application\Task\UseCases;

use App\Domain\Task\Entities\InsertTask;
use App\Domain\Task\Repositories\TaskRepositoryPort;
use App\Domain\Task\ValueObjects\Id;

readonly class EditTask
{
    private TaskRepositoryPort $repository;


    public function __construct(TaskRepositoryPort $repository)
    {
        $this->repository = $repository;
    }


    public function execute(Id $id, InsertTask $task): void
    {
        $this->repository->update($id, $task);
    }
}
