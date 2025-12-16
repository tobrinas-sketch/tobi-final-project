<?php

namespace App\Http\Controllers;

use App\Models\ParkingSlot;
use Illuminate\Http\Request;

class ParkingSlotController extends Controller
{
    /**
     * Display a listing of parking slots.
     */
    public function index()
    {
        $slots = ParkingSlot::all();
        return view('parking_slots.index', compact('slots'));
    }

    /**
     * Show the form for creating a new parking slot.
     */
    public function create()
    {
        return view('parking_slots.create');
    }

    /**
     * Store a newly created parking slot in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'location' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied,maintenance,disabled',
            'description' => 'nullable|string',
        ]);

        ParkingSlot::create($validated);

        return redirect()->route('parking_slots.index')->with('success', 'Parking slot created successfully.');
    }

    /**
     * Display the specified parking slot.
     */
    public function show(ParkingSlot $slot)
    {
        $reservations = $slot->reservations()->with('user')->latest()->paginate(10);
        return view('parking_slots.show', compact('slot', 'reservations'));
    }

    /**
     * Show the form for editing the specified parking slot.
     */
    public function edit(ParkingSlot $slot)
    {
        return view('parking_slots.edit', compact('slot'));
    }

    /**
     * Update the specified parking slot in storage.
     */
    public function update(Request $request, ParkingSlot $slot)
    {
        $validated = $request->validate([
            'location' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied,maintenance,disabled',
            'description' => 'nullable|string',
        ]);

        $slot->update($validated);

        return redirect()->route('parking_slots.show', $slot->slot_id)->with('success', 'Parking slot updated successfully.');
    }

    /**
     * Remove the specified parking slot from storage.
     */
    public function destroy(ParkingSlot $slot)
    {
        // Check if slot has active reservations
        if ($slot->hasActiveReservations()) {
            return redirect()->back()->with('error', 'Cannot delete parking slot with active reservations.');
        }

        $slot->delete();

        return redirect()->route('parking_slots.index')->with('success', 'Parking slot deleted successfully.');
    }

    /**
     * Get available slots for a time range (API endpoint for driver).
     */
    public function getAvailable(Request $request)
    {
        $request->validate([
            'start_time' => 'required|date_format:Y-m-d H:i',
            'end_time' => 'required|date_format:Y-m-d H:i|after:start_time',
        ]);

        $slots = ParkingSlot::getAvailableSlots(
            $request->start_time,
            $request->end_time
        );

        return response()->json($slots);
    }
}
