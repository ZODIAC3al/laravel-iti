<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Ensure we have a user to assign
        $userId = User::inRandomOrder()->value('id') ?? User::factory()->create()->id;

        return [
            'user_id' => $userId,
            'title'   => fake()->sentence(),
            'body'    => fake()->paragraphs(3, true),
            'author'  => fake()->name(),
        ];
    }
}
