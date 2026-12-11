@extends('admin.layouts.app')

@section('title', ($category->exists ? 'Ubah' : 'Tambah').' Ibadah & Jadwal — Admin AOCC')
@section('page_title', ($category->exists ? 'Ubah' : 'Tambah').' Ibadah & Jadwal')

@section('content')
    <div class="info-banner">
        <strong>Semua pengaturan Ibadah tergabung di sini:</strong> informasi kartu depan, banner atas kartu, galeri foto kegiatan (di pop-up), kontak WhatsApp, serta daftar jadwal sesi ibadah.
    </div>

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
            <input type="hidden" name="sessions_submitted" value="1">

            {{-- Bagian 1: Informasi Ibadah --}}
            <div class="form-section-box">
                <h2 class="form-section-title">1. Informasi Kartu Ibadah</h2>
                <p class="field-hint" style="margin:0 0 14px;">Ditampilkan di kartu Section 02 Ibadah pada halaman utama.</p>

                <div class="form-grid" style="max-width:100%;">
                    <div class="form-row-2">
                        <div class="field">
                            <label for="name">Nama Ibadah</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" placeholder="Contoh: Youth Service" required>
                        </div>
                        <div class="field">
                            <label for="tagline">Usia / Keterangan Singkat</label>
                            <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $category->tagline) }}" placeholder="Contoh: Usia 18–30 tahun">
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="field">
                            <label for="display_order">Urutan Tampil Kartu</label>
                            <input type="number" id="display_order" name="display_order" value="{{ old('display_order', $category->display_order ?? 1) }}" min="0" required>
                        </div>
                        <div class="field">
                            <label for="slug">Kode URL (Opsional — Otomatis jika dikosongkan)</label>
                            <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" placeholder="otomatis dari nama ibadah">
                        </div>
                    </div>

                    <div class="field">
                        <label for="description">Deskripsi Ibadah (Opsional)</label>
                        <textarea id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
                    </div>

                    <div class="form-row-2">
                        <div class="field">
                            <label for="contact_person_id">Narahubung WhatsApp (Pilih dari Daftar)</label>
                            <select id="contact_person_id" name="contact_person_id">
                                <option value="">Gunakan WhatsApp default gereja (082226604645)</option>
                                @foreach ($contacts as $contact)
                                    <option value="{{ $contact->id }}" {{ (int) old('contact_person_id', $category->contact_person_id) === $contact->id ? 'selected' : '' }}>
                                        {{ $contact->name }} ({{ $contact->whatsapp_number }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="whatsapp_number">Atau Tulis Nomor WhatsApp Khusus (Opsional)</label>
                            <input type="text" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $category->whatsapp_number) }}" placeholder="Contoh: 082226604645">
                            <span class="field-hint">Tampil sebagai tombol ikon WhatsApp pada ibadah ini.</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian 2: Banner & Galeri Foto Kegiatan --}}
            <div class="form-section-box">
                <h2 class="form-section-title">2. Banner &amp; Galeri Foto Kegiatan</h2>
                <p class="field-hint" style="margin:0 0 14px;">Banner tampil kecil di bagian atas kartu Ibadah, sedangkan Banner + Galeri Foto tampil penuh sebagai carousel saat pop-up dibuka.</p>

                <div class="field">
                    <label for="hero_image">Gambar Banner Utama (Opsional)</label>
                    <input type="file" id="hero_image" name="hero_image" accept="image/jpeg,image/png,image/webp" data-max-bytes="5242880">
                    <span class="field-hint" data-upload-feedback>Format yang didukung: <strong>JPG, PNG, atau WebP</strong> · Ukuran maksimal: <strong>5 MB</strong>.</span>
                    <div class="upload-preview-grid" data-upload-preview hidden></div>
                    @if ($category->hero_image_path)
                        <img src="{{ $category->heroImageUrl() }}" alt="{{ $category->name }}" class="thumb-preview" style="margin-top:8px;">
                        <label class="checkbox-field" style="margin-top:6px;">
                            <input type="checkbox" name="remove_hero_image" value="1">
                            <span>Hapus gambar banner saat ini</span>
                        </label>
                    @endif
                </div>

                <div style="margin-top:18px;padding-top:16px;border-top:1px solid var(--border);">
                    @include('admin.components.gallery-manager', [
                        'id' => 'worshipGallery',
                        'title' => 'Galeri Foto Kegiatan Ibadah (Contoh: Dokumentasi Youth Service)',
                        'hint' => 'Format: JPG, PNG, atau WebP · Ukuran maksimal: 5 MB per foto. Pilih "Pakai Jadi Banner Utama" untuk menampilkan foto di kartu depan, atur urutan dengan ← / →, atau centang "Hapus".',
                        'items' => $category->galleryItems(),
                        'allowPrimarySelect' => true,
                        'primaryFieldName' => 'selected_hero_image',
                        'primaryValue' => $category->hero_image_path,
                        'primaryLabel' => 'Pakai Jadi Banner Utama',
                        'uploadLabel' => 'Upload Foto Kegiatan (Bisa Pilih Beberapa Foto Sekaligus)',
                    ])
                </div>
            </div>

            {{-- Bagian 3: Jadwal & Sesi Ibadah (Merged!) --}}
            <div class="form-section-box">
                <h2 class="form-section-title">3. Daftar Jadwal &amp; Sesi Ibadah</h2>
                <p class="field-hint" style="margin:0 0 12px;">Jadwal pertama otomatis tampil di kartu depan (Hari, Jam, Lokasi), dan semua sesi tampil lengkap di pop-up saat kartu diklik.</p>

                @php
                    $editableSessions = old('sessions', $scheduleRows);
                    if (! is_array($editableSessions) || count($editableSessions) === 0) {
                        $editableSessions = [['id' => null, 'title' => '', 'day' => 'Minggu', 'time' => '09:00', 'room' => 'Ruang Ibadah']];
                    }
                @endphp

                <div class="repeater-list" id="worshipSessionsRepeater">
                    @foreach ($editableSessions as $idx => $session)
                        <div class="repeater-row" data-session-row>
                            <input type="hidden" name="sessions[{{ $idx }}][id]" value="{{ $session['id'] ?? '' }}">
                            <div class="repeater-row-fields is-4col">
                                <div class="field">
                                    <label>Nama Sesi</label>
                                    <input type="text" name="sessions[{{ $idx }}][title]" value="{{ $session['title'] ?? '' }}" placeholder="Contoh: Ibadah Raya 1">
                                </div>
                                <div class="field">
                                    <label>Hari</label>
                                    <input type="text" name="sessions[{{ $idx }}][day]" value="{{ $session['day'] ?? '' }}" placeholder="Contoh: Minggu">
                                </div>
                                <div class="field">
                                    <label>Jam</label>
                                    <input type="text" name="sessions[{{ $idx }}][time]" value="{{ $session['time'] ?? '' }}" placeholder="Contoh: 09:00">
                                </div>
                                <div class="field">
                                    <label>Ruangan / Lokasi</label>
                                    <input type="text" name="sessions[{{ $idx }}][room]" value="{{ $session['room'] ?? '' }}" placeholder="Contoh: Ruang Serbaguna">
                                </div>
                            </div>
                            <div class="repeater-row-actions">
                                <button type="button" class="btn btn-secondary btn-sm" data-session-up aria-label="Pindah ke atas">&uarr;</button>
                                <button type="button" class="btn btn-secondary btn-sm" data-session-down aria-label="Pindah ke bawah">&darr;</button>
                                <button type="button" class="btn btn-danger btn-sm" data-session-remove>Hapus Sesi</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top:10px;">
                    <button type="button" class="btn btn-secondary btn-sm" id="addSessionRowBtn">+ Tambah Jadwal Sesi</button>
                </div>
            </div>

            <label class="checkbox-field">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
                <span>Aktif ditampilkan di website</span>
            </label>

            <div class="actions-cell">
                <button type="submit" class="btn btn-primary">Simpan Ibadah &amp; Jadwal</button>
                <a href="{{ route('admin.worship-categories.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const container = document.getElementById('worshipSessionsRepeater');
            const addBtn = document.getElementById('addSessionRowBtn');
            if (!container || !addBtn) return;

            const reindex = () => {
                container.querySelectorAll('[data-session-row]').forEach((row, idx) => {
                    const hiddenId = row.querySelector('input[type="hidden"]');
                    const textInputs = row.querySelectorAll('input[type="text"]');
                    if (hiddenId) hiddenId.name = `sessions[${idx}][id]`;
                    if (textInputs[0]) textInputs[0].name = `sessions[${idx}][title]`;
                    if (textInputs[1]) textInputs[1].name = `sessions[${idx}][day]`;
                    if (textInputs[2]) textInputs[2].name = `sessions[${idx}][time]`;
                    if (textInputs[3]) textInputs[3].name = `sessions[${idx}][room]`;
                });
            };

            const bindRow = (row) => {
                row.querySelector('[data-session-up]')?.addEventListener('click', () => {
                    const prev = row.previousElementSibling;
                    if (prev) {
                        container.insertBefore(row, prev);
                        reindex();
                    }
                });
                row.querySelector('[data-session-down]')?.addEventListener('click', () => {
                    const next = row.nextElementSibling;
                    if (next) {
                        container.insertBefore(next, row);
                        reindex();
                    }
                });
                row.querySelector('[data-session-remove]')?.addEventListener('click', () => {
                    if (container.querySelectorAll('[data-session-row]').length <= 1) {
                        row.querySelectorAll('input').forEach((input) => { input.value = ''; });
                        return;
                    }
                    row.remove();
                    reindex();
                });
            };

            container.querySelectorAll('[data-session-row]').forEach(bindRow);

            addBtn.addEventListener('click', () => {
                const row = document.createElement('div');
                row.className = 'repeater-row';
                row.setAttribute('data-session-row', '');
                row.innerHTML = `
                    <input type="hidden" value="">
                    <div class="repeater-row-fields is-4col">
                        <div class="field">
                            <label>Nama Sesi</label>
                            <input type="text" placeholder="Contoh: Ibadah Raya 2">
                        </div>
                        <div class="field">
                            <label>Hari</label>
                            <input type="text" placeholder="Contoh: Minggu">
                        </div>
                        <div class="field">
                            <label>Jam</label>
                            <input type="text" placeholder="Contoh: 09:00">
                        </div>
                        <div class="field">
                            <label>Ruangan / Lokasi</label>
                            <input type="text" placeholder="Contoh: Ruang Ibadah Utama">
                        </div>
                    </div>
                    <div class="repeater-row-actions">
                        <button type="button" class="btn btn-secondary btn-sm" data-session-up aria-label="Pindah ke atas">&uarr;</button>
                        <button type="button" class="btn btn-secondary btn-sm" data-session-down aria-label="Pindah ke bawah">&darr;</button>
                        <button type="button" class="btn btn-danger btn-sm" data-session-remove>Hapus Sesi</button>
                    </div>
                `;
                container.appendChild(row);
                bindRow(row);
                reindex();
                row.querySelector('input[type="text"]')?.focus();
            });
        })();
    </script>
@endsection
