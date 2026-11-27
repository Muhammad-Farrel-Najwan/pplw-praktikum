<?php

namespace App\Models;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Enums\CancelledBy;
use App\Enums\PaymentType;
use Carbon\CarbonInterface;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    protected $fillable = [
        'code',
        'field_id',
        'user_id',
        'source',
        'customer_name',
        'customer_phone',
        'notes',
        'start_at',
        'end_at',
        'duration_hours',
        'price_per_hour',
        'total_price',
        'payment_type',
        'status',
        'cancelled_by',
        'cancellation_reason',
        'cancelled_at',
        'expires_at',
        'terms_accepted_at',
        'paid_amount',
        'completed_at',
        'settlement_reminder_24h_at',
        'settlement_reminder_3h_at',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'expires_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'completed_at' => 'datetime',
            'settlement_reminder_24h_at' => 'datetime',
            'settlement_reminder_3h_at' => 'datetime',
            'source' => BookingSource::class,
            'status' => BookingStatus::class,
            'payment_type' => PaymentType::class,
            'cancelled_by' => CancelledBy::class,
            'duration_hours' => 'integer',
            'price_per_hour' => 'integer',
            'total_price' => 'integer',
            'paid_amount' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function slots(): HasMany
    {
        return $this->hasMany(BookingSlot::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', BookingStatus::activeStatuses());
    }

    public function scopePendingPayment(Builder $query): Builder
    {
        return $query->where('status', BookingStatus::PendingPayment);
    }

    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->where('status', BookingStatus::Confirmed);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', BookingStatus::Completed);
    }

    public function scopeForUser(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id);
    }

    public function scopeForOwner(Builder $query, User $owner): Builder
    {
        return $query->whereHas('field.venue', fn (Builder $venueQuery) => $venueQuery->where('owner_id', $owner->id));
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('start_at', '>=', now());
    }

    public function isOnline(): bool
    {
        return $this->source === BookingSource::Online;
    }

    public function isOffline(): bool
    {
        return $this->source === BookingSource::Offline;
    }

    public function isPendingPayment(): bool
    {
        return $this->status === BookingStatus::PendingPayment;
    }

    public function isConfirmed(): bool
    {
        return $this->status === BookingStatus::Confirmed;
    }

    public function isExpired(): bool
    {
        return $this->status === BookingStatus::Expired;
    }

    public function isCancelled(): bool
    {
        return $this->status === BookingStatus::Cancelled;
    }

    public function isCompleted(): bool
    {
        return $this->status === BookingStatus::Completed;
    }

    public function isActive(): bool
    {
        return in_array($this->status, BookingStatus::activeStatuses(), true);
    }

    public function dpAmount(): int
    {
        return (int) round($this->total_price / 2);
    }

    public function settlementAmount(): int
    {
        return max(0, $this->total_price - $this->paid_amount);
    }

    public function isFullyPaid(): bool
    {
        return $this->paid_amount >= $this->total_price;
    }

    public function settlementDeadline(): CarbonInterface
    {
        return $this->start_at->copy()->subHours(config('platform.booking.settlement_deadline_hours_before_start'));
    }

    public function cancellationCutoff(): CarbonInterface
    {
        return $this->start_at->copy()->subHours(config('platform.booking.cancellation_cutoff_hours_before_start'));
    }

    public function canBeCancelledByUser(): bool
    {
        return $this->isOnline()
            && $this->isConfirmed()
            && $this->start_at->greaterThanOrEqualTo($this->cancellationCutoff());
    }

    public function canBeCancelledByOwner(): bool
    {
        if ($this->isCancelled() || $this->isCompleted() || $this->isExpired()) {
            return false;
        }

        if ($this->isOffline()) {
            return $this->start_at->isFuture();
        }

        return $this->isConfirmed() && $this->start_at->greaterThanOrEqualTo($this->cancellationCutoff());
    }

    public function hasReview(): bool
    {
        return $this->review()->exists();
    }
}
