<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    use RefreshDatabase;

    public function testCreateTaskSuccessfully(): void
    {
        $payload = [
            'title' => 'Test Task',
            'description' => 'This is a test task',
        ];

        $response = $this->postJson('/api/tasks', $payload);

        $response->assertStatus(201);
        $response->assertJson(['message' => 'Task created']);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'description' => 'This is a test task',
            'status' => 'open',
        ]);
    }

    public function testCreateTaskFailsValidation(): void
    {
        $payload = [
            'title' => '',  // invalid, required
        ];

        $response = $this->postJson('/api/tasks', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('title');
    }
}
