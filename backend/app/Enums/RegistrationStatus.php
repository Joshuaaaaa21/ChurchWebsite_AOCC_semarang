<?php

namespace App\Enums;

enum RegistrationStatus: string
{
    case Unread = 'unread';
    case Read = 'read';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Unread => 'Belum Dibaca',
            self::Read => 'Sudah Dibaca',
            self::Archived => 'Diarsipkan',
        };
    }
}
