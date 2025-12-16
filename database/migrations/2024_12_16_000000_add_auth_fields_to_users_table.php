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
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'contact_info')) {
                    $table->string('contact_info')->nullable()->after('email');
                }
                if (!Schema::hasColumn('users', 'role')) {
                    $table->enum('role', ['system_admin', 'parking_admin', 'driver'])->default('driver')->after('contact_info');
                }
                if (!Schema::hasColumn('users', 'account_status')) {
                    $table->enum('account_status', ['active', 'suspended'])->default('active')->after('role');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'contact_info')) {
                    $table->dropColumn('contact_info');
                }
                if (Schema::hasColumn('users', 'role')) {
                    $table->dropColumn('role');
                }
                if (Schema::hasColumn('users', 'account_status')) {
                    $table->dropColumn('account_status');
                }
            });
        }
    }
};
