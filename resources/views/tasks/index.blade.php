<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Tasks
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Filter Form -->
                <form action="{{ route('tasks.index') }}" method="GET" class="mb-4 flex gap-2 items-end">
                    <div>
                        <label class="block text-sm font-medium">From</label>
                        {{-- <input type="date" name="from_date"
                            value="{{ request('from_date', \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d')) }}"
                            class="border rounded p-2"> --}}
                        <input type="date" name="from_date"
                            value="{{ request('from_date', \Carbon\Carbon::now()->format('Y-m-d')) }}"
                            class="border rounded p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">To</label>
                        <input type="date" name="to_date"
                            value="{{ request('to_date', \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d')) }}"
                            class="border rounded p-2">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Filter</button>
                    <a href="{{ route('tasks.index') }}"
                        class="px-4 py-2 rounded bg-gray-300 text-gray-800 hover:bg-gray-400">Reset</a>
                </form>

                <a href="{{ route('tasks.create') }}"
                    class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded">
                    + Add Task
                </a>
                <ul class="space-y-2">
                    @forelse ($tasks as $task)
                        <li class="flex items-center justify-between border p-3 rounded">
                            <div>
                                <p class="{{ $task->is_done ? 'line-through text-gray-400' : '' }} font-semibold">
                                    {{ $task->title }}
                                </p>
                                @if ($task->description)
                                    <p class="text-sm text-gray-500">{{ $task->description }}</p>
                                @endif
                                @if ($task->due_date)
                                    <p class="text-xs text-gray-400">Due: {{ $task->due_date->format('d M Y') }}</p>
                                @endif
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('tasks.edit', $task) }}"
                                    class="px-3 py-1 bg-gray-800 text-white rounded text-sm">Edit</a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                    onsubmit="return confirm('Hapus task ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 bg-red-600 text-white rounded text-sm">Delete</button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <p class="text-gray-500">Belum Ada Task</p>
                    @endforelse
                </ul>

            </div>
        </div>
    </div>
</x-app-layout>
