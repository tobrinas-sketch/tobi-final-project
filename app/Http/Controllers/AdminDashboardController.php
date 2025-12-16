<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ParkingSlot;
use App\Models\Reservation;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalSlots = ParkingSlot::count();
        $totalReservations = Reservation::count();
        $activeReservations = Reservation::where('status', '!=', 'cancelled')
            ->where('start_time', '<=', now())
            ->where('end_time', '>=', now())
            ->count();

        $recentReservations = Reservation::with(['user', 'parkingSlot'])->latest()->limit(5)->get();
        $recentUsers = User::latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalSlots',
            'totalReservations',
            'activeReservations',
            'recentReservations',
            'recentUsers'
        ));
    }
}
