<?php

namespace App\Http\Controllers;

use App\Models\ParkingSlot;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ParkingAdminDashboardController extends Controller
{
    public function index()
    {
        $totalSlots = ParkingSlot::count();
        $availableSlots = ParkingSlot::where('status', 'available')->count();
        $occupiedSlots = ParkingSlot::where('status', 'occupied')->count();
        $maintenanceSlots = ParkingSlot::where('status', 'maintenance')->count();

        $activeReservations = Reservation::where('status', '!=', 'cancelled')
            ->where('end_time', '>=', now())
            ->latest('start_time')
            ->limit(10)
            ->get();

        $slots = ParkingSlot::all();

        return view('parking-admin.dashboard', compact(
            'totalSlots',
            'availableSlots',
            'occupiedSlots',
            'maintenanceSlots',
            'activeReservations',
            'slots'
        ));
    }
}
