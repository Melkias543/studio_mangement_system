<?php

namespace App\Models;

use App\Models\Review;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Studio extends Model 
{
    use HasFactory, LogsActivity;
    protected $fillable = ['name', 'location', 'description','status','hourly_rate', 'images'];



    protected $casts = [
    'images' => 'array',
];
   public $incrementing = false;   // Disable auto-increment
    protected $keyType = 'string';  // UUID is a string

 protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }
    public function equipments()
    {
        return $this->hasMany(Equipment::class);
    }
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the bookings for this studio
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the admin user that manages this studio
     */
    public function admin()
    {
        return $this->hasOne(User::class, 'studio_id')->whereHas('roles', function ($query) {
            $query->where('name', 'admin');
        });
    }



    public function schedule()  
    {
     return   $this->belongsTo(Schedule::class);
    }

    public function getRouteKeyName()
{
    return 'id';
}

    /**
     * Get the activity log options for the model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'location', 'description', 'status', 'hourly_rate', 'images'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
