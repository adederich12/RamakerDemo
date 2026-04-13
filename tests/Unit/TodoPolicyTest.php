<?php

namespace Tests\Unit;

use App\Models\Todo;
use App\Models\User;
use App\Policies\TodoPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoPolicyTest extends TestCase
{
    use RefreshDatabase;

    private TodoPolicy $policy;

    protected function setUp(): void
    {
        parent::setUp();
        $this->policy = new TodoPolicy();
    }

    public function test_owner_can_update_their_todo(): void
    {
        $user = User::factory()->create();
        $todo = Todo::factory()->create(['user_id' => $user->id]);

        $this->assertTrue($this->policy->update($user, $todo));
    }

    public function test_non_owner_cannot_update_todo(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $todo = Todo::factory()->create(['user_id' => $owner->id]);

        $this->assertFalse($this->policy->update($other, $todo));
    }

    public function test_owner_can_delete_their_todo(): void
    {
        $user = User::factory()->create();
        $todo = Todo::factory()->create(['user_id' => $user->id]);

        $this->assertTrue($this->policy->delete($user, $todo));
    }

    public function test_non_owner_cannot_delete_todo(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $todo = Todo::factory()->create(['user_id' => $owner->id]);

        $this->assertFalse($this->policy->delete($other, $todo));
    }

    public function test_any_authenticated_user_can_view_any(): void
    {
        $user = User::factory()->create();

        $this->assertTrue($this->policy->viewAny($user));
    }

    public function test_any_authenticated_user_can_create(): void
    {
        $user = User::factory()->create();

        $this->assertTrue($this->policy->create($user));
    }
}
