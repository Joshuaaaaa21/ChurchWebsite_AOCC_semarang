<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateRegistrationStatusRequest;
use App\Models\MemberRegistration;
use App\Services\MemberRegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberRegistrationAdminController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->string('status')->toString();

        $query = MemberRegistration::query()->with('readByUser')->latest();

        if (in_array($statusFilter, array_column(RegistrationStatus::cases(), 'value'), true)) {
            $query->where('status', $statusFilter);
        } else {
            $statusFilter = '';
        }

        return view('admin.registrations.index', [
            'registrations' => $query->paginate(20)->withQueryString(),
            'statusFilter' => $statusFilter,
            'statuses' => RegistrationStatus::cases(),
        ]);
    }

    public function show(MemberRegistration $registration): View
    {
        if ($registration->status === RegistrationStatus::Unread) {
            $registration->update([
                'status' => RegistrationStatus::Read,
                'read_at' => now(),
                'read_by' => Auth::id(),
            ]);
            $registration->refresh();
        }

        $registration->load('readByUser');

        return view('admin.registrations.show', [
            'registration' => $registration,
            'statuses' => RegistrationStatus::cases(),
        ]);
    }

    public function updateStatus(
        UpdateRegistrationStatusRequest $request,
        MemberRegistration $registration
    ): RedirectResponse {
        $nextStatus = RegistrationStatus::from((string) $request->validated('status'));

        $payload = ['status' => $nextStatus];

        if ($nextStatus === RegistrationStatus::Read && $registration->read_at === null) {
            $payload['read_at'] = now();
            $payload['read_by'] = Auth::id();
        } elseif ($nextStatus === RegistrationStatus::Unread) {
            $payload['read_at'] = null;
            $payload['read_by'] = null;
        }

        $registration->update($payload);

        return redirect()
            ->route('admin.registrations.show', $registration)
            ->with('status', 'Status pendaftaran diperbarui menjadi '.$nextStatus->label().'.');
    }

    public function resendEmail(
        MemberRegistration $registration,
        MemberRegistrationService $service
    ): RedirectResponse {
        $sent = $service->resendNotification($registration);

        return redirect()
            ->route('admin.registrations.show', $registration)
            ->with(
                $sent ? 'status' : 'error',
                $sent
                    ? 'Notifikasi email pendaftaran berhasil dikirim ulang ke sekretariat.'
                    : 'Pengiriman ulang email masih gagal. Periksa konfigurasi SMTP dan log aplikasi.'
            );
    }
}
