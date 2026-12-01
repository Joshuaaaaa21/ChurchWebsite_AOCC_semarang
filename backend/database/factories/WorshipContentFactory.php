<?php

namespace Database\Factories;

use App\Enums\WorshipSectionType;
use App\Models\WorshipCategory;
use App\Models\WorshipContent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorshipContent>
 */
class WorshipContentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'worship_category_id' => WorshipCategory::factory(),
            'section_type' => WorshipSectionType::Schedule,
            'title' => fake()->sentence(3),
            'subtitle' => 'Setiap Minggu, 09.00 WIB',
            'body' => fake()->paragraph(),
            'media_url' => null,
            'image_path' => null,
            'display_order' => 1,
            'is_active' => true,
        ];
    }
}
