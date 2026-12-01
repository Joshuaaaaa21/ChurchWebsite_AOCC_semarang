@extends('admin.layouts.app')

@section('title', 'Beranda / Komsel — Admin AOCC')
@section('page_title', 'Beranda / Komsel (Growth Groups)')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Daftar Komunitas Bertumbuh</h2>
            <a href="{{ route('admin.growth-groups.create') }}" class="btn btn-primary btn-sm">+ Tambah Kelompok</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Kelompok</th>
                        <th>Slug</th>
                        <th>Jadwal</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($growthGroups as $group)
                        <tr>
                            <td><img src="{{ $group->photoUrl() }}" alt="{{ $group->name }}" class="thumb-preview" style="width:72px;height:48px;"></td>
                            <td><strong>{{ $group->name }}</strong></td>
                            <td><code>{{ $group->slug }}</code></td>
                            <td>{{ $group->schedule_label ?? '-' }}</td>
                            <td>{{ $group->display_order }}</td>
                            <td>
                                <span class="badge {{ $group->is_active ? 'badge-success' : 'badge-muted' }}">
                                    {{ $group->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a href="{{ route('admin.growth-groups.edit', $group) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('admin.growth-groups.destroy', $group) }}" onsubmit="return confirm('Hapus kelompok komsel ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">Belum ada kelompok komsel.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
