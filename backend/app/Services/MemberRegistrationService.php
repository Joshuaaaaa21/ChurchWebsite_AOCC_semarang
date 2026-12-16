<?php

namespace App\Services;

use App\Enums\EmailDeliveryStatus;
use App\Enums\RegistrationStatus;
use App\Mail\MemberRegistrationNotification;
use App\Models\MemberRegistration;
use App\Models\SiteContent;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class MemberRegistrationService
{
    public const DEFAULT_CHURCH_EMAIL = 'gbtngesrep@gmail.com';

    /**
     * Save a public member registration and attempt immediate email notification safely.
     *
     * @param  array{
     *     first_name: string,
     *     last_name: string,
     *     church_origin: string,
     *     member_status: string,
     *     birth_info: string,
     *     email: string,
     *     phone: string
     * }  $payload
     */
    public function submit(array $payload, ?string $ipAddress): MemberRegistration
    {
        $registration = MemberRegistration::create([
            'first_name' => $payload['first_name'],
            'last_name' => $payload['last_name'],
            'church_origin' => $payload['church_origin'],
            'member_status' => $payload['member_status'],
            'birth_info' => $payload['birth_info'],
            'email' => $payload['email'],
            'phone' => $payload['phone'],
            'status' => RegistrationStatus::Unread,
            'email_delivery_status' => EmailDeliveryStatus::Pending,
            'email_retry_count' => 0,
            'ip_address' => $ipAddress,
        ]);

        if (config('mail.registration_email_enabled', false)) {
            $this->attemptSendEmail($registration, isRetry: false);
        }

        return $registration->fresh() ?? $registration;
    }

    public function resendNotification(MemberRegistration $registration): bool
    {
        return $this->attemptSendEmail($registration, isRetry: true);
    }

    public function resolveRecipientEmail(): string
    {
        $candidates = [
            trim((string) config('mail.church_to', '')),
        ];

        if (Schema::hasTable('site_contents')) {
            $siteEmail = trim((string) SiteContent::query()->where('content_key', 'church_email')->value('content_value'));
            if ($siteEmail !== '') {
                $candidates[] = $siteEmail;
            }
        }

        foreach ($candidates as $candidate) {
            if ($candidate !== '' && filter_var($candidate, FILTER_VALIDATE_EMAIL) !== false) {
                return $candidate;
            }
        }

        return self::DEFAULT_CHURCH_EMAIL;
    }

    private function attemptSendEmail(MemberRegistration $registration, bool $isRetry): bool
    {
        $recipient = $this->resolveRecipientEmail();
        $currentRetries = (int) ($registration->email_retry_count ?? 0);

        try {
            $this->sendViaConfiguredOrSendmailFallback($recipient, new MemberRegistrationNotification($registration));

            $registration->update([
                'email_delivery_status' => EmailDeliveryStatus::Sent,
                'email_sent_at' => now(),
                'email_retry_count' => $isRetry ? $currentRetries + 1 : $currentRetries,
                'email_error' => null,
            ]);

            return true;
        } catch (Throwable $exception) {
            Log::warning('Member registration email delivery failed', [
                'registration_id' => $registration->id,
                'recipient' => $recipient,
                'mailer' => (string) config('mail.default', 'log'),
                'error' => $exception->getMessage(),
            ]);

            $registration->update([
                'email_delivery_status' => EmailDeliveryStatus::Failed,
                'email_retry_count' => $isRetry ? $currentRetries + 1 : $currentRetries,
                'email_error' => Str::limit($exception->getMessage(), 500),
            ]);

            return false;
        }
    }

    private function sendViaConfiguredOrSendmailFallback(string $recipient, MemberRegistrationNotification $mailable): void
    {
        try {
            Mail::to($recipient)->send($mailable);
        } catch (Throwable $primaryException) {
            // On cPanel shared hosting where SMTP password is not yet set, fall back to native sendmail if executable
            $isSmtpMissingPassword = config('mail.default') === 'smtp'
                && trim((string) config('mail.mailers.smtp.password', '')) === '';
            $sendmailBin = explode(' ', trim((string) config('mail.mailers.sendmail.path', '/usr/sbin/sendmail')))[0] ?? '';

            if ($isSmtpMissingPassword && $sendmailBin !== '' && is_executable($sendmailBin)) {
                Mail::mailer('sendmail')->to($recipient)->send($mailable);

                return;
            }

            throw $primaryException;
        }
    }
}
