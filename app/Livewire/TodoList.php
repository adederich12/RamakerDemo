<?php

namespace App\Livewire;

use App\Models\Todo;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TodoList extends Component
{
    public string $newTitle = '';
    public string $filter = 'all';
    public ?int $editingId = null;
    public string $editingTitle = '';

    public function addTodo(): void
    {
        $this->validate(['newTitle' => 'required|string|max:1000']);

        Auth::user()->todos()->create([
            'title' => $this->newTitle,
            'completed' => false,
        ]);

        $this->newTitle = '';
    }

    public function toggleComplete(int $id): void
    {
        $todo = Auth::user()->todos()->findOrFail($id);
        $todo->update(['completed' => !$todo->completed]);
    }

    public function startEditing(int $id): void
    {
        $todo = Auth::user()->todos()->findOrFail($id);
        $this->editingId = $id;
        $this->editingTitle = $todo->title;
    }

    public function saveEdit(): void
    {
        $this->validate(['editingTitle' => 'required|string|max:1000']);

        Auth::user()->todos()->findOrFail($this->editingId)->update([
            'title' => $this->editingTitle,
        ]);

        $this->editingId = null;
        $this->editingTitle = '';
    }

    public function cancelEdit(): void
    {
        $this->editingId = null;
        $this->editingTitle = '';
    }

    public function deleteTodo(int $id): void
    {
        Auth::user()->todos()->findOrFail($id)->delete();
    }

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
    }

    public function render()
    {
        $query = Auth::user()->todos()->latest();

        $todos = match ($this->filter) {
            'done' => $query->where('completed', true)->get(),
            'incomplete' => $query->where('completed', false)->get(),
            default => $query->get(),
        };

        return view('livewire.todo-list', ['todos' => $todos]);
    }
}
