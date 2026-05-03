<?php

namespace App\Enums;

enum UserStatus: string
{
    case ACTIVE    = 'actif';
    case INACTIVE  = 'inactif';
    case SUSPENDED = 'suspendu';
    case PENDING   = 'en_attente';
    case BANNED    = 'banni';

    public function label(): string
    {
        return match($this) {
            self::ACTIVE    => 'Actif',
            self::INACTIVE  => 'Inactif',
            self::SUSPENDED => 'Suspendu',
            self::PENDING   => 'En attente',
            self::BANNED    => 'Banni',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::ACTIVE    => 'green',
            self::INACTIVE  => 'gray',
            self::SUSPENDED => 'orange',
            self::PENDING   => 'yellow',
            self::BANNED    => 'red',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
