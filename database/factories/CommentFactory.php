<?php

namespace Database\Factories;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Event;
use App\Models\User;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $event = Event::inRandomOrder()->first();
        return [
            'comment'    => fake()->paragraph(),
            'score'      => fake()->numberBetween(1, 5),
            'status'     => fake()->randomElement(['y', 'n']),
            'event_id'   => $event->id,
            'user_id'    => User::inRandomOrder()->value('id'),
            'created_at' => fake()->dateTimeBetween($event->day, 'now'),
            'updated_at' => now(),
        ];
    }
}
