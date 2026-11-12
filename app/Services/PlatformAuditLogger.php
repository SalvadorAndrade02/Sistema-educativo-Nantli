<?php

namespace App\Services;

use App\Models\PlatformAuditLog;
use Illuminate\Support\Facades\Auth;

class PlatformAuditLogger
{
    public function record(
        string $action,
        string $subjectType,
        int $subjectId,
        array $details = []
    ): PlatformAuditLog {
        $request = request();

        return PlatformAuditLog::create([
            'actor_user_id' => Auth::id(),
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'details' => $details,
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr(
                (string) $request->userAgent(),
                0,
                500
            ),
            'created_at' => now('UTC'),
        ]);
    }
}
