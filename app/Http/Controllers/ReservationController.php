<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\User;
use App\Models\ParkingSlot;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservationController extends Controller
{
    /**
     * Display a listing of reservations.
     */
    public function index()
    {
        $reservations = Reservation::with(['user', 'parkingSlot'])->latest()->paginate(15);
        return view('reservations.index', compact('reservations'));
    }

    /**
     * Show the form for creating a new reservation.
     */
    public function create()
    {
        $users = User::where('role', 'driver')->get();
        $slots = ParkingSlot::where('status', 'available')->get();
        return view('reservations.create', compact('users', 'slots'));
    }

    /**
     * Store a newly created reservation in storage.
     */
    public function store(Request $request)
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
            'user_id' => 'required|exists:users,id',
            'slot_id' => 'required|exists:parking_slots,slot_id',
        ]);

        // Check for double-booking
        $slot = ParkingSlot::find($validated['slot_id']);
        if (!$slot->isAvailableFor($startTime, $endTime)) {
            return back()->with('error', 'This parking slot is already reserved for the selected time range.');
        }

        $validated['start_time'] = $startTime;
        $validated['end_time'] = $endTime;
        $validated['status'] = 'confirmed';
        $validated['created_by'] = auth()->id();

        Reservation::create($validated);

        return redirect()->route('reservations.index')->with('success', 'Reservation created successfully.');
    }

    /**
     * Display the specified reservation.
     */
    public function show(Reservation $reservation)
    {
        return view('reservations.show', compact('reservation'));
    }

    /**
     * Show the form for editing the specified reservation.
     */
    public function edit(Reservation $reservation)
    {
        if (!$reservation->canBeUpdated()) {
            return back()->with('error', 'This reservation cannot be updated.');
        }

        $users = User::where('role', 'driver')->get();
        $slots = ParkingSlot::where('status', 'available')->get();
        return view('reservations.edit', compact('reservation', 'users', 'slots'));
    }

    /**
     * Update the specified reservation in storage.
     */
    public function update(Request $request, Reservation $reservation)
    {
        if (!$reservation->canBeUpdated()) {
            return back()->with('error', 'This reservation cannot be updated.');
        }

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
            'user_id' => 'required|exists:users,id',
            'slot_id' => 'required|exists:parking_slots,slot_id',
        ]);

        // Check for double-booking (excluding this reservation)
        $slot = ParkingSlot::find($validated['slot_id']);
        if (!$slot->isAvailableFor($startTime, $endTime, $reservation->reservation_id)) {
            return back()->with('error', 'This parking slot is already reserved for the selected time range.');
        }

        $validated['start_time'] = $startTime;
        $validated['end_time'] = $endTime;
        $validated['updated_by'] = auth()->id();

        $reservation->update($validated);

        return redirect()->route('reservations.show', $reservation->reservation_id)->with('success', 'Reservation updated successfully.');
    }

    /**
     * Cancel a reservation.
     */
    public function cancel(Request $request, Reservation $reservation)
    {
        if (!$reservation->canBeCancelled()) {
            return back()->with('error', 'This reservation cannot be cancelled.');
        }

        $request->validate([
            'cancellation_reason' => 'nullable|string|max:500',
        ]);

        $reservation->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->cancellation_reason,
            'updated_by' => auth()->id(),
        ]);

        return back()->with('success', 'Reservation cancelled successfully.');
    }

    /**
     * Remove the specified reservation from storage (Admin only, for invalid/test reservations).
     */
    public function destroy(Reservation $reservation)
    {
        // Only system admins can delete reservations
        if (!auth()->user()->isSysAdmin()) {
            abort(403, 'Unauthorized');
        }

        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Reservation deleted successfully.');
    }

    /**
     * Get user's upcoming and past reservations.
     */
    public function myReservations()
    {
        $user = auth()->user();
        $upcomingReservations = $user->reservations()
            ->where('status', '!=', 'cancelled')
            ->where('start_time', '>', now())
            ->latest('start_time')
            ->get();

        $pastReservations = $user->reservations()
            ->where('end_time', '<', now())
            ->latest('end_time')
            ->paginate(10);

        return view('driver.my-reservations', compact('upcomingReservations', 'pastReservations'));
    }

    /**
     * Get available slots for a date range (API).
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'start_time' => 'required|date_format:Y-m-d H:i',
            'end_time' => 'required|date_format:Y-m-d H:i|after:start_time',
        ]);

        $slots = ParkingSlot::getAvailableSlots(
            Carbon::createFromFormat('Y-m-d H:i', $request->start_time),
            Carbon::createFromFormat('Y-m-d H:i', $request->end_time)
        );

        return response()->json([
            'available_slots' => $slots->count(),
            'slots' => $slots->values(),
        ]);
    }

    /**
     * Force delete an invalid or test reservation (System Admin only).
     */
    public function forceDelete(Reservation $reservation)
    {
        // Only allow deletion of pending or cancelled reservations
        if (!in_array($reservation->status, ['pending', 'cancelled'])) {
            return back()->with('error', 'You can only delete pending or cancelled reservations.');
        }

        $reservationId = $reservation->reservation_id;
        $reservation->delete();

        return back()->with('success', "Reservation #{$reservationId} has been permanently deleted.");
    }
}
