<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MailAccount extends Model
{
    protected $fillable = [
        'address',
        'resource_id',
        'status',
        'storage_used',
        'storage_quota',
        'messages_used',
        'messages_quota',
        'aliases_count',
        'is_catchall',
        'synced_at',
    ];

    protected $casts = [
        'is_catchall' => 'boolean',
        'synced_at' => 'datetime',
    ];
}
