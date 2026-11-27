<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'order_id',
        'type',
        'amount',
        'status',
        'gateway',
        'gateway_transaction_id',
        'snap_token',
        'snap_redirect_url',
        'raw_response',
        'paid_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => PaymentType::class,
            'status' => PaymentStatus::class,
            'amount' => 'integer',
            'raw_response' => 'array',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function scopeSuccess(Builder $query): Builder
    {
        return $query->where('status', PaymentStatus::Success);
    }

    public function isSuccess(): bool
    {
        return $this->status === PaymentStatus::Success;
    }
}
