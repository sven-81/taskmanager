<?php

declare(strict_types=1);

namespace App\Application\Task\UseCases;

use App\Application\Task\Command\InsertTaskCommand;
use App\Domain\Task\Entities\UnpersistedTask;
use App\Domain\Task\Repositories\TaskRepositoryPort;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Title;

readonly class CreateTask
{
    public function __construct(private TaskRepositoryPort $repository)
    {
    }


    public function execute(Title $title, ?Description $description = null): void
    {
        $command = InsertTaskCommand::from($title, $description);
        $task = UnpersistedTask::from($command);

        $this->repository->create($task);
    }
}
