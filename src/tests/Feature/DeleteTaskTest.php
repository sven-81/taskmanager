<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Task\UseCases\DeleteTask;
use App\Domain\Task\ValueObjects\Id;
use App\Infrastructure\Persistence\Models\Task;
use App\Infrastructure\Persistence\TaskRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversNothing;
use Tests\TestCase;

#[CoversNothing]
class DeleteTaskTest extends TestCase
{
    use RefreshDatabase;

    public function testDeleteTasks(): void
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
}
