<?php

namespace Database\Factories;

use App\Models\Todo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Todo>
 */
class TodoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'title' => $this->faker->sentence(),
            'completed' => $this->faker->boolean(20),
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => ['completed' => true]);
    }

    public function incomplete(): static
    {
        return $this->state(fn (array $attributes) => ['completed' => false]);
    }
}
