<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentEvent extends Model
{
    use HasFactory;

    // Disable timestamps (created_at, updated_at) as they are not needed
    public $timestamps = false;

    // Allow all attributes to be mass-assignable
    protected $guarded = [];

    protected $casts = [
        'raw_payload' => 'array', // Add this line
    ];
    /**
     * Get the payment that this event belongs to.
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
