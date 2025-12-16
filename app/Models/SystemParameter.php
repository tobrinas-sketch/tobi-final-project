<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemParameter extends Model
{
    protected $table = 'system_parameters';
    protected $primaryKey = 'parameter_id';
    public $timestamps = true;

    /**
     * Get the route key for implicit model binding.
     */
    public function getRouteKeyName()
    {
        return 'parameter_id';
    }

    protected $fillable = [
        'name',
        'value',
        'admin_id',
    ];

    /**
     * Get the administrator that manages this system parameter.
     */
    public function administrator(): BelongsTo
    {
        return $this->belongsTo(Administrator::class, 'admin_id', 'admin_id');
    }
}
