<?php

namespace App\Enums;

enum PayoutStatus: string
{
    case PENDING    = 'en_attente';
    case APPROVED   = 'approuve';
    case PROCESSING = 'en_cours';
    case COMPLETED  = 'complete';
    case FAILED     = 'echoue';
    case REJECTED   = 'rejete';
    case CANCELLED  = 'annule';

    public function label(): string
    {
        return match($this) {
            self::PENDING    => 'En attente',
            self::APPROVED   => 'Approuvé',
            self::PROCESSING => 'En cours',
            self::COMPLETED  => 'Complété',
            self::FAILED     => 'Échoué',
            self::REJECTED   => 'Rejeté',
            self::CANCELLED  => 'Annulé',
        };
    }

    public function badge(): string
    {
        return match($this) {
            self::PENDING    => 'bg-yellow-100 text-yellow-800',
            self::APPROVED   => 'bg-blue-100 text-blue-800',
            self::PROCESSING => 'bg-indigo-100 text-indigo-800',
            self::COMPLETED  => 'bg-green-100 text-green-800',
            self::FAILED     => 'bg-red-100 text-red-800',
            self::REJECTED   => 'bg-red-100 text-red-900',
            self::CANCELLED  => 'bg-gray-100 text-gray-800',
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::COMPLETED, self::FAILED, self::REJECTED, self::CANCELLED]);
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
