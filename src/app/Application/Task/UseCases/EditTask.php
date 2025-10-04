<?php

declare(strict_types=1);

namespace App\Application\Task\UseCases;

use App\Application\Task\Command\InsertTaskCommand;
use App\Domain\Task\Entities\UnpersistedTask;
use App\Domain\Task\Repositories\TaskRepositoryPort;
use App\Domain\Task\ValueObjects\Id;

readonly class EditTask
{
    private TaskRepositoryPort $repository;


    public function __construct(TaskRepositoryPort $repository)
    {
        $this->repository = $repository;
    }


    public function execute(Id $id, InsertTaskCommand $command): void
    {
        $task = UnpersistedTask::from($command);

        $this->repository->update($id, $task);
    }
}
