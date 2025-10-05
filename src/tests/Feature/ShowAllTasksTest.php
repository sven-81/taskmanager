<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Task\Dto\TaskDto;
use App\Infrastructure\Http\Controllers\IndexController;
use App\Infrastructure\Persistence\Models\Task;
use App\Infrastructure\Persistence\TaskRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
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
        #or Task::create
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

        $repository = new TaskRepository();
        $controller = new IndexController($repository);

        $response = $controller->index();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('tasks.index', $response->getName());

        $viewData = $response->getData();
        $this->assertArrayHasKey('tasks', $viewData);

        $tasks = $viewData['tasks'];
        $collection = $tasks->getCollection();
        $this->assertInstanceOf(LengthAwarePaginator::class, $tasks);
        $this->assertInstanceOf(TaskDto::class, $collection->first());
        $this->assertEquals('Test one', $collection->first()->getTitle());
        $this->assertEquals('Test 2', $collection['1']->getTitle());
    }
}
