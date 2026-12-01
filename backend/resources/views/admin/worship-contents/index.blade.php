@extends('admin.layouts.app')

@section('title', 'Jadwal & Sesi Ibadah — Admin AOCC')
@section('page_title', 'Jadwal & Sesi Ibadah')

@section('content')
    <div class="card">
        <div class="card-header">
            <search>
                <form method="GET" action="{{ route('admin.worship-contents.index') }}" class="filter-bar">
                    <label for="category_id" class="field-hint" style="font-weight:500;">Kategori:</label>
                    <select id="category_id" name="category_id" class="filter-select">
                        <option value="">Semua Kategori Ibadah</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $selectedCategoryId === $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
                </form>
            </search>
            <a href="{{ route('admin.worship-contents.create') }}" class="btn btn-primary btn-sm">+ Tambah Sesi</a>
        </div>
        <div class="table-wrap" tabindex="0" role="region" aria-label="Tabel jadwal dan sesi ibadah">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Kategori</th>
                        <th scope="col">Tipe</th>
                        <th scope="col">Judul Sesi</th>
                        <th scope="col">Hari &amp; Jam</th>
                        <th scope="col">Ruangan / Keterangan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($contents as $item)
                        <tr>
                            <td>{{ $item->category?->name ?? '-' }}</td>
                            <td>{{ $item->section_type->label() }}</td>
                            <td><strong>{{ $item->title }}</strong></td>
                            <td>{{ $item->subtitle ?? '-' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit((string) $item->body, 50) }}</td>
                            <td>
                                <span class="badge {{ $item->is_active ? 'badge-success' : 'badge-muted' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a href="{{ route('admin.worship-contents.edit', $item) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('admin.worship-contents.destroy', $item) }}" onsubmit="return confirm('Hapus sesi ibadah ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-cell">Belum ada sesi / konten ibadah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
