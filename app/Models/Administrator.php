<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Administrator extends Model
{
    protected $table = 'administrators';
    protected $primaryKey = 'admin_id';
    public $timestamps = true;

    /**
     * Get the route key for implicit model binding.
     */
    public function getRouteKeyName()
    {
        return 'admin_id';
    }

    protected $fillable = [
        'user_id',
        'name',
        'role',
        'contact_info',
    ];

    /**
     * Get the user associated with the administrator.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get all system parameters managed by this administrator.
     */
    public function systemParameters(): HasMany
    {
        return $this->hasMany(SystemParameter::class, 'admin_id', 'admin_id');
    }
}
