<?php
namespace Database\Factories;

use App\Models\Booking;
use App\Models\User;
use App\Models\Studio;
use App\Models\Schedule; 
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        $start = Carbon::now()->addDays(rand(1, 30))->setTime(rand(9, 17), [0,30][rand(0,1)]);
        $end   = (clone $start)->addHours(rand(1, 4));

        return [
            'id' => Str::uuid(), //UUID for booking
            'user_id'       => User::inRandomOrder()->first()?->id ?? User::factory(),
            'studio_id'     => Studio::inRandomOrder()->first()?->id ?? Studio::factory(),
            'schedule_id'   => Schedule::inRandomOrder()->first()?->id ?? Schedule::factory(), 
            'equipment_id'  => null, 
            'staff_id'      => null, 
            'notes'         => $this->faker->paragraph(),
            'total_price'   => $this->faker->numberBetween(500, 5000), 
            'status'        => $this->faker->randomElement(['pending','confirmed','completed','cancelled']),
            'created_at'    => now(),
            'updated_at'    => now(),
        ];
    }
}