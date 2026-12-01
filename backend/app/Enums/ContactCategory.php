<?php

namespace App\Enums;

enum ContactCategory: string
{
    case General = 'general';
    case Service = 'service';
    case Event = 'event';

    public function label(): string
    {
        return match ($this) {
            self::General => 'Sekretariat / Umum',
            self::Service => 'Pelayanan Ibadah',
            self::Event => 'Acara / Kegiatan',
        };
    }
}
