<?php

declare(strict_types=1);

namespace App\Application\Task\UseCases;

use App\Domain\Task\Repositories\TaskRepositoryPort;
use App\Domain\Task\ValueObjects\Id;

readonly class DeleteTask
{
    public function __construct(private TaskRepositoryPort $repository)
    {
    }


    public function execute(Id $id): void
    {
        $this->repository->delete($id);
    }
}
