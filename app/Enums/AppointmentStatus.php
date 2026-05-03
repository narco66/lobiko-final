<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case PENDING   = 'en_attente';
    case CONFIRMED = 'confirme';
    case CANCELLED = 'annule';
    case COMPLETED = 'termine';
    case NO_SHOW   = 'absent';
    case RESCHEDULED = 'reporte';

    public function label(): string
    {
        return match($this) {
            self::PENDING      => 'En attente',
            self::CONFIRMED    => 'Confirmé',
            self::CANCELLED    => 'Annulé',
            self::COMPLETED    => 'Terminé',
            self::NO_SHOW      => 'Patient absent',
            self::RESCHEDULED  => 'Reporté',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDING      => 'yellow',
            self::CONFIRMED    => 'blue',
            self::CANCELLED    => 'red',
            self::COMPLETED    => 'green',
            self::NO_SHOW      => 'gray',
            self::RESCHEDULED  => 'orange',
        };
    }

    public function badge(): string
    {
        return match($this) {
            self::PENDING      => 'bg-yellow-100 text-yellow-800',
            self::CONFIRMED    => 'bg-blue-100 text-blue-800',
            self::CANCELLED    => 'bg-red-100 text-red-800',
            self::COMPLETED    => 'bg-green-100 text-green-800',
            self::NO_SHOW      => 'bg-gray-100 text-gray-800',
            self::RESCHEDULED  => 'bg-orange-100 text-orange-800',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
