<?php

namespace Tests\Unit\Application\Task\UseCases;

use App\Application\Task\UseCases\ShowTasks;
use App\Infrastructure\Persistence\TaskRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\TestCase;

#[CoversClass(ShowTasks::class)]
class ShowTasksTest extends TestCase
{

    public function testExecuteCallsRepositoryGetAll(): void
    {
        $paginatorMock = $this->createMock(LengthAwarePaginator::class);
        $repositoryMock = $this->createMock(TaskRepository::class);
        $repositoryMock->expects($this->once())
            ->method('getAll')
            ->willReturn($paginatorMock);

        $useCase = new ShowTasks($repositoryMock);
        $useCase->execute();
    }
}
