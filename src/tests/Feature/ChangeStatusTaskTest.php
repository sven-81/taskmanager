<?php

declare(strict_types=1);


use App\Application\Task\UseCases\ChangeStatusTask;
use App\Application\Task\UseCases\EditTask;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Infrastructure\Http\Controllers\EditController;
use App\Infrastructure\Persistence\Models\Task;
use App\Infrastructure\Persistence\TaskRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\TestCase;

#[CoversClass(TaskRepository::class)]
#[CoversClass(EditController::class)]
class ChangeStatusTaskTest extends TestCase
{
    private EditController $controller;

    private object $model;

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
    }


    public function testCanRouteChangeStatus(): void
    {
        $response = $this->patch(uri: '/tasks/' . $this->model->id . '/status');

        $response->assertStatus(status: 302);
    }


    public function testCanChangeStatusFromOpenToInProgress(): void
    {
        $this->controller->changeStatus((string)$this->model->id);

        $this->assertDatabaseHas('tasks', [
                'id' => $this->model->id,
                'title' => 'Test one',
                'description' => 'Test description',
                'status' => TaskStatus::InProgress,
            ]
        );
    }


    public function testCanChangeStatusFromInProgressToCompleted(): void
    {
        $model = Task::create([
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'in progress',
            'deleted_at' => null,
        ]);

        $this->controller->changeStatus((string)$model->id);

        $this->assertDatabaseHas('tasks', [
                'id' => $model->id,
                'title' => 'Test one',
                'description' => 'Test description',
                'status' => TaskStatus::Completed,
            ]
        );
    }


    public function testWillNotChangeCompletedStatus(): void
    {
        $model = Task::create([
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'completed',
            'deleted_at' => null,
        ]);

        $this->controller->changeStatus((string)$model->id);

        $this->assertDatabaseHas('tasks', [
                'id' => $model->id,
                'title' => 'Test one',
                'description' => 'Test description',
                'status' => TaskStatus::Completed,
            ]
        );
    }


    public function testWillNotChangeIfTaskIsNotFound(): void
    {
        $model = Task::create([
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'completed',
            'deleted_at' => null,
        ]);

        $response = $this->controller->changeStatus('99999');
        $session = $response->getSession();

        $this->assertTrue($session->has('error'));
        $this->assertStringContainsString('konnte nicht geändert werden', $session->get('error'));

        $this->assertDatabaseHas('tasks', [
                'id' => $model->id,
                'title' => 'Test one',
                'description' => 'Test description',
                'status' => TaskStatus::Completed,
            ]
        );
    }
}
