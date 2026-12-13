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
                <label for="summaryEditor">Ringkasan / Isi Firman (Editor Gaya Notion)</label>
                <div class="notion-editor-shell" id="notionEditorShell">
                    <div class="notion-toolbar" role="toolbar" aria-label="Format teks isi firman">
                        <div class="notion-toolbar-group">
                            <button type="button" class="notion-tool-btn" data-cmd="heading" data-value="H1" title="Judul 1 (ketik # lalu Spasi)">H1</button>
                            <button type="button" class="notion-tool-btn" data-cmd="heading" data-value="H2" title="Judul 2 (ketik ## lalu Spasi)">H2</button>
                            <button type="button" class="notion-tool-btn" data-cmd="heading" data-value="H3" title="Judul 3 (ketik ### lalu Spasi)">H3</button>
                            <button type="button" class="notion-tool-btn" data-cmd="heading" data-value="P" title="Paragraf biasa">P</button>
                        </div>
                        <span class="notion-toolbar-sep" aria-hidden="true"></span>
                        <div class="notion-toolbar-group">
                            <button type="button" class="notion-tool-btn" data-cmd="bold" title="Tebal (Ctrl+B atau **teks**)"><strong>B</strong></button>
                            <button type="button" class="notion-tool-btn" data-cmd="italic" title="Miring (Ctrl+I atau *teks*)"><em>I</em></button>
                            <button type="button" class="notion-tool-btn" data-cmd="underline" title="Garis bawah (Ctrl+U atau __teks__)"><u>U</u></button>
                            <button type="button" class="notion-tool-btn" data-cmd="strikeThrough" title="Coret (Ctrl+Shift+S atau ~~teks~~)"><s>S</s></button>
                            <button type="button" class="notion-tool-btn" data-cmd="highlight" title="Sorot Ayat (Ctrl+Shift+H atau ==teks==)">Sorot</button>
                        </div>
                        <span class="notion-toolbar-sep" aria-hidden="true"></span>
                        <div class="notion-toolbar-group">
                            <button type="button" class="notion-tool-btn" data-cmd="blockquote" title="Kutipan / Ayat (ketik | atau > lalu Spasi)">&#10077; Kutipan</button>
                            <button type="button" class="notion-tool-btn" data-cmd="insertUnorderedList" title="Daftar Poin (ketik - lalu Spasi)">&bull; Poin</button>
                            <button type="button" class="notion-tool-btn" data-cmd="insertOrderedList" title="Daftar Nomor (ketik 1. lalu Spasi)">1. Nomor</button>
                            <button type="button" class="notion-tool-btn" data-cmd="insertHorizontalRule" title="Garis Pemisah (ketik --- lalu Spasi)">&mdash; Garis</button>
                            <button type="button" class="notion-tool-btn" data-cmd="removeFormat" title="Bersihkan format teks">Reset</button>
                        </div>
                    </div>

                    <div
                        id="summaryEditor"
                        class="notion-editor-canvas"
                        contenteditable="true"
                        role="textbox"
                        aria-multiline="true"
                        aria-label="Ringkasan atau Isi Firman"
                        data-placeholder="Tulis isi firman di sini... Ketik # / ## / ### + Spasi untuk Judul, | + Spasi untuk Kutipan Ayat, - + Spasi untuk Poin, atau gunakan Ctrl+B / Ctrl+I / Ctrl+U."
                    >{!! $initialSummaryHtml ?? '' !!}</div>

                    <div class="notion-shortcuts-bar" aria-label="Pintasan pengetikan cepat">
                        <span><code>#</code> Judul 1</span>
                        <span><code>##</code> Judul 2</span>
                        <span><code>###</code> Judul 3</span>
                        <span><code>**tebal**</code> / <code>Ctrl+B</code></span>
                        <span><code>*miring*</code> / <code>Ctrl+I</code></span>
                        <span><code>__garis bawah__</code> / <code>Ctrl+U</code></span>
                        <span><code>~~coret~~</code></span>
                        <span><code>==sorot==</code></span>
                        <span><code>|</code> Kutipan</span>
                        <span><code>-</code> Poin</span>
                        <span><code>1.</code> Nomor</span>
                        <span><code>---</code> Garis</span>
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

        /* ================= NOTION-STYLE SERMON RICH TEXT EDITOR ================= */
        (function () {
            const editor = document.getElementById('summaryEditor');
            const hiddenInput = document.getElementById('summary');
            const shell = document.getElementById('notionEditorShell');
            if (!editor || !hiddenInput || !shell) return;

            const form = editor.closest('form');
            const toolbarButtons = Array.from(shell.querySelectorAll('.notion-tool-btn'));

            try {
                document.execCommand('defaultParagraphSeparator', false, 'p');
            } catch (_e) {}

            const syncToTextarea = () => {
                const rawHtml = editor.innerHTML.trim();
                const plain = (editor.textContent || '').replace(/\u00a0/g, '').trim();
                hiddenInput.value = plain === '' && !rawHtml.includes('<hr') ? '' : rawHtml;
            };

            const getCurrentBlock = () => {
                const sel = window.getSelection();
                if (!sel || !sel.rangeCount) return null;
                let node = sel.anchorNode;
                if (!node) return null;
                if (node.nodeType === Node.TEXT_NODE) node = node.parentNode;
                while (node && node !== editor) {
                    if (
                        node.nodeType === Node.ELEMENT_NODE &&
                        ['P', 'DIV', 'H1', 'H2', 'H3', 'BLOCKQUOTE', 'LI'].includes(node.tagName)
                    ) {
                        return node;
                    }
                    node = node.parentNode;
                }
                return null;
            };

            const setCaretToEnd = (el) => {
                const range = document.createRange();
                range.selectNodeContents(el);
                range.collapse(false);
                const sel = window.getSelection();
                if (sel) {
                    sel.removeAllRanges();
                    sel.addRange(range);
                }
            };

            const replaceBlockWithTag = (block, tagName, contentText = '') => {
                const newEl = document.createElement(tagName.toLowerCase());
                if (tagName.toLowerCase() === 'blockquote') {
                    const p = document.createElement('p');
                    if (contentText) {
                        p.textContent = contentText;
                    } else {
                        p.appendChild(document.createElement('br'));
                    }
                    newEl.appendChild(p);
                } else if (contentText) {
                    newEl.textContent = contentText;
                } else {
                    newEl.appendChild(document.createElement('br'));
                }

                if (block && block.parentNode) {
                    block.parentNode.replaceChild(newEl, block);
                } else {
                    editor.appendChild(newEl);
                }

                const focusTarget = tagName.toLowerCase() === 'blockquote' ? newEl.firstChild : newEl;
                setCaretToEnd(focusTarget);
                syncToTextarea();
            };

            const toggleHighlightSelection = () => {
                const sel = window.getSelection();
                if (!sel || !sel.rangeCount) return;
                const range = sel.getRangeAt(0);
                if (range.collapsed) return;

                let ancestor = range.commonAncestorContainer;
                if (ancestor.nodeType === Node.TEXT_NODE) ancestor = ancestor.parentNode;
                const existingMark = ancestor && ancestor.closest ? ancestor.closest('mark') : null;

                if (existingMark && editor.contains(existingMark)) {
                    const parent = existingMark.parentNode;
                    while (existingMark.firstChild) {
                        parent.insertBefore(existingMark.firstChild, existingMark);
                    }
                    parent.removeChild(existingMark);
                } else {
                    const mark = document.createElement('mark');
                    try {
                        range.surroundContents(mark);
                    } catch (_e) {
                        const extracted = range.extractContents();
                        mark.appendChild(extracted);
                        range.insertNode(mark);
                    }
                }
                syncToTextarea();
            };

            const toggleBlockquote = () => {
                const block = getCurrentBlock();
                const existingQuote = block && block.closest ? block.closest('blockquote') : null;
                if (existingQuote && editor.contains(existingQuote)) {
                    const text = existingQuote.textContent || '';
                    replaceBlockWithTag(existingQuote, 'p', text);
                } else if (block && block.tagName !== 'LI') {
                    replaceBlockWithTag(block, 'blockquote', block.textContent || '');
                } else {
                    document.execCommand('formatBlock', false, 'blockquote');
                    syncToTextarea();
                }
            };

            const updateToolbarStates = () => {
                const block = getCurrentBlock();
                const inQuote = Boolean(block && block.closest && block.closest('blockquote'));
                toolbarButtons.forEach((btn) => {
                    const cmd = btn.dataset.cmd;
                    let active = false;
                    try {
                        if (cmd === 'heading') {
                            active = Boolean(block && block.tagName === btn.dataset.value);
                        } else if (cmd === 'blockquote') {
                            active = inQuote;
                        } else if (cmd === 'highlight') {
                            const sel = window.getSelection();
                            const n = sel?.anchorNode;
                            const el = n?.nodeType === Node.TEXT_NODE ? n.parentNode : n;
                            active = Boolean(el && el.closest && el.closest('mark'));
                        } else if (['bold', 'italic', 'underline', 'strikeThrough', 'insertUnorderedList', 'insertOrderedList'].includes(cmd)) {
                            active = document.queryCommandState(cmd);
                        }
                    } catch (_e) {
                        active = false;
                    }
                    btn.classList.toggle('is-active', active);
                });
            };

            toolbarButtons.forEach((btn) => {
                btn.addEventListener('mousedown', (event) => {
                    // Prevent button click from losing editor text selection
                    event.preventDefault();
                });

                btn.addEventListener('click', () => {
                    editor.focus();
                    const cmd = btn.dataset.cmd;
                    const value = btn.dataset.value;

                    if (cmd === 'heading') {
                        const block = getCurrentBlock();
                        if (block && block.tagName === value && value !== 'P') {
                            replaceBlockWithTag(block, 'p', block.textContent || '');
                        } else {
                            document.execCommand('formatBlock', false, value);
                        }
                    } else if (cmd === 'blockquote') {
                        toggleBlockquote();
                    } else if (cmd === 'highlight') {
                        toggleHighlightSelection();
                    } else if (cmd === 'insertHorizontalRule') {
                        document.execCommand('insertHorizontalRule', false);
                        document.execCommand('insertParagraph', false);
                    } else if (cmd === 'removeFormat') {
                        document.execCommand('removeFormat', false);
                        document.execCommand('formatBlock', false, 'P');
                    } else {
                        document.execCommand(cmd, false);
                    }

                    syncToTextarea();
                    updateToolbarStates();
                });
            });

            // Live inline Notion markdown auto-conversion (**bold**, *italic*, __underline__, ~~strike~~, ==highlight==, `code`)
            const tryInlineAutoFormat = () => {
                const sel = window.getSelection();
                if (!sel || !sel.rangeCount || !sel.isCollapsed) return false;
                const node = sel.anchorNode;
                if (!node || node.nodeType !== Node.TEXT_NODE) return false;

                const offset = sel.anchorOffset;
                const textBefore = (node.textContent || '').slice(0, offset);

                const patterns = [
                    { regex: /\*\*([^\*\n]+)\*\*$/, tag: 'strong' },
                    { regex: /__([^_\n]+)__$/, tag: 'u' },
                    { regex: /~~([^~\n]+)~~$/, tag: 's' },
                    { regex: /==([^=\n]+)==$/, tag: 'mark' },
                    { regex: /`([^`\n]+)`$/, tag: 'code' },
                    { regex: /(?<!\*)\*([^\*\n]+)\*$/, tag: 'em' },
                ];

                for (const rule of patterns) {
                    const match = textBefore.match(rule.regex);
                    if (!match) continue;

                    const fullMatch = match[0];
                    const innerText = match[1];
                    const startOffset = offset - fullMatch.length;
                    const afterText = (node.textContent || '').slice(offset);
                    const beforeText = (node.textContent || '').slice(0, startOffset);

                    const formattedEl = document.createElement(rule.tag);
                    formattedEl.textContent = innerText;

                    const parent = node.parentNode;
                    if (!parent) return false;

                    const beforeNode = document.createTextNode(beforeText);
                    const spaceNode = document.createTextNode('\u00a0' + afterText);

                    parent.insertBefore(beforeNode, node);
                    parent.insertBefore(formattedEl, node);
                    parent.insertBefore(spaceNode, node);
                    parent.removeChild(node);

                    const nextRange = document.createRange();
                    nextRange.setStart(spaceNode, 1);
                    nextRange.collapse(true);
                    sel.removeAllRanges();
                    sel.addRange(nextRange);

                    syncToTextarea();
                    return true;
                }

                return false;
            };

            // Live block Notion shortcuts on Space (# , ## , ### , | , > , - , * , 1. , ---)
            const tryBlockAutoFormat = () => {
                const block = getCurrentBlock();
                const sel = window.getSelection();
                if (!sel || !sel.rangeCount || !sel.isCollapsed) return false;

                const rawText = (block ? block.textContent : sel.anchorNode?.textContent || '')
                    .replace(/\u00a0/g, ' ');
                const trimmed = rawText.trim();

                if (trimmed === '#') {
                    replaceBlockWithTag(block, 'h1');
                    return true;
                }
                if (trimmed === '##') {
                    replaceBlockWithTag(block, 'h2');
                    return true;
                }
                if (trimmed === '###') {
                    replaceBlockWithTag(block, 'h3');
                    return true;
                }
                if (trimmed === '|' || trimmed === '>') {
                    replaceBlockWithTag(block, 'blockquote');
                    return true;
                }
                if (trimmed === '---' || trimmed === '***') {
                    const hr = document.createElement('hr');
                    const p = document.createElement('p');
                    p.appendChild(document.createElement('br'));
                    if (block && block.parentNode) {
                        block.parentNode.insertBefore(hr, block);
                        block.parentNode.replaceChild(p, block);
                    } else {
                        editor.appendChild(hr);
                        editor.appendChild(p);
                    }
                    setCaretToEnd(p);
                    syncToTextarea();
                    return true;
                }
                if ((trimmed === '-' || trimmed === '*') && (!block || block.tagName !== 'LI')) {
                    if (block) block.textContent = '';
                    document.execCommand('insertUnorderedList', false);
                    syncToTextarea();
                    return true;
                }
                if (trimmed === '1.' && (!block || block.tagName !== 'LI')) {
                    if (block) block.textContent = '';
                    document.execCommand('insertOrderedList', false);
                    syncToTextarea();
                    return true;
                }

                return false;
            };

            editor.addEventListener('keydown', (event) => {
                const mod = event.ctrlKey || event.metaKey;

                if (mod && event.key.toLowerCase() === 'b') {
                    event.preventDefault();
                    document.execCommand('bold', false);
                    syncToTextarea();
                    updateToolbarStates();
                    return;
                }
                if (mod && event.key.toLowerCase() === 'i') {
                    event.preventDefault();
                    document.execCommand('italic', false);
                    syncToTextarea();
                    updateToolbarStates();
                    return;
                }
                if (mod && event.key.toLowerCase() === 'u') {
                    event.preventDefault();
                    document.execCommand('underline', false);
                    syncToTextarea();
                    updateToolbarStates();
                    return;
                }
                if (mod && event.shiftKey && event.key.toLowerCase() === 's') {
                    event.preventDefault();
                    document.execCommand('strikeThrough', false);
                    syncToTextarea();
                    updateToolbarStates();
                    return;
                }
                if (mod && event.shiftKey && event.key.toLowerCase() === 'h') {
                    event.preventDefault();
                    toggleHighlightSelection();
                    updateToolbarStates();
                    return;
                }

                if (event.key === ' ') {
                    if (tryBlockAutoFormat() || tryInlineAutoFormat()) {
                        event.preventDefault();
                        updateToolbarStates();
                        return;
                    }
                }

                if (event.key === 'Enter' && !event.shiftKey) {
                    const block = getCurrentBlock();
                    const trimmed = (block?.textContent || '').replace(/\u00a0/g, ' ').trim();

                    // Convert --- on Enter directly into <hr>
                    if (trimmed === '---' || trimmed === '***') {
                        event.preventDefault();
                        tryBlockAutoFormat();
                        return;
                    }

                    // Exit blockquote cleanly on Enter when current line inside quote is empty
                    const quote = block && block.closest ? block.closest('blockquote') : null;
                    if (quote && trimmed === '') {
                        event.preventDefault();
                        const p = document.createElement('p');
                        p.appendChild(document.createElement('br'));
                        if (block && block !== quote) {
                            block.remove();
                        }
                        if (quote.textContent.trim() === '') {
                            quote.parentNode.replaceChild(p, quote);
                        } else {
                            quote.parentNode.insertBefore(p, quote.nextSibling);
                        }
                        setCaretToEnd(p);
                        syncToTextarea();
                        updateToolbarStates();
                    }
                }
            });

            // Clean paste handler: preserve newlines cleanly as paragraphs without messy external Word/Notion inline styles
            editor.addEventListener('paste', (event) => {
                const plain = event.clipboardData?.getData('text/plain');
                if (typeof plain !== 'string' || plain === '') return;
                event.preventDefault();
                const lines = plain.replace(/\r\n?/g, '\n').split('\n');
                const html = lines
                    .map((line) => {
                        const safe = line
                            .replace(/&/g, '&amp;')
                            .replace(/</g, '&lt;')
                            .replace(/>/g, '&gt;');
                        return safe.trim() === '' ? '<p><br></p>' : `<p>${safe}</p>`;
                    })
                    .join('');
                document.execCommand('insertHTML', false, html);
                syncToTextarea();
            });

            editor.addEventListener('input', () => {
                syncToTextarea();
                updateToolbarStates();
            });
            editor.addEventListener('keyup', updateToolbarStates);
            editor.addEventListener('mouseup', updateToolbarStates);

            if (form) {
                form.addEventListener('submit', syncToTextarea);
            }

            syncToTextarea();
        })();
    </script>
@endsection
