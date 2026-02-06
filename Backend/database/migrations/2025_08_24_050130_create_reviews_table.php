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
        Schema::create('reviews', function (Blueprint $table) {
      
        $table->uuid('id')->primary();

        // Foreign key to users gitable (must also be uuid there!)
        $table->uuid('user_id');
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

        // Foreign key to studios table (must also be uuid there!)
        $table->uuid('studio_id');
        $table->foreign('studio_id')->references('id')->on('studios')->onDelete('cascade');

        // Other fields
        $table->tinyInteger('rating')->comment('1-5');
        $table->text('comment')->nullable();

        $table->timestamps();

       
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
