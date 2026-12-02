@extends('admin.layouts.app')

@section('title', 'Ibadah & Jadwal — Admin AOCC')
@section('page_title', 'Ibadah & Jadwal')

@section('content')
    <div class="info-banner">
        <strong>Kategori Ibadah &amp; Jadwal Sesi kini digabung di satu menu.</strong> Klik <strong>Ubah</strong> pada salah satu ibadah untuk mengatur nama, banner, galeri foto kegiatan, narahubung WhatsApp, dan seluruh jadwal sesi ibadah sekaligus.
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Daftar Ibadah AOCC</h2>
                <p class="card-sub">Urutan dan isi kartu ini langsung terhubung ke Section 02 Ibadah &amp; pop-up detailnya.</p>
            </div>
            <a href="{{ route('admin.worship-categories.create') }}" class="btn btn-primary btn-sm">+ Tambah Ibadah</a>
        </div>
        <div class="table-wrap" tabindex="0" role="region" aria-label="Daftar kategori ibadah dan jadwal">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Banner</th>
                        <th scope="col">Urutan</th>
                        <th scope="col">Nama Ibadah</th>
                        <th scope="col">Usia / Tagline</th>
                        <th scope="col">Sesi &amp; Galeri</th>
                        <th scope="col">WhatsApp</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                @if ($category->heroImageUrl())
                                    <img src="{{ $category->heroImageUrl() }}" alt="{{ $category->name }}" class="thumb-preview" style="width:76px;height:44px;">
                                @else
                                    <span class="field-hint">Tanpa banner</span>
                                @endif
                            </td>
                            <td>{{ $category->display_order }}</td>
                            <td>
                                <strong>{{ $category->name }}</strong>
                                <div class="field-hint">{{ $category->schedule_label ?? '-' }}</div>
                            </td>
                            <td>{{ $category->tagline ?? '-' }}</td>
                            <td>
                                <span class="badge badge-muted">{{ $category->contents_count }} sesi</span>
                                <span class="badge badge-muted">{{ count($category->galleryItems()) }} foto</span>
                            </td>
                            <td>
                                @if ($category->resolvedWhatsappNumber())
                                    <a href="{{ $category->resolvedWhatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="badge badge-success">
                                        {{ $category->resolvedWhatsappNumber() }}
                                    </a>
                                @else
                                    <span class="field-hint">Default gereja</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $category->is_active ? 'badge-success' : 'badge-muted' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a href="{{ route('admin.worship-categories.edit', $category) }}" class="btn btn-secondary btn-sm">Ubah &amp; Jadwal</a>
                                <form method="POST" action="{{ route('admin.worship-categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ibadah ini beserta seluruh jadwal sesinya?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="empty-cell">Belum ada kategori ibadah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
