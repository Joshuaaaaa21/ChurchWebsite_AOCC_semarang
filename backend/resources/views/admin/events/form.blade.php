@extends('admin.layouts.app')

@section('title', ($event->exists ? 'Ubah' : 'Tambah').' Acara — Admin AOCC')
@section('page_title', ($event->exists ? 'Ubah' : 'Tambah').' Acara Gereja')

@section('content')
    <div class="card">
        <form
            method="POST"
            action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}"
            enctype="multipart/form-data"
            class="form-grid"
        >
            @csrf
            @if ($event->exists)
                @method('PUT')
            @endif

            <div class="form-row-2">
                <div class="field">
                    <label for="title">Judul Acara</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $event->title) }}" required>
                </div>
                <div class="field">
                    <label for="slug">Kode URL (Opsional)</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $event->slug) }}" placeholder="otomatis jika dikosongkan">
                </div>
            </div>

            <div class="field">
                <label for="short_description">Ringkasan Kartu (Maks. 300 karakter)</label>
                <input type="text" id="short_description" name="short_description" value="{{ old('short_description', $event->short_description) }}" required>
            </div>

            <div class="field">
                <label for="description">Deskripsi Lengkap Pop-up</label>
                <textarea id="description" name="description" required>{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="venue_name">Nama Tempat / Ruangan</label>
                    <input type="text" id="venue_name" name="venue_name" value="{{ old('venue_name', $event->venue_name) }}" required>
                </div>
                <div class="field">
                    <label for="address">Alamat Lengkap</label>
                    <input type="text" id="address" name="address" value="{{ old('address', $event->address) }}" required>
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="starts_at">Waktu Mulai</label>
                    <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" required>
                </div>
                <div class="field">
                    <label for="ends_at">Waktu Selesai (Opsional)</label>
                    <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}">
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="external_url">Tautan CTA (URL https:// atau #pendaftaran)</label>
                    <input type="text" id="external_url" name="external_url" value="{{ old('external_url', $event->external_url ?? '#pendaftaran') }}">
                </div>
                <div class="field">
                    <label for="external_link_label">Teks Tombol CTA</label>
                    <input type="text" id="external_link_label" name="external_link_label" value="{{ old('external_link_label', $event->external_link_label ?? 'Daftar Sebagai Anggota AOCC Semarang') }}">
                </div>
            </div>

            <div class="field">
                <label for="contact_person_id">Narahubung Acara</label>
                <select id="contact_person_id" name="contact_person_id">
                    <option value="">Default Sekretariat AOCC (082226604645)</option>
                    @foreach ($contacts as $contact)
                        <option value="{{ $contact->id }}" {{ (int) old('contact_person_id', $event->contact_person_id) === $contact->id ? 'selected' : '' }}>
                            {{ $contact->name }} ({{ $contact->whatsapp_number }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-section-box">
                <h2 class="form-section-title">Thumbnail Utama &amp; Galeri Foto Pop-up Acara</h2>
                <p class="field-hint" style="margin:0 0 12px;">Thumbnail utama pada kartu Acara otomatis tersinkronisasi dengan foto pertama di dalam pop-up. Anda dapat menambah beberapa foto galeri, memilih foto mana yang jadi thumbnail utama, mengurutkan, atau menghapus foto.</p>

                <div class="form-row-2">
                    <div class="field">
                        <label for="thumbnail">Unggah Thumbnail Utama Baru (Opsional)</label>
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/webp" data-max-bytes="5242880">
                        <span class="field-hint" data-upload-feedback>Format: <strong>JPG, PNG, atau WebP</strong> · Ukuran maksimal: <strong>5 MB</strong>.</span>
                        <div class="upload-preview-grid" data-upload-preview hidden></div>
                    </div>
                    <div class="field">
                        <label for="thumbnail_alt">Teks Alternatif Gambar (Alt)</label>
                        <input type="text" id="thumbnail_alt" name="thumbnail_alt" value="{{ old('thumbnail_alt', $event->thumbnail_alt) }}">
                    </div>
                </div>

                <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border);">
                    @include('admin.components.gallery-manager', [
                        'id' => 'eventGallery',
                        'title' => 'Galeri Foto Acara (Tampil di Pop-up)',
                        'hint' => 'Format: JPG, PNG, atau WebP · Ukuran maksimal: 5 MB per foto. Pilih "Jadikan Thumbnail" untuk menyinkronkan foto ke kartu depan, atur urutan dengan ← / →, atau centang "Hapus".',
                        'items' => $event->galleryItems(),
                        'allowPrimarySelect' => true,
                        'primaryFieldName' => 'selected_thumbnail',
                        'primaryValue' => $event->thumbnail_path,
                        'primaryLabel' => 'Jadikan Thumbnail',
                        'uploadLabel' => 'Tambah Foto Galeri Pop-up (Bisa Pilih Beberapa)',
                    ])
                </div>
            </div>

            <label class="checkbox-field">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $event->is_published ?? true) ? 'checked' : '' }}>
                <span>Terbitkan ke website</span>
            </label>

            <div class="actions-cell">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
