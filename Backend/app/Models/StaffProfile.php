<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class StaffProfile extends Model
{
    use HasFactory, LogsActivity;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'user_id',
        'studio_id',
        'staff_role',
        'hourly_rate',
        'is_active',
    ];

    protected static function booted()
    {
        static::creating(function ($staff) {
            if (empty($staff->id)) $staff->id = \Str::uuid()->toString();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_staff', 'staff_id', 'booking_id');
    }

    /**
     * Get the activity log options for the model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['staff_role', 'hourly_rate', 'is_active', 'studio_id'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
