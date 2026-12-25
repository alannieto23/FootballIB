<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;
    protected static int $n = 0;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        //variables para que el email coincida con el nombre y apellido del usuario
        $firstName = fake()->firstName();
        $lastName  = fake()->lastName();
        static::$n++;
        return [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'dni' => fake()->unique()->regexify('[0-9]{8}[A-Z]'),
            'phone' => fake()->unique()->regexify('[0-9]{9}'),
            'email' => Str::slug($firstName, '') . '.' . Str::slug($lastName, '') . '.' . static::$n . '@abc.com',
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('12345678'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
