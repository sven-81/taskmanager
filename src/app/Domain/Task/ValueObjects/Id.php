<?php

declare(strict_types=1);

namespace App\Domain\Task\ValueObjects;

use InvalidArgumentException;

readonly class Id
{

    private function __construct(private int $int)
    {
    }


    public static function fromInt(int $int): self
    {
        self::ensureIsGreaterZero($int);

        return new self($int);
    }


    private static function ensureIsGreaterZero(int $int): void
    {
        if ($int <= 0) {
            throw new InvalidArgumentException(message: 'Identifier must be greater than 0.', code: 422);
        }
    }


    public function asInt(): int
    {
        return $this->int;
    }
}
