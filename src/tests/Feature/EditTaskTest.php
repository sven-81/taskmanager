<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Task\Command\InsertTaskCommand;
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
    private EditTask $useCase;

    private $model;

    private Title $title;

    private Id $id;

    use RefreshDatabase;


    protected function setUp(): void
    {
        parent::setUp();
        $repository = new TaskRepository();
        $this->useCase = new EditTask($repository);

        $this->model = Task::create([
            'title' => 'Test one',
            'description' => 'Test description',
            'status' => 'open',
            'deleted_at' => null,
        ]);

        $this->title = Title::fromString('Test something');
        $this->id = Id::fromInt($this->model->id);
    }


    public function testCreateCanEditTask(): void
    {
        $description = Description::fromString('Test else');

        $command = InsertTaskCommand::from($this->title, $description);
        $this->useCase->execute($this->id, $command);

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
        $command = InsertTaskCommand::from($this->title);
        $this->useCase->execute($this->id, $command);

        $this->assertDatabaseHas('tasks', [
                'id' => $this->model->id,
                'title' => $this->title->asString(),
                'description' => null,
                'status' => TaskStatus::Open,
            ]
        );
    }

}
