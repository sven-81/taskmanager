<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controllers;

use App\Application\Task\UseCases\DeleteTask;
use App\Domain\Task\ValueObjects\Id;
use Illuminate\Http\RedirectResponse;

readonly class DeleteController
{
    public function __construct(private DeleteTask $deleteTask)
    {
    }


    public function delete(int $id): RedirectResponse
    {
        $this->deleteTask->execute(Id::fromInt($id));

        return redirect()->route('tasks.index')->with('success', 'Aufgabe wurde gelöscht!');
    }
}
