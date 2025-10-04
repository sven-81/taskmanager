<?php

namespace App\Infrastructure\Http\Controllers;

use App\Application\Task\UseCases\CreateTask;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Title;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CreateController extends Controller
{
    public function __construct(private readonly CreateTask $createTask)
    {
    }


    public function create(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $this->createTask->execute(
            Title::fromString($data['title']),
            description: $this->getDescription($data['description'])
        );

        return redirect()->route('tasks.index')->with('success', 'Aufgabe wurde angelegt!');
    }


    private function getDescription(?string $inputDescription): ?Description
    {
        if (!$inputDescription) {
            return null;
        }

        return Description::fromString($inputDescription);
    }
}

