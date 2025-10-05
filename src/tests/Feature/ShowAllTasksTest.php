<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Task\UseCases\ShowTasks;
use App\Domain\Task\Entities\RegisteredTask;
use App\Domain\Task\Entities\Tasks;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use App\Infrastructure\Http\Controllers\IndexController;
use App\Infrastructure\Persistence\Models\Task;
use App\Infrastructure\Persistence\TaskRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\TestCase;

#[CoversClass(TaskRepository::class)]
#[CoversClass(IndexController::class)]
class ShowAllTasksTest extends TestCase
{
    use RefreshDatabase;

    public function testCanShowPage(): void
    {
        $response = $this->get(uri: '/');

        $response->assertStatus(status: 200);
    }


    public function testShowTasks(): void
    {
        #oder Task::create
        $taskModel1 = Task::factory()->create([
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'open',
        ]);

        $taskModel2 = Task::factory()->create([
            'title' => 'Test 2',
            'description' => null,
            'status' => 'in progress',
        ]);

        $task1 = RegisteredTask::rehydrate(
            Id::fromInt($taskModel1->id),
            Title::fromString('Test one'),
            Description::fromString('Test description'),
            TaskStatus::Open
        );

        $task2 = RegisteredTask::rehydrate(
            Id::fromInt($taskModel2->id),
            Title::fromString('Test 2'),
            null,
            TaskStatus::InProgress
        );

        $expectedTasks = Tasks::create();
        $expectedTasks->add($task1);
        $expectedTasks->add($task2);

        $repository = new TaskRepository();
        $useCase = new ShowTasks($repository);
        $tasks = $useCase->execute();

        $taskArray = $tasks->items();

        $this->assertCount(2, $taskArray);
        $this->assertEquals('Test one', $taskArray[0]->getTitle()->asString());
        $this->assertEquals('Test 2', $taskArray[1]->getTitle()->asString());
    }

}
