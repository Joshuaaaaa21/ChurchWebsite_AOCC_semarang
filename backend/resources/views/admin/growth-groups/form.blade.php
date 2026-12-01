@extends('admin.layouts.app')

@section('title', ($growthGroup->exists ? 'Ubah' : 'Tambah').' Komsel — Admin AOCC')
@section('page_title', ($growthGroup->exists ? 'Ubah' : 'Tambah').' Kelompok Komsel')

@section('content')
    <div class="card">
        <form
            method="POST"
            action="{{ $growthGroup->exists ? route('admin.growth-groups.update', $growthGroup) : route('admin.growth-groups.store') }}"
            enctype="multipart/form-data"
            class="form-grid"
        >
            @csrf
            @if ($growthGroup->exists)
                @method('PUT')
            @endif

            <div class="form-row-2">
                <div class="field">
                    <label for="name">Nama Kelompok</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $growthGroup->name) }}" required>
                </div>
                <div class="field">
                    <label for="slug">Slug URL</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $growthGroup->slug) }}" placeholder="youth, profesional-muda, keluarga" required>
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="tagline">Tagline (Opsional)</label>
                    <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $growthGroup->tagline) }}">
                </div>
                <div class="field">
                    <label for="schedule_label">Label Jadwal</label>
                    <input type="text" id="schedule_label" name="schedule_label" value="{{ old('schedule_label', $growthGroup->schedule_label) }}">
                </div>
            </div>

            <div class="field">
                <label for="description">Deskripsi Komunitas</label>
                <textarea id="description" name="description" required>{{ old('description', $growthGroup->description) }}</textarea>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="photo">Foto Utama</label>
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
                    @if ($growthGroup->photo_path)
                        <img src="{{ $growthGroup->photoUrl() }}" alt="{{ $growthGroup->name }}" class="thumb-preview">
                    @endif
                </div>
                <div class="field">
                    <label for="display_order">Urutan Tampil</label>
                    <input type="number" id="display_order" name="display_order" value="{{ old('display_order', $growthGroup->display_order ?? 1) }}" min="0" required>
                </div>
            </div>

            <label class="checkbox-field">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $growthGroup->is_active ?? true) ? 'checked' : '' }}>
                <span>Aktif ditampilkan</span>
            </label>

            <div class="actions-cell">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.growth-groups.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
