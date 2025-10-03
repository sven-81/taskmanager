<?php

namespace App\Infrastructure\Http\Controllers;

use App\Application\Task\UseCases\CreateTask;
use App\Domain\Task\ValueObjects\Description;
use App\Domain\Task\ValueObjects\Title;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AddController extends Controller
{
    public function __construct(private readonly CreateTask $createTask)
    {
    }


    public function add(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $this->createTask->execute(
            Title::fromString($data['title']),
            description: Description::fromString($data['description'])
        );

        return response()->json(['message' => 'Task created'], 201);
    }
}

