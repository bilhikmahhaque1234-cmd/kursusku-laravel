<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'record_id',
        'user_name',
        'user_role',
        'action',
        'module',
        'description',
        'ip_address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $action, string $module, string $description, ?int $recordId = null): void
    {
        $user = Auth::user();

        self::create([
            'user_id'     => $user?->id,
            'user_name'   => $user?->name ?? 'System / Guest',
            'user_role'   => $user?->role ?? 'guest',
            'record_id'   => $recordId,
            'action'      => strtoupper($action),
            'module'      => $module,
            'description' => $description,
            'ip_address'  => request()?->ip(),
        ]);
    }
}