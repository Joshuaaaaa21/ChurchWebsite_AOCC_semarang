<?php

namespace App\Enums;

enum SocialPlatform: string
{
    case Youtube = 'youtube';
    case Instagram = 'instagram';

    public function label(): string
    {
        return match ($this) {
            self::Youtube => 'YouTube',
            self::Instagram => 'Instagram',
        };
    }
}
