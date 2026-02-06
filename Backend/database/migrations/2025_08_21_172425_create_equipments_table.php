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
        Schema::create('equipments', function (Blueprint $table) {
                $table->uuid('id')->primary(); // UUID primary key
                $table->uuid('studio_id');     // Foreign key column

                $table->string('name');
                $table->text('description')->nullable();
                $table->integer('quantity')->default(1);
                $table->timestamps();

                // Foreign key constraint
                $table->foreign('studio_id')
                    ->references('id')->on('studios')
                    ->onDelete('cascade');
                    });
                }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipments');
    }
};
