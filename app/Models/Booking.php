<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    // 1. Allow Mass Assignment
    protected $fillable = ['user_id', 'start_time', 'end_time', 'status'];

    // 2. Type Casting
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    // 3. The Relationship
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 4. The "Boss Logic" (Check for Overlaps)
public static function isSlotAvailable($start, $end)
{
    // 1. Sanitize: Convert inputs to standard SQL format (No 'T', just Space)
    $start = Carbon::parse($start)->toDateTimeString(); // "2026-01-01 10:00:00"
    $end   = Carbon::parse($end)->toDateTimeString();   // "2026-01-01 12:00:00"

    // 2. The Check
    return !self::where('status', 'confirmed')
        ->where(function ($query) use ($start, $end) {
            $query->where('start_time', '<', $end)
                  ->where('end_time', '>', $start);
        })
        ->exists();
    }
}