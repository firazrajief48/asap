<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AuditLogService
{
    public function record(string $action, ?Model $subject = null, array $metadata = [], array $old = [], array $new = [], bool $sensitive = false, bool $evidence = false): AuditLog
    {
        $request = app()->bound('request') ? request() : null;
        $user = $request?->user();
        return AuditLog::create([
            'user_id' => $user?->id, 'action' => $action,
            'auditable_type' => $subject ? $subject::class : null, 'auditable_id' => $subject?->getKey(),
            'route_name' => $request?->route()?->getName(), 'ip_address' => $request?->ip(), 'user_agent' => $request?->userAgent(),
            'accessed_sensitive_data' => $sensitive, 'accessed_evidence' => $evidence,
            'old_values' => $this->safe($old), 'new_values' => $this->safe($new), 'metadata' => $this->safe($metadata),
        ]);
    }

    private function safe(array $values): array
    {
        unset($values['password'], $values['remember_token'], $values['encryption_key_reference'], $values['encryption_iv']);
        return $values;
    }
}