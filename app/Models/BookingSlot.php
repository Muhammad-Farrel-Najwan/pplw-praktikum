<?php

namespace App\Models;

use Database\Factories\BookingSlotFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingSlot extends Model
{
    /** @use HasFactory<BookingSlotFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'booking_id',
        'field_id',
        'slot_at',
    ];

    protected function casts(): array
    {
        return [
            'slot_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }
}
