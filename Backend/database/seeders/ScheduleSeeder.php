<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;
use App\Models\Studio;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $studios = Studio::all();

        if ($studios->isEmpty()) {
            $this->command->warn("⚠️ No studios found. Skipping Schedule seeding.");
            return;
        }

        $this->command->info("Found {$studios->count()} studios. Creating schedules for each...");

        $totalSchedules = 0;
        foreach ($studios as $studio) {
            // Create 10 schedules for each studio
            Schedule::factory(10)->create([
                'studio_id' => $studio->id,
            ]);
            $totalSchedules += 10;
        }

        $this->command->info("Created {$totalSchedules} schedules across {$studios->count()} studios.");
    }
}
