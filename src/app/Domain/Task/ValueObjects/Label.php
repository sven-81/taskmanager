<?php

declare(strict_types=1);

namespace App\Domain\Task\ValueObjects;

readonly class Label
{

    private function __construct(private string $label)
    {
    }


    public static function open(): self
    {
        return new self('offen');
    }


    public static function inProgress(): self
    {
        return new self('in Progress');
    }


    public static function completed(): self
    {
        return new self('abgeschlossen');
    }


    public function asString(): string
    {
        return $this->label;
    }
}
