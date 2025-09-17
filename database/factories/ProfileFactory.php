<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => $this->faker->randomElement(User::pluck('id')->toArray()), // Random existing user ID
            'fname' => $this->faker->firstName(),
            'midname' => $this->faker->optional()->firstName(), // Optional middle name
            'lname' => $this->faker->lastName(),
            'prefix' => $this->faker->optional()->title(), // Optional prefix
            'num' => $this->faker->numerify('###########'), // Random 11-digit number
            'department' => $this->faker->optional()->word(), // Optional department
            'profile_image' => null, // Set explicitly to null
            'e_signature' => null, // Set explicitly to null
        ];
    }
}
