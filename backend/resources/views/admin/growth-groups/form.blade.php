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
                    <label for="slug">Kode URL (Opsional — Otomatis)</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $growthGroup->slug) }}" placeholder="youth, profesional-muda, keluarga">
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
                    <label for="contact_person_id">Narahubung WhatsApp (Pilih dari Daftar)</label>
                    <select id="contact_person_id" name="contact_person_id">
                        <option value="">Gunakan WhatsApp default gereja (082226604645)</option>
                        @foreach ($contacts as $contact)
                            <option value="{{ $contact->id }}" {{ (int) old('contact_person_id', $growthGroup->contact_person_id) === $contact->id ? 'selected' : '' }}>
                                {{ $contact->name }} ({{ $contact->whatsapp_number }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="whatsapp_number">Atau Nomor WhatsApp Khusus (Opsional)</label>
                    <input type="text" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $growthGroup->whatsapp_number) }}" placeholder="Contoh: 082226604645">
                    <span class="field-hint">Tampil sebagai tombol WhatsApp pada pop-up kelompok komsel ini.</span>
                </div>
            </div>

            <div class="form-section-box">
                <h2 class="form-section-title">Foto Utama &amp; Galeri Carousel Komsel</h2>
                <p class="field-hint" style="margin:0 0 12px;">Foto di bawah tampil pada carousel pop-up Section 03 Beranda. Anda bisa menambah, mengurutkan, memilih foto utama, atau menghapus foto dengan aman.</p>

                <div class="field">
                    <label for="photo">Unggah Foto Utama Baru (Opsional)</label>
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" data-max-bytes="5242880">
                    <span class="field-hint" data-upload-feedback>Format: <strong>JPG, PNG, atau WebP</strong> · Ukuran maksimal: <strong>5 MB</strong>.</span>
                    <div class="upload-preview-grid" data-upload-preview hidden></div>
                </div>

                <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border);">
                    @include('admin.components.gallery-manager', [
                        'id' => 'growthGroupGallery',
                        'title' => 'Daftar Foto Galeri Komsel',
                        'hint' => 'Format: JPG, PNG, atau WebP · Ukuran maksimal: 5 MB per foto. Klik ← / → untuk mengatur urutan slide carousel, pilih "Foto Utama" atau centang "Hapus".',
                        'items' => $growthGroup->galleryItems(),
                        'allowPrimarySelect' => true,
                        'primaryFieldName' => 'selected_photo',
                        'primaryValue' => $growthGroup->photo_path,
                        'primaryLabel' => 'Foto Utama',
                        'uploadLabel' => 'Tambah Foto ke Galeri Carousel (Bisa Pilih Beberapa)',
                    ])
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="display_order">Urutan Tampil</label>
                    <input type="number" id="display_order" name="display_order" value="{{ old('display_order', $growthGroup->display_order ?? 1) }}" min="0" required>
                </div>
                <div class="field" style="justify-content:flex-end;">
                    <label class="checkbox-field">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $growthGroup->is_active ?? true) ? 'checked' : '' }}>
                        <span>Aktif ditampilkan</span>
                    </label>
                </div>
            </div>

            <div class="actions-cell">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.growth-groups.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
