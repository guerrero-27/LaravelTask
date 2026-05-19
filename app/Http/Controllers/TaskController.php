<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Constructor injection — Laravel auto-resolves ito
    public function __construct(protected TaskService $taskService)
    {
    }

    public function index(Request $request)
    {
        $tasks = $this->taskService->getFilteredTasks(
            auth()->user(),
            $request->only(['status', 'category', 'overdue', 'search'])
        );

        $categories = auth()->user()->categories;
        $stats = $this->taskService->getStats(auth()->user());

        return view('tasks.index', compact('tasks', 'categories', 'stats'));
    }

    public function create()
    {
        $categories = auth()->user()->categories;
        return view('tasks.create', compact('categories'));
    }

    public function store(StoreTaskRequest $request)
    {
        // Validated na, authorization na — isang linya lang ang logic
        $this->taskService->createTask(auth()->user(), $request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task created!');
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task); // Policy na ang bahala
        $categories = auth()->user()->categories;
        return view('tasks.edit', compact('task', 'categories'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        // Authorization nasa Form Request na mismo
        $this->taskService->updateTask($task, $request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task updated!');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task); // Policy
        $this->taskService->deleteTask($task);

        return redirect()->route('tasks.index')->with('success', 'Task deleted!');
    }
}