<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    // Pwede bang tingnan ni user itong task?
    public function view(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    // Pwede bang i-edit?
    public function update(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    // Pwede bang i-delete?
    public function delete(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }
}