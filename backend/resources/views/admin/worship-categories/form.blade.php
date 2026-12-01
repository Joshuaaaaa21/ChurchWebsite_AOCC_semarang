@extends('admin.layouts.app')

@section('title', ($category->exists ? 'Ubah' : 'Tambah').' Kategori Ibadah — Admin AOCC')
@section('page_title', ($category->exists ? 'Ubah' : 'Tambah').' Kategori Ibadah')

@section('content')
    <div class="card">
        <form
            method="POST"
            action="{{ $category->exists ? route('admin.worship-categories.update', $category) : route('admin.worship-categories.store') }}"
            enctype="multipart/form-data"
            class="form-grid"
        >
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif

            <div class="form-row-2">
                <div class="field">
                    <label for="name">Nama Kategori</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                </div>
                <div class="field">
                    <label for="slug">Slug URL</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" placeholder="kids, teens, youth, raya" required>
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="tagline">Tagline / Usia</label>
                    <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $category->tagline) }}">
                </div>
                <div class="field">
                    <label for="schedule_label">Label Jadwal Singkat</label>
                    <input type="text" id="schedule_label" name="schedule_label" value="{{ old('schedule_label', $category->schedule_label) }}">
                </div>
            </div>

            <div class="field">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="hero_image">Gambar Banner (Opsional)</label>
                    <input type="file" id="hero_image" name="hero_image" accept="image/jpeg,image/png,image/webp">
                    <span class="field-hint">Tampil sebagai banner kecil di bagian atas kartu Ibadah, dan ukuran penuh di pop-up saat diklik.</span>
                    @if ($category->hero_image_path)
                        <img src="{{ $category->heroImageUrl() }}" alt="{{ $category->name }}" class="thumb-preview" style="margin-top:8px;">
                        <label class="checkbox-field" style="margin-top:6px;">
                            <input type="checkbox" name="remove_hero_image" value="1">
                            <span>Hapus gambar banner saat ini</span>
                        </label>
                    @endif
                </div>
                <div class="field">
                    <label for="display_order">Urutan Tampil</label>
                    <input type="number" id="display_order" name="display_order" value="{{ old('display_order', $category->display_order ?? 1) }}" min="0" required>
                </div>
            </div>

            <label class="checkbox-field">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
                <span>Aktif ditampilkan</span>
            </label>

            <div class="actions-cell">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.worship-categories.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
