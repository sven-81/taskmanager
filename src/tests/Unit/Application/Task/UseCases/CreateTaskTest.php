<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Task\UseCases;

use App\Application\Task\UseCases\CreateTask;
use App\Domain\Task\Entities\UnpersistedTask;
use App\Domain\Task\ValueObjects\Title;
use App\Infrastructure\Persistence\TaskRepository;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(CreateTask::class)]
class CreateTaskTest extends TestCase
{
    public function testExecuteCallsRepositoryCreate(): void
    {
        $title = Title::fromString('some title');
        $repositoryMock = $this->createMock(TaskRepository::class);

        $repositoryMock
            ->expects($this->once())
            ->method('create')
            ->with($this->isInstanceOf(UnpersistedTask::class));

        $useCase = new CreateTask($repositoryMock);
        $useCase->execute($title);
    }
}
