<?php
namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'image' => null,
            'provider' => null,
            'provider_id' => null,
            'phone' => $this->faker->phoneNumber(),
            'password' => bcrypt('111'), // Default password
            'role' => 'User', // Default role
            'reset_token' => null,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the user is an admin.
     */
    public function admin(): Factory
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'Admin',
        ]);
    }

    /**
     * Indicate that the user is a staff.
     */
    public function staff(): Factory
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'Staff',
        ]);
    }

    /**
     * Indicate that the user is a manager.
     */
    public function manager(): Factory
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'Manager',
        ]);
    }
}

