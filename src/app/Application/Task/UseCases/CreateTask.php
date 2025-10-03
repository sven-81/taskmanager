<?php

declare(strict_types=1);

namespace App\Application\Task\UseCases;

use App\Domain\Task\Entities\InsertTask;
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
        $task = new InsertTask($title, $description);
        $this->repository->create($task);
    }
}
