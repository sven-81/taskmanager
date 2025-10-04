<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Task\UseCases\EditTask;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Domain\Task\ValueObjects\Title;
use App\Infrastructure\Persistence\Models\Task;
use App\Infrastructure\Persistence\TaskRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversNothing;
use Tests\TestCase;

#[CoversNothing]
class EditTaskTest extends TestCase
{
    use RefreshDatabase;

    public function testCreateCanEditTask(): void
    {
        Task::create([
            'id' => 22,
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'open',
            'deleted_at' => null,
        ]);


        $title = Title::fromString('Test something');
        $description = Description::fromString('Test else');

        $repository = new TaskRepository();
        $useCase = new EditTask($repository);
        $id = Id::fromInt(22);

        $useCase->execute($id);

        $this->assertDatabaseHas('tasks', [
                'id' => 22,
                'title' => $title->asString(),
                'description' => $description->asString(),
                'status' => TaskStatus::Open,
            ]
        );
    }


    public function testCanChangeStatus(): void
    {
        Task::create([
            'id' => 22,
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'open',
            'deleted_at' => null,
        ]);


        $title = Title::fromString('Test something');
        $description = Description::fromString('Test else');

        $repository = new TaskRepository();
        $useCase = new EditTask($repository);
        $id = Id::fromInt(22);

        $useCase->execute($id);

        $this->assertDatabaseHas('tasks', [
                'id' => 22,
                'title' => $title->asString(),
                'description' => $description->asString(),
                'status' => TaskStatus::Completed,
            ]
        );
    }


    public function testEditTasksAndRemoveDescription(): void
    {
        #todo
    }

}
