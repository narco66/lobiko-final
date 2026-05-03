<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id', 'assignable_type', 'assignable_id',
        'role_in_entity', 'assigned_at', 'unassigned_at', 'is_active',
    ];

    protected $casts = [
        'assigned_at'   => 'datetime',
        'unassigned_at' => 'datetime',
        'is_active'     => 'boolean',
    ];

    public function agent()      { return $this->belongsTo(User::class, 'agent_id'); }
    public function assignable() { return $this->morphTo(); }
}
