<?php

namespace Database\Factories;

use App\Models\Pastor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pastor>
 */
class PastorFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Pdt. '.fake()->name(),
            'role_title' => 'Gembala Sidang',
            'bio' => fake()->paragraph(),
            'photo_path' => 'assets/img/pastor-portrait.jpg',
            'photo_alt' => 'Foto Gembala',
            'display_order' => 1,
            'is_active' => true,
        ];
    }
}
