<?php

namespace Database\Factories;

use App\Models\WorshipCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<WorshipCategory>
 */
class WorshipCategoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'slug' => Str::slug($name),
            'name' => ucfirst($name),
            'tagline' => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'schedule_label' => 'Minggu, 09.00 WIB',
            'hero_image_path' => 'assets/img/hero-banner.jpg',
            'display_order' => 1,
            'is_active' => true,
        ];
    }
}
