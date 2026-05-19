<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categories</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto px-4">

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Create Form --}}
        <div class="bg-white border rounded-lg p-5 mb-6">
            <h3 class="font-medium mb-4">New Category</h3>
            <form action="{{ route('categories.store') }}" method="POST"
                  class="flex gap-3 items-end">
                @csrf
                <div class="flex-1">
                    <label class="block text-sm text-gray-600 mb-1">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full border rounded px-3 py-2 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Color</label>
                    <input type="color" name="color" value="{{ old('color', '#6366f1') }}"
                           class="h-10 w-16 border rounded cursor-pointer">
                </div>
                <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                    Add
                </button>
            </form>
        </div>

        {{-- Categories List --}}
        <div class="space-y-2">
            @forelse($categories as $category)
                <div class="bg-white border rounded-lg px-4 py-3 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="w-4 h-4 rounded-full"
                             style="background-color: {{ $category->color }}"></div>
                        <span class="font-medium">{{ $category->name }}</span>
                        <span class="text-sm text-gray-400">{{ $category->tasks_count }} tasks</span>
                    </div>
                    <form action="{{ route('categories.destroy', $category) }}" method="POST"
                          onsubmit="return confirm('Delete category?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm text-red-600 hover:underline">Delete</button>
                    </form>
                </div>
            @empty
                <p class="text-center text-gray-400 py-8">No categories yet.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>