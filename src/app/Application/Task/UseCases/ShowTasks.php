<?php

declare(strict_types=1);

namespace App\Application\Task\UseCases;

use App\Domain\Task\Entities\Tasks;
use App\Domain\Task\Repositories\TaskRepositoryPort;
use Illuminate\Pagination\LengthAwarePaginator;

readonly class ShowTasks
{
    public function __construct(private TaskRepositoryPort $repository)
    {
    }


    public function execute(): LengthAwarePaginator
    {
        return $this->repository->getAll();
    }
}
