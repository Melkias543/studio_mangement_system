<?php

namespace Database\Factories;

use App\Models\Schedule;
use App\Models\Studio;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ScheduleFactory extends Factory
{
    protected $model = Schedule::class;

    public function definition(): array
    {
        // Generate time slots between 9 AM and 6 PM
        $startHour = $this->faker->numberBetween(9, 16); // 9 AM to 4 PM (so 2-hour slots fit)
        $start = Carbon::now()->addDays($this->faker->numberBetween(0, 30))
                              ->setTime($startHour, 0, 0);
        $end = (clone $start)->addHours(2); // 2-hour slots

        return [
            'id' => (string) Str::uuid(),
            'studio_id' => Studio::factory(),
            'start_time' => $start,
            'end_time' => $end,
            'status' => $this->faker->randomElement(['available', 'booked']),
        ];
    }

    /**
     * Generate available time slots only
     */
    public function available()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'available',
            ];
        });
    }

    /**
     * Generate booked time slots only
     */
    public function booked()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'booked',
            ];
        });
    }
}
