@extends('admin.layouts.app')

@section('title', 'Acara Gereja — Admin AOCC')
@section('page_title', 'Acara Gereja')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Daftar Acara</h2>
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm">+ Tambah Acara</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Thumbnail</th>
                        <th>Judul Acara</th>
                        <th>Jadwal</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td><img src="{{ $event->thumbnailUrl() }}" alt="{{ $event->title }}" class="thumb-preview" style="width:72px;height:48px;"></td>
                            <td><strong>{{ $event->title }}</strong><br><span class="field-hint">{{ $event->short_description }}</span></td>
                            <td>{{ $event->starts_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</td>
                            <td>{{ $event->venue_name }}</td>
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
                        <tr><td colspan="6">Belum ada data acara.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
