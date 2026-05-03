<?php

namespace App\Traits;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

trait HasAudit
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName(class_basename(static::class))
            ->setDescriptionForEvent(fn(string $eventName) => match($eventName) {
                'created'  => 'Création de ' . class_basename(static::class),
                'updated'  => 'Modification de ' . class_basename(static::class),
                'deleted'  => 'Suppression de ' . class_basename(static::class),
                'restored' => 'Restauration de ' . class_basename(static::class),
                default    => $eventName . ' ' . class_basename(static::class),
            });
    }
}
