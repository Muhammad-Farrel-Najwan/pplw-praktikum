<?php

namespace App\Models;

use Database\Factories\VenuePhotoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class VenuePhoto extends Model
{
    /** @use HasFactory<VenuePhotoFactory> */
    use HasFactory;

    protected $fillable = [
        'venue_id',
        'change_request_id',
        'path',
        'sort_order',
        'is_primary',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_primary' => 'boolean',
        ];
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function changeRequest(): BelongsTo
    {
        return $this->belongsTo(VenueChangeRequest::class, 'change_request_id');
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}
