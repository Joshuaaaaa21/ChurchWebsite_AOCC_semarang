<?php

namespace Database\Factories;

use App\Enums\SocialPlatform;
use App\Models\SocialLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SocialLink>
 */
class SocialLinkFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'platform' => SocialPlatform::Instagram,
            'label' => '@aoccsemarang',
            'handle' => 'aoccsemarang',
            'url' => 'https://www.instagram.com/aoccsemarang/',
            'display_order' => 1,
            'is_active' => true,
        ];
    }
}
