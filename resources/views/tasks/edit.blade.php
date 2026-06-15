<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Task
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block font-medium">Title</label>
                        <input type="text" name="title" class="w-full border rounded p-2"
                            value="{{ old('title', $task->title) }}">
                        @error('title')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-medium">Description</label>
                        <textarea name="description" rows="5" class="w-full border rounded p-2">{{ old('description', $task->description) }}</textarea>
                    </div>

                    <div>
                        <label class="block font-medium">Due Date</label>
                        <input type="date" name="due_date" class="w-full border rounded p-2"
                            value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_done" id="is_done" value="1"
                            {{ $task->is_done ? 'checked' : '' }}>
                        <label for="is_done">Mark as done</label>
                    </div>

                    <div class="flex gap-2 mt-2">
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Save</button>
                        <a href="{{ route('tasks.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
