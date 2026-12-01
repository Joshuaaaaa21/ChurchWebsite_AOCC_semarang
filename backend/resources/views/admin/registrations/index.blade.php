@extends('admin.layouts.app')

@section('title', 'Pendaftaran Anggota — Admin AOCC')
@section('page_title', 'Pendaftaran Anggota')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Kotak Masuk Pendaftaran Anggota</h2>
                <p class="card-sub">Kelola status tindak lanjut dan status pengiriman notifikasi email Gmail.</p>
            </div>
            <search>
                <form method="GET" action="{{ route('admin.registrations.index') }}" class="filter-bar">
                    <label for="status" class="field-hint" style="font-weight:500;">Status:</label>
                    <select id="status" name="status" class="filter-select">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" {{ $statusFilter === $status->value ? 'selected' : '' }}>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
                </form>
            </search>
        </div>
        <div class="table-wrap" tabindex="0" role="region" aria-label="Tabel pendaftaran anggota">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Nama Lengkap</th>
                        <th scope="col">Asal Gereja</th>
                        <th scope="col">Status Keanggotaan</th>
                        <th scope="col">Kontak</th>
                        <th scope="col">Status Baca</th>
                        <th scope="col">Pengiriman Email</th>
                        <th scope="col">Masuk</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $registration)
                        <tr>
                            <td><strong>{{ $registration->fullName() }}</strong></td>
                            <td>{{ $registration->church_origin }}</td>
                            <td>{{ $registration->member_status }}</td>
                            <td>{{ $registration->email }}<br><span class="field-hint">{{ $registration->phone }}</span></td>
                            <td>
                                <span class="badge {{ $registration->status->value === 'unread' ? 'badge-warn' : ($registration->status->value === 'read' ? 'badge-success' : 'badge-muted') }}">
                                    {{ $registration->status->label() }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $registration->email_delivery_status->value === 'sent' ? 'badge-success' : ($registration->email_delivery_status->value === 'failed' ? 'badge-danger' : 'badge-muted') }}">
                                    {{ $registration->email_delivery_status->label() }}
                                </span>
                            </td>
                            <td>{{ $registration->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.registrations.show', $registration) }}" class="btn btn-secondary btn-sm">Lihat</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="empty-cell">Belum ada pendaftaran anggota sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $registrations->links() }}
        </div>
    </div>
@endsection
