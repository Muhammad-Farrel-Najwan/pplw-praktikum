<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\FieldFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Field extends Model
{
    /** @use HasFactory<FieldFactory> */
    use HasFactory;

    protected $fillable = [
        'venue_id',
        'sport_id',
        'name',
        'description',
        'price_per_hour',
        'is_active',
        'deactivated_at',
    ];

    protected function casts(): array
    {
        return [
            'price_per_hour' => 'integer',
            'is_active' => 'boolean',
            'deactivated_at' => 'datetime',
        ];
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function sport(): BelongsTo
    {
        return $this->belongsTo(Sport::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(FieldPhoto::class)->orderBy('sort_order');
    }

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'field_facility');
    }

    public function operatingHours(): HasMany
    {
        return $this->hasMany(OperatingHour::class)->orderBy('day_of_week');
    }

    public function closures(): HasMany
    {
        return $this->hasMany(FieldClosure::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function bookingSlots(): HasMany
    {
        return $this->hasMany(BookingSlot::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function operatingHourFor(CarbonInterface $date): ?OperatingHour
    {
        return $this->operatingHours
            ->firstWhere('day_of_week', $date->dayOfWeek);
    }

    public function primaryPhoto(): ?FieldPhoto
    {
        return $this->photos->firstWhere('is_primary', true) ?? $this->photos->first();
    }
}
