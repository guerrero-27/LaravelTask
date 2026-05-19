<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Tasks</h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto px-4">

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Stats Cards --}}
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
            @foreach([
                ['label' => 'Total',       'key' => 'total',       'color' => 'blue'],
                ['label' => 'Pending',     'key' => 'pending',     'color' => 'gray'],
                ['label' => 'In Progress', 'key' => 'in_progress', 'color' => 'yellow'],
                ['label' => 'Completed',   'key' => 'completed',   'color' => 'green'],
                ['label' => 'Overdue',     'key' => 'overdue',     'color' => 'red'],
            ] as $stat)
                <div class="bg-white border rounded-lg p-4 text-center">
                    <p class="text-2xl font-bold text-{{ $stat['color'] }}-600">
                        {{ $stats[$stat['key']] }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Filter Bar --}}
        <form method="GET" action="{{ route('tasks.index') }}"
              class="bg-white border rounded-lg p-4 mb-6 flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search tasks..."
                   class="border rounded px-3 py-2 text-sm flex-1 min-w-40">

            <select name="status" class="border rounded px-3 py-2 text-sm">
                <option value="">All Status</option>
                @foreach(['pending', 'in_progress', 'completed'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                        {{ str_replace('_', ' ', ucfirst($s)) }}
                    </option>
                @endforeach
            </select>

            <select name="category" class="border rounded px-3 py-2 text-sm">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="overdue" value="1"
                       {{ request('overdue') ? 'checked' : '' }}>
                Overdue only
            </label>

            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                Filter
            </button>
            <a href="{{ route('tasks.index') }}"
               class="px-4 py-2 border rounded text-sm hover:bg-gray-50">Reset</a>
        </form>

        <div class="flex justify-between items-center mb-4">
            <p class="text-sm text-gray-500">{{ $tasks->total() }} task(s) found</p>
            <a href="{{ route('tasks.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                + New Task
            </a>
        </div>

        <div class="space-y-3">
            @forelse($tasks as $task)
                <div class="bg-white border rounded-lg p-4 flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <p class="font-medium text-gray-900">{{ $task->title }}</p>
                            @if($task->category)
                                <span class="text-xs px-2 py-0.5 rounded-full text-white"
                                      style="background-color: {{ $task->category->color }}">
                                    {{ $task->category->name }}
                                </span>
                            @endif
                        </div>
                        @if($task->description)
                            <p class="text-sm text-gray-500">{{ $task->description }}</p>
                        @endif
                        <div class="flex gap-2 mt-2">
                            <span class="text-xs px-2 py-1 rounded-full
                                @if($task->status === 'completed') bg-green-100 text-green-700
                                @elseif($task->status === 'in_progress') bg-yellow-100 text-yellow-700
                                @else bg-gray-100 text-gray-600 @endif">
                                {{ str_replace('_', ' ', $task->status) }}
                            </span>
                            @if($task->due_date)
                                <span class="text-xs {{ $task->due_date->isPast() && $task->status !== 'completed' ? 'text-red-500 font-medium' : 'text-gray-400' }}">
                                    Due: {{ $task->due_date->format('M d, Y') }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="flex gap-3 ml-4">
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
                    No tasks found.
                    <a href="{{ route('tasks.index') }}" class="text-blue-600">Clear filters</a>
                </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $tasks->links() }}</div>
    </div>
</x-app-layout>