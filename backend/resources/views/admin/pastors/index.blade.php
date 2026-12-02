@extends('admin.layouts.app')

@section('title', 'Gembala / Pendeta — Admin AOCC')
@section('page_title', 'Gembala / Pendeta')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Profil Gembala Sidang</h2>
                <p class="card-sub">Foto dan profil gembala tampil di bagian Section 01 Tentang Kami pada website utama.</p>
            </div>
            @if ($pastors->isEmpty())
                <a href="{{ route('admin.pastors.create') }}" class="btn btn-primary btn-sm">+ Tambah Gembala</a>
            @endif
        </div>
        <div class="table-wrap" tabindex="0" role="region" aria-label="Daftar gembala">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Foto</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Jabatan</th>
                        <th scope="col">Tampil Foto</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pastors as $pastor)
                        <tr>
                            <td>
                                <img
                                    src="{{ $pastor->photoUrl() }}"
                                    alt="{{ $pastor->name }}"
                                    class="thumb-preview thumb-portrait"
                                >
                            </td>
                            <td><strong>{{ $pastor->name }}</strong></td>
                            <td>{{ $pastor->role_title }}</td>
                            <td>
                                <span class="badge {{ $pastor->use_photo !== false ? 'badge-success' : 'badge-muted' }}">
                                    {{ $pastor->use_photo !== false ? 'Foto Aktif' : 'Placeholder' }}
                                </span>
                            </td>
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
                        <tr><td colspan="6" class="empty-cell">Belum ada data gembala.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
