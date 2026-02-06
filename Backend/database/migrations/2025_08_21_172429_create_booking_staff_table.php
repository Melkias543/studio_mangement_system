<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_staff', function (Blueprint $table) {
            // Relations
            $table->uuid('booking_id');
            $table->uuid('staff_id');

            $table->timestampsTz();

            // Primary key on the combination
            $table->primary(['booking_id', 'staff_id']);

            // Foreign Keys
            $table->foreign('booking_id')->references('id')->on('bookings')->cascadeOnDelete();
            $table->foreign('staff_id')->references('id')->on('staff_profiles')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_staff');
    }
};
