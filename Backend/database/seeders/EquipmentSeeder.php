<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Studio;
use App\Models\Equipment;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $studios = Studio::all();

        if ($studios->isEmpty()) {
            $this->command->warn("⚠️ No studios found. Skipping Equipment seeding.");
            return;
        }

        $this->command->info("Found {$studios->count()} studios. Creating equipment for each...");

        $totalEquipment = 0;
        foreach ($studios as $studio) {
            // Give each studio 3–6 random equipment
            $equipmentCount = rand(3, 6);
            Equipment::factory($equipmentCount)->create([
                'studio_id' => $studio->id,
            ]);
            $totalEquipment += $equipmentCount;
        }

        $this->command->info("Created {$totalEquipment} equipment items across {$studios->count()} studios.");
    }
}
