@extends('admin.layouts.app')

@section('title', 'Dashboard Admin — AOCC Semarang')
@section('page_title', 'Dashboard Admin')

@section('content')
    @if (($systemHealth['needs_migration'] ?? false))
        <div class="alert alert-error" role="alert" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;">
            <div>
                <strong>Database perlu disinkronkan!</strong> Kolom galeri/foto terbaru belum dibuat di database server, sehingga upload &amp; hapus foto bisa error 500. Klik tombol di kanan untuk memperbarui struktur database secara aman (tanpa menghapus data yang sudah ada).
            </div>
            <form method="POST" action="{{ route('admin.system.migrate') }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">Sinkronkan Database Sekarang</button>
            </form>
        </div>
    @endif

    @if (! ($systemHealth['uploads_writable'] ?? true))
        <div class="alert alert-error" role="alert">
            <strong>Folder upload belum dapat ditulis:</strong> Pastikan folder <code>backend/storage/app/public/uploads</code> di File Manager cPanel memiliki izin tulis (<code>755</code> atau <code>775</code>).
        </div>
    @endif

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
                        @if ($systemHealth['registration_email_enabled'] ?? false)
                            <th scope="col">Email SMTP</th>
                        @endif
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
                            @if ($systemHealth['registration_email_enabled'] ?? false)
                                <td>
                                    <span class="badge {{ $registration->email_delivery_status->value === 'sent' ? 'badge-success' : ($registration->email_delivery_status->value === 'failed' ? 'badge-danger' : 'badge-muted') }}">
                                        {{ $registration->email_delivery_status->label() }}
                                    </span>
                                </td>
                            @endif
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

    <section class="card" style="margin-top:20px;">
        <div class="card-header">
            <div>
                <h2 class="card-title">Status Database &amp; Sistem</h2>
                <p class="card-sub">Informasi database aktif, folder upload foto, dan tujuan penyimpanan formulir pendaftaran.</p>
            </div>
            <div class="actions-cell">
                @if ($systemHealth['registration_email_enabled'] ?? false)
                    <form method="POST" action="{{ route('admin.system.test-mail') }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Kirim Email Tes</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('admin.system.migrate') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">Sinkronkan Database (Migrasi)</button>
                </form>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;">
            <div style="padding:14px;border:1px solid var(--border);border-radius:10px;background:var(--surface-soft);">
                <div class="stat-label" style="margin-bottom:4px;">Koneksi Database Aktif</div>
                <div><strong>{{ $systemHealth['db_driver'] ?? 'SQLITE' }}</strong></div>
                <div class="field-hint" style="margin-top:4px;word-break:break-all;">{{ $systemHealth['db_target'] ?? '-' }}</div>
            </div>
            <div style="padding:14px;border:1px solid var(--border);border-radius:10px;background:var(--surface-soft);">
                <div class="stat-label" style="margin-bottom:4px;">Folder Upload Foto</div>
                <div>
                    <span class="badge {{ ($systemHealth['uploads_writable'] ?? false) ? 'badge-success' : 'badge-danger' }}">
                        {{ ($systemHealth['uploads_writable'] ?? false) ? 'Siap Menulis' : 'Tidak Dapat Ditulis' }}
                    </span>
                </div>
                <div class="field-hint" style="margin-top:4px;word-break:break-all;">{{ $systemHealth['uploads_path'] ?? '-' }}</div>
            </div>
            <div style="padding:14px;border:1px solid var(--border);border-radius:10px;background:var(--surface-soft);">
                <div class="stat-label" style="margin-bottom:4px;">Formulir Hubungi Kami</div>
                @if ($systemHealth['registration_email_enabled'] ?? false)
                    <div>
                        <span class="badge {{ ($systemHealth['mail_ready'] ?? false) ? 'badge-success' : 'badge-warn' }}">
                            {{ $systemHealth['mail_driver'] ?? 'LOG' }} &middot; {{ ($systemHealth['mail_ready'] ?? false) ? 'Aktif' : 'Perlu Konfigurasi' }}
                        </span>
                    </div>
                    <div class="field-hint" style="margin-top:4px;word-break:break-all;">Dashboard + Email ke <strong>{{ $systemHealth['mail_recipient'] ?? 'gbtngesrep@gmail.com' }}</strong></div>
                @else
                    <div>
                        <span class="badge badge-success">Masuk ke Dashboard Admin</span>
                    </div>
                    <div class="field-hint" style="margin-top:4px;">Data pendaftar otomatis tersimpan di menu <strong>Pendaftaran Anggota</strong>.</div>
                @endif
            </div>
        </div>
    </section>
@endsection
