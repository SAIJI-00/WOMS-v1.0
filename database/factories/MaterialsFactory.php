<?php

namespace Database\Factories;

use App\Models\Materials;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaterialsFactory extends Factory
{
    protected $model = Materials::class;

    public function definition()
    {
        return [
            'material_name' => $this->faker->unique()->word(),
            'material_stocks' => $this->faker->numberBetween(1, 100),
            'material_unit' => $this->faker->randomElement(['kg', 'pcs', 'ltr', 'box']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
