<?php

namespace Tests\Unit;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoTest extends TestCase
{
    use RefreshDatabase;

    public function test_todo_belongs_to_a_user(): void
    {
        $user = User::factory()->create();
        $todo = Todo::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $todo->user);
        $this->assertEquals($user->id, $todo->user->id);
    }

    public function test_completed_is_cast_to_boolean(): void
    {
        $todo = Todo::factory()->create(['completed' => false]);

        $this->assertIsBool($todo->completed);
        $this->assertFalse($todo->completed);
    }

    public function test_todo_defaults_to_incomplete(): void
    {
        $user = User::factory()->create();
        $todo = $user->todos()->create(['title' => 'Test task']);

        $this->assertFalse($todo->completed);
    }

    public function test_todo_can_be_marked_complete(): void
    {
        $todo = Todo::factory()->incomplete()->create();

        $todo->update(['completed' => true]);

        $this->assertTrue($todo->fresh()->completed);
    }

    public function test_todo_can_be_toggled_back_to_incomplete(): void
    {
        $todo = Todo::factory()->completed()->create();

        $todo->update(['completed' => false]);

        $this->assertFalse($todo->fresh()->completed);
    }

    public function test_todo_is_deleted_when_user_is_deleted(): void
    {
        $user = User::factory()->create();
        $todo = Todo::factory()->create(['user_id' => $user->id]);

        $user->delete();

        $this->assertDatabaseMissing('todos', ['id' => $todo->id]);
    }

    public function test_user_has_many_todos(): void
    {
        $user = User::factory()->create();
        Todo::factory()->count(3)->create(['user_id' => $user->id]);

        $this->assertCount(3, $user->todos);
    }
}
