<?php

declare(strict_types=1);

namespace App\Domain\Task\Repositories;

use App\Application\Task\Command\InsertTaskCommand;
use App\Domain\Task\Entities\RegisteredTask;
use App\Domain\Task\Entities\UnpersistedTask;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\TaskStatus;
use Illuminate\Pagination\LengthAwarePaginator;

interface TaskRepositoryPort
{
    public function create(UnpersistedTask $task): void;


    public function findById(Id $id): ?RegisteredTask;


    public function delete(Id $id): void;


    public function getAll(): LengthAwarePaginator;


    public function changeStatus(Id $id, TaskStatus $taskStatus): void;


    public function update(Id $id, UnpersistedTask $task): void;
}
