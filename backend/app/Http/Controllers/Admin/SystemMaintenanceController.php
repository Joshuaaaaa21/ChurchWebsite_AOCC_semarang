<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\HomePageService;
use App\Services\MemberRegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SystemMaintenanceController extends Controller
{
    public function migrate(): RedirectResponse
    {
        try {
            Artisan::call('migrate', ['--force' => true]);

            $disk = Storage::disk('public');

            if (! $disk->exists('uploads')) {
                $disk->makeDirectory('uploads');
            }

            HomePageService::clearCache();

            return redirect()
                ->route('admin.dashboard')
                ->with('status', 'Sinkronisasi database (migrasi) & folder upload berhasil dijalankan.');
        } catch (Throwable $e) {
            Log::error('Admin triggered migration failed.', [
                'exception' => $e::class,
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Gagal menjalankan migrasi database: '.$e->getMessage());
        }
    }

    public function sendTestMail(MemberRegistrationService $registrationService): RedirectResponse
    {
        $recipient = $registrationService->resolveRecipientEmail();

        try {
            Mail::raw(
                "Ini adalah email pengujian otomatis dari Website AOCC Semarang.\n\nSetiap formulir pendaftaran / hubungi kami yang masuk akan otomatis dikirim ke alamat {$recipient} selain tersimpan di Dashboard Admin.\n\nWaktu pengujian: ".now()->timezone('Asia/Jakarta')->format('d M Y H:i').' WIB',
                static function (Message $message) use ($recipient): void {
                    $message->to($recipient)
                        ->subject('Tes Notifikasi Email — Website AOCC Semarang');
                }
            );

            return redirect()
                ->route('admin.dashboard')
                ->with('status', "Email pengujian berhasil dikirim ke {$recipient} (driver: ".strtoupper((string) config('mail.default')).'). Silakan cek kotak masuk / folder spam.');
        } catch (Throwable $e) {
            Log::warning('Admin test email delivery failed.', [
                'recipient' => $recipient,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.dashboard')
                ->with('error', "Gagal mengirim email tes ke {$recipient}: ".$e->getMessage().' — Pastikan MAIL_MAILER=smtp dan MAIL_PASSWORD (Gmail App Password 16 digit) sudah diisi di file backend/.env cPanel.');
        }
    }
}
