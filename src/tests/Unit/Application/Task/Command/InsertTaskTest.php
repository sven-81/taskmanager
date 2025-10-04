<?php

declare(strict_types=1);


namespace Application\Task\Command;

use App\Application\Task\Command\InsertTaskCommand;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(InsertTaskCommand::class)]
class InsertTaskTest extends TestCase
{
    private Title $title;

    private Description $description;

    private InsertTaskCommand $task;


    protected function setUp(): void
    {
        $this->title = Title::fromString('Test Title');
        $this->description = Description::fromString('Test Description');

        $this->task = new InsertTaskCommand($this->title, $this->description);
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
        $emptyDescriptionTask = new InsertTaskCommand($this->title);
        $this->assertNull($emptyDescriptionTask->getDescription());
    }


    public function testThrowsExceptionIfTitleIsEmpty(): void
    {
        $this->expectExceptionObject(new InvalidArgumentException('Title cannot be empty', 422));

        new InsertTaskCommand(Title::fromString(title: ''));
    }


    public function testStatusIsOpenByDefault(): void
    {
        $task = new InsertTaskCommand($this->title);

        $this->assertSame(TaskStatus::Open, $task->getStatus());
    }
}
