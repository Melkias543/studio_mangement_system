<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EquipmentFactory extends Factory
{
    protected $model = Equipment::class;

    public function definition(): array
    {
        return [
            'id' => Str::uuid(),
            'studio_id' => null, // assigned later in seeder
            'name' => $this->faker->randomElement([
                'Camera', 'Tripod', 'Lighting Kit', 'Microphone', 'Backdrop'
            ]),
            'description' => $this->faker->sentence(10),
            'quantity' => $this->faker->numberBetween(1, 10),
        ];
    }
}
