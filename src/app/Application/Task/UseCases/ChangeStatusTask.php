<?php

declare(strict_types=1);

namespace App\Application\Task\UseCases;

use App\Domain\Task\Repositories\TaskRepositoryPort;
use App\Domain\Task\ValueObjects\Id;
use RuntimeException;
use Throwable;

readonly class ChangeStatusTask
{
    private TaskRepositoryPort $repository;


    public function __construct(TaskRepositoryPort $repository)
    {
        $this->repository = $repository;
    }


    public function execute(Id $id): void
    {
        try {
            $task = $this->repository->findById($id);
            $task->moveForward();
            $this->repository->changeStatus($id, $task->getStatus());
        } catch (Throwable $throwable) {
            throw new RuntimeException(
                'Failed to change status, no task found with id: ' . $id->asInt()
                . ': ' . $throwable->getMessage(), 404
            );
        }
    }
}
