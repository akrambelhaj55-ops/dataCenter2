<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Reservation extends Model
{
    protected $guarded = [];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    /**
     * Scope to check for overlapping reservations.
     * Use this to validation before creating a reservation.
     */
    public function scopeOverlapping(Builder $query, $resourceId, $start, $end)
    {
        return $query->where('resource_id', $resourceId)
            ->whereIn('status', ['approved', 'active']) // Only count confirmed bookings
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_date', [$start, $end])
                    ->orWhereBetween('end_date', [$start, $end])
                    ->orWhere(function ($inner) use ($start, $end) {
                        $inner->where('start_date', '<', $start)
                            ->where('end_date', '>', $end);
                    });
            });
    }

    /**
     * Automatic state management helper.
     */
    public static function updateStatuses()
    {
        $now = now();

        // Approved -> Active
        static::where('status', 'approved')
            ->where('start_date', '<=', $now)
            ->update(['status' => 'active']);

        // Active -> Completed
        static::where('status', 'active')
            ->where('end_date', '<=', $now)
            ->update(['status' => 'completed']);
    }
}
