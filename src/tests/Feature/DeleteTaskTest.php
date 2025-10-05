<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Task\UseCases\DeleteTask;
use App\Infrastructure\Http\Controllers\DeleteController;
use App\Infrastructure\Persistence\Models\Task;
use App\Infrastructure\Persistence\TaskRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\TestCase;

#[CoversClass(TaskRepository::class)]
#[CoversClass(DeleteController::class)]
class DeleteTaskTest extends TestCase
{
    use RefreshDatabase;

    private DeleteController $controller;

    private object $model;


    protected function setUp(): void
    {
        parent::setUp();
        $repository = new TaskRepository();
        $this->controller = new DeleteController(new DeleteTask($repository));

        $this->model = Task::create([
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'open',
            'deleted_at' => null,
        ]);
    }


    public function testCanRouteDeleteTask(): void
    {
        $response = $this->delete(uri: '/tasks/' . $this->model->id);

        $response->assertStatus(status: 302);
    }


    public function testCanDeleteTask(): void
    {
        $this->controller->delete($this->model->id);

        $this->assertSoftDeleted('tasks', [
            'id' => $this->model->id,
        ]);
    }


    public function testWillNotDeleteIfTaksIsNotFound(): void
    {
        $this->expectExceptionObject(
            new ModelNotFoundException(
                'No query results for model'
            )
        );

        $this->controller->delete(999999999);
    }
}
