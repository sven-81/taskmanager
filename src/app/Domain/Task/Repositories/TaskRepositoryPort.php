<?php

declare(strict_types=1);

namespace App\Domain\Task\Repositories;

use App\Domain\Task\Entities\Task;
use App\Domain\Task\Entities\Tasks;

interface TaskRepositoryPort
{
    public function save(Task $task): void;


    public function findById(string $id): ?Task;


    public function getAll(): Tasks;
}
