<?php

namespace App\Models;

use App\Enums\ApprovalAction;
use Database\Factories\VenueApprovalFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VenueApproval extends Model
{
    /** @use HasFactory<VenueApprovalFactory> */
    use HasFactory;

    protected $fillable = [
        'venue_id',
        'admin_id',
        'action',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'action' => ApprovalAction::class,
        ];
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
