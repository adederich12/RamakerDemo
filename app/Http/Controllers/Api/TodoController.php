<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $todos = $request->user()->todos()->latest()->get();

        return response()->json($todos);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:1000',
        ]);

        $todo = $request->user()->todos()->create([
            'title' => $data['title'],
            'completed' => false,
        ]);

        return response()->json($todo, 201);
    }

    public function update(Request $request, Todo $todo): JsonResponse
    {
        $this->authorize('update', $todo);

        $data = $request->validate([
            'title' => 'sometimes|required|string|max:1000',
            'completed' => 'sometimes|boolean',
        ]);

        $todo->update($data);

        return response()->json($todo);
    }

    public function destroy(Request $request, Todo $todo): JsonResponse
    {
        $this->authorize('delete', $todo);

        $todo->delete();

        return response()->json(null, 204);
    }

    public function toggleComplete(Request $request, Todo $todo): JsonResponse
    {
        $this->authorize('update', $todo);

        $todo->update(['completed' => !$todo->completed]);

        return response()->json($todo);
    }
}
