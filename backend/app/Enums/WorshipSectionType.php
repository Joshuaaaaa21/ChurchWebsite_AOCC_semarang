<?php

namespace App\Enums;

enum WorshipSectionType: string
{
    case Highlight = 'highlight';
    case Schedule = 'schedule';
    case Activity = 'activity';
    case Contact = 'contact';

    public function label(): string
    {
        return match ($this) {
            self::Highlight => 'Sorotan Utama',
            self::Schedule => 'Jadwal Ibadah',
            self::Activity => 'Kegiatan / Program',
            self::Contact => 'Narahubung Kategori',
        };
    }
}
