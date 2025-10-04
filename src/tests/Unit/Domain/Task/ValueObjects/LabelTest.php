<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Task\ValueObjects;

use App\Domain\Task\ValueObjects\Label;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Label::class)]
class LabelTest extends TestCase
{
    private const string OPEN = 'offen';
    private const string IN_PROGRESS = 'in Progress';
    private const string COMPLETED = 'abgeschlossen';


    #[DataProvider('factoryMethodProvider')]
    public function testFactoryMethods(string $method, string $expected): void
    {
        $label = Label::$method();
        $this->assertSame($expected, $label->asString());
    }


    public static function factoryMethodProvider(): array
    {
        return [
            'open method' => ['open', self::OPEN],
            'inProgress method' => ['inProgress', self::IN_PROGRESS],
            'completed method' => ['completed', self::COMPLETED],
        ];
    }


    #[DataProvider('labelProvider')]
    public function testCanReturnCorrectLabel(Label $label, string $expected): void
    {
        $this->assertSame($expected, $label->asString());
    }


    public static function labelProvider(): array
    {
        return [
            self::OPEN => [Label::open(), self::OPEN],
            'in progress' => [Label::inProgress(), self::IN_PROGRESS],
            self::COMPLETED => [Label::completed(), self::COMPLETED],
        ];
    }
}
