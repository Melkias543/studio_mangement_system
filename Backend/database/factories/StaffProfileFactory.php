<?php

namespace Database\Factories;

use App\Models\StaffProfile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StaffProfileFactory extends Factory
{
    protected $model = StaffProfile::class;

    public function definition(): array
    {
        return [
            'id' => Str::uuid(),
            'user_id' => null,   // Will be assigned in seeder
            'studio_id' => null, // Will be assigned in seeder
            'staff_role' => $this->faker->randomElement([
                'Photographer', 'Assistant', 'Editor', 'Lighting Specialist'
            ]),
            'hourly_rate' => $this->faker->randomFloat(2, 5, 50),
            'is_active' => $this->faker->boolean(80), // 80% chance active
        ];
    }
}
