@extends('admin.layouts.app')

@section('title', ($content->exists ? 'Ubah' : 'Tambah').' Sesi Ibadah — Admin AOCC')
@section('page_title', ($content->exists ? 'Ubah' : 'Tambah').' Sesi Ibadah')

@section('content')
    <div class="card">
        <form
            method="POST"
            action="{{ $content->exists ? route('admin.worship-contents.update', $content) : route('admin.worship-contents.store') }}"
            enctype="multipart/form-data"
            class="form-grid"
        >
            @csrf
            @if ($content->exists)
                @method('PUT')
            @endif

            <div class="form-row-2">
                <div class="field">
                    <label for="worship_category_id">Kategori Ibadah</label>
                    <select id="worship_category_id" name="worship_category_id" required>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (int) old('worship_category_id', $content->worship_category_id) === $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="section_type">Tipe Bagian</label>
                    <select id="section_type" name="section_type" required>
                        @foreach ($sectionTypes as $type)
                            <option value="{{ $type->value }}" {{ old('section_type', $content->section_type?->value) === $type->value ? 'selected' : '' }}>
                                {{ $type->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="title">Nama Sesi / Judul</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $content->title) }}" required>
                </div>
                <div class="field">
                    <label for="subtitle">Subjudul (contoh: Minggu · 09:00)</label>
                    <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $content->subtitle) }}">
                </div>
            </div>

            <div class="field">
                <label for="body">Ruangan / Keterangan Detail</label>
                <textarea id="body" name="body">{{ old('body', $content->body) }}</textarea>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="media_url">Tautan Media (Opsional)</label>
                    <input type="url" id="media_url" name="media_url" value="{{ old('media_url', $content->media_url) }}">
                </div>
                <div class="field">
                    <label for="display_order">Urutan Tampil</label>
                    <input type="number" id="display_order" name="display_order" value="{{ old('display_order', $content->display_order ?? 1) }}" min="0" required>
                </div>
            </div>

            <div class="field">
                <label for="image">Gambar Pendukung (Opsional)</label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
            </div>

            <label class="checkbox-field">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $content->is_active ?? true) ? 'checked' : '' }}>
                <span>Aktif ditampilkan</span>
            </label>

            <div class="actions-cell">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.worship-contents.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
