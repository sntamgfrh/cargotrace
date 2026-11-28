<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request as RequestFacade;

class AuditLogger
{
    public function record(string $action, string $entityType, ?int $entityId = null, array $details = []): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'aksi' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'detail' => $details,
            'ip_address' => request()->ip(),
        ]);
    }
}
