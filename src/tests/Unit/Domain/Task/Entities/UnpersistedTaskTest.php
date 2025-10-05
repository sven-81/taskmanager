<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Task\Entities;

use App\Application\Task\Command\InsertTaskCommand;
use App\Domain\Task\Entities\UnpersistedTask;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(UnpersistedTask::class)]
class UnpersistedTaskTest extends TestCase
{
    private Title $title;

    private Description $description;

    private InsertTaskCommand $command;

    private UnpersistedTask $task;


    protected function setUp(): void
    {
        $this->title = Title::fromString('titel');
        $this->description = Description::fromString('description');
        $this->command = InsertTaskCommand::from($this->title, $this->description);
        $this->task = UnpersistedTask::from($this->command);
    }


    public function testCanGetTitle(): void
    {
        $this->assertSame($this->title, $this->task->getTitle());
    }


    public function testCanGetDescription(): void
    {
        $this->assertSame($this->description, $this->task->getDescription());
    }


    public function testCanGetDescriptionIfNull(): void
    {
        $command = InsertTaskCommand::from($this->title);
        $task = UnpersistedTask::from($command);

        $this->assertNull($task->getDescription());
    }


    public function testCanGetStatus(): void
    {
        $this->assertSame(TaskStatus::Open, $this->task->getStatus());
    }
}
