<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Task\Entities;

use App\Domain\Task\Entities\RegisteredTask;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use DomainException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(RegisteredTask::class)]
class RegisteredTaskTest extends TestCase
{
    private Id $id;

    private Title $title;

    private Description $description;

    private RegisteredTask $task;


    protected function setUp(): void
    {
        $this->id = Id::fromInt(1);
        $this->title = Title::fromString('Test Title');
        $this->description = Description::fromString('Test Description');

        $this->task = RegisteredTask::rehydrate($this->id, $this->title, $this->description);
    }


    public function testGetIdReturnsCorrectId(): void
    {
        $this->assertSame($this->id, $this->task->getId());
    }


    public function testGetTitleReturnsCorrectTitle(): void
    {
        $this->assertSame($this->title, $this->task->getTitle());
    }


    public function testGetDescriptionReturnsCorrectDescription(): void
    {
        $this->assertSame($this->description, $this->task->getDescription());
    }


    public function testGetDescriptionReturnsNullIfNotSet(): void
    {
        $emptyDescriptionTask = RegisteredTask::rehydrate($this->id, $this->title, null);
        $this->assertNull($emptyDescriptionTask->getDescription());
    }


    public function testStatusIsOpenByDefault(): void
    {
        $task = RegisteredTask::rehydrate($this->id, $this->title);

        $this->assertSame(TaskStatus::Open, $task->getStatus());
    }


    public function testCompleteChangesStatusToCompleted(): void
    {
        $task = RegisteredTask::rehydrate($this->id, $this->title);
        $this->assertSame(TaskStatus::Open, $task->getStatus());

        $task->complete();

        $this->assertSame(TaskStatus::Completed, $task->getStatus());
    }


    public function testCompleteThrowsExceptionIfStatusIsOpen(): void
    {
        $task = RegisteredTask::rehydrate($this->id, $this->title);
        $task->complete();

        $this->expectExceptionObject(new DomainException('Task is already completed', 409));
        $task->complete();
    }


    public function testCanMoveStatusForward(): void
    {
        $this->assertSame(TaskStatus::Open, $this->task->getStatus());
        $this->task->moveForward();
        $this->assertSame(TaskStatus::InProgress, $this->task->getStatus());
    }
}
