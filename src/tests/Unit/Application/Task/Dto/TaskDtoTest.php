<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Task\Dto;

use App\Application\Task\Dto\TaskDto;
use App\Domain\Task\ValueObjects\TaskStatus;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(TaskDto::class)]
class TaskDtoTest extends TestCase
{
    private int $id;

    private string $title;

    private string $description;

    private TaskStatus $status;


    protected function setUp(): void
    {
        $this->id = 1;
        $this->title = 'Task Title';
        $this->description = 'Task Description';
        $this->status = TaskStatus::Open;

        $this->dto = TaskDto::from($this->id, $this->title, $this->description, $this->status);
    }


    public function testCanGetId(): void
    {
        $this->assertSame($this->id, $this->dto->getId());
    }


    public function testCanGetTitle(): void
    {
        $this->assertSame($this->title, $this->dto->getTitle());
    }


    public function testCanGetDescription(): void
    {
        $this->assertSame($this->description, $this->dto->getDescription());
    }


    public function testCanGetDescriptionIfNotSet(): void
    {
        $dto = TaskDto::from($this->id, $this->title, description: null, status: $this->status);

        $this->assertNull($dto->getDescription());
    }


    public function testCanGetStatus(): void
    {
        $this->assertSame($this->status, $this->dto->getStatus());
    }


    public function testCanGetLabelAsString(): void
    {
        $this->assertSame('offen', $this->dto->getStatusLabel());
    }
}
