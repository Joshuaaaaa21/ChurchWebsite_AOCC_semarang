<?php

namespace App\Enums;

enum SiteContentType: string
{
    case Text = 'text';
    case Longtext = 'longtext';
    case List = 'list';
    case Url = 'url';
    case Image = 'image';
    case Email = 'email';

    public function label(): string
    {
        return match ($this) {
            self::Text => 'Teks Singkat',
            self::Longtext => 'Paragraf / Teks Panjang',
            self::List => 'Daftar Poin',
            self::Url => 'Tautan URL',
            self::Image => 'Path Gambar',
            self::Email => 'Alamat Email',
        };
    }
}
