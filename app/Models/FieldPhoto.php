<?php

namespace App\Models;

use Database\Factories\FieldPhotoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class FieldPhoto extends Model
{
    /** @use HasFactory<FieldPhotoFactory> */
    use HasFactory;

    protected $fillable = [
        'field_id',
        'path',
        'sort_order',
        'is_primary',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_primary' => 'boolean',
        ];
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}
