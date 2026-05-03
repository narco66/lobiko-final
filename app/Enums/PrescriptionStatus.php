<?php

namespace App\Enums;

enum PrescriptionStatus: string
{
    case ACTIVE    = 'active';
    case DISPENSED = 'dispensee';
    case EXPIRED   = 'expiree';
    case CANCELLED = 'annulee';

    public function label(): string
    {
        return match($this) {
            self::ACTIVE    => 'Active',
            self::DISPENSED => 'Dispensée',
            self::EXPIRED   => 'Expirée',
            self::CANCELLED => 'Annulée',
        };
    }

    public function badge(): string
    {
        return match($this) {
            self::ACTIVE    => 'bg-green-100 text-green-800',
            self::DISPENSED => 'bg-blue-100 text-blue-800',
            self::EXPIRED   => 'bg-gray-100 text-gray-800',
            self::CANCELLED => 'bg-red-100 text-red-800',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
