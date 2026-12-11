@extends('admin.layouts.app')

@section('title', 'Ubah Konten Situs — Admin AOCC')
@section('page_title', 'Ubah Konten: '.$siteContent->label)

@section('content')
    <div class="card">
        <form method="POST" action="{{ route('admin.site-contents.update', $siteContent) }}" enctype="multipart/form-data" class="form-grid">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="label">Nama / Label Bagian</label>
                <input type="text" id="label" name="label" value="{{ old('label', $siteContent->label) }}" required>
                <span class="field-hint">Nama ini hanya sebagai penanda agar mudah dikenali di panel admin.</span>
            </div>

            @if ($siteContent->content_type === \App\Enums\SiteContentType::List)
                @php
                    $editableRows = old('items', $listRows);
                    if (! is_array($editableRows) || count($editableRows) === 0) {
                        $editableRows = [['label' => '', 'text' => '']];
                    }
                @endphp
                <div class="field">
                    <label>Daftar Poin (Tanpa Kode)</label>
                    <span class="field-hint">Isi kolom <strong>Judul Poin</strong> dan <strong>Penjelasan</strong> untuk setiap baris. Klik tombol <strong>+ Tambah Poin</strong> untuk menambah baris baru.</span>

                    <div class="repeater-list" id="siteContentRepeater">
                        @foreach ($editableRows as $idx => $row)
                            <div class="repeater-row" data-repeater-row>
                                <div class="repeater-row-fields">
                                    <div class="field">
                                        <label>Judul Poin</label>
                                        <input type="text" name="items[{{ $idx }}][label]" value="{{ $row['label'] ?? '' }}" placeholder="Contoh: BIBLE / Pemuridan" required>
                                    </div>
                                    <div class="field">
                                        <label>Penjelasan</label>
                                        <input type="text" name="items[{{ $idx }}][text]" value="{{ $row['text'] ?? '' }}" placeholder="Tulis isi penjelasan poin ini..." required>
                                    </div>
                                </div>
                                <div class="repeater-row-actions">
                                    <button type="button" class="btn btn-secondary btn-sm" data-row-up aria-label="Pindah ke atas">&uarr;</button>
                                    <button type="button" class="btn btn-secondary btn-sm" data-row-down aria-label="Pindah ke bawah">&darr;</button>
                                    <button type="button" class="btn btn-danger btn-sm" data-row-remove>Hapus</button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="margin-top:10px;">
                        <button type="button" class="btn btn-secondary btn-sm" id="addRepeaterRowBtn">+ Tambah Poin Baru</button>
                    </div>
                </div>
            @elseif ($siteContent->content_type === \App\Enums\SiteContentType::Image)
                @php
                    $rawImage = trim((string) $siteContent->content_value);
                    $previewUrl = str_starts_with($rawImage, 'uploads/')
                        ? '/media/'.$rawImage
                        : ($rawImage !== '' ? '/'.ltrim($rawImage, '/') : null);
                @endphp
                <div class="field">
                    <label for="image">Unggah Gambar Baru</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-max-bytes="5242880">
                    <span class="field-hint" data-upload-feedback>Format yang didukung: <strong>JPG, PNG, atau WebP</strong> · Ukuran maksimal: <strong>5 MB</strong> (otomatis dioptimalkan ke WebP).</span>
                    <div class="upload-preview-grid" data-upload-preview hidden></div>
                    @if ($siteContent->content_key === 'hero_background_image')
                        <span class="field-hint">Animasi pembuka latar belakang Hero akan tetap berjalan otomatis meski foto background utama diganti kapan saja.</span>
                    @endif
                    @if ($previewUrl)
                        <div style="margin-top:10px;">
                            <span class="field-hint" style="display:block;margin-bottom:6px;">Gambar yang tampil saat ini:</span>
                            <img src="{{ $previewUrl }}" alt="{{ $siteContent->label }}" class="thumb-preview" style="max-width:320px;max-height:180px;">
                        </div>
                    @endif
                </div>
            @elseif ($siteContent->content_type === \App\Enums\SiteContentType::Text)
                <div class="field">
                    <label for="content_value">Isi Teks</label>
                    <input type="text" id="content_value" name="content_value" value="{{ old('content_value', $siteContent->content_value) }}">
                </div>
            @elseif ($siteContent->content_type === \App\Enums\SiteContentType::Email)
                <div class="field">
                    <label for="content_value">Alamat Email</label>
                    <input type="email" id="content_value" name="content_value" value="{{ old('content_value', $siteContent->content_value) }}">
                </div>
            @elseif ($siteContent->content_type === \App\Enums\SiteContentType::Url)
                <div class="field">
                    <label for="content_value">Tautan URL</label>
                    <input type="url" id="content_value" name="content_value" value="{{ old('content_value', $siteContent->content_value) }}" placeholder="https://...">
                </div>
            @else
                <div class="field">
                    <label for="content_value">Isi Paragraf</label>
                    <textarea id="content_value" name="content_value" rows="6">{{ old('content_value', $siteContent->content_value) }}</textarea>
                    @if ($siteContent->content_key === 'hero_subtitle')
                        <span class="field-hint">Bagian <strong>Sub Text Hero</strong> ini terhubung otomatis dengan animasi opening dan tampilan Hero. Aman diubah teksnya kapan saja tanpa menyebabkan error pada animasi.</span>
                    @endif
                </div>
            @endif

            <div class="actions-cell">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.site-contents.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>

    @if ($siteContent->content_type === \App\Enums\SiteContentType::List)
        <script>
            (function () {
                const container = document.getElementById('siteContentRepeater');
                const addBtn = document.getElementById('addRepeaterRowBtn');
                if (!container || !addBtn) return;

                const reindex = () => {
                    container.querySelectorAll('[data-repeater-row]').forEach((row, idx) => {
                        const inputs = row.querySelectorAll('input');
                        if (inputs[0]) inputs[0].name = `items[${idx}][label]`;
                        if (inputs[1]) inputs[1].name = `items[${idx}][text]`;
                    });
                };

                const bindRow = (row) => {
                    row.querySelector('[data-row-up]')?.addEventListener('click', () => {
                        const prev = row.previousElementSibling;
                        if (prev) {
                            container.insertBefore(row, prev);
                            reindex();
                        }
                    });
                    row.querySelector('[data-row-down]')?.addEventListener('click', () => {
                        const next = row.nextElementSibling;
                        if (next) {
                            container.insertBefore(next, row);
                            reindex();
                        }
                    });
                    row.querySelector('[data-row-remove]')?.addEventListener('click', () => {
                        if (container.querySelectorAll('[data-repeater-row]').length <= 1) {
                            row.querySelectorAll('input').forEach((input) => { input.value = ''; });
                            return;
                        }
                        row.remove();
                        reindex();
                    });
                };

                container.querySelectorAll('[data-repeater-row]').forEach(bindRow);

                addBtn.addEventListener('click', () => {
                    const row = document.createElement('div');
                    row.className = 'repeater-row';
                    row.setAttribute('data-repeater-row', '');
                    row.innerHTML = `
                        <div class="repeater-row-fields">
                            <div class="field">
                                <label>Judul Poin</label>
                                <input type="text" placeholder="Contoh: BIBLE / Pemuridan" required>
                            </div>
                            <div class="field">
                                <label>Penjelasan</label>
                                <input type="text" placeholder="Tulis isi penjelasan poin ini..." required>
                            </div>
                        </div>
                        <div class="repeater-row-actions">
                            <button type="button" class="btn btn-secondary btn-sm" data-row-up aria-label="Pindah ke atas">&uarr;</button>
                            <button type="button" class="btn btn-secondary btn-sm" data-row-down aria-label="Pindah ke bawah">&darr;</button>
                            <button type="button" class="btn btn-danger btn-sm" data-row-remove>Hapus</button>
                        </div>
                    `;
                    container.appendChild(row);
                    bindRow(row);
                    reindex();
                    row.querySelector('input')?.focus();
                });
            })();
        </script>
    @endif
@endsection
