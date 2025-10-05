<?php

declare(strict_types=1);

namespace App\Application\Task\Dto;

use App\Domain\Task\ValueObjects\TaskStatus;

readonly class TaskDto
{

    private function __construct(
        private int $id,
        private string $title,
        private ?string $description,
        private TaskStatus $status
    ) {
    }


    public static function from(int $id, string $title, ?string $description, TaskStatus $status): self
    {
        return new self($id, $title, $description, $status);
    }


    public function getId(): int
    {
        return $this->id;
    }


    public function getTitle(): string
    {
        return $this->title;
    }


    public function getDescription(): ?string
    {
        return $this->description;
    }


    public function getStatus(): TaskStatus
    {
        return $this->status;
    }


    public function getStatusLabel(): string
    {
        return $this->status->label()->asString();
    }
}
