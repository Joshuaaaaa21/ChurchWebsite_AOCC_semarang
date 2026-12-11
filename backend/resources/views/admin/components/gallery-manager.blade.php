@props([
    'id' => 'galleryManager',
    'title' => 'Galeri Foto',
    'hint' => 'Format yang didukung: JPG, PNG, atau WebP · Ukuran maksimal: 5 MB per foto. Anda dapat memilih foto utama, mengurutkan posisi foto, atau mencentang foto yang ingin dihapus.',
    'items' => [],
    'allowPrimarySelect' => false,
    'primaryFieldName' => 'selected_photo',
    'primaryValue' => null,
    'primaryLabel' => 'Pakai Foto Ini',
    'portrait' => false,
    'uploadLabel' => 'Tambah Foto ke Galeri (Bisa Pilih Lebih dari Satu)',
])

<div class="gallery-manager" data-gallery-manager="{{ $id }}">
    <div class="gallery-manager-head">
        <label for="{{ $id }}_upload" style="font-weight:600;font-size:13.5px;">{{ $title }}</label>
        <p class="field-hint" style="margin:2px 0 0;">{{ $hint }}</p>
    </div>

    <input type="hidden" name="gallery_order_submitted" value="1">

    @if (count($items) > 0)
        <div class="gallery-grid" data-gallery-grid>
            @foreach ($items as $idx => $item)
                <div class="gallery-tile" data-gallery-tile>
                    <input type="hidden" name="gallery_order[]" value="{{ $item['path'] }}">
                    <div class="gallery-tile-media {{ $portrait ? 'is-portrait' : '' }}">
                        <img src="{{ $item['url'] }}" alt="Foto {{ $idx + 1 }}">
                        <span class="gallery-tile-order" data-order-badge>#{{ $idx + 1 }}</span>
                    </div>
                    <div class="gallery-tile-controls">
                        <div class="gallery-move-group">
                            <button type="button" class="btn btn-secondary btn-sm" data-move-prev aria-label="Geser ke kiri">&larr;</button>
                            <button type="button" class="btn btn-secondary btn-sm" data-move-next aria-label="Geser ke kanan">&rarr;</button>
                        </div>

                        @if ($allowPrimarySelect)
                            <label class="gallery-choice-pill">
                                <input
                                    type="radio"
                                    name="{{ $primaryFieldName }}"
                                    value="{{ $item['path'] }}"
                                    {{ $primaryValue === $item['path'] ? 'checked' : '' }}
                                >
                                <span>{{ $primaryLabel }}</span>
                            </label>
                        @endif

                        <label class="gallery-remove-toggle">
                            <input type="checkbox" name="gallery_remove[]" value="{{ $item['path'] }}" data-remove-checkbox>
                            <span>Hapus</span>
                        </label>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="field-hint" style="margin:8px 0 0;padding:12px 14px;border:1px dashed var(--border);border-radius:10px;background:var(--surface-soft);">
            Belum ada foto tersimpan di galeri ini. Unggah satu atau beberapa foto di bawah.
        </p>
    @endif

    <div class="field" style="margin-top:12px;">
        <label for="{{ $id }}_upload">{{ $uploadLabel }}</label>
        <input
            type="file"
            id="{{ $id }}_upload"
            name="gallery_files[]"
            accept="image/jpeg,image/png,image/webp"
            multiple
            data-max-bytes="5242880"
        >
        <span class="field-hint" data-upload-feedback>Format: JPG, PNG, WebP · Ukuran maksimal: <strong>5 MB</strong> per foto (otomatis dikonversi ke WebP yang ringan).</span>
        <div class="upload-preview-grid" data-upload-preview hidden></div>
    </div>
</div>
