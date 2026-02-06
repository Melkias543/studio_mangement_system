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
        Schema::create('studios', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');              // Studio name
            $table->string('location')->nullable(); // Location of studio 
            $table->text('description')->nullable();
            $table->enum('status', ['Active', 'Inactive','Pending','Under_Maintenance','Closed'])->default('Active');
            $table->decimal('hourly_rate', 8, 2)->nullable(); 
            $table->json('images')->nullable();  
            $table->timestamps();
        });
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('studio_id')->references('id')->on('studios')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign key constraint first
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['studio_id']);
        });
        
        Schema::dropIfExists('studios');
    }
};
