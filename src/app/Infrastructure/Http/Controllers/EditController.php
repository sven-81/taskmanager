<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controllers;

use App\Application\Task\UseCases\ChangeStatusTask;
use App\Application\Task\UseCases\EditTask;
use App\Domain\Task\ValueObjects\Id;
use Illuminate\Http\RedirectResponse;

readonly class EditController
{
    public function __construct(private EditTask $editTask, private ChangeStatusTask $changeStatusTask)
    {
    }


    public function changeStatus(string $id): RedirectResponse
    {
        $this->changeStatusTask->execute(Id::fromInt((int)$id));

        return redirect()->route('tasks.index')->with('success', 'Der Status wurde geändert');
    }
}
