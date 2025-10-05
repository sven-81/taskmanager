<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Task\Command;

use App\Application\Task\Command\InsertTaskCommand;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(InsertTaskCommand::class)]
class InsertTaskCommandTest extends TestCase
{
    private Title $title;

    private Description $description;

    private InsertTaskCommand $task;


    protected function setUp(): void
    {
        $this->title = Title::fromString('Test Title');
        $this->description = Description::fromString('Test Description');

        $this->task = InsertTaskCommand::from($this->title, $this->description);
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
        $emptyDescriptionTask = InsertTaskCommand::from($this->title);
        $this->assertNull($emptyDescriptionTask->getDescription());
    }


    public function testThrowsExceptionIfTitleIsEmpty(): void
    {
        $this->expectExceptionObject(new InvalidArgumentException('Title cannot be empty', 422));

        InsertTaskCommand::from(Title::fromString(title: ''));
    }


    public function testStatusIsOpenByDefault(): void
    {
        $task = InsertTaskCommand::from($this->title);

        $this->assertSame(TaskStatus::Open, $task->getStatus());
    }
}
