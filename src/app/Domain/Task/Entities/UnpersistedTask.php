<?php

declare(strict_types=1);

namespace App\Domain\Task\Entities;

use App\Application\Task\Command\InsertTaskCommand;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;

readonly class UnpersistedTask
{
    private function __construct(
        private Title $title,
        private ?Description $description = null,
        private TaskStatus $status = TaskStatus::Open
    ) {
    }


    public static function from(InsertTaskCommand $command): self
    {
        return new self(
            $command->getTitle(),
            $command->getDescription(),
            status: TaskStatus::Open
        );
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
}
