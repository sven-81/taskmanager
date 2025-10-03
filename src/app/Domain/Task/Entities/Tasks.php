<?php

declare(strict_types=1);

namespace App\Domain\Task\Entities;


use App\Domain\Task\ValueObjects\Id;
use ArrayIterator;
use IteratorAggregate;
use OutOfBoundsException;

class Tasks implements IteratorAggregate
{
    private array $tasks;


    private function __construct(RegisteredTask ...$tasks)
    {
        $this->tasks = $tasks;
    }


    public static function create(): self
    {
        return new self();
    }


    public function add(RegisteredTask $task): void
    {
        $this->tasks[] = $task;
    }


    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->tasks);
    }


    public function pick(Id $id): RegisteredTask
    {
        foreach ($this->tasks as $task) {
            if ($task->getId()->asInt() === $id->asInt()) {
                return $task;
            }
        }

        throw new OutOfBoundsException(
            'No task found with Id: ' . $id->asInt(),
            404
        );
    }
}
