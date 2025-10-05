<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Task\UseCases\ChangeStatusTask;
use App\Application\Task\UseCases\EditTask;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use App\Infrastructure\Http\Controllers\EditController;
use App\Infrastructure\Persistence\Models\Task;
use App\Infrastructure\Persistence\TaskRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\TestCase;

#[CoversClass(TaskRepository::class)]
#[CoversClass(EditController::class)]
class EditTaskTest extends TestCase
{
    private object $model;

    private Title $title;

    private Id $id;

    private EditController $controller;

    use RefreshDatabase;


    protected function setUp(): void
    {
        parent::setUp();
        $repository = new TaskRepository();
        $this->controller = new EditController(new EditTask($repository), new ChangeStatusTask($repository));

        $this->model = Task::create([
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'open',
            'deleted_at' => null,
        ]);

        $this->title = Title::fromString('Test something');
        $this->id = Id::fromInt($this->model->id);
    }


    public function testCanRouteEdit(): void
    {
        $response = $this->put(uri: '/tasks/' . $this->model->id);

        $response->assertStatus(status: 302);
    }


    public function testCanEditTaskWithDescription(): void
    {
        $description = Description::fromString('Test else');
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

        $this->controller->edit((string)$this->model->id, $request);

        $this->assertDatabaseHas('tasks', [
                'id' => $this->model->id,
                'title' => $this->title->asString(),
                'description' => $description->asString(),
                'status' => TaskStatus::Open,
            ]
        );
    }


    public function testDescriptionCanBeRemoved(): void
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

        $this->controller->edit((string)$this->model->id, $request);

        $this->assertDatabaseHas('tasks', [
                'id' => $this->model->id,
                'title' => $this->title->asString(),
                'description' => null,
                'status' => TaskStatus::Open,
            ]
        );
    }


    public function testWillNotEditIfTaskIsNotFound(): void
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

        $this->controller->edit('9999999999', $request);

        $this->assertDatabaseHas('tasks', [
                'id' => $this->model->id,
                'title' => $this->model->title,
                'description' => $this->model->description,
                'status' => TaskStatus::Open,
            ]
        );
    }
}
