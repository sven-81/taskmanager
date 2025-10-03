<?php

declare(strict_types=1);

namespace App\Application\Task\UseCases;

use App\Domain\Task\Entities\Tasks;
use App\Domain\Task\Repositories\TaskRepositoryPort;

readonly class ShowTask
{
    public function __construct(private TaskRepositoryPort $repository)
    {
    }


    public function execute(): Tasks
    {
        return $this->repository->getAll();
    }
}
