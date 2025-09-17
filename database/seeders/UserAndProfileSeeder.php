<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserAndProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create sample users
        $users = [
            [
                'email' => 'admin@example.com',
                'password' => Hash::make('password123'),
                'user_type' => 'admin',
                'status' => 'accept',
                'email_verified_at' => now(),
            ],
            [
                'email' => 'staff@example.com',
                'password' => Hash::make('password123'),
                'user_type' => 'staff',
                'status' => 'accept',
                'email_verified_at' => now(),
            ],
            [
                'email' => 'personnel@example.com',
                'password' => Hash::make('password123'),
                'user_type' => 'personnel',
                'status' => 'pending',
            ],
            [
                'email' => 'requester@example.com',
                'password' => Hash::make('password123'),
                'user_type' => 'requester',
                'status' => 'pending',
            ],
        ];

        foreach ($users as $user) {
            $userId = DB::table('users')->insertGetId([
                'email' => $user['email'],
                'password' => $user['password'],
                'user_type' => $user['user_type'],
                'status' => $user['status'],
                'email_verified_at' => $user['email_verified_at'] ?? null,
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Create a profile for each user
            DB::table('profiles')->insert([
                'user_id' => $userId,
                'fname' => fake()->firstName(),
                'midname' => fake()->optional()->firstName(),
                'lname' => fake()->lastName(),
                'prefix' => fake()->optional()->randomElement(['Dr.', 'Mr.', 'Mrs.']),
                'num' => fake()->numerify('###########'), // Random 11-digit number
                'department' => fake()->optional()->word(),
                'profile_image' => null, // No image in seed data
                'e_signature' => null, // No signature in seed data
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
