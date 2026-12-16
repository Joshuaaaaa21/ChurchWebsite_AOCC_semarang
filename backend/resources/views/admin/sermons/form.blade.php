@extends('admin.layouts.app')

@section('title', ($sermon->exists ? 'Ubah' : 'Tambah').' Khotbah — Admin AOCC')
@section('page_title', ($sermon->exists ? 'Ubah' : 'Tambah').' Khotbah')

@section('content')
    @php
        $notionJsFile = base_path('public/js/notion-editor.js');
        $notionJsVersion = is_file($notionJsFile) ? filemtime($notionJsFile) : 1;
    @endphp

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
                <label for="summaryEditor">Ringkasan / Isi Firman</label>

                <div class="nt-shell" id="notionEditorShell">
                    {{-- Minimalist Modern Top Bar --}}
                    <div class="nt-topbar" role="toolbar" aria-label="Format penulisan isi firman">
                        <div class="nt-topbar-left">
                            <button type="button" class="nt-pill-insert" id="ntInsertTrigger" title="Sisipkan blok atau ketik / di editor">
                                <span aria-hidden="true">+</span> Sisipkan <kbd>/</kbd>
                            </button>

                            <select id="ntBlockSelect" class="nt-block-select" aria-label="Tipe blok">
                                <option value="p">Teks</option>
                                <option value="h1">Heading 1</option>
                                <option value="h2">Heading 2</option>
                                <option value="h3">Heading 3</option>
                                <option value="quote">Kutipan</option>
                                <option value="callout">Callout</option>
                                <option value="todo">To-do List</option>
                                <option value="toggle">Toggle List</option>
                                <option value="bullet">Bullet List</option>
                                <option value="number">Numbered List</option>
                                <option value="code">Code Block</option>
                            </select>

                            <span class="nt-sep" aria-hidden="true"></span>

                            <div class="nt-btn-group">
                                <button type="button" class="nt-icon-btn" data-nt-cmd="bold" title="Tebal (Ctrl+B atau **teks**)"><strong>B</strong></button>
                                <button type="button" class="nt-icon-btn" data-nt-cmd="italic" title="Miring (Ctrl+I atau *teks*)"><em>I</em></button>
                                <button type="button" class="nt-icon-btn" data-nt-cmd="underline" title="Garis Bawah (Ctrl+U)"><u>U</u></button>
                                <button type="button" class="nt-icon-btn" data-nt-cmd="strikeThrough" title="Coret (Ctrl+Shift+S atau ~teks~)"><s>S</s></button>
                                <button type="button" class="nt-icon-btn" data-nt-cmd="code" title="Kode Inline (Ctrl+E atau `teks`)">&lt;/&gt;</button>
                                <button type="button" class="nt-icon-btn" data-nt-cmd="link" title="Tautan (Ctrl+K atau paste URL)">&#128279;</button>
                                <button type="button" class="nt-icon-btn" data-nt-cmd="openColors" title="Warna Teks &amp; Background (Ctrl+Shift+H)">A&#9662;</button>
                            </div>
                        </div>

                        <div class="nt-topbar-right">
                            <button type="button" class="nt-ghost-btn" id="ntGuideToggle" aria-expanded="false" aria-controls="ntGuideDrawer">
                                Panduan Notion
                            </button>
                            <button type="button" class="nt-ghost-btn is-danger" id="ntClearBtn" title="Kosongkan editor">
                                Bersihkan
                            </button>
                        </div>
                    </div>

                    {{-- Collapsible Clean Notion Cheat-Sheet Drawer --}}
                    <div class="nt-guide-drawer" id="ntGuideDrawer" hidden>
                        <div class="nt-guide-grid">
                            <div>
                                <strong>1. Format Teks &amp; Shortcut</strong>
                                <ul>
                                    <li><code>Ctrl+B</code> / <code>**teks**</code> Tebal · <code>Ctrl+I</code> / <code>*teks*</code> Miring</li>
                                    <li><code>Ctrl+U</code> Garis bawah · <code>Ctrl+Shift+S</code> / <code>~teks~</code> Coret</li>
                                    <li><code>Ctrl+E</code> / <code>`kode`</code> Kode · <code>Ctrl+K</code> / paste URL ke blok teks = Link</li>
                                    <li><code>Ctrl+Shift+M</code> Komentar · <code>Ctrl+Shift+E</code> / <code>$$rumus$$</code> Matematika</li>
                                    <li><code>Ctrl+Shift+H</code> Terapkan warna terakhir · Blok teks untuk menu melayang</li>
                                </ul>
                            </div>
                            <div>
                                <strong>2. Markdown Awal Baris</strong>
                                <ul>
                                    <li><code>#</code> <code>##</code> <code>###</code> + Spasi = Heading 1–3</li>
                                    <li><code>-</code> / <code>*</code> / <code>+</code> + Spasi = Bullet · <code>1.</code> + Spasi = Numbered</li>
                                    <li><code>[]</code> + Spasi = To-do · <code>&gt;</code> + Spasi = Toggle</li>
                                    <li><code>"</code> / <code>|</code> + Spasi = Quote · <code>---</code> = Garis Pemisah</li>
                                </ul>
                            </div>
                            <div>
                                <strong>3. Slash (/) &amp; Navigasi Blok</strong>
                                <ul>
                                    <li><code>/callout</code> <code>/code</code> <code>/quote</code> <code>/toggleh1..3</code> <code>/table</code> <code>/2col..5col</code></li>
                                    <li>Warna: <code>/red</code> <code>/blue</code> <code>/yellow bg</code> <code>/default bg</code> · <code>/toc</code> <code>/synced</code> <code>@today</code></li>
                                    <li><code>Enter</code> Blok baru · <code>Shift+Enter</code> Baris baru di dalam blok</li>
                                    <li><code>Tab</code> / <code>Shift+Tab</code> Indent · <code>Ctrl+Shift+↑/↓</code> Geser blok · <code>Ctrl+D</code> Duplikat · <code>/turn callout</code></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- Spacious Editable-From-0 Notion Canvas --}}
                    <div
                        id="summaryEditor"
                        class="nt-canvas"
                        contenteditable="true"
                        role="textbox"
                        aria-multiline="true"
                        aria-label="Ringkasan atau Isi Firman"
                        data-placeholder="Mulai mengetik isi firman di sini, atau ketik '/' untuk perintah blok (Callout, Heading, Tabel, Warna, Kolom)..."
                    >{!! $initialSummaryHtml ?: '<p><br></p>' !!}</div>

                    {{-- Floating Selection Bubble Toolbar --}}
                    <div class="nt-bubble" id="ntBubbleMenu" role="toolbar" aria-label="Format teks terpilih" hidden>
                        <button type="button" class="nt-bubble-btn" data-nt-cmd="turn" data-nt-val="h2" title="Ubah jadi Heading 2">H2</button>
                        <button type="button" class="nt-bubble-btn" data-nt-cmd="turn" data-nt-val="quote" title="Ubah jadi Quote">&#10077;</button>
                        <span class="nt-bubble-sep"></span>
                        <button type="button" class="nt-bubble-btn" data-nt-cmd="bold" title="Bold (Ctrl+B)"><strong>B</strong></button>
                        <button type="button" class="nt-bubble-btn" data-nt-cmd="italic" title="Italic (Ctrl+I)"><em>I</em></button>
                        <button type="button" class="nt-bubble-btn" data-nt-cmd="underline" title="Underline (Ctrl+U)"><u>U</u></button>
                        <button type="button" class="nt-bubble-btn" data-nt-cmd="strikeThrough" title="Strikethrough (Ctrl+Shift+S)"><s>S</s></button>
                        <button type="button" class="nt-bubble-btn" data-nt-cmd="code" title="Inline Code (Ctrl+E)">&lt;/&gt;</button>
                        <button type="button" class="nt-bubble-btn" data-nt-cmd="math" title="Persamaan Matematika (Ctrl+Shift+E)">&sum;</button>
                        <button type="button" class="nt-bubble-btn" data-nt-cmd="link" title="Tautan (Ctrl+K)">&#128279;</button>
                        <button type="button" class="nt-bubble-btn" data-nt-cmd="comment" title="Komentar (Ctrl+Shift+M)">&#128172;</button>
                        <button type="button" class="nt-bubble-btn" data-nt-cmd="openColors" title="Warna (Ctrl+Shift+H)">A&#9662;</button>
                    </div>

                    {{-- Floating Slash (/) & Mention (@) Command Palette --}}
                    <div class="nt-menu" id="ntSlashMenu" role="listbox" aria-label="Menu perintah blok" hidden>
                        <div class="nt-menu-header">
                            <span id="ntSlashQuery">Perintah Slash (/)</span>
                            <span class="nt-menu-hint">↑↓ pilih · Enter terapkan · Esc tutup</span>
                        </div>
                        <div class="nt-menu-list" id="ntSlashList"></div>
                    </div>

                    {{-- Floating Color & Background Picker Popover --}}
                    <div class="nt-color-popover" id="ntColorPopover" hidden>
                        <div class="nt-color-section">
                            <div class="nt-color-title">Warna Teks</div>
                            <div class="nt-color-row" data-nt-text-colors></div>
                        </div>
                        <div class="nt-color-section">
                            <div class="nt-color-title">Warna Background</div>
                            <div class="nt-color-row" data-nt-bg-colors></div>
                        </div>
                    </div>
                </div>

                <textarea id="summary" name="summary" hidden>{{ old('summary', $sermon->summary) }}</textarea>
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
    <script src="{{ route('assets.serve', ['path' => 'js/notion-editor.js']) }}?v={{ $notionJsVersion }}" defer></script>
@endsection
