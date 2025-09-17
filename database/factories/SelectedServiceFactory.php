<?php
namespace Database\Factories;

use App\Models\SelectedService;
use App\Models\ServiceDetails;
use App\Models\ServiceRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

class SelectedServiceFactory extends Factory
{
    protected $model = SelectedService::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $serviceDetail = ServiceDetails::inRandomOrder()->first();

        if (!$serviceDetail) {
            $serviceDetail = ServiceDetails::factory()->create();
        }

        return [
            'service_request_id' => ServiceRequest::factory(),
            'service_detail_id' => $serviceDetail->id,
            'other_service' => $this->faker->optional()->word,
        ];
    }
}

