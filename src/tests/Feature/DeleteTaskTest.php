<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Task\UseCases\DeleteTask;
use App\Domain\Task\ValueObjects\Id;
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

    public function testDeleteTask(): void
    {
        $taskModel = Task::create([
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'open',
            'deleted_at' => null,
        ]);

        $id = Id::fromInt($taskModel->id);

        $repository = new TaskRepository();
        $useCase = new DeleteTask($repository);
        $useCase->execute($id);

        $this->assertSoftDeleted('tasks', [
            'id' => $id->asInt(),
        ]);
    }


    public function testWillNotDeleteIfTaksIsNotFound(): void
    {
        $this->expectExceptionObject(
            new ModelNotFoundException(
                "No query results for model"
            )
        );

        Task::create([
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'open',
            'deleted_at' => null,
        ]);

        $repository = new TaskRepository();
        $useCase = new DeleteTask($repository);
        
        $useCase->execute(Id::fromInt(999999999));
    }
}
