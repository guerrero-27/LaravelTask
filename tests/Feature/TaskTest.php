<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase; // bago ang DB sa bawat test

    public function test_authenticated_user_can_create_task(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('tasks.store'), [
            'title'  => 'My Test Task',
            'status' => 'pending',
        ]);

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', [
            'title'   => 'My Test Task',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_cannot_edit_another_users_task(): void
    {
        $owner = User::factory()->create();
        $attacker = User::factory()->create();

        $task = Task::factory()->create(['user_id' => $owner->id]);

        $response = $this->actingAs($attacker)
            ->put(route('tasks.update', $task), [
                'title'  => 'Hacked!',
                'status' => 'completed',
            ]);

        $response->assertForbidden(); // 403
        $this->assertDatabaseMissing('tasks', ['title' => 'Hacked!']);
    }

    public function test_guest_cannot_access_tasks(): void
    {
        $response = $this->get(route('tasks.index'));
        $response->assertRedirect(route('login'));
    }
}