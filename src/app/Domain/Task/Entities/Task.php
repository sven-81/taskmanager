<?php

declare(strict_types=1);

namespace App\Domain\Task\Entities;

use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use DomainException;
use InvalidArgumentException;

class Task
{
    private TaskStatus $status;


    public function __construct(
        private readonly Id $id,
        private readonly Title $title,
        private readonly ?Description $description = null
    ) {
        if ($title->isEmpty()) {
            throw new InvalidArgumentException(message: 'Title cannot be empty', code: 422);
        }
        $this->status = TaskStatus::Open;
    }


    public function complete(): void
    {
        #todo hier weiter + test
        if ($this->status->isCompleted()) {
            throw new DomainException(message: 'Task is already completed', code: 409);
        }
        $this->status = TaskStatus::Completed;
    }


    public function getId(): Id
    {
        return $this->id;
    }


    public function getTitle(): Title
    {
        return $this->title;
    }


    public function getDescription(): ?Description
    {
        return $this->description;
    }
}
