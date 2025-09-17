<?php

namespace Database\Factories;

use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class ServiceRequestFactory extends Factory
{
    protected $model = ServiceRequest::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $startTime = Carbon::today()->addHours(9); // 9 AM
        $endTime = Carbon::today()->addHours(17); // 5 PM

        // Find a user with the required criteria or create one if none exists
        $user = User::query()
            ->where('user_type', 'requester')
            ->where('status', 'accept')
            ->inRandomOrder()
            ->first();

        if (!$user) {
            $user = User::factory()->create([
                'user_type' => 'requester',
                'status' => 'accept',
            ]);
        }

        return [
            'user_id' => $user->id,
            'date_need' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'time_need' => $this->faker->dateTimeBetween($startTime, $endTime)->format('H:i:s'),
            'description' => $this->faker->sentence,
            'location' => $this->faker->address,
        ];
    }
}


