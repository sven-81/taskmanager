<?php

namespace Tests\Unit\Application\Task\UseCases;

use App\Application\Task\UseCases\ShowTasks;
use App\Domain\Task\Entities\Tasks;
use App\Infrastructure\Persistence\TaskRepository;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\TestCase;

#[CoversClass(ShowTasks::class)]
class ShowTaskTest extends TestCase
{

    public function testExecuteCallsRepositoryGetAll(): void
    {
        $repositoryMock = $this->createMock(TaskRepository::class);
        $repositoryMock->expects($this->once())
            ->method('getAll')
            ->willReturn(Tasks::create());

        $useCase = new ShowTasks($repositoryMock);
        $useCase->execute();
    }
}
