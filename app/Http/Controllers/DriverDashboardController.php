<?php

namespace App\Http\Controllers;

use App\Models\ParkingSlot;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DriverDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $upcomingReservations = $user->reservations()
            ->where('status', '!=', 'cancelled')
            ->where('start_time', '>', now())
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        $activeReservations = $user->reservations()
            ->where('status', '!=', 'cancelled')
            ->where('start_time', '<=', now())
            ->where('end_time', '>=', now())
            ->get();

        $totalReservations = $user->reservations()->count();
        $cancelledReservations = $user->reservations()->where('status', 'cancelled')->count();

        return view('driver.dashboard', compact(
            'upcomingReservations',
            'activeReservations',
            'totalReservations',
            'cancelledReservations'
        ));
    }

    public function makeReservation()
    {
        $slots = ParkingSlot::where('status', 'available')->get();
        return view('driver.make-reservation', compact('slots'));
    }

    public function storeReservation(Request $request)
    {
        // Parse datetime-local format (YYYY-MM-DDTHH:mm)
        $startTimeInput = $request->input('start_time');
        $endTimeInput = $request->input('end_time');

        // Convert from datetime-local format to Carbon
        $startTime = Carbon::createFromFormat('Y-m-d\TH:i', $startTimeInput);
        $endTime = Carbon::createFromFormat('Y-m-d\TH:i', $endTimeInput);

        // Validate
        if (!$startTime || !$endTime) {
            return back()->withErrors(['error' => 'Invalid date/time format']);
        }

        if ($endTime->lte($startTime)) {
            return back()->withErrors(['end_time' => 'End time must be after start time']);
        }

        if ($startTime->lte(now())) {
            return back()->withErrors(['start_time' => 'Start time must be in the future']);
        }

        $validated = $request->validate([
            'slot_id' => 'required|exists:parking_slots,slot_id',
        ]);

        $slot = ParkingSlot::find($validated['slot_id']);

        // Check for double-booking
        if (!$slot->isAvailableFor($startTime, $endTime)) {
            return back()->with('error', 'This parking slot is not available for the selected time range. Please choose another time or slot.');
        }

        Reservation::create([
            'user_id' => auth()->id(),
            'slot_id' => $validated['slot_id'],
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => 'confirmed',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('driver.dashboard')->with('success', 'Reservation created successfully!');
    }

    public function viewReservation(Reservation $reservation)
    {
        // Ensure user can only view their own reservations
        if ($reservation->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        return view('driver.view-reservation', compact('reservation'));
    }

    public function cancelReservation(Request $request, Reservation $reservation)
    {
        // Ensure user can only cancel their own reservations
        if ($reservation->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        if (!$reservation->canBeCancelled()) {
            return back()->with('error', 'You can only cancel reservations before the reservation start time.');
        }

        $request->validate([
            'cancellation_reason' => 'nullable|string|max:500',
        ]);

        $reservation->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->cancellation_reason,
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('driver.dashboard')->with('success', 'Reservation cancelled successfully.');
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'start_time' => 'required|date_format:Y-m-d H:i',
            'end_time' => 'required|date_format:Y-m-d H:i|after:start_time',
        ]);

        $availableSlots = ParkingSlot::getAvailableSlots(
            Carbon::createFromFormat('Y-m-d H:i', $request->start_time),
            Carbon::createFromFormat('Y-m-d H:i', $request->end_time)
        );

        return response()->json([
            'count' => $availableSlots->count(),
            'slots' => $availableSlots->values(),
        ]);
    }
}
