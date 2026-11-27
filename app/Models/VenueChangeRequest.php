<?php

namespace App\Models;

use App\Enums\ChangeRequestStatus;
use Database\Factories\VenueChangeRequestFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VenueChangeRequest extends Model
{
    /** @use HasFactory<VenueChangeRequestFactory> */
    use HasFactory;

    protected $fillable = [
        'venue_id',
        'requested_by',
        'payload',
        'status',
        'reviewed_by',
        'reviewed_at',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'status' => ChangeRequestStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', ChangeRequestStatus::Pending);
    }
}
