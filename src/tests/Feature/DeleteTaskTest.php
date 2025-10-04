<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Task\UseCases\DeleteTask;
use App\Domain\Task\ValueObjects\Id;
use App\Infrastructure\Persistence\Models\Task;
use App\Infrastructure\Persistence\TaskRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteTaskTest extends TestCase
{
    use RefreshDatabase;

    public function testDeleteTasks(): void
    {
        Task::create([
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'open',
            'deleted_at' => null,
        ]);

        $id = Id::fromInt(1);

        $repository = new TaskRepository();
        $useCase = new DeleteTask($repository);
        $useCase->execute($id);

        $this->assertSoftDeleted('tasks', [
            'id' => $id->asInt(),
        ]);
    }
}
