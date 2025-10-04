<?php

declare(strict_types=1);


namespace Tests\Unit\Domain\Task\Entities;

use App\Application\Task\Command\InsertTask;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(InsertTask::class)]
class InsertTaskTest extends TestCase
{
    private Title $title;

    private Description $description;

    private InsertTask $task;


    protected function setUp(): void
    {
        $this->title = Title::fromString('Test Title');
        $this->description = Description::fromString('Test Description');

        $this->task = new InsertTask($this->title, $this->description);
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
        $emptyDescriptionTask = new InsertTask($this->title);
        $this->assertNull($emptyDescriptionTask->getDescription());
    }


    public function testThrowsExceptionIfTitleIsEmpty(): void
    {
        $this->expectExceptionObject(new InvalidArgumentException('Title cannot be empty', 422));

        new InsertTask(Title::fromString(title: ''));
    }


    public function testStatusIsOpenByDefault(): void
    {
        $task = new InsertTask($this->title);

        $this->assertSame(TaskStatus::Open, $task->getStatus());
    }
}
