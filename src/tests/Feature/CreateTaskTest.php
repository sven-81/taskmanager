<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Task\UseCases\CreateTask;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use App\Infrastructure\Http\Controllers\CreateController;
use App\Infrastructure\Persistence\TaskRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\TestCase;

#[CoversClass(TaskRepository::class)]
#[CoversClass(CreateController::class)]
class CreateTaskTest extends TestCase
{
    use RefreshDatabase;

    private CreateController $controller;

    private Title $title;


    protected function setUp(): void
    {
        parent::setUp();
        $repository = new TaskRepository();
        $this->controller = new CreateController(new CreateTask($repository));
        $this->title = Title::fromString('Test one');
    }


    public function testCanRouteCreateTask(): void
    {
        $response = $this->post(uri: '/tasks');

        $response->assertStatus(status: 302);
    }


    public function testCreateTasksWithDescription(): void
    {
        $data = [
            'title' => $this->title->asString(),
            'description' => 'Test else',
            'status' => TaskStatus::Open->value,
        ];
        $request = Request::create(
            uri: '/dummy-uri',
            method: 'POST',
            parameters: $data
        );

        $this->controller->create($request);

        $this->assertDatabaseHas('tasks', [
                'title' => $this->title->asString(),
                'description' => 'Test else',
                'status' => TaskStatus::Open,
            ]
        );
    }


    public function testCreateTasksWithoutDescription(): void
    {
        $data = [
            'title' => $this->title->asString(),
            'description' => null,
            'status' => TaskStatus::Open->value,
        ];
        $request = Request::create(
            uri: '/dummy-uri',
            method: 'POST',
            parameters: $data
        );

        $this->controller->create($request);

        $this->assertDatabaseHas('tasks', [
                'title' => $this->title->asString(),
                'description' => null,
                'status' => TaskStatus::Open,
            ]
        );
    }

}
