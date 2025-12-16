<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParkingSlot extends Model
{
    protected $table = 'parking_slots';
    protected $primaryKey = 'slot_id';
    public $timestamps = true;

    /**
     * Get the route key for implicit model binding.
     */
    public function getRouteKeyName()
    {
        return 'slot_id';
    }

    protected $fillable = [
        'location',
        'type',
        'capacity',
        'status',
        'current_occupancy',
        'description',
    ];

    /**
     * Get all reservations for the parking slot.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'slot_id', 'slot_id');
    }

    /**
     * Get active reservations for the slot.
     */
    public function activeReservations(): HasMany
    {
        return $this->reservations()
            ->where('status', '!=', 'cancelled')
            ->where('end_time', '>=', now());
    }

    /**
     * Check if slot has active reservations.
     */
    public function hasActiveReservations(): bool
    {
        return $this->activeReservations()->exists();
    }

    /**
     * Check if slot is available for a given time range (no overlapping reservations).
     */
    public function isAvailableFor($startTime, $endTime, $excludeReservationId = null): bool
    {
        $query = $this->activeReservations()
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                  ->orWhereBetween('end_time', [$startTime, $endTime])
                  ->orWhere(function ($q2) use ($startTime, $endTime) {
                      $q2->where('start_time', '<=', $startTime)
                         ->where('end_time', '>=', $endTime);
                  });
            });

        if ($excludeReservationId) {
            $query->where('reservation_id', '!=', $excludeReservationId);
        }

        return !$query->exists();
    }

    /**
     * Get available slots for a time range.
     */
    public static function getAvailableSlots($startTime, $endTime)
    {
        return self::where('status', 'available')
            ->get()
            ->filter(function ($slot) use ($startTime, $endTime) {
                return $slot->isAvailableFor($startTime, $endTime);
            });
    }

    /**
     * Can this slot be deleted (no active reservations).
     */
    public function canBeDeleted(): bool
    {
        return !$this->hasActiveReservations();
    }
}
