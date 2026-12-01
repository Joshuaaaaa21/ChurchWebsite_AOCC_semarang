<?php

namespace Database\Seeders;

use App\Enums\SocialPlatform;
use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            [
                'platform' => SocialPlatform::Youtube,
                'label' => 'AOCC Semarang',
                'handle' => '@AOCCSemarang',
                'url' => 'https://www.youtube.com/@AOCCSemarang',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'platform' => SocialPlatform::Instagram,
                'label' => 'aoccsemarang',
                'handle' => 'aoccsemarang',
                'url' => 'https://www.instagram.com/aoccsemarang',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'platform' => SocialPlatform::Instagram,
                'label' => 'youthservicekaon',
                'handle' => 'youthservicekaon',
                'url' => 'https://www.instagram.com/youthservicekaon',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'platform' => SocialPlatform::Instagram,
                'label' => 'teenscommunitykaon',
                'handle' => 'teenscommunitykaon',
                'url' => 'https://www.instagram.com/teenscommunitykaon',
                'display_order' => 4,
                'is_active' => true,
            ],
            [
                'platform' => SocialPlatform::Instagram,
                'label' => 'hosannaministry',
                'handle' => 'hosannaministry',
                'url' => 'https://www.instagram.com/hosannaministry',
                'display_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($links as $link) {
            SocialLink::updateOrCreate(
                ['url' => $link['url']],
                $link
            );
        }
    }
}
