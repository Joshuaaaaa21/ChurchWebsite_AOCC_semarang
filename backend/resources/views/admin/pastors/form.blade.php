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

            <div class="form-section-box">
                <div class="field">
                    <label for="photo">Unggah Foto Baru (Langsung Jadi Foto Utama)</label>
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" data-max-bytes="5242880">
                    <span class="field-hint" data-upload-feedback>
                        Format yang didukung: <strong>JPG, PNG, atau WebP</strong> · Ukuran maksimal: <strong>5 MB</strong> (disarankan foto vertikal/potret agar wajah tampil utuh).
                    </span>
                    <div class="upload-preview-grid" data-upload-preview hidden></div>
                </div>

                @if ($pastor->photo_path)
                    <div style="margin-top:12px;">
                        <span class="field-hint" style="display:block;margin-bottom:6px;">Foto aktif saat ini (tampil utuh tanpa terpotong):</span>
                        <img src="{{ $pastor->photoUrl() }}" alt="{{ $pastor->name }}" class="thumb-preview thumb-portrait-lg">
                    </div>
                @endif

                <div style="margin-top:14px;">
                    <label class="checkbox-field">
                        <input type="hidden" name="use_photo" value="0">
                        <input type="checkbox" name="use_photo" value="1" {{ old('use_photo', $pastor->use_photo ?? true) ? 'checked' : '' }}>
                        <span>Gunakan foto gembala di website utama (hapus centang jika ingin menampilkan placeholder sementara)</span>
                    </label>
                </div>

                <div style="margin-top:18px;padding-top:16px;border-top:1px solid var(--border);">
                    @include('admin.components.gallery-manager', [
                        'id' => 'pastorGallery',
                        'title' => 'Koleksi Foto Gembala (Checklist "Pakai Foto Ini" untuk Ganti Cepat)',
                        'hint' => 'Format: JPG, PNG, atau WebP · Ukuran maksimal: 5 MB per foto. Pilih radio "Pakai Foto Ini" untuk mengganti foto aktif di website tanpa perlu upload ulang.',
                        'items' => $pastor->galleryPhotoItems(),
                        'allowPrimarySelect' => true,
                        'primaryFieldName' => 'selected_photo',
                        'primaryValue' => $pastor->photo_path,
                        'primaryLabel' => 'Pakai Foto Ini',
                        'portrait' => true,
                        'uploadLabel' => 'Tambah Stok Foto Lain ke Koleksi (Opsional)',
                    ])
                </div>
            </div>

            <div class="field">
                <label for="photo_alt">Teks Alternatif Foto (Alt)</label>
                <input type="text" id="photo_alt" name="photo_alt" value="{{ old('photo_alt', $pastor->photo_alt) }}" placeholder="Contoh: Gembala AOCC Semarang — Pdt. Henoch Edi">
            </div>

            <label class="checkbox-field">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $pastor->is_active ?? true) ? 'checked' : '' }}>
                <span>Aktif ditampilkan di website</span>
            </label>

            <div class="actions-cell">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.pastors.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
