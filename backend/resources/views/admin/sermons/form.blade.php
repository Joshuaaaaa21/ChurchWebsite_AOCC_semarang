@extends('admin.layouts.app')

@section('title', ($sermon->exists ? 'Ubah' : 'Tambah').' Khotbah — Admin AOCC')
@section('page_title', ($sermon->exists ? 'Ubah' : 'Tambah').' Khotbah')

@section('content')
    <div class="card">
        <form
            method="POST"
            action="{{ $sermon->exists ? route('admin.sermons.update', $sermon) : route('admin.sermons.store') }}"
            enctype="multipart/form-data"
            class="form-grid"
        >
            @csrf
            @if ($sermon->exists)
                @method('PUT')
            @endif

            <div class="field">
                <label for="title">Judul Khotbah</label>
                <input type="text" id="title" name="title" value="{{ old('title', $sermon->title) }}" required>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="speaker_name">Pembicara</label>
                    <input type="text" id="speaker_name" name="speaker_name" value="{{ old('speaker_name', $sermon->speaker_name) }}" required>
                </div>
                <div class="field">
                    <label for="sermon_date">Tanggal Ibadah</label>
                    <input type="date" id="sermon_date" name="sermon_date" value="{{ old('sermon_date', $sermon->sermon_date?->format('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="sermon_time">Jam (contoh: 17:00)</label>
                    <input type="text" id="sermon_time" name="sermon_time" value="{{ old('sermon_time', $sermon->sermon_time) }}">
                </div>
                <div class="field">
                    <label for="display_order">Urutan Tampil</label>
                    <input type="number" id="display_order" name="display_order" value="{{ old('display_order', $sermon->display_order ?? 1) }}" min="0" required>
                </div>
            </div>

            <div class="field">
                <label for="youtube_url">Tautan YouTube (Video atau Channel)</label>
                <input
                    type="url"
                    id="youtube_url"
                    name="youtube_url"
                    value="{{ old('youtube_url', $sermon->youtube_url) }}"
                    placeholder="https://www.youtube.com/watch?v=... atau https://youtu.be/..."
                    required
                >
                <span class="field-hint">
                    Tempel tautan video YouTube (watch, youtu.be, live, atau shorts) agar <strong>thumbnail YouTube</strong> dan <strong>player embed</strong> otomatis aktif di website.
                </span>

                <div class="yt-preview-box" id="ytPreviewBox" @if (! $sermon->youtube_video_id) hidden @endif>
                    <img
                        id="ytPreviewImg"
                        src="{{ $sermon->youtubeThumbnailUrl() ?? '' }}"
                        alt="Preview Thumbnail YouTube"
                        class="yt-preview-img"
                    >
                    <div class="yt-preview-meta">
                        <span class="badge badge-success" id="ytPreviewBadge">
                            Thumbnail YouTube Aktif
                        </span>
                        <span class="field-hint" id="ytPreviewCaption">
                            @if ($sermon->youtube_video_id)
                                Video ID: <code>{{ $sermon->youtube_video_id }}</code> — otomatis ditampilkan pada kartu &amp; pop-up website.
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <div class="field">
                <label for="thumbnail">Thumbnail Kustom (Opsional — Biarkan Kosong untuk Thumbnail YouTube)</label>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/webp" data-max-bytes="5242880">
                <span class="field-hint" data-upload-feedback>Format: <strong>JPG, PNG, atau WebP</strong> · Ukuran maksimal: <strong>5 MB</strong>. Jika dikosongkan, website otomatis memuat thumbnail resmi dari YouTube.</span>
                <div class="upload-preview-grid" data-upload-preview hidden></div>
                @if ($sermon->hasCustomUploadedThumbnail())
                    <img src="{{ $sermon->thumbnailUrl() }}" alt="{{ $sermon->title }}" class="thumb-preview" style="margin-top:8px;">
                    <label class="checkbox-field" style="margin-top:6px;">
                        <input type="checkbox" name="remove_thumbnail" value="1">
                        <span>Hapus thumbnail kustom (kembali pakai thumbnail otomatis YouTube)</span>
                    </label>
                @endif
            </div>

            <div class="field">
                <label for="summary">Ringkasan / Isi Firman</label>
                <textarea id="summary" name="summary">{{ old('summary', $sermon->summary) }}</textarea>
            </div>

            <label class="checkbox-field">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $sermon->is_published ?? true) ? 'checked' : '' }}>
                <span>Terbitkan ke website</span>
            </label>

            <div class="actions-cell">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.sermons.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const urlInput = document.getElementById('youtube_url');
            const previewBox = document.getElementById('ytPreviewBox');
            const previewImg = document.getElementById('ytPreviewImg');
            const previewCaption = document.getElementById('ytPreviewCaption');

            if (!urlInput || !previewBox || !previewImg || !previewCaption) return;

            const extractYouTubeId = (rawUrl) => {
                if (!rawUrl || typeof rawUrl !== 'string') return null;
                try {
                    const parsed = new URL(rawUrl.trim());
                    const host = parsed.hostname.toLowerCase();
                    if (!['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be'].includes(host)) {
                        return null;
                    }
                    let id = null;
                    if (host === 'youtu.be') {
                        id = parsed.pathname.replace(/^\/+/, '').split('/')[0] || null;
                    } else if (parsed.searchParams.get('v')) {
                        id = parsed.searchParams.get('v');
                    } else {
                        const segs = parsed.pathname.replace(/^\/+/, '').split('/');
                        if (['embed', 'live', 'shorts', 'v'].includes(segs[0])) {
                            id = segs[1] || null;
                        }
                    }
                    return id && /^[A-Za-z0-9_-]{11}$/.test(id) ? id : null;
                } catch (_e) {
                    return null;
                }
            };

            const syncPreview = () => {
                const videoId = extractYouTubeId(urlInput.value);
                if (videoId) {
                    previewImg.src = `https://i.ytimg.com/vi/${videoId}/hqdefault.jpg`;
                    previewCaption.textContent = `Video ID: ${videoId} — thumbnail YouTube akan otomatis tampil di website.`;
                    previewBox.hidden = false;
                } else {
                    previewBox.hidden = true;
                }
            };

            urlInput.addEventListener('input', syncPreview);
            urlInput.addEventListener('change', syncPreview);
            syncPreview();
        })();
    </script>
@endsection
