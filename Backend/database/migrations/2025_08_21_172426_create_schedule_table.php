<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('studio_id');

            $table->timestamp('start_time');
            $table->timestamp('end_time')->nullable();

            $table->enum('status', ['available', 'booked'])->default('available');

            $table->timestamps();

            // Foreign key constraint
            $table->foreign('studio_id')
                  ->references('id')
                  ->on('studios')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
