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
        if (!Schema::hasTable('reservations')) {
            Schema::create('reservations', function (Blueprint $table) {
                $table->id('reservation_id');
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('slot_id');
                $table->dateTime('start_time');
                $table->dateTime('end_time');
                $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->text('cancellation_reason')->nullable();
                $table->timestamps();
                
                // Use references that work with default Laravel users table
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('slot_id')->references('slot_id')->on('parking_slots')->onDelete('cascade');
                
                $table->index('user_id');
                $table->index('slot_id');
                $table->index('status');
                $table->index(['slot_id', 'start_time', 'end_time']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
