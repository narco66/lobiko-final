<?php

namespace App\Enums;

enum InvoiceStatus: string
{
    case DRAFT     = 'brouillon';
    case ISSUED    = 'emise';
    case PAID      = 'payee';
    case OVERDUE   = 'en_retard';
    case CANCELLED = 'annulee';
    case REFUNDED  = 'remboursee';

    public function label(): string
    {
        return match($this) {
            self::DRAFT     => 'Brouillon',
            self::ISSUED    => 'Émise',
            self::PAID      => 'Payée',
            self::OVERDUE   => 'En retard',
            self::CANCELLED => 'Annulée',
            self::REFUNDED  => 'Remboursée',
        };
    }

    public function badge(): string
    {
        return match($this) {
            self::DRAFT     => 'bg-gray-100 text-gray-800',
            self::ISSUED    => 'bg-blue-100 text-blue-800',
            self::PAID      => 'bg-green-100 text-green-800',
            self::OVERDUE   => 'bg-red-100 text-red-800',
            self::CANCELLED => 'bg-gray-100 text-gray-500',
            self::REFUNDED  => 'bg-purple-100 text-purple-800',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
