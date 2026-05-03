<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupportTicket extends Model
{
    use HasFactory, HasUuid, HasAudit, SoftDeletes;

    protected $fillable = [
        'uuid', 'number', 'user_id', 'assigned_to', 'subject', 'description',
        'category', 'priority', 'status', 'attachments', 'resolved_at', 'closed_at',
    ];

    protected $casts = [
        'attachments' => 'array',
        'resolved_at' => 'datetime',
        'closed_at'   => 'datetime',
    ];

    public function user()     { return $this->belongsTo(User::class); }
    public function assignee() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function messages() { return $this->hasMany(SupportMessage::class, 'ticket_id'); }
}
