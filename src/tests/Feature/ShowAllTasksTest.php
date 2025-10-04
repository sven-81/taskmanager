<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Task\UseCases\ShowTask;
use App\Domain\Task\Entities\RegisteredTask;
use App\Domain\Task\Entities\Tasks;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use App\Infrastructure\Persistence\Models\Task;
use App\Infrastructure\Persistence\TaskRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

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
        Task::factory()->create([
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'open',
        ]);

        Task::factory()->create([
            'title' => 'Test 2',
            'description' => null,
            'status' => 'in progress',
        ]);

        $task1 = new RegisteredTask(
            Id::fromInt(1),
            Title::fromString('Test one'),
            Description::fromString('Test description'),
            TaskStatus::Open
        );

        $task2 = new RegisteredTask(
            Id::fromInt(2),
            Title::fromString('Test 2'),
            null,
            TaskStatus::InProgress
        );

        $expected = Tasks::create();
        $expected->add($task1);
        $expected->add($task2);

        $repository = new TaskRepository();
        $useCase = new ShowTask($repository);
        $tasks = $useCase->execute();

        $this->assertEquals($expected, $tasks);
    }

}
