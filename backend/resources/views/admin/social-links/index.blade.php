@extends('admin.layouts.app')

@section('title', 'Media Sosial — Admin AOCC')
@section('page_title', 'Media Sosial')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Tautan Media Sosial</h2>
            <a href="{{ route('admin.social-links.create') }}" class="btn btn-primary btn-sm">+ Tambah Akun</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Platform</th>
                        <th>Label</th>
                        <th>Handle</th>
                        <th>URL</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($socialLinks as $link)
                        <tr>
                            <td>{{ $link->platform->label() }}</td>
                            <td><strong>{{ $link->label }}</strong></td>
                            <td>{{ $link->handle ?? '-' }}</td>
                            <td><a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer">{{ \Illuminate\Support\Str::limit($link->url, 40) }}</a></td>
                            <td>
                                <span class="badge {{ $link->is_active ? 'badge-success' : 'badge-muted' }}">
                                    {{ $link->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a href="{{ route('admin.social-links.edit', $link) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('admin.social-links.destroy', $link) }}" onsubmit="return confirm('Hapus tautan media sosial ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada tautan media sosial.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
