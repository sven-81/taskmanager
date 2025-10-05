<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Task\UseCases\CreateTask;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use App\Infrastructure\Http\Controllers\CreateController;
use App\Infrastructure\Persistence\TaskRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\TestCase;

#[CoversClass(TaskRepository::class)]
#[CoversClass(CreateController::class)]
class CreateTaskTest extends TestCase
{
    use RefreshDatabase;

    public function testCreateTasksWithDescription(): void
    {
        $title = Title::fromString('Test one');
        $description = Description::fromString('Test description');

        $repository = new TaskRepository();
        $useCase = new CreateTask($repository);
        $useCase->execute($title, $description);

        $this->assertDatabaseHas('tasks', [
                'title' => $title->asString(),
                'description' => $description->asString(),
                'status' => TaskStatus::Open,
            ]
        );
    }


    public function testCreateTasksWithoutDescription(): void
    {
        $title = Title::fromString('Test one');

        $repository = new TaskRepository();
        $useCase = new CreateTask($repository);
        $useCase->execute($title);

        $this->assertDatabaseHas('tasks', [
                'title' => $title->asString(),
                'description' => null,
                'status' => TaskStatus::Open,
            ]
        );
    }

}
