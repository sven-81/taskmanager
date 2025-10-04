<?php

declare(strict_types=1);

namespace App\Application\Task\Command;

use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use InvalidArgumentException;

class InsertTaskCommand
{
    private TaskStatus $status;


    private function __construct(
        private readonly Title $title,
        private readonly ?Description $description = null
    ) {
        $this->status = TaskStatus::Open;
        $this->ensureTitleIsNotEmpty($title);
    }


    public static function from(
        Title $title,
        ?Description $description = null
    ): self {
        return new self($title, $description);
    }


    private function ensureTitleIsNotEmpty(Title $title): void
    {
        if ($title->isEmpty()) {
            throw new InvalidArgumentException(message: 'Title cannot be empty', code: 422);
        }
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
