<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Tasks
        </h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto px-4">

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-medium">All Tasks ({{ $tasks->total() }})</h3>
            <a href="{{ route('tasks.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + New Task
            </a>
        </div>

        <div class="space-y-3">
            @forelse($tasks as $task)
                <div class="bg-white border rounded-lg p-4 flex justify-between items-start">
                    <div>
                        <p class="font-medium text-gray-900">{{ $task->title }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ $task->description }}</p>
                        <div class="flex gap-2 mt-2">
                            <span class="text-xs px-2 py-1 rounded-full
                                @if($task->status === 'completed') bg-green-100 text-green-700
                                @elseif($task->status === 'in_progress') bg-yellow-100 text-yellow-700
                                @else bg-gray-100 text-gray-600 @endif">
                                {{ str_replace('_', ' ', $task->status) }}
                            </span>
                            @if($task->due_date)
                                <span class="text-xs text-gray-400">
                                    Due: {{ $task->due_date->format('M d, Y') }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="flex gap-2 ml-4">
                        <a href="{{ route('tasks.edit', $task) }}"
                           class="text-sm text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                              onsubmit="return confirm('Delete this task?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-sm text-red-600 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 text-gray-400">
                    No tasks yet. <a href="{{ route('tasks.create') }}" class="text-blue-600">Create one!</a>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $tasks->links() }}
        </div>
    </div>
</x-app-layout>