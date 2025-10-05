<?php

declare(strict_types=1);

namespace Tests\Unit\Infrastructure\Persistence\Models;

use App\Infrastructure\Persistence\Models\Task;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Task::class)]
class TaskTest extends TestCase
{
    public function testFillableAttributesAreDefined(): void
    {
        $task = new Task();

        $this->assertEquals(
            ['title', 'description', 'status'],
            $task->getFillable()
        );
    }


    public function testCastsAreDefined(): void
    {
        $task = new Task();

        $this->assertEquals(
            ['id' => 'integer', 'deleted_at' => 'datetime'],
            $task->getCasts()
        );
    }
}
