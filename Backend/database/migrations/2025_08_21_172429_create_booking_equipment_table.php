<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_equipment', function (Blueprint $table) {
            // Relations
            $table->uuid('booking_id');
            $table->uuid('equipment_id');

            // Extra
            $table->integer('quantity')->default(1);

            $table->timestampsTz();

            // Primary key on the combination
            $table->primary(['booking_id', 'equipment_id']);

            // Foreign Keys
            $table->foreign('booking_id')->references('id')->on('bookings')->cascadeOnDelete();
            $table->foreign('equipment_id')->references('id')->on('equipments')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_equipment');
    }
};
