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
        if (Schema::hasTable('parking_slots')) {
            Schema::table('parking_slots', function (Blueprint $table) {
                if (!Schema::hasColumn('parking_slots', 'current_occupancy')) {
                    $table->integer('current_occupancy')->default(0)->after('capacity');
                }
                if (!Schema::hasColumn('parking_slots', 'description')) {
                    $table->text('description')->nullable()->after('current_occupancy');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('parking_slots')) {
            Schema::table('parking_slots', function (Blueprint $table) {
                if (Schema::hasColumn('parking_slots', 'current_occupancy')) {
                    $table->dropColumn('current_occupancy');
                }
                if (Schema::hasColumn('parking_slots', 'description')) {
                    $table->dropColumn('description');
                }
            });
        }
    }
};
