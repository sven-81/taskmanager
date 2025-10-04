<?php

declare(strict_types=1);

namespace App\Application\Task\Dto;

final class TaskDto
{
    private int $id;

    private string $title;

    private ?string $description;

    private string $status;


    public function __construct(int $id, string $title, ?string $description, string $status)
    {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->status = $status;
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


    public function getStatus(): string
    {
        return $this->status;
    }
}
