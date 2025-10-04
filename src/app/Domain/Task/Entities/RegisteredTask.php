<?php

declare(strict_types=1);

namespace App\Domain\Task\Entities;

use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\Label;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use DomainException;

class RegisteredTask
{
    private function __construct(
        private readonly Id $id,
        private readonly Title $title,
        private readonly ?Description $description,
        private TaskStatus $status
    ) {
    }


    public static function rehydrate(
        Id $id,
        Title $title,
        ?Description $description = null,
        TaskStatus $status = TaskStatus::Open
    ): self {
        return new self($id, $title, $description, $status);
    }


    public function complete(): void
    {
        if ($this->status->value === TaskStatus::Completed->value) {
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


    public function getStatus(): TaskStatus
    {
        return $this->status;
    }


    public function getStatusLabel(): Label
    {
        return $this->status->label();
    }


    public function statusAsString(): string
    {
        return $this->status->value;
    }


    public function moveForward(): void
    {
        $this->status = $this->status->next();
    }
}
