<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ServiceDetails;
use App\Models\ServiceRequest;
use App\Models\SelectedService;
use App\Models\Materials;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed 2 Admin users
        User::factory(2)
            ->withProfile()
            ->state(['user_type' => 'admin'])
            ->create();

        // Seed 3 Staff users
        User::factory(3)
            ->withProfile()
            ->state(['user_type' => 'staff'])
            ->create();

        // Seed 10 Personnel users
        User::factory(10)
            ->withProfile()
            ->state(['user_type' => 'personnel'])
            ->create();

        // Seed 35 Requester users (all set to 'accept' status)
        User::factory(35)
            ->withProfile()
            ->state(['user_type' => 'requester', 'status' => 'accept'])
            ->create();

        // Seed Service Details
        $services = [
            'Carpentry Services',
            'Electrical Services',
            'Painting Services',
            'Plumbing Services',
            'Mechanical and HVAC-R Services',
            'Repair, Installation, or Uninstallation',
            'Fabrication, Metal Works, and Welding Services',
        ];

        foreach ($services as $service) {
            ServiceDetails::create([
                'service_name' => $service,
                'service_description' => 'Description for ' . $service,
            ]);
        }

        // Seed 20 Service Requests, each with 3 Selected Services
        ServiceRequest::factory(20)
            ->has(SelectedService::factory()->count(3), 'selectedServices')
            ->create();

        // Seed 50 Materials records
        Materials::factory(50)->create(); // You can adjust the number as needed
    }
}
