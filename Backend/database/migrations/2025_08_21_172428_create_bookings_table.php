<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Relations
            $table->uuid('user_id');      // FK -> users.id
            $table->uuid('studio_id');    // FK -> studios.id
            $table->uuid('schedule_id');  // FK -> schedules.id 

            // Booking info
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('total_price', 12, 2)->default(0);
            $table->enum('status', ['pending','confirmed','cancelled','completed'])->default('pending');

            $table->timestampsTz();

            // Foreign Keys
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('studio_id')->references('id')->on('studios')->cascadeOnDelete();
            $table->foreign('schedule_id')->references('id')->on('schedules')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
