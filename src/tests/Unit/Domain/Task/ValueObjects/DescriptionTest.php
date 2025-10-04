<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Task\ValueObjects;

use App\Domain\Task\ValueObjects\Description;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Description::class)]
class DescriptionTest extends TestCase
{
    #[DataProvider('validDescriptions')]
    public function testCanGetCorrectDescription(string $input, string $expected): void
    {
        $description = Description::fromString($input);

        $this->assertSame($expected, $description->asString());
    }


    public static function validDescriptions(): array
    {
        return [
            'simple string' => [' Buy milk ', 'Buy milk'],
            'with numbers' => ['    Task 123    ', 'Task 123'],
            'with special characters' => ['Fix bug 🐞', 'Fix bug 🐞'],
            'empty string' => ['', ''],
            'multiline' => ["Line 1\nLine 2", "Line 1\nLine 2"],
        ];
    }
}
