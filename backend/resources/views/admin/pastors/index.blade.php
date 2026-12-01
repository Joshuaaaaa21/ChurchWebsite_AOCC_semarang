@extends('admin.layouts.app')

@section('title', 'Gembala / Pendeta — Admin AOCC')
@section('page_title', 'Gembala / Pendeta')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Daftar Gembala</h2>
            <a href="{{ route('admin.pastors.create') }}" class="btn btn-primary btn-sm">+ Tambah Gembala</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pastors as $pastor)
                        <tr>
                            <td><img src="{{ $pastor->photoUrl() }}" alt="{{ $pastor->name }}" class="thumb-preview" style="width:64px;height:64px;"></td>
                            <td><strong>{{ $pastor->name }}</strong></td>
                            <td>{{ $pastor->role_title }}</td>
                            <td>{{ $pastor->display_order }}</td>
                            <td>
                                <span class="badge {{ $pastor->is_active ? 'badge-success' : 'badge-muted' }}">
                                    {{ $pastor->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a href="{{ route('admin.pastors.edit', $pastor) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('admin.pastors.destroy', $pastor) }}" onsubmit="return confirm('Hapus data gembala ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada data gembala.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
