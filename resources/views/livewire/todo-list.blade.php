<div class="space-y-6">

    {{-- Add Todo --}}
    <form wire:submit="addTodo" class="flex gap-3">
        <input
            wire:model="newTitle"
            type="text"
            placeholder="Add a new todo..."
            class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        />
        <button
            type="submit"
            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition"
        >
            Add
        </button>
    </form>
    @error('newTitle')
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror

    {{-- Filter Tabs --}}
    <div class="flex gap-2 border-b border-gray-200">
        @foreach (['all' => 'All', 'incomplete' => 'Incomplete', 'done' => 'Done'] as $value => $label)
            <button
                wire:click="setFilter('{{ $value }}')"
                class="px-4 py-2 text-sm font-medium border-b-2 transition -mb-px
                    {{ $filter === $value
                        ? 'border-indigo-600 text-indigo-600'
                        : 'border-transparent text-gray-500 hover:text-gray-700' }}"
            >
                {{ $label }}
            </button>
        @endforeach
    </div>

    {{-- Todo List --}}
    <ul class="space-y-2">
        @forelse ($todos as $todo)
            <li wire:key="todo-{{ $todo->id }}" class="flex items-center gap-3 p-3 bg-white rounded-lg shadow-sm border border-gray-100">

                {{-- Complete Toggle --}}
                <input
                    type="checkbox"
                    wire:click="toggleComplete({{ $todo->id }})"
                    @checked($todo->completed)
                    class="w-4 h-4 text-indigo-600 rounded cursor-pointer"
                />

                {{-- Title / Edit --}}
                @if ($editingId === $todo->id)
                    <form wire:submit="saveEdit" class="flex flex-1 gap-2">
                        <input
                            wire:model="editingTitle"
                            type="text"
                            class="flex-1 rounded border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            autofocus
                        />
                        <button type="submit" class="text-sm text-indigo-600 hover:underline">Save</button>
                        <button type="button" wire:click="cancelEdit" class="text-sm text-gray-500 hover:underline">Cancel</button>
                    </form>
                @else
                    <span class="flex-1 text-gray-800 {{ $todo->completed ? 'line-through text-gray-400' : '' }}">
                        {{ $todo->title }}
                    </span>
                    <button
                        wire:click="startEditing({{ $todo->id }})"
                        class="text-sm text-gray-400 hover:text-indigo-600 transition"
                        title="Edit"
                    >
                        &#9999;
                    </button>
                @endif

                {{-- Delete --}}
                <button
                    wire:click="deleteTodo({{ $todo->id }})"
                    wire:confirm="Delete this todo?"
                    class="text-sm text-gray-400 hover:text-red-600 transition"
                    title="Delete"
                >
                    &times;
                </button>
            </li>
        @empty
            <li class="text-center text-gray-400 py-8">
                No todos here. {{ $filter === 'all' ? 'Add one above!' : 'Try a different filter.' }}
            </li>
        @endforelse
    </ul>
</div>
