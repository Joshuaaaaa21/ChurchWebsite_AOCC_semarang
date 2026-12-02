@extends('admin.layouts.app')

@section('title', 'Beranda / Komsel — Admin AOCC')
@section('page_title', 'Beranda / Komsel (Growth Groups)')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Daftar Komunitas Bertumbuh</h2>
                <p class="card-sub">Kelola deskripsi, galeri foto carousel, dan narahubung WhatsApp untuk Section 03 Beranda.</p>
            </div>
            <a href="{{ route('admin.growth-groups.create') }}" class="btn btn-primary btn-sm">+ Tambah Kelompok</a>
        </div>
        <div class="table-wrap" tabindex="0" role="region" aria-label="Daftar kelompok komsel">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Foto</th>
                        <th scope="col">Nama Kelompok</th>
                        <th scope="col">Galeri</th>
                        <th scope="col">WhatsApp</th>
                        <th scope="col">Urutan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($growthGroups as $group)
                        <tr>
                            <td><img src="{{ $group->photoUrl() }}" alt="{{ $group->name }}" class="thumb-preview" style="width:76px;height:48px;"></td>
                            <td>
                                <strong>{{ $group->name }}</strong>
                                <div class="field-hint">{{ $group->schedule_label ?? '-' }}</div>
                            </td>
                            <td><span class="badge badge-muted">{{ count($group->galleryItems()) }} foto</span></td>
                            <td>
                                @if ($group->resolvedWhatsappNumber())
                                    <a href="{{ $group->resolvedWhatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="badge badge-success">
                                        {{ $group->resolvedWhatsappNumber() }}
                                    </a>
                                @else
                                    <span class="field-hint">Default gereja</span>
                                @endif
                            </td>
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
                        <tr><td colspan="7" class="empty-cell">Belum ada kelompok komsel.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
