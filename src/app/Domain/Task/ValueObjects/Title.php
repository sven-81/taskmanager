<?php

declare(strict_types=1);

namespace App\Domain\Task\ValueObjects;

readonly class Title
{
    private function __construct(private string $title)
    {
    }


    public static function fromString(string $title): self
    {
        return new self(trim($title));
    }


    public function asString(): string
    {
        return $this->title;
    }


    public function isEmpty(): bool
    {
        if (empty($this->title)) {
            return true;
        }

        return false;
    }
}
