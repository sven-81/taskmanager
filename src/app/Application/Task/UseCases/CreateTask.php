<?php

declare(strict_types=1);

namespace App\Application\Task\UseCases;

use App\Domain\Task\Entities\Task;
use App\Domain\Task\Repositories\TaskRepositoryInterface;

readonly class CreateTask
{
    public function __construct(private TaskRepositoryInterface $repository)
    {
    }


    public function execute(string $id, string $title, ?string $description = null): void
    {
        $task = new Task($id, $title, $description);
        $this->repository->save($task);
    }
}
