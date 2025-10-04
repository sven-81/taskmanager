<?php

declare(strict_types=1);

namespace App\Application\Task\UseCases;

use App\Domain\Task\Repositories\TaskRepositoryPort;
use App\Domain\Task\ValueObjects\Id;

readonly class ChangeStatusTask
{
    private TaskRepositoryPort $repository;


    public function __construct(TaskRepositoryPort $repository)
    {
        $this->repository = $repository;
    }


    public function execute(Id $id): void
    {
        $task = $this->repository->findById($id);
        $task->moveForward();
        $this->repository->changeStatus($id, $task->getStatus());
    }
}
