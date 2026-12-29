<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_number',
        'photographer_id',
        'client_id',
        'shooting_plan_id',
        'status',
        'starts_at',
        'ends_at',
        'location_text',
        'notes',
        'plan_price_yen_snapshot',
        'tax_rate_snapshot',
        'confirmed_at',
        'cancelled_at',
        'contact_name',
        'contact_phone',
        'payment_method',
        'payment_status',

    ];

    protected function casts(): array
    {
        return [
            'status' => BookingStatus::class,
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'plan_price_yen_snapshot' => 'integer',
            'tax_rate_snapshot' => 'integer',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function photographer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'photographer_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function shootingPlan(): BelongsTo
    {
        return $this->belongsTo(ShootingPlan::class);
    }

    public function gallery(): HasOne
    {
        return $this->hasOne(Gallery::class);
    }
}
