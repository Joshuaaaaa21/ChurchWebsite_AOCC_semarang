@extends('admin.layouts.app')

@section('title', 'Sermon / Khotbah — Admin AOCC')
@section('page_title', 'Sermon / Khotbah')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Daftar Khotbah</h2>
                <p class="card-sub">Kelola video khotbah YouTube beserta ringkasan firman yang tampil di Section 04 Sermon.</p>
            </div>
            <a href="{{ route('admin.sermons.create') }}" class="btn btn-primary btn-sm">+ Tambah Khotbah</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Thumbnail</th>
                        <th scope="col">Judul</th>
                        <th scope="col">Pembicara</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Interaksi</th>
                        <th scope="col">Tautan YouTube</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sermons as $sermon)
                        <tr>
                            <td><img src="{{ $sermon->thumbnailUrl() }}" alt="{{ $sermon->title }}" class="thumb-preview" style="width:96px;height:54px;"></td>
                            <td>
                                <strong>{{ $sermon->title }}</strong>
                                @if ($sermon->sermon_time)
                                    <div class="field-hint">{{ $sermon->sermon_time }} WIB</div>
                                @endif
                            </td>
                            <td>{{ $sermon->speaker_name }}</td>
                            <td>{{ $sermon->sermon_date->format('d M Y') }}</td>
                            <td>
                                <span class="badge badge-muted" title="Jumlah dilihat">&#128065; {{ number_format((int) ($sermon->views_count ?? 0)) }}</span>
                                <span class="badge badge-danger" title="Jumlah suka">&hearts; {{ number_format((int) ($sermon->likes_count ?? 0)) }}</span>
                            </td>
                            <td>
                                <a href="{{ $sermon->youtube_url }}" target="_blank" rel="noopener noreferrer" class="badge {{ $sermon->youtube_video_id ? 'badge-success' : 'badge-muted' }}">
                                    {{ $sermon->youtube_video_id ? 'Video YouTube ↗' : 'Channel ↗' }}
                                </a>
                            </td>
                            <td>
                                <span class="badge {{ $sermon->is_published ? 'badge-success' : 'badge-muted' }}">
                                    {{ $sermon->is_published ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a href="{{ route('admin.sermons.edit', $sermon) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('admin.sermons.destroy', $sermon) }}" onsubmit="return confirm('Hapus khotbah ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="empty-cell">Belum ada data khotbah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
