<?php

declare(strict_types=1);


namespace Tests\Unit\Domain\Task\ValueObjects;

use App\Domain\Task\ValueObjects\Title;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Title::class)]
class TitleTest extends TestCase
{
    #[DataProvider('titleProvider')]
    public function testCanGetCorrectString(string $input, string $expected): void
    {
        $title = Title::fromString($input);
        $this->assertSame($expected, $title->asString());
    }


    #[DataProvider('emptyTitleProvider')]
    public function testIsEmpty(string $input, bool $expectedEmpty): void
    {
        $title = Title::fromString($input);
        $this->assertSame($expectedEmpty, $title->isEmpty());
    }


    public static function titleProvider(): array
    {
        return [
            'normal title' => ['Projekt starten', 'Projekt starten'],
            'title with spaces' => ['   Aufgabe 1   ', 'Aufgabe 1'],
            'only spaces' => ['   ', ''],
            'empty string' => ['', ''],
            'line break trimmed' => ["\nTest", 'Test'],
        ];
    }


    public static function emptyTitleProvider(): array
    {
        return [
            'non-empty title' => ['Titel', false],
            'only spaces' => ['   ', true],
            'empty string' => ['', true],
            'tabs and newlines only' => ["\n\t", true],
        ];
    }
}
