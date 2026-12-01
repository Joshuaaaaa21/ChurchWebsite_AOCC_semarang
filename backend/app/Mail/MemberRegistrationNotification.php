<?php

namespace App\Mail;

use App\Models\MemberRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MemberRegistrationNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly MemberRegistration $registration) {}

    public function envelope(): Envelope
    {
        $safeName = $this->stripHeaderBreaks($this->registration->fullName());
        $safeEmail = $this->stripHeaderBreaks($this->registration->email);

        return new Envelope(
            from: new Address(
                (string) config('mail.from.address', 'gbtngesrep@gmail.com'),
                (string) config('mail.from.name', 'Alfa-Omega Community Church')
            ),
            replyTo: [new Address($safeEmail, $safeName)],
            subject: 'Pendaftaran Anggota Baru AOCC: '.$safeName,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.member-registration',
            with: [
                'registration' => $this->registration,
            ],
        );
    }

    private function stripHeaderBreaks(string $value): string
    {
        return trim(str_replace(["\r", "\n"], ' ', $value));
    }
}
