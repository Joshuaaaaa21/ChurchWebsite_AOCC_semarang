@extends('admin.layouts.app')

@section('title', 'Kategori Ibadah — Admin AOCC')
@section('page_title', 'Kategori Ibadah')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Daftar Kategori Ibadah</h2>
            <a href="{{ route('admin.worship-categories.create') }}" class="btn btn-primary btn-sm">+ Tambah Kategori</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Banner</th>
                        <th>Urutan</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Tagline</th>
                        <th>Ringkasan Jadwal</th>
                        <th>Sesi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                @if ($category->heroImageUrl())
                                    <img src="{{ $category->heroImageUrl() }}" alt="{{ $category->name }}" class="thumb-preview" style="width:72px;height:42px;">
                                @else
                                    <span class="field-hint">-</span>
                                @endif
                            </td>
                            <td>{{ $category->display_order }}</td>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td>{{ $category->tagline ?? '-' }}</td>
                            <td>{{ $category->schedule_label ?? '-' }}</td>
                            <td>{{ $category->contents_count }}</td>
                            <td>
                                <span class="badge {{ $category->is_active ? 'badge-success' : 'badge-muted' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a href="{{ route('admin.worship-categories.edit', $category) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('admin.worship-categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ibadah ini beserta seluruh sesinya?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9">Belum ada kategori ibadah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
