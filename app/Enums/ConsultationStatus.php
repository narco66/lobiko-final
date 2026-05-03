<?php

namespace App\Enums;

enum ConsultationStatus: string
{
    case WAITING    = 'en_attente';
    case IN_PROGRESS = 'en_cours';
    case COMPLETED  = 'terminee';
    case CANCELLED  = 'annulee';
    case NO_SHOW    = 'absent';

    public function label(): string
    {
        return match($this) {
            self::WAITING     => 'En salle d\'attente',
            self::IN_PROGRESS => 'En cours',
            self::COMPLETED   => 'Terminée',
            self::CANCELLED   => 'Annulée',
            self::NO_SHOW     => 'Patient absent',
        };
    }

    public function badge(): string
    {
        return match($this) {
            self::WAITING     => 'bg-yellow-100 text-yellow-800',
            self::IN_PROGRESS => 'bg-blue-100 text-blue-800',
            self::COMPLETED   => 'bg-green-100 text-green-800',
            self::CANCELLED   => 'bg-red-100 text-red-800',
            self::NO_SHOW     => 'bg-gray-100 text-gray-800',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
