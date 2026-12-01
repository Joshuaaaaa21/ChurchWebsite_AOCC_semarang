<?php

namespace Database\Factories;

use App\Enums\EmailDeliveryStatus;
use App\Enums\RegistrationStatus;
use App\Models\MemberRegistration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MemberRegistration>
 */
class MemberRegistrationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'church_origin' => 'GBT Alfa Omega Semarang',
            'member_status' => 'Jemaat Baru',
            'birth_info' => 'Semarang, 12 Mei 2000',
            'email' => fake()->safeEmail(),
            'phone' => '082226604645',
            'status' => RegistrationStatus::Unread,
            'read_at' => null,
            'read_by' => null,
            'email_delivery_status' => EmailDeliveryStatus::Pending,
            'email_sent_at' => null,
            'email_retry_count' => 0,
            'email_error' => null,
            'ip_address' => '127.0.0.1',
        ];
    }
}
