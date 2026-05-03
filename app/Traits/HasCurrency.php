<?php

namespace App\Traits;

trait HasCurrency
{
    public function formatAmount(int|float $amount): string
    {
        return number_format($amount, 0, ',', ' ') . ' FCFA';
    }

    public function getFormattedAmountAttribute(): string
    {
        return $this->formatAmount($this->amount);
    }

    public function getFormattedTotalAttribute(): string
    {
        return $this->formatAmount($this->total ?? $this->total_amount ?? 0);
    }
}
