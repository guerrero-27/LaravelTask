<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskService
{
    public function getFilteredTasks(User $user, array $filters): LengthAwarePaginator
    {
        $query = $user->tasks()->with('category');

        if (!empty($filters['status'])) {
            $query->status($filters['status']);
        }

        if (!empty($filters['category'])) {
            $query->where('category_id', $filters['category']);
        }

        if (!empty($filters['overdue'])) {
            $query->overdue();
        }

        if (!empty($filters['search'])) {
            $query->where('title', 'like', '%' . $filters['search'] . '%');
        }

        return $query->latest()->paginate(10)->withQueryString();
    }

    public function createTask(User $user, array $data): Task
    {
        return $user->tasks()->create($data);
    }

    public function updateTask(Task $task, array $data): Task
    {
        $task->update($data);
        return $task->fresh(); // i-reload mula sa DB para fresh ang data
    }

    public function deleteTask(Task $task): void
    {
        $task->delete();
    }

    public function getStats(User $user): array
    {
        $tasks = $user->tasks();

        return [
            'total'       => $tasks->count(),
            'pending'     => (clone $tasks)->status('pending')->count(),
            'in_progress' => (clone $tasks)->status('in_progress')->count(),
            'completed'   => (clone $tasks)->status('completed')->count(),
            'overdue'     => (clone $tasks)->overdue()->count(),
        ];
    }
}