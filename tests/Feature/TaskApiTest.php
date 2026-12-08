<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_tasks(): void
    {
        $response = $this->getJson('/api/tasks');
        $response->assertStatus(200);
    }

    public function test_can_create_task(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Laravel API',
            'description' => 'Testing task creation',
            'assignee' => 'student01',
            'status' => 'todo'
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Laravel API'
        ]);
    }

    public function test_task_title_is_required(): void
    {
        $response = $this->postJson('/api/tasks', [
            'description' => 'Missing title'
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['title']);
    }

    public function test_can_update_task_status(): void
    {
        $task = Task::create([
            'title' => 'Task to update',
            'status' => 'todo'
        ]);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'status' => 'completed'
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'completed'
        ]);
    }

    public function test_can_delete_task_and_return_404_when_not_found(): void
    {
        $task = Task::create([
            'title' => 'Task to delete'
        ]);

        $this->deleteJson("/api/tasks/{$task->id}")->assertNoContent();
        $this->getJson("/api/tasks/{$task->id}")->assertStatus(404);
    }
}
