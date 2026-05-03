<?php

namespace App\Enums;

enum NotificationStatus: string
{
    case UNREAD = 'non_lu';
    case READ   = 'lu';
    case ARCHIVED = 'archive';

    public function label(): string
    {
        return match($this) {
            self::UNREAD   => 'Non lu',
            self::READ     => 'Lu',
            self::ARCHIVED => 'Archivé',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
