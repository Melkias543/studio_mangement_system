<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Review;
use Illuminate\Support\Str;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements FilamentUser, HasName
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens, HasRoles, LogsActivity;

    public $incrementing = false; // Use UUIDs instead of auto-incrementing IDs
    public $keyType = 'string'; // Specify the key type as string for UUIDs

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id', 
        'full_name',
        'email',
        'password',
        'phone',
        'profile_picture',
        'is_blocked',
        'studio_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_blocked' => 'boolean'
        ];
    }

    protected static function booted()
    {
        static::creating(function ($model){
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString(); // Generate a UUID if not set
            }
        });
    } 

    public function canAccessPanel(Panel $panel): bool
    {   
        // Always return true for super_admin and admin roles
        return $this->hasAnyRole(['super_admin', 'admin']);
    }

    /**
     * Get the studio that this user manages (for admin users)
     */
    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    /**
     * Get the staff profile for this user
     */
    public function staffProfile() {
        return $this->hasOne(StaffProfile::class, 'user_id', 'id');
    }

    /**
     * Get the bookings for this user
     */
    public function bookings() {
        return $this->hasOne(Booking::class, 'user_id', 'id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function otps()
    {
        return $this->hasMany(UserOtp::class);
    }

      public function getFilamentName(): string
    {
        return $this->full_name;
    }

    /**
     * Get the activity log options for the model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['full_name', 'email', 'phone', 'is_blocked', 'studio_id'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
