@extends('admin.layouts.app')

@section('title', 'Detail Pendaftaran — Admin AOCC')
@section('page_title', 'Detail Pendaftaran: '.$registration->fullName())

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Data Pendaftar</h2>
            <a href="{{ route('admin.registrations.index') }}" class="btn btn-secondary btn-sm">Kembali ke Daftar</a>
        </div>

        <table class="data-table">
            <tbody>
                <tr><th style="width:240px;">Nama Lengkap</th><td><strong>{{ $registration->fullName() }}</strong></td></tr>
                <tr><th>Asal Gereja</th><td>{{ $registration->church_origin }}</td></tr>
                <tr><th>Status Keanggotaan</th><td>{{ $registration->member_status }}</td></tr>
                <tr><th>Tempat &amp; Tanggal Lahir</th><td>{{ $registration->birth_info }}</td></tr>
                <tr><th>Email</th><td><a href="mailto:{{ $registration->email }}">{{ $registration->email }}</a></td></tr>
                <tr><th>No. HP / WhatsApp</th><td>{{ $registration->phone }}</td></tr>
                <tr><th>Dikirim Pada (WIB)</th><td>{{ $registration->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</td></tr>
                <tr>
                    <th>Status Baca</th>
                    <td>
                        <span class="badge {{ $registration->status->value === 'unread' ? 'badge-warn' : ($registration->status->value === 'read' ? 'badge-success' : 'badge-muted') }}">
                            {{ $registration->status->label() }}
                        </span>
                        @if ($registration->readByUser)
                            <span class="field-hint"> oleh {{ $registration->readByUser->name }} ({{ $registration->read_at?->timezone('Asia/Jakarta')->format('d M Y H:i') }})</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Status Pengiriman Email</th>
                    <td>
                        <span class="badge {{ $registration->email_delivery_status->value === 'sent' ? 'badge-success' : ($registration->email_delivery_status->value === 'failed' ? 'badge-danger' : 'badge-muted') }}">
                            {{ $registration->email_delivery_status->label() }}
                        </span>
                        <span class="field-hint">
                            Percobaan ulang: {{ $registration->email_retry_count }}
                            @if ($registration->email_sent_at)
                                · Terkirim {{ $registration->email_sent_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
                            @endif
                        </span>
                        @if ($registration->email_error)
                            <div class="field-hint" style="color:var(--danger-text);margin-top:4px;">{{ $registration->email_error }}</div>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="actions-cell" style="margin-top:20px;">
            <form method="POST" action="{{ route('admin.registrations.status', $registration) }}" style="display:flex;gap:8px;align-items:center;">
                @csrf
                @method('PATCH')
                <select name="status" style="padding:7px 10px;border:1px solid var(--border);border-radius:8px;">
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" {{ $registration->status === $status ? 'selected' : '' }}>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Ubah Status</button>
            </form>

            <form method="POST" action="{{ route('admin.registrations.resend', $registration) }}">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">Kirim Ulang Notifikasi Email</button>
            </form>
        </div>
    </div>
@endsection
