<?php

declare(strict_types=1);

namespace App\Application\Task\UseCases;

use App\Domain\Task\Repositories\TaskRepositoryPort;

readonly class ShowTask
{
    public function __construct(private TaskRepositoryPort $repository)
    {
    }


    public function execute(): array #todo VO
    {
        return $this->repository->getAll();
    }
}
