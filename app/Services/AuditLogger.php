<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    /** @param array<string, mixed> $oldValues @param array<string, mixed> $newValues @param array<string, mixed> $context */
    public function record(
        string $action,
        ?User $actor = null,
        ?Model $auditable = null,
        array $oldValues = [],
        array $newValues = [],
        array $context = [],
    ): AuditLog {
        $request = request();

        return AuditLog::query()->create([
            'actor_id' => $actor?->id,
            'action' => $action,
            'description' => str_replace('.', ' ', $action),
            'auditable_type' => $auditable ? $auditable::class : null,
            'auditable_id' => $auditable?->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'context' => $context,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 2000),
        ]);
    }
}
