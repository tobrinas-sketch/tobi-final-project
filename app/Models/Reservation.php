<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Reservation extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'reservation_id';
    public $timestamps = true;

    /**
     * Get the route key for implicit model binding.
     */
    public function getRouteKeyName()
    {
        return 'reservation_id';
    }

    protected $fillable = [
        'user_id',
        'slot_id',
        'start_time',
        'end_time',
        'status',
        'created_by',
        'updated_by',
        'cancellation_reason',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    /**
     * Get the user that made the reservation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the parking slot for the reservation.
     */
    public function parkingSlot(): BelongsTo
    {
        return $this->belongsTo(ParkingSlot::class, 'slot_id', 'slot_id');
    }

    /**
     * Get the user who created this reservation.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this reservation.
     */
    public function updatedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /**
     * Check if reservation can be cancelled (before start time).
     */
    public function canBeCancelled(): bool
    {
        return $this->status !== 'cancelled' && $this->start_time > now();
    }

    /**
     * Check if reservation can be updated (before start time).
     */
    public function canBeUpdated(): bool
    {
        return $this->status !== 'cancelled' && $this->start_time > now();
    }

    /**
     * Check if this is an active/ongoing reservation.
     */
    public function isActive(): bool
    {
        return $this->status === 'confirmed' && 
               $this->start_time <= now() && 
               $this->end_time >= now();
    }

    /**
     * Check if reservation is upcoming.
     */
    public function isUpcoming(): bool
    {
        return $this->status === 'confirmed' && $this->start_time > now();
    }

    /**
     * Check if reservation is past.
     */
    public function isPast(): bool
    {
        return $this->end_time < now();
    }
}
