<?php

namespace App\Models;

use App\Enums\RefundStatus;
use App\Enums\RefundTrigger;
use Database\Factories\RefundFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refund extends Model
{
    /** @use HasFactory<RefundFactory> */
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'payment_id',
        'refund_key',
        'amount',
        'reason',
        'trigger',
        'status',
        'gateway_refund_id',
        'raw_response',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'trigger' => RefundTrigger::class,
            'status' => RefundStatus::class,
            'raw_response' => 'array',
            'processed_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function scopeFailed(Builder $query): Builder
    {
        return $query->where('status', RefundStatus::Failed);
    }

    public function isFailed(): bool
    {
        return $this->status === RefundStatus::Failed;
    }
}
