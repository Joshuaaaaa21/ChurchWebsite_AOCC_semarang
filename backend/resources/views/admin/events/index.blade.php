@extends('admin.layouts.app')

@section('title', 'Acara Gereja — Admin AOCC')
@section('page_title', 'Acara Gereja')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Daftar Acara</h2>
                <p class="card-sub">Thumbnail kartu dan galeri foto pop-up acara tersinkronisasi otomatis pada Section 05 Acara.</p>
            </div>
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm">+ Tambah Acara</a>
        </div>
        <div class="table-wrap" tabindex="0" role="region" aria-label="Daftar acara gereja">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Thumbnail</th>
                        <th scope="col">Judul Acara</th>
                        <th scope="col">Jadwal</th>
                        <th scope="col">Lokasi</th>
                        <th scope="col">Galeri</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td><img src="{{ $event->thumbnailUrl() }}" alt="{{ $event->title }}" class="thumb-preview" style="width:76px;height:48px;"></td>
                            <td><strong>{{ $event->title }}</strong><br><span class="field-hint">{{ $event->short_description }}</span></td>
                            <td>{{ $event->starts_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</td>
                            <td>{{ $event->venue_name }}</td>
                            <td><span class="badge badge-muted">{{ count($event->galleryItems()) }} foto</span></td>
                            <td>
                                <span class="badge {{ $event->is_published ? 'badge-success' : 'badge-muted' }}">
                                    {{ $event->is_published ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Hapus acara ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-cell">Belum ada data acara.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
