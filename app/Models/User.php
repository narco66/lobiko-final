<?php

namespace App\Models;

use App\Traits\HasAudit;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable, HasAudit;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'city',
        'address',
        'suspended_at',
        'profile_completed_at',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'     => 'datetime',
            'suspended_at'          => 'datetime',
            'profile_completed_at'  => 'datetime',
            'password'              => 'hashed',
        ];
    }

    public function isSuspended(): bool
    {
        return $this->suspended_at !== null;
    }

    public function isActive(): bool
    {
        return $this->suspended_at === null && $this->email_verified_at !== null;
    }

    public function patient()           { return $this->hasOne(Patient::class); }
    public function medecin()           { return $this->hasOne(Medecin::class); }
    public function structure()         { return $this->hasOne(Structure::class); }
    public function wallet()            { return $this->hasOne(Wallet::class); }
    public function supportTickets()    { return $this->hasMany(SupportTicket::class); }
    public function agentAssignments()  { return $this->hasMany(AgentAssignment::class, 'agent_id'); }
    public function notifications_custom() { return $this->hasMany(NotificationCustom::class); }

    public function getOrCreateWallet(): Wallet
    {
        return $this->wallet ?? $this->wallet()->create([
            'uuid'     => \Str::uuid(),
            'balance'  => 0,
            'currency' => 'XAF',
            'status'   => 'active',
        ]);
    }
}
