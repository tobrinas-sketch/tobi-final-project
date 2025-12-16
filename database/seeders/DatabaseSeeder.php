<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ParkingSlot;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create system admin
        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'contact_info' => '555-0001',
            'role' => 'system_admin',
            'account_status' => 'active',
        ]);

        // Create parking administrators
        User::create([
            'name' => 'Parking Admin 1',
            'email' => 'parking@example.com',
            'password' => Hash::make('password'),
            'contact_info' => '555-0002',
            'role' => 'parking_admin',
            'account_status' => 'active',
        ]);

        // Create sample drivers
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => "Driver $i",
                'email' => "driver$i@example.com",
                'password' => Hash::make('password'),
                'contact_info' => '555-000' . (2 + $i),
                'role' => 'driver',
                'account_status' => 'active',
            ]);
        }

        // Create parking slots
        $locations = ['Level A', 'Level B', 'Level C', 'Ground Floor'];
        $types = ['Standard', 'Compact', 'Handicap', 'EV Charging'];
        $slotNumber = 1;

        foreach ($locations as $location) {
            foreach ($types as $type) {
                ParkingSlot::create([
                    'location' => "$location - Slot $slotNumber",
                    'type' => $type,
                    'capacity' => $type === 'Handicap' ? 2 : 1,
                    'status' => 'available',
                    'current_occupancy' => 0,
                    'description' => "Parking slot in $location of type $type",
                ]);
                $slotNumber++;
            }
        }
    }
}
