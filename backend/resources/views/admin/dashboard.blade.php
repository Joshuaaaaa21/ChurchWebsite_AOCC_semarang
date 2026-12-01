@extends('admin.layouts.app')

@section('title', 'Dashboard Admin — AOCC Semarang')
@section('page_title', 'Dashboard Admin')

@section('content')
    <div class="quick-actions">
        <a href="{{ route('admin.sermons.create') }}" class="btn btn-primary btn-sm">+ Tambah Khotbah YouTube</a>
        <a href="{{ route('admin.events.create') }}" class="btn btn-secondary btn-sm">+ Tambah Acara</a>
        <a href="{{ route('admin.worship-categories.index') }}" class="btn btn-secondary btn-sm">Kelola Banner Ibadah</a>
        <a href="{{ route('admin.site-contents.index') }}" class="btn btn-secondary btn-sm">Edit Profil &amp; Hero</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card {{ $stats['unread_registrations'] > 0 ? 'is-highlight' : '' }}">
            <div class="stat-label">Pendaftar Belum Dibaca</div>
            <div class="stat-value">{{ $stats['unread_registrations'] }}</div>
            <a href="{{ route('admin.registrations.index', ['status' => 'unread']) }}" class="stat-link">Tinjau sekarang →</a>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Pendaftaran</div>
            <div class="stat-value">{{ $stats['total_registrations'] }}</div>
            <a href="{{ route('admin.registrations.index') }}" class="stat-link">Buka kotak masuk →</a>
        </div>
        <div class="stat-card">
            <div class="stat-label">Sermon / Khotbah</div>
            <div class="stat-value">{{ $stats['sermons'] }}</div>
            <a href="{{ route('admin.sermons.index') }}" class="stat-link">Kelola khotbah →</a>
        </div>
        <div class="stat-card">
            <div class="stat-label">Acara Gereja</div>
            <div class="stat-value">{{ $stats['events'] }}</div>
            <a href="{{ route('admin.events.index') }}" class="stat-link">Kelola acara →</a>
        </div>
        <div class="stat-card">
            <div class="stat-label">Kategori Ibadah</div>
            <div class="stat-value">{{ $stats['worship_categories'] }}</div>
            <a href="{{ route('admin.worship-categories.index') }}" class="stat-link">Kelola ibadah →</a>
        </div>
        <div class="stat-card">
            <div class="stat-label">Komsel / Beranda</div>
            <div class="stat-value">{{ $stats['growth_groups'] }}</div>
            <a href="{{ route('admin.growth-groups.index') }}" class="stat-link">Kelola komsel →</a>
        </div>
    </div>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Pendaftaran Anggota Terbaru</h2>
                <p class="card-sub">Data terbaru yang masuk dari formulir Section 06 di halaman utama.</p>
            </div>
            <a href="{{ route('admin.registrations.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
        </div>
        <div class="table-wrap" tabindex="0" role="region" aria-label="Tabel pendaftaran anggota terbaru">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Asal Gereja</th>
                        <th scope="col">Email / HP</th>
                        <th scope="col">Status Baca</th>
                        <th scope="col">Email SMTP</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentRegistrations as $registration)
                        <tr>
                            <td><strong>{{ $registration->fullName() }}</strong></td>
                            <td>{{ $registration->church_origin }}</td>
                            <td>{{ $registration->email }}<br><span class="field-hint">{{ $registration->phone }}</span></td>
                            <td>
                                <span class="badge {{ $registration->status->value === 'unread' ? 'badge-warn' : 'badge-success' }}">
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
                                <a href="{{ route('admin.registrations.show', $registration) }}" class="btn btn-secondary btn-sm">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-cell">Belum ada pendaftaran anggota masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
