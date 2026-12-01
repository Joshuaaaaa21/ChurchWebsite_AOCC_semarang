<?php

namespace Database\Factories;

use App\Enums\ContactCategory;
use App\Models\ContactPerson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactPerson>
 */
class ContactPersonFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'role_label' => 'Sekretariat Gereja',
            'whatsapp_number' => '082226604645',
            'whatsapp_url' => 'https://wa.me/6282226604645',
            'category' => ContactCategory::General,
            'display_order' => 1,
            'is_active' => true,
        ];
    }
}
