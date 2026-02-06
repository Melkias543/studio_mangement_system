<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\User;
use App\Models\Studio;
use App\Models\Equipment;
use App\Models\StaffProfile;
use App\Models\BookingEquipment;
use App\Models\BookingStaff;
use App\Models\Schedule;

class BookingDemoSeeder extends Seeder
{
    public function run(): void
    {
        $userIds    = User::pluck('id');
        $studioIds  = Studio::pluck('id');
        $scheduleIds = Schedule::pluck('id');
        $equipIds   = Equipment::pluck('id');
        $staffIds   = StaffProfile::pluck('id');

        if ($userIds->isEmpty() || $studioIds->isEmpty() || $scheduleIds->isEmpty()) {
            $this->command?->warn('⚠️ Users, Studios, or Schedules missing — skipping bookings seed.');
            return;
        }

        for ($i = 1; $i <= 20; $i++) {
            // Create booking with a random schedule
            $booking = Booking::create([
                'user_id'      => $userIds->random(),
                'studio_id'    => $studioIds->random(),
                'schedule_id'  => $scheduleIds->random(),
                'title'        => 'Booking #' . $i,
                'description'  => fake()->sentence(8),
                'total_price'  => rand(500, 5000),
                'status'       => $this->getWeightedStatus(),
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            // Attach equipment
            if ($equipIds->isNotEmpty()) {
                $equipPick = $equipIds->shuffle()->take(rand(1, min(3, $equipIds->count())));
                foreach ($equipPick as $eqId) {
                    BookingEquipment::create([
                        'booking_id'   => $booking->id,
                        'equipment_id' => $eqId,
                        'quantity'     => rand(1, 3),
                    ]);
                }
            }

            // Attach staff
            if ($staffIds->isNotEmpty()) {
                $staffPick = $staffIds->shuffle()->take(rand(1, min(2, $staffIds->count())));
                foreach ($staffPick as $staffId) {
                    BookingStaff::create([
                        'booking_id' => $booking->id,
                        'staff_id'   => $staffId,
                    ]);
                }
            }
        }

        $this->command?->info('✅ 20 demo bookings created with schedules, equipment, and staff.');
    }

    private function getWeightedStatus(): string
    {
        $statuses = ['pending', 'confirmed', 'completed', 'cancelled'];
        $weights  = [30, 40, 20, 10]; // weighted distribution

        $random = rand(1, 100);
        $cumulative = 0;

        foreach ($weights as $i => $weight) {
            $cumulative += $weight;
            if ($random <= $cumulative) {
                return $statuses[$i];
            }
        }

        return 'pending';
    }
}
