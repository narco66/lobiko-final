<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case PENDING   = 'en_attente';
    case PROCESSING = 'en_cours';
    case COMPLETED = 'complete';
    case FAILED    = 'echoue';
    case REFUNDED  = 'rembourse';
    case CANCELLED = 'annule';
    case EXPIRED   = 'expire';

    public function label(): string
    {
        return match($this) {
            self::PENDING    => 'En attente',
            self::PROCESSING => 'En cours',
            self::COMPLETED  => 'Complété',
            self::FAILED     => 'Échoué',
            self::REFUNDED   => 'Remboursé',
            self::CANCELLED  => 'Annulé',
            self::EXPIRED    => 'Expiré',
        };
    }

    public function badge(): string
    {
        return match($this) {
            self::PENDING    => 'bg-yellow-100 text-yellow-800',
            self::PROCESSING => 'bg-blue-100 text-blue-800',
            self::COMPLETED  => 'bg-green-100 text-green-800',
            self::FAILED     => 'bg-red-100 text-red-800',
            self::REFUNDED   => 'bg-purple-100 text-purple-800',
            self::CANCELLED  => 'bg-gray-100 text-gray-800',
            self::EXPIRED    => 'bg-orange-100 text-orange-800',
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::COMPLETED, self::FAILED, self::REFUNDED, self::CANCELLED, self::EXPIRED]);
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
