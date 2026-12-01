<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'user_name',
        'user_role',
        'event',
        'module',
        'description',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Record a new activity log entry.
     */
    public static function record(
        string $event,
        string $module,
        string $description,
        ?User $user = null,
        ?string $userName = null,
        ?string $userRole = null
    ): self {
        $currentUser = $user ?? auth()->user();

        return self::create([
            'user_id' => $currentUser?->id,
            'user_name' => $userName ?? $currentUser?->name ?? 'Tamu / Sistem',
            'user_role' => $userRole ?? $currentUser?->role?->name ?? 'guest',
            'event' => strtoupper($event),
            'module' => $module,
            'description' => $description,
            'ip_address' => request()?->ip() ?? '127.0.0.1',
            'user_agent' => request()?->userAgent(),
            'created_at' => now(),
        ]);
    }
}
