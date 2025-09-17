<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ServiceDetails;

class ServiceDetailsFactory extends Factory
{
    protected $model = ServiceDetails::class;

    public function definition(): array
    {
        static $services = [
            'Carpentry Services',
            'Electrical Services',
            'Painting Services',
            'Plumbing Services',
            'Mechanical and HVAC-R Services',
            'Repair, Installation, or Uninstallation',
            'Fabrication, Metal Works, and Welding Services',
        ];

        static $index = 0;

        // Ensure we don’t exceed the number of predefined services
        if ($index >= count($services)) {
            $index = 0;
        }

        return [
            'service_name' => $services[$index++], // Assign service names sequentially
            'service_description' => fake()->text(100),
        ];
    }
}
