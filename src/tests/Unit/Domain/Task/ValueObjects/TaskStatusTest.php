<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Task\ValueObjects;

use App\Domain\Task\ValueObjects\Label;
use App\Domain\Task\ValueObjects\TaskStatus;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(TaskStatus::class)]
class TaskStatusTest extends TestCase
{
    #[DataProvider('labelProvider')]
    public function testCanMapCorrectLabel(TaskStatus $status, Label $expectedLabel): void
    {
        $this->assertSame($expectedLabel->asString(), $status->label()->asString());
    }


    public static function labelProvider(): array
    {
        return [
            'open' => [TaskStatus::Open, Label::open()],
            'in progress' => [TaskStatus::InProgress, Label::inProgress()],
            'completed' => [TaskStatus::Completed, Label::completed()],
        ];
    }


    public function testCanReturnAllValues(): void
    {
        $expected = ['open', 'in progress', 'completed'];

        $this->assertSame($expected, TaskStatus::values());
    }


    #[DataProvider('nextLabelProvider')]
    public function testCanGetNext(TaskStatus $expected, TaskStatus $status): void
    {
        $this->assertSame($expected, $status->next());
    }


    public static function nextLabelProvider(): array
    {
        return [
            'open' => [TaskStatus::InProgress, TaskStatus::Open],
            'in progress' => [TaskStatus::Completed, TaskStatus::InProgress],
            'completed' => [TaskStatus::Completed, TaskStatus::Completed],
        ];
    }
}
