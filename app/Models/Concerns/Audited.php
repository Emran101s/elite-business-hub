<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

/** Records who created, changed or deleted a record. Secrets are never copied. */
trait Audited
{
    protected static function bootAudited(): void
    {
        static::created(fn (Model $model) => static::audit('created', $model, $model->getAttributes()));
        static::updated(fn (Model $model) => static::audit('updated', $model, $model->getChanges()));
        static::deleted(fn (Model $model) => static::audit('deleted', $model, []));
    }

    /** @param array<string, mixed> $changes */
    private static function audit(string $action, Model $model, array $changes): void
    {
        $changes = array_diff_key($changes, array_flip(['password', 'remember_token', 'layout', 'created_at', 'updated_at']));

        if ($action === 'updated' && $changes === []) {
            return;
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'auditable_type' => $model::class,
            'auditable_id' => $model->getKey(),
            'changes' => $changes,
        ]);
    }
}
