<?php

declare(strict_types=1);

namespace App\Application\Task\UseCases;

use App\Domain\Task\Repositories\TaskRepositoryPort;
use App\Domain\Task\ValueObjects\Id;

class EditTask
{
    private readonly TaskRepositoryPort $repository;


    public function __construct(TaskRepositoryPort $repository)
    {
        $this->repository = $repository;
    }


    public function execute(Id $id): void
    {
        $this->repository->findById($id);
        #todo edit - hier weiter
    }
}
