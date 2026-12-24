<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditService
{
    private const REDACTED_KEYS = ['password', 'password_hash', 'totp_secret', 'token', 'flag', 'secret', 'code'];

    public function record(
        ?int $actorId,
        string $action,
        ?string $targetType = null,
        ?int $targetId = null,
        ?Request $request = null,
        array $metadata = []
    ): AuditLog {
        return AuditLog::create([
            'actor_id' => $actorId,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'ip' => $request?->ip(),
            'metadata' => $this->sanitize($metadata),
        ]);
    }

    private function sanitize(array $data): array
    {
        $clean = [];
        foreach ($data as $key => $value) {
            if (in_array(strtolower((string) $key), self::REDACTED_KEYS, true)) {
                $clean[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $clean[$key] = $this->sanitize($value);
            } else {
                $clean[$key] = $value;
            }
        }

        return $clean;
    }
}
