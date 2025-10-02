<?php

declare(strict_types=1);

namespace App\Domain\Task\ValueObjects;

readonly class Description
{

    private function __construct(private string $string)
    {
    }


    public static function fromString(string $string): self
    {
        return new self(trim($string));
    }


    public function asString(): string
    {
        return $this->string;
    }
}
