<?php

namespace App\Http\Controllers\PublicSite;

use App\Enums\EmailDeliveryStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMemberRegistrationRequest;
use App\Services\MemberRegistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class MemberRegistrationController extends Controller
{
    public function store(
        StoreMemberRegistrationRequest $request,
        MemberRegistrationService $service
    ): JsonResponse|RedirectResponse {
        $registration = $service->submit(
            $request->validated(),
            $request->ip()
        );

        $emailEnabled = (bool) config('mail.registration_email_enabled', false);
        $emailSent = $emailEnabled && $registration->email_delivery_status === EmailDeliveryStatus::Sent;
        $message = ! $emailEnabled
            ? 'Terima kasih, pendaftaran Anda sudah kami terima dan tercatat di dashboard admin AOCC Semarang.'
            : ($emailSent
                ? 'Terima kasih, pendaftaran anggota Anda sudah kami terima dan dikirim ke sekretariat AOCC Semarang.'
                : 'Data pendaftaran Anda telah tersimpan di sistem kami. Pengiriman email otomatis sedang tertunda dan akan ditindaklanjuti oleh admin.');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'registration_id' => $registration->id,
                'email_sent' => $emailSent,
                'saved_to_dashboard' => true,
            ], 201);
        }

        return redirect()
            ->to(route('home').'#pendaftaran')
            ->with('registration_success', $message);
    }
}
