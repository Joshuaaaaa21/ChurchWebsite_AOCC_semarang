@extends('admin.layouts.app')

@section('title', ($pastor->exists ? 'Ubah' : 'Tambah').' Gembala — Admin AOCC')
@section('page_title', ($pastor->exists ? 'Ubah' : 'Tambah').' Gembala')

@section('content')
    <div class="card">
        <form
            method="POST"
            action="{{ $pastor->exists ? route('admin.pastors.update', $pastor) : route('admin.pastors.store') }}"
            enctype="multipart/form-data"
            class="form-grid"
        >
            @csrf
            @if ($pastor->exists)
                @method('PUT')
            @endif

            <div class="form-row-2">
                <div class="field">
                    <label for="name">Nama Gembala</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $pastor->name) }}" required>
                </div>
                <div class="field">
                    <label for="role_title">Jabatan</label>
                    <input type="text" id="role_title" name="role_title" value="{{ old('role_title', $pastor->role_title) }}" required>
                </div>
            </div>

            <div class="field">
                <label for="bio">Profil Singkat</label>
                <textarea id="bio" name="bio">{{ old('bio', $pastor->bio) }}</textarea>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="photo">Foto Gembala</label>
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
                    @if ($pastor->photo_path)
                        <img src="{{ $pastor->photoUrl() }}" alt="{{ $pastor->name }}" class="thumb-preview">
                    @endif
                </div>
                <div class="field">
                    <label for="photo_alt">Teks Alternatif Foto (Alt)</label>
                    <input type="text" id="photo_alt" name="photo_alt" value="{{ old('photo_alt', $pastor->photo_alt) }}">
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="display_order">Urutan Tampil</label>
                    <input type="number" id="display_order" name="display_order" value="{{ old('display_order', $pastor->display_order ?? 1) }}" min="0" required>
                </div>
                <div class="field" style="justify-content:flex-end;">
                    <label class="checkbox-field">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $pastor->is_active ?? true) ? 'checked' : '' }}>
                        <span>Aktif ditampilkan</span>
                    </label>
                </div>
            </div>

            <div class="actions-cell">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.pastors.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
