<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

class TaskControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_tasks_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/tasks');

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Tasks/Index')
            ->has('tasks')
        );
    }

    public function test_task_can_be_created(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post('/tasks', [
                'title' => 'Test Task',
                'description' => 'Test Description',
                'status' => 'pending',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'description' => 'Test Description',
            'status' => 'pending',
        ]);
    }

    public function test_task_can_be_updated(): void
    {
        $user = User::factory()->create();
        $task = Task::create([
            'title' => 'Old Title',
            'description' => 'Old Description',
            'status' => 'pending',
        ]);

        $response = $this
            ->actingAs($user)
            ->put("/tasks/{$task->id}", [
                'title' => 'New Title',
                'description' => 'New Description',
                'status' => 'completed',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'New Title',
            'status' => 'completed',
        ]);
    }

    public function test_task_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $task = Task::create([
            'title' => 'To be deleted',
            'status' => 'pending',
        ]);

        $response = $this
            ->actingAs($user)
            ->delete("/tasks/{$task->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }
}
