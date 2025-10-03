<?php

namespace App\Infrastructure\Http\Controllers;

use App\Application\Task\UseCases\CreateTask;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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

        $this->createTask->execute(Str::uuid()->toString(), $data['title'], $data['description'] ?? null);

        return response()->json(['message' => 'Task created'], 201);
    }
}

