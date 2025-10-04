<?php

declare(strict_types=1);

namespace App\Domain\Task\ValueObjects;

enum TaskStatus: string
{
    case Open = 'open';
    case InProgress = 'in progress';
    case Completed = 'completed';


    public function label(): Label
    {
        return match ($this) {
            self::Open => Label::open(),
            self::InProgress => Label::inProgress(),
            self::Completed => Label::completed(),
        };
    }


    public static function values(): array
    {
        return array_column(self::cases(), column_key: 'value');
    }


    public function next(): self
    {
        return match ($this) {
            self::Open => self::InProgress,
            self::InProgress, self::Completed => self::Completed,
        };
    }
}
