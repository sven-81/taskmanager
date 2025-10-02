<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Task\ValueObjects\Label;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Label::class)]
class LabelTest extends TestCase
{
    #[DataProvider('labelProvider')]
    public function testCanReturnCorrectLabel(Label $label, string $expected): void
    {
        $this->assertSame($expected, $label->asString());
    }


    public static function labelProvider(): array
    {
        return [
            'offen' => [Label::open(), 'offen'],
            'in progress' => [Label::inProgress(), 'in Progress'],
            'abgeschlossen' => [Label::completed(), 'abgeschlossen'],
        ];
    }
}
