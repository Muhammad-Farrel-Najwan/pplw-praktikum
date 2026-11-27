<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    /**
     * @param  array<string, mixed>  $meta
     */
    public function log(
        ?User $admin,
        string $action,
        ?Model $object = null,
        ?string $reason = null,
        array $meta = [],
    ): AuditLog {
        return AuditLog::create([
            'admin_id' => $admin?->id,
            'action' => $action,
            'object_type' => $object?->getMorphClass(),
            'object_id' => $object?->getKey(),
            'reason' => $reason,
            'meta' => $meta,
        ]);
    }
}
