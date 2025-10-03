<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Task\Entities\RegisteredTask;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use DomainException;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(RegisteredTask::class)]
class TaskTest extends TestCase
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

        $this->task = new RegisteredTask($this->id, $this->title, $this->description);
    }


    public function testGetIdReturnsCorrectId(): void
    {
        $this->assertSame(1, $this->task->getId()->asInt());
    }


    public function testGetTitleReturnsCorrectTitle(): void
    {
        $this->assertSame('Test Title', $this->task->getTitle()->asString());
    }


    public function testGetDescriptionReturnsCorrectDescription(): void
    {
        $this->assertSame('Test Description', $this->task->getDescription()?->asString());
    }


    public function testGetDescriptionReturnsNullIfNotSet(): void
    {
        $emptyDescriptionTask = new RegisteredTask($this->id, $this->title, null);
        $this->assertNull($emptyDescriptionTask->getDescription());
    }


    public function testThrowsExceptionIfTitleIsEmpty(): void
    {
        $this->expectExceptionObject(new InvalidArgumentException('Title cannot be empty', 422));

        new RegisteredTask($this->id, Title::fromString(title: ''));
    }


    public function testStatusIsOpenByDefault(): void
    {
        $task = new RegisteredTask($this->id, $this->title);

        $this->assertSame(TaskStatus::Open, $task->getStatus());
    }


    public function testCompleteChangesStatusToCompleted(): void
    {
        $task = new RegisteredTask($this->id, $this->title);
        $this->assertSame(TaskStatus::Open, $task->getStatus());

        $task->complete();

        $this->assertSame(TaskStatus::Completed, $task->getStatus());
    }


    public function testCompleteThrowsExceptionIfStatusIsOpen(): void
    {
        $task = new RegisteredTask($this->id, $this->title);
        $task->complete();

        $this->expectExceptionObject(new DomainException('Task is already completed', 409));
        $task->complete();
    }
}
