<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErrorLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'error_logs';

    protected $fillable = [
        'level',
        'exception_class',
        'message',
        'file',
        'line',
        'url',
        'method',
        'user_id',
        'ip_address',
        'stack_trace',
        'is_resolved',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'line' => 'integer',
            'is_resolved' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
