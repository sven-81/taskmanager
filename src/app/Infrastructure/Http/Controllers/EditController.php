<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controllers;

use App\Application\Task\Command\InsertTaskCommand;
use App\Application\Task\UseCases\ChangeStatusTask;
use App\Application\Task\UseCases\EditTask;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Id;
use App\Domain\Task\ValueObjects\Title;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

readonly class EditController
{
    public function __construct(private EditTask $editTask, private ChangeStatusTask $changeStatusTask)
    {
    }


    public function changeStatus(string $id): RedirectResponse
    {
        try {
            $this->changeStatusTask->execute(Id::fromInt((int)$id));
            $responseKey = 'success';
            $responseValue = 'Der Status wurde geändert.';
        } catch (Throwable $throwable) {
            $responseKey = 'error';
            $responseValue = 'Der Status konnte nicht geändert werden: ' . $throwable->getMessage();
        }

        return redirect()->route('tasks.index')->with($responseKey, $responseValue);
    }


    public function edit(string $id, Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $task = InsertTaskCommand::from(
            Title::fromString($data['title']),
            description: $this->getDescription($data['description'])
        );

        $this->editTask->execute(Id::fromInt((int)$id), $task);

        return redirect()->route('tasks.index')->with('success', 'Die Aufgabe wurde geändert.');
    }


    private function getDescription(?string $inputDescription): ?Description
    {
        if (!$inputDescription) {
            return null;
        }

        return Description::fromString($inputDescription);
    }
}
