<?php

namespace Database\Factories;

use App\Models\Sermon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sermon>
 */
class SermonFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'speaker_name' => 'Pdt. Henoch Edi',
            'sermon_date' => now()->toDateString(),
            'sermon_time' => '09.00 WIB',
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'youtube_video_id' => 'dQw4w9WgXcQ',
            'thumbnail_path' => 'assets/img/sermon-thumb-1.jpg',
            'summary' => fake()->paragraph(),
            'display_order' => 1,
            'is_published' => true,
        ];
    }
}
