<?php

namespace App\Enums;

enum Gender: string
{
    case MALE    = 'masculin';
    case FEMALE  = 'feminin';
    case OTHER   = 'autre';

    public function label(): string
    {
        return match($this) {
            self::MALE   => 'Masculin',
            self::FEMALE => 'Féminin',
            self::OTHER  => 'Autre',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
