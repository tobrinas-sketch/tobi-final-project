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
        if (!Schema::hasTable('parking_slots')) {
            Schema::create('parking_slots', function (Blueprint $table) {
                $table->id('slot_id');
                $table->string('location');
                $table->string('type');
                $table->integer('capacity');
                $table->enum('status', ['available', 'occupied', 'maintenance', 'disabled'])->default('available');
                $table->integer('current_occupancy')->default(0);
                $table->text('description')->nullable();
                $table->timestamps();
                $table->index('slot_id');
                $table->index('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parking_slots');
    }
};
