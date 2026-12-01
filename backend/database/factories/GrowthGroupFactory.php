<?php

namespace Database\Factories;

use App\Models\GrowthGroup;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<GrowthGroup>
 */
class GrowthGroupFactory extends Factory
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
            'schedule_label' => 'Jumat, 19.00 WIB',
            'description' => fake()->paragraph(),
            'photo_path' => 'assets/img/komsel-slide-1.jpg',
            'gallery_images' => ['assets/img/komsel-slide-1.jpg'],
            'display_order' => 1,
            'is_active' => true,
        ];
    }
}
