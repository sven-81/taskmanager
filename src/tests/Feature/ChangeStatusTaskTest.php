<?php

declare(strict_types=1);


use App\Application\Task\UseCases\ChangeStatusTask;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Infrastructure\Persistence\Models\Task;
use App\Infrastructure\Persistence\TaskRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversNothing;
use Tests\TestCase;

#[CoversNothing]
class ChangeStatusTaskTest extends TestCase
{
    private ChangeStatusTask $useCase;

    use RefreshDatabase;


    protected function setUp(): void
    {
        parent::setUp();
        $repository = new TaskRepository();
        $this->useCase = new ChangeStatusTask($repository);
    }


    public function testCreateCanChangeStatusFromOpenToInProgress(): void
    {
        $model = Task::create([
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'open',
            'deleted_at' => null,
        ]);

        $id = Id::fromInt($model->id);
        $this->useCase->execute($id);

        $this->assertDatabaseHas('tasks', [
                'id' => $model->id,
                'title' => 'Test one',
                'description' => 'Test description',
                'status' => TaskStatus::InProgress,
            ]
        );
    }


    public function testCreateCanChangeStatusFromInProgressToCompleted(): void
    {
        $model = Task::create([
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'in progress',
            'deleted_at' => null,
        ]);

        $id = Id::fromInt($model->id);
        $this->useCase->execute($id);

        $this->assertDatabaseHas('tasks', [
                'id' => $model->id,
                'title' => 'Test one',
                'description' => 'Test description',
                'status' => TaskStatus::Completed,
            ]
        );
    }


    public function testCreateWillNotChangeCompletedStatus(): void
    {
        $model = Task::create([
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'completed',
            'deleted_at' => null,
        ]);

        $id = Id::fromInt($model->id);
        $this->useCase->execute($id);

        $this->assertDatabaseHas('tasks', [
                'id' => $model->id,
                'title' => 'Test one',
                'description' => 'Test description',
                'status' => TaskStatus::Completed,
            ]
        );
    }
}
