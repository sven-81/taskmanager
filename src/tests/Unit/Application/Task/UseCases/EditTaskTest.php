<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Task\UseCases;

use App\Application\Task\Command\InsertTaskCommand;
use App\Application\Task\UseCases\EditTask;
use App\Domain\Task\Entities\UnpersistedTask;
use App\Domain\Task\ValueObjects\Id;
use App\Infrastructure\Persistence\TaskRepository;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(EditTask::class)]
class EditTaskTest extends TestCase
{
    public function testExecuteCallsUpdate(): void
    {
        $id = Id::fromInt(123);
        $insertCommandMock = $this->createMock(InsertTaskCommand::class);

        $repositoryMock = $this->createMock(TaskRepository::class);
        $repositoryMock
            ->expects($this->once())
            ->method('update')
            ->with($id, $this->isInstanceOf(UnpersistedTask::class));

        $useCase = new EditTask($repositoryMock);
        $useCase->execute($id, $insertCommandMock);
    }
}
