<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Task\UseCases;

use App\Application\Task\UseCases\ChangeStatusTask;
use App\Domain\Task\Entities\RegisteredTask;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\TaskStatus;
use App\Infrastructure\Persistence\TaskRepository;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use RuntimeException;

#[CoversClass(ChangeStatusTask::class)]
class ChangeStatusTaskTest extends TestCase
{
    public function testExecuteCallsRepositoryChangeStatus(): void
    {
        $id = Id::fromInt(22);
        $taskStatus = TaskStatus::InProgress;

        $taskMock = $this->createMock(RegisteredTask::class);
        $taskMock->expects($this->once())
            ->method('moveForward');
        $taskMock->expects($this->once())
            ->method('getStatus')
            ->willReturn($taskStatus);

        $repositoryMock = $this->createMock(TaskRepository::class);
        $repositoryMock->expects($this->once())
            ->method('findById')
            ->with($id)
            ->willReturn($taskMock);
        $repositoryMock->expects($this->once())
            ->method('changeStatus')
            ->with($id, $taskStatus);

        $useCase = new ChangeStatusTask($repositoryMock);
        $useCase->execute($id);
    }


    public function testThrowsExceptionIfTaskIsNotFound(): void
    {
        $this->expectExceptionObject(
            new RuntimeException('Failed to change status, no task found with id: 22', 404)
        );

        $id = Id::fromInt(22);

        $taskMock = $this->createMock(RegisteredTask::class);
        $taskMock->expects($this->never())
            ->method('moveForward');
        $taskMock->expects($this->never())
            ->method('getStatus');

        $repositoryMock = $this->createMock(TaskRepository::class);
        $repositoryMock->expects($this->once())
            ->method('findById')
            ->with($id)
            ->willReturn(null);
        $repositoryMock->expects($this->never())
            ->method('changeStatus');

        $useCase = new ChangeStatusTask($repositoryMock);
        $useCase->execute($id);
    }
}
