<?php

namespace Tests\Feature;

use App\Enums\EmailDeliveryStatus;
use App\Enums\RegistrationStatus;
use App\Mail\MemberRegistrationNotification;
use App\Models\MemberRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class MemberRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_member_registration_saves_to_dashboard_without_sending_email_by_default(): void
    {
        Mail::fake();

        $response = $this->postJson(route('member-registrations.store'), [
            'first_name' => 'Budi',
            'last_name' => 'Santoso',
            'church_origin' => 'GBT Alfa Omega',
            'member_status' => 'Jemaat Baru',
            'birth_info' => 'Semarang, 10 Mei 1998',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'form_loaded_at' => now()->subSeconds(10)->timestamp,
        ]);

        $response->assertCreated();
        $response->assertJsonPath('email_sent', false);
        $response->assertJsonPath('saved_to_dashboard', true);

        $this->assertDatabaseHas('member_registrations', [
            'first_name' => 'Budi',
            'last_name' => 'Santoso',
            'email' => 'budi@example.com',
            'status' => RegistrationStatus::Unread->value,
            'email_delivery_status' => EmailDeliveryStatus::Pending->value,
        ]);

        Mail::assertNothingSent();
    }

    public function test_valid_member_registration_emails_church_when_email_feature_is_enabled(): void
    {
        config(['mail.registration_email_enabled' => true]);
        Mail::fake();

        $response = $this->postJson(route('member-registrations.store'), [
            'first_name' => 'Budi',
            'last_name' => 'Santoso',
            'church_origin' => 'GBT Alfa Omega',
            'member_status' => 'Jemaat Baru',
            'birth_info' => 'Semarang, 10 Mei 1998',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'form_loaded_at' => now()->subSeconds(10)->timestamp,
        ]);

        $response->assertCreated();
        $response->assertJsonPath('email_sent', true);

        $this->assertDatabaseHas('member_registrations', [
            'first_name' => 'Budi',
            'last_name' => 'Santoso',
            'email' => 'budi@example.com',
            'status' => RegistrationStatus::Unread->value,
            'email_delivery_status' => EmailDeliveryStatus::Sent->value,
        ]);

        Mail::assertSent(MemberRegistrationNotification::class, function (MemberRegistrationNotification $mail): bool {
            return $mail->hasTo('gbtngesrep@gmail.com')
                && $mail->hasReplyTo('budi@example.com');
        });
    }

    public function test_registration_persists_when_smtp_fails_while_email_feature_is_enabled(): void
    {
        config(['mail.registration_email_enabled' => true]);

        Mail::shouldReceive('to')
            ->once()
            ->with('gbtngesrep@gmail.com')
            ->andThrow(new RuntimeException('SMTP connection timed out'));

        $response = $this->postJson(route('member-registrations.store'), [
            'first_name' => 'Sari',
            'last_name' => 'Wijaya',
            'church_origin' => 'Simpatisan',
            'member_status' => 'Belum Terdaftar',
            'birth_info' => 'Semarang, 15 Agustus 2001',
            'email' => 'sari@example.com',
            'phone' => '082226604645',
            'form_loaded_at' => now()->subSeconds(10)->timestamp,
        ]);

        $response->assertCreated();
        $response->assertJsonPath('email_sent', false);

        /** @var MemberRegistration $record */
        $record = MemberRegistration::query()->firstOrFail();
        $this->assertSame(EmailDeliveryStatus::Failed, $record->email_delivery_status);
        $this->assertStringContainsString('SMTP connection timed out', (string) $record->email_error);
    }

    public function test_honeypot_and_instant_submit_spam_checks_block_submission(): void
    {
        $honeypotResponse = $this->postJson(route('member-registrations.store'), [
            'first_name' => 'Bot',
            'last_name' => 'Spam',
            'church_origin' => 'Spam',
            'member_status' => 'Baru',
            'birth_info' => '01-01-2000',
            'email' => 'bot@example.com',
            'phone' => '08123456789',
            'website' => 'https://spam.example',
            'form_loaded_at' => now()->subSeconds(10)->timestamp,
        ]);

        $honeypotResponse->assertUnprocessable();

        $tooFastResponse = $this->postJson(route('member-registrations.store'), [
            'first_name' => 'Fast',
            'last_name' => 'Bot',
            'church_origin' => 'Spam',
            'member_status' => 'Baru',
            'birth_info' => '01-01-2000',
            'email' => 'fast@example.com',
            'phone' => '08123456789',
            'form_loaded_at' => now()->timestamp,
        ]);

        $tooFastResponse->assertUnprocessable();
        $this->assertDatabaseCount('member_registrations', 0);
    }
}
