<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Studio;
use App\Models\User;
use App\Models\StaffProfile;

class StaffProfileSeeder extends Seeder
{
    public function run(): void
    {
        $studios = Studio::all();
        $staffUsers = User::role('staff')->get();

        if ($studios->isEmpty()) {
            $this->command->warn("⚠️ No studios found. Skipping StaffProfile seeding.");
            return;
        }

        if ($staffUsers->isEmpty()) {
            $this->command->warn("⚠️ No staff users found. Skipping StaffProfile seeding.");
            return;
        }

        $this->command->info("Found {$studios->count()} studios and {$staffUsers->count()} staff users.");

        foreach ($studios as $studio) {
            // Pick random staff (between 1 and 3 staff per studio)
            $users = $staffUsers->random(min(rand(1, 3), $staffUsers->count()));

            foreach ($users as $user) {
                StaffProfile::factory()->create([
                    'studio_id' => $studio->id,
                    'user_id' => $user->id,
                ]);
            }
        }

        $this->command->info("Created " . StaffProfile::count() . " staff profiles.");
    }
}
