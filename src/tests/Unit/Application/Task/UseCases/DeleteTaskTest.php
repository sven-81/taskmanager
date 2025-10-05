<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Task\UseCases;

use App\Application\Task\UseCases\DeleteTask;
use App\Domain\Task\ValueObjects\Id;
use App\Infrastructure\Persistence\TaskRepository;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DeleteTask::class)]
class DeleteTaskTest extends TestCase
{
    public function testExecuteCallsDelete(): void
    {
        $id = Id::fromInt(123);
        $repositoryMock = $this->createMock(TaskRepository::class);

        $repositoryMock
            ->expects($this->once())
            ->method('delete')
            ->with($id);

        $useCase = new DeleteTask($repositoryMock);
        $useCase->execute($id);
    }
}
