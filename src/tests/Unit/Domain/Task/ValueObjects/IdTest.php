<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Task\ValueObjects;

use App\Domain\Task\ValueObjects\Id;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Id::class)]
class IdTest extends TestCase
{
    #[DataProvider('validIntProvider')]
    public function testCanGetCorrectIn(int $input): void
    {
        $identifier = Id::fromInt($input);

        $this->assertSame($input, $identifier->asInt());
    }


    public static function validIntProvider(): array
    {
        return [
            'one' => [1],
            'small number' => [5],
            'large number' => [999999],
        ];
    }


    #[DataProvider('invalidIntProvider')]
    public function testThrowsExceptionIfIdIsInvalid(int $invalid): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Identifier must be greater than 0.');

        Id::fromInt($invalid);
    }


    public static function invalidIntProvider(): array
    {
        return [
            'zero' => [0],
            'negative' => [-1],
            'large negative' => [-999],
        ];
    }
}
