<?php

namespace Tests\Feature\Api;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test')->plainTextToken;
    }

    public function test_unauthenticated_request_is_rejected(): void
    {
        $this->getJson('/api/todos')->assertUnauthorized();
    }

    public function test_user_can_list_their_todos(): void
    {
        Todo::factory()->count(3)->create(['user_id' => $this->user->id]);
        Todo::factory()->count(2)->create(); // another user's todos

        $response = $this->withToken($this->token)->getJson('/api/todos');

        $response->assertOk()
            ->assertJsonCount(3);
    }

    public function test_user_can_create_a_todo(): void
    {
        $response = $this->withToken($this->token)->postJson('/api/todos', [
            'title' => 'Buy groceries',
        ]);

        $response->assertCreated()
            ->assertJsonFragment(['title' => 'Buy groceries', 'completed' => false]);

        $this->assertDatabaseHas('todos', [
            'user_id' => $this->user->id,
            'title' => 'Buy groceries',
        ]);
    }

    public function test_create_requires_a_title(): void
    {
        $response = $this->withToken($this->token)->postJson('/api/todos', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);
    }

    public function test_user_can_update_their_todo(): void
    {
        $todo = Todo::factory()->create(['user_id' => $this->user->id, 'title' => 'Old title']);

        $response = $this->withToken($this->token)->putJson("/api/todos/{$todo->id}", [
            'title' => 'New title',
        ]);

        $response->assertOk()
            ->assertJsonFragment(['title' => 'New title']);
    }

    public function test_user_cannot_update_another_users_todo(): void
    {
        $other = User::factory()->create();
        $todo = Todo::factory()->create(['user_id' => $other->id]);

        $response = $this->withToken($this->token)->putJson("/api/todos/{$todo->id}", [
            'title' => 'Hijacked',
        ]);

        $response->assertForbidden();
    }

    public function test_user_can_delete_their_todo(): void
    {
        $todo = Todo::factory()->create(['user_id' => $this->user->id]);

        $response = $this->withToken($this->token)->deleteJson("/api/todos/{$todo->id}");

        $response->assertNoContent();
        $this->assertDatabaseMissing('todos', ['id' => $todo->id]);
    }

    public function test_user_cannot_delete_another_users_todo(): void
    {
        $other = User::factory()->create();
        $todo = Todo::factory()->create(['user_id' => $other->id]);

        $response = $this->withToken($this->token)->deleteJson("/api/todos/{$todo->id}");

        $response->assertForbidden();
    }

    public function test_user_can_toggle_todo_complete(): void
    {
        $todo = Todo::factory()->incomplete()->create(['user_id' => $this->user->id]);

        $response = $this->withToken($this->token)->patchJson("/api/todos/{$todo->id}/complete");

        $response->assertOk()
            ->assertJsonFragment(['completed' => true]);
    }

    public function test_toggle_complete_reverses_on_second_call(): void
    {
        $todo = Todo::factory()->completed()->create(['user_id' => $this->user->id]);

        $response = $this->withToken($this->token)->patchJson("/api/todos/{$todo->id}/complete");

        $response->assertOk()
            ->assertJsonFragment(['completed' => false]);
    }

    public function test_user_cannot_toggle_another_users_todo(): void
    {
        $other = User::factory()->create();
        $todo = Todo::factory()->create(['user_id' => $other->id]);

        $response = $this->withToken($this->token)->patchJson("/api/todos/{$todo->id}/complete");

        $response->assertForbidden();
    }
}
