<?php

namespace Database\Factories;

use App\Models\ContactPerson;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'thumbnail_path' => 'assets/img/event-1-baptisan.jpg',
            'thumbnail_alt' => $title,
            'short_description' => fake()->sentence(10),
            'description' => fake()->paragraphs(2, true),
            'venue_name' => 'GBT Alfa Omega Semarang',
            'address' => 'Jl. Gombel Lama No.52, Tinjomoyo, Semarang',
            'starts_at' => now()->addDays(7),
            'ends_at' => now()->addDays(7)->addHours(2),
            'external_url' => 'https://wa.me/6282226604645',
            'external_link_label' => 'Info Pendaftaran',
            'contact_person_id' => ContactPerson::factory(),
            'is_published' => true,
        ];
    }
}
