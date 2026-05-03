<?php

namespace App\Traits;

trait HasStatus
{
    public function isActive(): bool
    {
        return $this->status === 'actif' || $this->status === 'active';
    }

    public function isInactive(): bool
    {
        return ! $this->isActive();
    }

    public function activate(): bool
    {
        return $this->update(['status' => 'actif']);
    }

    public function deactivate(): bool
    {
        return $this->update(['status' => 'inactif']);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'actif');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactif');
    }
}
