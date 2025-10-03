<?php

declare(strict_types=1);

namespace Tests\Task\Entities;

use App\Domain\Task\Entities\Task;
use App\Domain\Task\Entities\Tasks;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\Title;
use OutOfBoundsException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Tasks::class)]
class TasksTest extends TestCase
{
    private Task $task1;

    private Task $task2;

    private Id $id1;

    private Id $id2;


    protected function setUp(): void
    {
        $this->id1 = Id::fromInt(1);
        $this->id2 = Id::fromInt(2);

        $this->task1 = new Task($this->id1, Title::fromString('Task 1'), Description::fromString('Description 1'));
        $this->task2 = new Task($this->id2, Title::fromString('Task 2'), Description::fromString('Description 2'));
    }


    public function testCanCreateEmptyTasksCollection(): void
    {
        $tasks = Tasks::create();
        $this->assertCount(0, $tasks);
    }


    public function testCanAddTaskToCollection(): void
    {
        $tasks = Tasks::create();
        $tasks->add($this->task1);

        $this->assertSame($this->task1, iterator_to_array($tasks)[0]);
    }


    public function testTasksCollectionIsIterable(): void
    {
        $tasks = Tasks::create();
        $tasks->add($this->task1);
        $tasks->add($this->task2);

        $this->assertIsIterable($tasks);
    }


    public function testCanPickTaskById(): void
    {
        $tasks = Tasks::create();
        $tasks->add($this->task1);
        $tasks->add($this->task2);

        $pickedTask = $tasks->pick($this->id2);

        $this->assertSame($this->task2, $pickedTask);
    }


    public function testPickThrowsExceptionIfTaskNotFound(): void
    {
        $tasks = Tasks::create();
        $tasks->add($this->task1);

        $this->expectExceptionObject(new OutOfBoundsException('No task found with Id: 999', 404));
        $tasks->pick(Id::fromInt(999));
    }
}
