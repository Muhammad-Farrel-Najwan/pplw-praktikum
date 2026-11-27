<?php

namespace App\Models;

use App\Enums\VenueStatus;
use Database\Factories\VenueFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;

class Venue extends Model
{
    /** @use HasFactory<VenueFactory> */
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'city_id',
        'name',
        'slug',
        'description',
        'address',
        'latitude',
        'longitude',
        'status',
        'rejection_reason',
        'published_at',
        'suspended_at',
        'suspension_reason',
        'status_before_suspension',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'status' => VenueStatus::class,
            'published_at' => 'datetime',
            'suspended_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(VenuePhoto::class)->orderBy('sort_order');
    }

    public function activePhotos(): HasMany
    {
        return $this->photos()->where('status', 'active');
    }

    public function fields(): HasMany
    {
        return $this->hasMany(Field::class);
    }

    public function activeFields(): HasMany
    {
        return $this->fields()->where('is_active', true);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(VenueApproval::class);
    }

    public function changeRequests(): HasMany
    {
        return $this->hasMany(VenueChangeRequest::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function visibleReviews(): HasMany
    {
        return $this->reviews()->where('is_hidden', false);
    }

    public function bookings(): HasManyThrough
    {
        return $this->hasManyThrough(Booking::class, Field::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', VenueStatus::Published);
    }

    public function scopeOwnedBy(Builder $query, User $owner): Builder
    {
        return $query->where('owner_id', $owner->id);
    }

    public function isPublished(): bool
    {
        return $this->status === VenueStatus::Published;
    }

    public function isSuspended(): bool
    {
        return $this->status === VenueStatus::Suspended;
    }

    public function primaryPhoto(): ?VenuePhoto
    {
        return $this->activePhotos->firstWhere('is_primary', true) ?? $this->activePhotos->first();
    }

    public function primaryPhotoUrl(): ?string
    {
        return $this->primaryPhoto()?->url();
    }

    public function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
