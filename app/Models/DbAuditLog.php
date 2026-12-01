<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DbAuditLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'db_audit_logs';

    protected $fillable = [
        'table_name',
        'record_id',
        'action',
        'old_data',
        'new_data',
        'db_user',
        'changed_at',
    ];

    protected function casts(): array
    {
        return [
            'record_id' => 'integer',
            'old_data' => 'array',
            'new_data' => 'array',
            'changed_at' => 'datetime',
        ];
    }
}
