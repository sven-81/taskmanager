<?php

declare(strict_types=1);

namespace App\Domain\Task\Repositories;

use App\Domain\Task\Entities\InsertTask;
use App\Domain\Task\Entities\RegisteredTask;
use App\Domain\Task\Entities\Tasks;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\TaskStatus;

interface TaskRepositoryPort
{
    public function create(InsertTask $task): void;


    public function findById(Id $id): ?RegisteredTask;


    public function delete(Id $id): void;


    public function getAll(): Tasks;


    public function changeStatus(Id $id, TaskStatus $taskStatus): void;
}
