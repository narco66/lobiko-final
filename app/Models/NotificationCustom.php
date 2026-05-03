<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationCustom extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'notifications_custom';

    protected $fillable = [
        'uuid', 'user_id', 'type', 'title', 'body', 'data', 'channel', 'status',
        'notifiable_type', 'notifiable_id', 'read_at', 'sent_at',
    ];

    protected $casts = [
        'data'    => 'array',
        'read_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    public function user()       { return $this->belongsTo(User::class); }
    public function notifiable() { return $this->morphTo(); }

    public function markAsRead(): void
    {
        if (!$this->read_at) {
            $this->update(['read_at' => now(), 'status' => 'read']);
        }
    }
}
