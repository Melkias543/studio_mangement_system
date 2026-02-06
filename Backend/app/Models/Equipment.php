<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Equipment extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'equipments'; // Specify the correct table name
          public $incrementing = false;   // Disable auto-increment
    protected $keyType = 'string';  // UUID is a string

    protected $fillable = ['studio_id', 'name', 'description', 'quantity'];
protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    /**
     * Get the activity log options for the model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'description', 'quantity', 'studio_id'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
