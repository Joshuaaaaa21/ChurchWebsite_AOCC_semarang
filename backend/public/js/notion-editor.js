/* ==========================================================================
   AOCC Semarang — Notion-Style Block & Rich-Text Editor (Zero-Dependency)
   Supports:
   1. Inline formatting (Ctrl/Cmd shortcuts, floating bubble menu, Markdown)
   2. Block-start Markdown auto-format (#, ##, ###, -, *, +, 1., [], >, ", |, ---)
   3. Slash commands (/callout, /code, /quote, /toggleh1..3, /table, /2col..5col,
      /red../gray, /yellow bg../gray bg, /default, /toc, /synced, /turn <type>)
   4. @ Mentions (@today, @tomorrow, @yesterday, custom)
   5. Block navigation (Enter, Shift+Enter, Tab/Shift+Tab, Ctrl+Shift+Up/Down, Ctrl+D)
   ========================================================================== */

(function () {
  "use strict";

  const shell = document.getElementById("notionEditorShell");
  const editor = document.getElementById("summaryEditor");
  const hiddenInput = document.getElementById("summary");
  if (!shell || !editor || !hiddenInput) return;

  const form = editor.closest("form");
  const bubbleMenu = document.getElementById("ntBubbleMenu");
  const slashMenu = document.getElementById("ntSlashMenu");
  const slashList = document.getElementById("ntSlashList");
  const slashQueryLabel = document.getElementById("ntSlashQuery");
  const colorPopover = document.getElementById("ntColorPopover");
  const guideToggleBtn = document.getElementById("ntGuideToggle");
  const guideDrawer = document.getElementById("ntGuideDrawer");
  const insertTriggerBtn = document.getElementById("ntInsertTrigger");
  const blockSelect = document.getElementById("ntBlockSelect");
  const clearBtn = document.getElementById("ntClearBtn");

  try {
    document.execCommand("defaultParagraphSeparator", false, "p");
  } catch (_e) {}

  const COLORS = [
    { key: "default", label: "Default", swatch: "#1e293b", bgSwatch: "#ffffff" },
    { key: "gray", label: "Abu-abu (gray)", swatch: "#64748b", bgSwatch: "#f1f5f9" },
    { key: "brown", label: "Cokelat (brown)", swatch: "#92400e", bgSwatch: "#fef3c7" },
    { key: "orange", label: "Oranye (orange)", swatch: "#c2410c", bgSwatch: "#ffedd5" },
    { key: "yellow", label: "Kuning (yellow)", swatch: "#a16207", bgSwatch: "#fef9c3" },
    { key: "green", label: "Hijau (green)", swatch: "#15803d", bgSwatch: "#dcfce7" },
    { key: "blue", label: "Biru (blue)", swatch: "#1d4ed8", bgSwatch: "#dbeafe" },
    { key: "purple", label: "Ungu (purple)", swatch: "#7e22ce", bgSwatch: "#f3e8ff" },
    { key: "pink", label: "Merah Muda (pink)", swatch: "#be185d", bgSwatch: "#fce7f3" },
    { key: "red", label: "Merah (red)", swatch: "#b91c1c", bgSwatch: "#fee2e2" },
  ];

  const CALLOUT_ICONS = ["💡", "📖", "✝️", "🙏", "📌", "✨"];

  const SLASH_COMMANDS = [
    // Basic blocks
    { id: "p", group: "Blok Dasar", icon: "T", title: "Teks Biasa", desc: "Paragraf teks standar", keywords: "p text paragraf normal" },
    { id: "h1", group: "Blok Dasar", icon: "H1", title: "Heading 1", desc: "Judul besar (# + Spasi)", keywords: "h1 heading 1 judul besar" },
    { id: "h2", group: "Blok Dasar", icon: "H2", title: "Heading 2", desc: "Subjudul bagian (## + Spasi)", keywords: "h2 heading 2 subjudul" },
    { id: "h3", group: "Blok Dasar", icon: "H3", title: "Heading 3", desc: "Sub-subjudul (### + Spasi)", keywords: "h3 heading 3 subsubjudul" },
    { id: "bullet", group: "Blok Dasar", icon: "•", title: "Bullet List", desc: "Daftar poin (- + Spasi)", keywords: "bullet ul list poin" },
    { id: "number", group: "Blok Dasar", icon: "1.", title: "Numbered List", desc: "Daftar bernomor (1. + Spasi)", keywords: "number ol list angka nomor" },
    { id: "todo", group: "Blok Dasar", icon: "☑", title: "To-do List", desc: "Daftar kotak centang ([] + Spasi)", keywords: "todo checkbox tugas centang" },
    { id: "toggle", group: "Blok Dasar", icon: "▸", title: "Toggle List", desc: "Blok buka-tutup (> + Spasi)", keywords: "toggle details buka tutup" },
    { id: "quote", group: "Blok Dasar", icon: "❝", title: "Kutipan (Quote)", desc: "Garis vertikal kutipan ayat (\" atau | + Spasi)", keywords: "quote kutipan ayat blockquote" },
    { id: "divider", group: "Blok Dasar", icon: "—", title: "Garis Pemisah (Divider)", desc: "Garis horizontal (ketik ---)", keywords: "divider hr garis pemisah" },

    // Advanced & layout
    { id: "callout", group: "Kotak & Tata Letak", icon: "💡", title: "Callout (Kotak Highlight)", desc: "Kotak catatan penting dengan ikon", keywords: "callout highlight kotak catatan" },
    { id: "code", group: "Kotak & Tata Letak", icon: "</>", title: "Code Block", desc: "Kotak teks monospasi / skrip", keywords: "code kode block skrip" },
    { id: "toggleh1", group: "Kotak & Tata Letak", icon: "▸H1", title: "Toggle Heading 1", desc: "Judul besar yang bisa dibuka-tutup", keywords: "toggleh1 toggle h1" },
    { id: "toggleh2", group: "Kotak & Tata Letak", icon: "▸H2", title: "Toggle Heading 2", desc: "Subjudul yang bisa dibuka-tutup", keywords: "toggleh2 toggle h2" },
    { id: "toggleh3", group: "Kotak & Tata Letak", icon: "▸H3", title: "Toggle Heading 3", desc: "Sub-subjudul yang bisa dibuka-tutup", keywords: "toggleh3 toggle h3" },
    { id: "table", group: "Kotak & Tata Letak", icon: "⊞", title: "Tabel Sederhana", desc: "Tabel statis 3 kolom × 3 baris", keywords: "table tabel grid" },
    { id: "2col", group: "Kotak & Tata Letak", icon: "▥", title: "2 Kolom", desc: "Bagi konten menjadi 2 kolom sejajar", keywords: "2col col columns 2 kolom" },
    { id: "3col", group: "Kotak & Tata Letak", icon: "▦", title: "3 Kolom", desc: "Bagi konten menjadi 3 kolom sejajar", keywords: "3col col columns 3 kolom" },
    { id: "4col", group: "Kotak & Tata Letak", icon: "▦", title: "4 Kolom", desc: "Bagi konten menjadi 4 kolom sejajar", keywords: "4col col columns 4 kolom" },
    { id: "5col", group: "Kotak & Tata Letak", icon: "▦", title: "5 Kolom", desc: "Bagi konten menjadi 5 kolom sejajar", keywords: "5col col columns 5 kolom" },
    { id: "math", group: "Kotak & Tata Letak", icon: "∑", title: "Persamaan Matematika", desc: "Blok rumus LaTeX ($$rumus$$)", keywords: "math latex persamaan rumus equation" },

    // Utilities
    { id: "toc", group: "Utilitas", icon: "☰", title: "Daftar Isi Otomatis (TOC)", desc: "Deteksi otomatis Heading 1–3", keywords: "toc daftar isi table of contents" },
    { id: "synced", group: "Utilitas", icon: "↻", title: "Blok Sinkronisasi", desc: "Kotak sorotan sinkronisasi konten", keywords: "synced sinkronisasi sync" },
  ];

  // Add Text Colors & Background Colors to Slash Commands
  COLORS.forEach((c) => {
    SLASH_COMMANDS.push({
      id: `color:${c.key}`,
      group: "Warna Teks",
      icon: "A",
      swatch: c.swatch,
      title: c.key === "default" ? "Warna Teks Default (/default)" : `Teks ${c.label}`,
      desc: `Ketik /${c.key}`,
      keywords: `${c.key} warna teks color ${c.label.toLowerCase()}`,
    });
    SLASH_COMMANDS.push({
      id: `bg:${c.key}`,
      group: "Warna Background",
      icon: "■",
      bgSwatch: c.bgSwatch,
      title: c.key === "default" ? "Hapus Background (/default bg)" : `Background ${c.label}`,
      desc: `Ketik /${c.key} bg`,
      keywords: `${c.key} bg background highlight ${c.label.toLowerCase()}`,
    });
  });

  const LAST_COLOR_KEY = "aocc_nt_last_color";
  let lastUsedColor = { mode: "bg", key: "yellow" };
  try {
    const saved = JSON.parse(localStorage.getItem(LAST_COLOR_KEY) || "null");
    if (saved && saved.mode && saved.key) lastUsedColor = saved;
  } catch (_e) {}

  let activeMenuMode = null; // null | "slash" | "mention"
  let menuAnchorBlock = null;
  let menuFilteredItems = [];
  let menuActiveIndex = 0;
  let savedSelectionRange = null;

  /* ==================== HELPERS ==================== */
  const saveSelection = () => {
    const sel = window.getSelection();
    if (sel && sel.rangeCount > 0 && editor.contains(sel.anchorNode)) {
      savedSelectionRange = sel.getRangeAt(0).cloneRange();
    }
  };

  const restoreSelection = () => {
    if (!savedSelectionRange) return;
    const sel = window.getSelection();
    if (!sel) return;
    sel.removeAllRanges();
    sel.addRange(savedSelectionRange);
  };

  const createEmptyParagraph = () => {
    const p = document.createElement("p");
    p.appendChild(document.createElement("br"));
    return p;
  };

  const ensureEditorHasBlock = () => {
    // Wrap any stray top-level text nodes in <p>
    Array.from(editor.childNodes).forEach((node) => {
      if (node.nodeType === Node.TEXT_NODE) {
        if ((node.textContent || "").trim() === "") {
          node.remove();
        } else {
          const p = document.createElement("p");
          p.textContent = node.textContent;
          node.parentNode.replaceChild(p, node);
        }
      }
    });

    if (!editor.firstElementChild) {
      editor.appendChild(createEmptyParagraph());
    }
  };

  const isEditorVisuallyEmpty = () => {
    const text = (editor.textContent || "").replace(/\u00a0/g, "").trim();
    const hasSpecial = Boolean(
      editor.querySelector("hr, table, .nt-callout, .nt-todo, .nt-toggle, .nt-cols, .nt-code, .nt-toc, .nt-synced, .nt-math")
    );
    return text === "" && !hasSpecial;
  };

  const updateEmptyState = () => {
    editor.classList.toggle("is-empty", isEditorVisuallyEmpty());
  };

  const setCaretToStart = (el) => {
    if (!el) return;
    const range = document.createRange();
    range.selectNodeContents(el);
    range.collapse(true);
    const sel = window.getSelection();
    if (sel) {
      sel.removeAllRanges();
      sel.addRange(range);
    }
  };

  const setCaretToEnd = (el) => {
    if (!el) return;
    const range = document.createRange();
    range.selectNodeContents(el);
    range.collapse(false);
    const sel = window.getSelection();
    if (sel) {
      sel.removeAllRanges();
      sel.addRange(range);
    }
  };

  const getClosestEditableBlock = () => {
    const sel = window.getSelection();
    if (!sel || !sel.rangeCount) return null;
    let node = sel.anchorNode;
    if (!node || !editor.contains(node)) return null;
    if (node.nodeType === Node.TEXT_NODE) node = node.parentNode;

    while (node && node !== editor) {
      if (node.nodeType === Node.ELEMENT_NODE) {
        if (
          ["P", "H1", "H2", "H3", "LI", "BLOCKQUOTE", "PRE", "SUMMARY", "TD", "TH"].includes(node.tagName) ||
          node.classList.contains("nt-todo") ||
          node.classList.contains("nt-callout") ||
          node.classList.contains("nt-synced") ||
          node.classList.contains("nt-math")
        ) {
          return node;
        }
      }
      node = node.parentNode;
    }
    return editor.firstElementChild || null;
  };

  const getTopLevelBlock = (el = null) => {
    let node = el;
    if (!node) {
      const sel = window.getSelection();
      if (!sel || !sel.rangeCount) return null;
      node = sel.anchorNode;
    }
    if (!node || !editor.contains(node)) return null;
    if (node.nodeType === Node.TEXT_NODE) node = node.parentNode;
    while (node && node.parentNode !== editor) {
      node = node.parentNode;
    }
    return node && node !== editor ? node : null;
  };

  const slugifyHeading = (text, idx) => {
    const base = (text || "")
      .toLowerCase()
      .replace(/[^a-z0-9\s-]/g, "")
      .trim()
      .replace(/\s+/g, "-")
      .slice(0, 48);
    return base ? `${base}-${idx + 1}` : `bagian-${idx + 1}`;
  };

  const refreshAllTocs = () => {
    const tocs = editor.querySelectorAll(".nt-toc");
    if (tocs.length === 0) return;

    const headings = Array.from(editor.querySelectorAll("h1, h2, h3"));
    headings.forEach((h, idx) => {
      h.id = slugifyHeading(h.textContent || "", idx);
    });

    tocs.forEach((toc) => {
      let list = toc.querySelector(".nt-toc-list");
      if (!list) {
        list = document.createElement("ul");
        list.className = "nt-toc-list";
        toc.appendChild(list);
      }
      list.innerHTML = "";
      if (headings.length === 0) {
        const emptyLi = document.createElement("li");
        emptyLi.textContent = "Tambahkan Heading 1, 2, atau 3 untuk mengisi daftar isi otomatis.";
        list.appendChild(emptyLi);
      } else {
        headings.forEach((h) => {
          const li = document.createElement("li");
          const level = Number(h.tagName.slice(1));
          if (level > 1) li.className = `nt-indent-${level - 1}`;
          const a = document.createElement("a");
          a.href = `#${h.id}`;
          a.textContent = (h.textContent || "").trim() || "(Tanpa Judul)";
          li.appendChild(a);
          list.appendChild(li);
        });
      }
    });
  };

  const syncToTextarea = () => {
    refreshAllTocs();
    updateEmptyState();
    if (isEditorVisuallyEmpty()) {
      hiddenInput.value = "";
      return;
    }
    hiddenInput.value = editor.innerHTML.trim();
  };

  const getCaretRect = () => {
    const sel = window.getSelection();
    if (!sel || !sel.rangeCount) return null;
    const range = sel.getRangeAt(0).cloneRange();
    let rect = range.getBoundingClientRect();
    if (rect && (rect.width > 0 || rect.height > 0)) return rect;
    const el = range.startContainer.nodeType === Node.ELEMENT_NODE
      ? range.startContainer
      : range.startContainer.parentElement;
    return el ? el.getBoundingClientRect() : editor.getBoundingClientRect();
  };

  const positionPopover = (popover, rect, preferAbove = false) => {
    if (!popover || !rect) return;
    const shellRect = shell.getBoundingClientRect();
    const popWidth = popover.offsetWidth || 280;
    const popHeight = popover.offsetHeight || 44;

    let left = rect.left - shellRect.left;
    if (preferAbove) {
      left = rect.left + rect.width / 2 - popWidth / 2 - shellRect.left;
    }
    left = Math.max(10, Math.min(left, shellRect.width - popWidth - 10));

    let top = preferAbove
      ? rect.top - shellRect.top - popHeight - 10
      : rect.bottom - shellRect.top + 8;

    if (preferAbove && top < 8) {
      top = rect.bottom - shellRect.top + 10;
    }

    popover.style.left = `${Math.round(left)}px`;
    popover.style.top = `${Math.round(top)}px`;
  };

  /* ==================== COLOR HELPERS ==================== */
  const applyColorToElement = (el, mode, colorKey) => {
    if (!el) return;
    const prefix = mode === "bg" ? "nt-bg-" : "nt-c-";
    Array.from(el.classList).forEach((cls) => {
      if (cls.startsWith(prefix)) el.classList.remove(cls);
    });
    if (colorKey && colorKey !== "default") {
      el.classList.add(`${prefix}${colorKey}`);
    }
    lastUsedColor = { mode, key: colorKey || "default" };
    try {
      localStorage.setItem(LAST_COLOR_KEY, JSON.stringify(lastUsedColor));
    } catch (_e) {}
  };

  const applyColorToSelectionOrBlock = (mode, colorKey) => {
    const sel = window.getSelection();
    if (sel && sel.rangeCount > 0 && !sel.isCollapsed && editor.contains(sel.anchorNode)) {
      const range = sel.getRangeAt(0);
      const span = document.createElement("span");
      applyColorToElement(span, mode, colorKey);
      try {
        range.surroundContents(span);
      } catch (_e) {
        const frag = range.extractContents();
        span.appendChild(frag);
        range.insertNode(span);
      }
      syncToTextarea();
      return;
    }

    const block = getClosestEditableBlock() || getTopLevelBlock();
    if (block) {
      applyColorToElement(block, mode, colorKey);
      syncToTextarea();
    }
  };

  /* ==================== BLOCK CONSTRUCTORS ==================== */
  const buildBlockElement = (type, initialText = "") => {
    const setTextOrBr = (target, text) => {
      if (text) {
        target.textContent = text;
      } else {
        target.appendChild(document.createElement("br"));
      }
    };

    if (["p", "h1", "h2", "h3"].includes(type)) {
      const el = document.createElement(type);
      setTextOrBr(el, initialText);
      return { root: el, focus: el };
    }

    if (type === "quote") {
      const bq = document.createElement("blockquote");
      const p = document.createElement("p");
      setTextOrBr(p, initialText);
      bq.appendChild(p);
      return { root: bq, focus: p };
    }

    if (type === "callout") {
      const box = document.createElement("div");
      box.className = "nt-callout nt-bg-blue";
      const icon = document.createElement("span");
      icon.className = "nt-callout-icon";
      icon.contentEditable = "false";
      icon.title = "Klik untuk ganti ikon";
      icon.textContent = "💡";
      const body = document.createElement("div");
      body.className = "nt-callout-body";
      const p = document.createElement("p");
      setTextOrBr(p, initialText);
      body.appendChild(p);
      box.appendChild(icon);
      box.appendChild(body);
      return { root: box, focus: p };
    }

    if (type === "code") {
      const pre = document.createElement("pre");
      pre.className = "nt-code";
      const code = document.createElement("code");
      setTextOrBr(code, initialText);
      pre.appendChild(code);
      return { root: pre, focus: code };
    }

    if (type === "todo") {
      const row = document.createElement("div");
      row.className = "nt-todo";
      row.dataset.checked = "0";
      const box = document.createElement("span");
      box.className = "nt-todo-box";
      box.contentEditable = "false";
      const text = document.createElement("span");
      text.className = "nt-todo-text";
      setTextOrBr(text, initialText);
      row.appendChild(box);
      row.appendChild(text);
      return { root: row, focus: text };
    }

    if (["toggle", "toggleh1", "toggleh2", "toggleh3"].includes(type)) {
      const details = document.createElement("details");
      details.className = "nt-toggle" + (type !== "toggle" ? ` nt-toggle-${type.replace("toggle", "")}` : "");
      details.open = true;
      const summary = document.createElement("summary");
      summary.className = "nt-toggle-summary";
      summary.textContent = initialText || (type === "toggle" ? "Judul toggle..." : `Toggle ${type.replace("toggle", "").toUpperCase()}`);
      const body = document.createElement("div");
      body.className = "nt-toggle-body";
      const p = createEmptyParagraph();
      body.appendChild(p);
      details.appendChild(summary);
      details.appendChild(body);
      return { root: details, focus: summary };
    }

    if (type === "table") {
      const wrap = document.createElement("div");
      wrap.className = "nt-table-wrap";
      const table = document.createElement("table");
      table.className = "nt-table";
      const thead = document.createElement("thead");
      const hRow = document.createElement("tr");
      ["Kolom 1", "Kolom 2", "Kolom 3"].forEach((label) => {
        const th = document.createElement("th");
        th.textContent = label;
        hRow.appendChild(th);
      });
      thead.appendChild(hRow);
      const tbody = document.createElement("tbody");
      let firstCell = null;
      for (let r = 0; r < 2; r++) {
        const tr = document.createElement("tr");
        for (let c = 0; c < 3; c++) {
          const td = document.createElement("td");
          if (r === 0 && c === 0 && initialText) {
            td.textContent = initialText;
          } else {
            td.appendChild(document.createElement("br"));
          }
          if (!firstCell) firstCell = td;
          tr.appendChild(td);
        }
        tbody.appendChild(tr);
      }
      table.appendChild(thead);
      table.appendChild(tbody);
      wrap.appendChild(table);
      return { root: wrap, focus: firstCell };
    }

    if (/^[2-5]col$/.test(type)) {
      const count = Number(type[0]);
      const cols = document.createElement("div");
      cols.className = `nt-cols nt-cols-${count}`;
      let firstP = null;
      for (let i = 0; i < count; i++) {
        const col = document.createElement("div");
        col.className = "nt-col";
        const p = document.createElement("p");
        setTextOrBr(p, i === 0 ? initialText : "");
        if (!firstP) firstP = p;
        col.appendChild(p);
        cols.appendChild(col);
      }
      return { root: cols, focus: firstP };
    }

    if (type === "math") {
      const box = document.createElement("div");
      box.className = "nt-math";
      box.textContent = initialText || "E = mc^2";
      return { root: box, focus: box };
    }

    if (type === "toc") {
      const box = document.createElement("div");
      box.className = "nt-toc";
      box.contentEditable = "false";
      const title = document.createElement("div");
      title.className = "nt-toc-title";
      title.textContent = "Daftar Isi";
      const list = document.createElement("ul");
      list.className = "nt-toc-list";
      box.appendChild(title);
      box.appendChild(list);
      return { root: box, focus: null };
    }

    if (type === "synced") {
      const box = document.createElement("div");
      box.className = "nt-synced";
      const badge = document.createElement("div");
      badge.className = "nt-synced-badge";
      badge.contentEditable = "false";
      badge.textContent = "↻ Blok Sinkronisasi";
      const p = document.createElement("p");
      setTextOrBr(p, initialText);
      box.appendChild(badge);
      box.appendChild(p);
      return { root: box, focus: p };
    }

    if (type === "divider") {
      return { root: document.createElement("hr"), focus: null };
    }

    const fallback = document.createElement("p");
    setTextOrBr(fallback, initialText);
    return { root: fallback, focus: fallback };
  };

  const replaceOrInsertBlock = (targetBlock, type, preserveText = "") => {
    if (type === "bullet" || type === "number") {
      const listTag = type === "bullet" ? "ul" : "ol";
      const list = document.createElement(listTag);
      const li = document.createElement("li");
      if (preserveText) {
        li.textContent = preserveText;
      } else {
        li.appendChild(document.createElement("br"));
      }
      list.appendChild(li);
      if (targetBlock && targetBlock.parentNode) {
        targetBlock.parentNode.replaceChild(list, targetBlock);
      } else {
        editor.appendChild(list);
      }
      setCaretToEnd(li);
      syncToTextarea();
      return;
    }

    const built = buildBlockElement(type, preserveText);
    const parent = targetBlock && targetBlock.parentNode ? targetBlock.parentNode : editor;

    if (targetBlock && targetBlock.parentNode) {
      parent.replaceChild(built.root, targetBlock);
    } else {
      parent.appendChild(built.root);
    }

    if (type === "divider" || type === "toc") {
      const nextP = createEmptyParagraph();
      if (built.root.nextSibling) {
        parent.insertBefore(nextP, built.root.nextSibling);
      } else {
        parent.appendChild(nextP);
      }
      setCaretToStart(nextP);
    } else if (built.focus) {
      setCaretToEnd(built.focus);
    }

    syncToTextarea();
  };

  /* ==================== SLASH & MENTION MENUS ==================== */
  const closeFloatingMenus = () => {
    activeMenuMode = null;
    menuAnchorBlock = null;
    if (slashMenu) slashMenu.hidden = true;
    if (colorPopover) colorPopover.hidden = true;
  };

  const hideBubbleMenu = () => {
    if (bubbleMenu) bubbleMenu.hidden = true;
  };

  const getMentionItems = (query) => {
    const q = query.trim().toLowerCase();
    const fmtDate = (offsetDays) => {
      const d = new Date();
      d.setDate(d.getDate() + offsetDays);
      return d.toLocaleDateString("id-ID", { day: "numeric", month: "long", year: "numeric" });
    };
    const presets = [
      { id: "mention:today", group: "Tanggal", icon: "📅", title: `@today — ${fmtDate(0)}`, desc: "Sisipkan tanggal hari ini", value: fmtDate(0), keywords: "today hari ini" },
      { id: "mention:tomorrow", group: "Tanggal", icon: "📅", title: `@tomorrow — ${fmtDate(1)}`, desc: "Sisipkan tanggal besok", value: fmtDate(1), keywords: "tomorrow besok" },
      { id: "mention:yesterday", group: "Tanggal", icon: "📅", title: `@yesterday — ${fmtDate(-1)}`, desc: "Sisipkan tanggal kemarin", value: fmtDate(-1), keywords: "yesterday kemarin" },
    ];
    const filtered = presets.filter((p) => !q || p.keywords.includes(q) || p.title.toLowerCase().includes(q));
    if (q) {
      filtered.push({
        id: "mention:custom",
        group: "Sebutkan",
        icon: "@",
        title: `Sisipkan @${query.trim()}`,
        desc: "Tandai orang, ayat, atau halaman",
        value: `@${query.trim()}`,
        keywords: q,
      });
    }
    return filtered;
  };

  const renderMenuItems = (items, headerLabel) => {
    if (!slashMenu || !slashList) return;
    menuFilteredItems = items;
    menuActiveIndex = Math.min(menuActiveIndex, Math.max(0, items.length - 1));

    if (slashQueryLabel) {
      slashQueryLabel.textContent = headerLabel;
    }

    slashList.innerHTML = "";
    if (items.length === 0) {
      const empty = document.createElement("div");
      empty.className = "nt-menu-empty";
      empty.textContent = "Perintah tidak ditemukan. Coba /callout, /h2, /yellow bg, /2col...";
      slashList.appendChild(empty);
      return;
    }

    let lastGroup = "";
    items.forEach((item, idx) => {
      if (item.group && item.group !== lastGroup) {
        lastGroup = item.group;
        const heading = document.createElement("div");
        heading.className = "nt-menu-group";
        heading.textContent = item.group;
        slashList.appendChild(heading);
      }

      const btn = document.createElement("button");
      btn.type = "button";
      btn.className = `nt-menu-item${idx === menuActiveIndex ? " is-active" : ""}`;
      btn.dataset.idx = String(idx);

      const iconBox = document.createElement("span");
      iconBox.className = "nt-menu-icon";
      iconBox.textContent = item.icon;
      if (item.swatch) iconBox.style.color = item.swatch;
      if (item.bgSwatch) iconBox.style.background = item.bgSwatch;

      const meta = document.createElement("span");
      meta.className = "nt-menu-meta";
      const t = document.createElement("strong");
      t.textContent = item.title;
      const d = document.createElement("small");
      d.textContent = item.desc;
      meta.appendChild(t);
      meta.appendChild(d);

      btn.appendChild(iconBox);
      btn.appendChild(meta);

      btn.addEventListener("mousedown", (e) => {
        e.preventDefault();
        executeMenuItem(item);
      });

      slashList.appendChild(btn);
    });
  };

  const openSlashMenu = (query = "", block = null) => {
    if (!slashMenu) return;
    activeMenuMode = "slash";
    menuAnchorBlock = block || getClosestEditableBlock() || getTopLevelBlock();
    const q = query.trim().toLowerCase();

    // Check /turn <target>
    if (q.startsWith("turn")) {
      const targetQ = q.replace(/^turn\s*/, "");
      const turnTargets = SLASH_COMMANDS.filter(
        (c) =>
          !c.id.startsWith("color:") &&
          !c.id.startsWith("bg:") &&
          !["divider", "toc", "table", "2col", "3col", "4col", "5col"].includes(c.id) &&
          (!targetQ || c.id.includes(targetQ) || c.keywords.includes(targetQ))
      ).map((c) => ({
        ...c,
        id: `turn:${c.id}`,
        group: "Ubah Tipe Blok (/turn)",
        title: `Ubah jadi ${c.title}`,
        desc: `Pertahankan isi teks blok ini`,
      }));
      menuActiveIndex = 0;
      renderMenuItems(turnTargets, q ? `/${q}` : "/turn ...");
    } else {
      const filtered = SLASH_COMMANDS.filter((item) => {
        if (!q) return true;
        return (
          item.id.toLowerCase().includes(q) ||
          item.title.toLowerCase().includes(q) ||
          item.keywords.includes(q)
        );
      });
      menuActiveIndex = 0;
      renderMenuItems(filtered, q ? `/${q}` : "Perintah Slash (/)");
    }

    slashMenu.hidden = false;
    positionPopover(slashMenu, getCaretRect() || editor.getBoundingClientRect(), false);
  };

  const openMentionMenu = (query = "", block = null) => {
    if (!slashMenu) return;
    activeMenuMode = "mention";
    menuAnchorBlock = block || getClosestEditableBlock();
    const items = getMentionItems(query);
    menuActiveIndex = 0;
    renderMenuItems(items, query ? `@${query}` : "Mention (@)");
    slashMenu.hidden = false;
    positionPopover(slashMenu, getCaretRect() || editor.getBoundingClientRect(), false);
  };

  const stripTrailingTriggerInCurrentNode = (triggerChar) => {
    const sel = window.getSelection();
    if (!sel || !sel.rangeCount) return "";
    const node = sel.anchorNode;
    if (!node || node.nodeType !== Node.TEXT_NODE) return "";
    const text = node.textContent || "";
    const offset = sel.anchorOffset;
    const before = text.slice(0, offset);
    const idx = before.lastIndexOf(triggerChar);
    if (idx === -1) return "";
    const after = text.slice(offset);
    const remainingBefore = before.slice(0, idx);
    node.textContent = remainingBefore + after;
    const range = document.createRange();
    range.setStart(node, remainingBefore.length);
    range.collapse(true);
    sel.removeAllRanges();
    sel.addRange(range);
    return (remainingBefore + after).trim();
  };

  const executeMenuItem = (item) => {
    if (!item) return;

    if (activeMenuMode === "mention" || item.id.startsWith("mention:")) {
      stripTrailingTriggerInCurrentNode("@");
      const chip = document.createElement("span");
      chip.className = "nt-mention";
      chip.contentEditable = "false";
      chip.textContent = item.value;
      const sel = window.getSelection();
      if (sel && sel.rangeCount) {
        const range = sel.getRangeAt(0);
        range.insertNode(chip);
        const space = document.createTextNode("\u00a0");
        chip.parentNode.insertBefore(space, chip.nextSibling);
        const nextRange = document.createRange();
        nextRange.setStart(space, 1);
        nextRange.collapse(true);
        sel.removeAllRanges();
        sel.addRange(nextRange);
      }
      closeFloatingMenus();
      syncToTextarea();
      return;
    }

    // Slash command execution
    const block = menuAnchorBlock || getClosestEditableBlock() || getTopLevelBlock();
    stripTrailingTriggerInCurrentNode("/");
    const remainingText = (block?.textContent || "").replace(/\u00a0/g, " ").trim();

    if (item.id.startsWith("color:")) {
      const colorKey = item.id.split(":")[1];
      applyColorToElement(block, "text", colorKey);
      closeFloatingMenus();
      syncToTextarea();
      return;
    }

    if (item.id.startsWith("bg:")) {
      const colorKey = item.id.split(":")[1];
      applyColorToElement(block, "bg", colorKey);
      closeFloatingMenus();
      syncToTextarea();
      return;
    }

    if (item.id.startsWith("turn:")) {
      const targetType = item.id.split(":")[1];
      const topTarget = block && block.closest ? (block.closest("blockquote, .nt-callout, .nt-todo, .nt-synced, details.nt-toggle, pre.nt-code") || block) : block;
      replaceOrInsertBlock(topTarget, targetType, remainingText);
      closeFloatingMenus();
      return;
    }

    const targetReplace =
      block && block.tagName === "P" && remainingText === ""
        ? block
        : null;

    if (targetReplace) {
      replaceOrInsertBlock(targetReplace, item.id, "");
    } else if (block && ["h1", "h2", "h3", "p", "quote", "callout", "todo", "toggle", "toggleh1", "toggleh2", "toggleh3", "code"].includes(item.id) && remainingText !== "") {
      // Transform the active block while keeping its text
      replaceOrInsertBlock(block, item.id, remainingText);
    } else {
      // Insert right below current top-level block
      const top = getTopLevelBlock(block);
      const placeholder = createEmptyParagraph();
      if (top && top.parentNode) {
        top.parentNode.insertBefore(placeholder, top.nextSibling);
      } else {
        editor.appendChild(placeholder);
      }
      replaceOrInsertBlock(placeholder, item.id, "");
    }

    closeFloatingMenus();
  };

  /* ==================== INLINE FORMATTING ACTIONS ==================== */
  const toggleInlineTag = (tagName, className = "", extraAttrs = {}) => {
    const sel = window.getSelection();
    if (!sel || !sel.rangeCount) return;
    const range = sel.getRangeAt(0);
    if (range.collapsed) return;

    let ancestor = range.commonAncestorContainer;
    if (ancestor.nodeType === Node.TEXT_NODE) ancestor = ancestor.parentNode;
    const selector = className ? `${tagName}.${className}` : tagName;
    const existing = ancestor && ancestor.closest ? ancestor.closest(selector) : null;

    if (existing && editor.contains(existing)) {
      const parent = existing.parentNode;
      while (existing.firstChild) {
        parent.insertBefore(existing.firstChild, existing);
      }
      parent.removeChild(existing);
    } else {
      const el = document.createElement(tagName);
      if (className) el.className = className;
      Object.entries(extraAttrs).forEach(([k, v]) => el.setAttribute(k, v));
      try {
        range.surroundContents(el);
      } catch (_e) {
        const frag = range.extractContents();
        el.appendChild(frag);
        range.insertNode(el);
      }
    }
    syncToTextarea();
  };

  const promptAndCreateLink = () => {
    saveSelection();
    const sel = window.getSelection();
    const selectedText = sel ? sel.toString().trim() : "";
    const url = window.prompt("Masukkan tautan URL (https://...):", "https://");
    if (!url) return;
    const cleanUrl = url.trim();
    if (!/^https?:\/\/|^mailto:|^#/i.test(cleanUrl)) {
      window.alert("Gunakan URL yang diawali https:// atau http://");
      return;
    }
    restoreSelection();
    if (selectedText) {
      document.execCommand("createLink", false, cleanUrl);
      const curSel = window.getSelection();
      const anchor = curSel?.anchorNode?.parentElement?.closest("a");
      if (anchor) {
        anchor.target = "_blank";
        anchor.rel = "noopener noreferrer";
      }
    } else {
      const a = document.createElement("a");
      a.href = cleanUrl;
      a.target = "_blank";
      a.rel = "noopener noreferrer";
      a.textContent = cleanUrl;
      const range = window.getSelection()?.getRangeAt(0);
      if (range) {
        range.insertNode(a);
      }
    }
    syncToTextarea();
  };

  const promptAndAddComment = () => {
    saveSelection();
    const sel = window.getSelection();
    if (!sel || sel.isCollapsed) {
      window.alert("Blok dulu kata/kalimat yang ingin diberi catatan komentar, lalu tekan Ctrl+Shift+M.");
      return;
    }
    const note = window.prompt("Tulis catatan / komentar untuk teks ini:");
    if (!note || !note.trim()) return;
    restoreSelection();
    toggleInlineTag("span", "nt-comment", {
      "data-comment": note.trim(),
      title: note.trim(),
    });
  };

  const runCommand = (cmd, val = "") => {
    editor.focus();
    if (cmd === "bold" || cmd === "italic" || cmd === "underline" || cmd === "strikeThrough") {
      document.execCommand(cmd, false);
      syncToTextarea();
      return;
    }
    if (cmd === "code") {
      toggleInlineTag("code");
      return;
    }
    if (cmd === "math") {
      toggleInlineTag("span", "nt-math-inline");
      return;
    }
    if (cmd === "link") {
      promptAndCreateLink();
      return;
    }
    if (cmd === "comment") {
      promptAndAddComment();
      return;
    }
    if (cmd === "quickColor") {
      applyColorToSelectionOrBlock(lastUsedColor.mode, lastUsedColor.key);
      return;
    }
    if (cmd === "openColors") {
      saveSelection();
      if (colorPopover) {
        colorPopover.hidden = !colorPopover.hidden;
        if (!colorPopover.hidden) {
          positionPopover(colorPopover, getCaretRect() || editor.getBoundingClientRect(), false);
        }
      }
      return;
    }
    if (cmd === "turn" && val) {
      const block = getClosestEditableBlock() || getTopLevelBlock();
      const text = (block?.textContent || "").replace(/\u00a0/g, " ").trim();
      replaceOrInsertBlock(block, val, text);
      hideBubbleMenu();
      return;
    }
  };

  /* ==================== INLINE & BLOCK AUTO-FORMAT ==================== */
  const tryInlineAutoFormat = () => {
    const sel = window.getSelection();
    if (!sel || !sel.rangeCount || !sel.isCollapsed) return false;
    const node = sel.anchorNode;
    if (!node || node.nodeType !== Node.TEXT_NODE) return false;
    if (node.parentElement?.closest("pre, code")) return false;

    const offset = sel.anchorOffset;
    const fullText = node.textContent || "";
    const textBefore = fullText.slice(0, offset);

    // Markdown link: [label](https://...)
    const linkMatch = textBefore.match(/\[([^\[\]\n]+)\]\((https?:\/\/[^\s\)\"<>]+)\)$/);
    if (linkMatch) {
      const beforeText = fullText.slice(0, offset - linkMatch[0].length);
      const afterText = fullText.slice(offset);
      const a = document.createElement("a");
      a.href = linkMatch[2];
      a.target = "_blank";
      a.rel = "noopener noreferrer";
      a.textContent = linkMatch[1];
      const parent = node.parentNode;
      const beforeNode = document.createTextNode(beforeText);
      const spaceNode = document.createTextNode("\u00a0" + afterText);
      parent.insertBefore(beforeNode, node);
      parent.insertBefore(a, node);
      parent.insertBefore(spaceNode, node);
      parent.removeChild(node);
      const r = document.createRange();
      r.setStart(spaceNode, 1);
      r.collapse(true);
      sel.removeAllRanges();
      sel.addRange(r);
      syncToTextarea();
      return true;
    }

    const patterns = [
      { regex: /\$\$([^$\n]+)\$\$$/, tag: "span", cls: "nt-math-inline" },
      { regex: /\*\*([^\*\n]+)\*\*$/, tag: "strong" },
      { regex: /__([^_\n]+)__$/, tag: "u" },
      { regex: /~~([^~\n]+)~~$/, tag: "s" },
      { regex: /(?<!~)~([^~\n]+)~$/, tag: "s" },
      { regex: /==([^=\n]+)==$/, tag: "mark" },
      { regex: /`([^`\n]+)`$/, tag: "code" },
      { regex: /(?<!\*)\*([^\*\n]+)\*$/, tag: "em" },
    ];

    for (const rule of patterns) {
      const match = textBefore.match(rule.regex);
      if (!match) continue;
      const startOffset = offset - match[0].length;
      const beforeText = fullText.slice(0, startOffset);
      const afterText = fullText.slice(offset);
      const formatted = document.createElement(rule.tag);
      if (rule.cls) formatted.className = rule.cls;
      formatted.textContent = match[1];

      const parent = node.parentNode;
      const beforeNode = document.createTextNode(beforeText);
      const spaceNode = document.createTextNode("\u00a0" + afterText);
      parent.insertBefore(beforeNode, node);
      parent.insertBefore(formatted, node);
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

  const tryBlockStartAutoFormat = () => {
    const sel = window.getSelection();
    if (!sel || !sel.rangeCount || !sel.isCollapsed) return false;
    const block = getClosestEditableBlock();
    if (!block || ["PRE", "CODE", "TD", "TH"].includes(block.tagName)) return false;

    const text = (block.textContent || "").replace(/\u00a0/g, " ").trim();

    if (text === "#") { replaceOrInsertBlock(block, "h1"); return true; }
    if (text === "##") { replaceOrInsertBlock(block, "h2"); return true; }
    if (text === "###") { replaceOrInsertBlock(block, "h3"); return true; }
    if (text === "[]" || text === "[ ]") { replaceOrInsertBlock(block, "todo"); return true; }
    if (text === ">") { replaceOrInsertBlock(block, "toggle"); return true; }
    if (text === '"' || text === "|") { replaceOrInsertBlock(block, "quote"); return true; }
    if (["-", "*", "+"].includes(text) && block.tagName !== "LI") {
      replaceOrInsertBlock(block, "bullet");
      return true;
    }
    if (text === "1." && block.tagName !== "LI") {
      replaceOrInsertBlock(block, "number");
      return true;
    }
    return false;
  };

  /* ==================== INDENT / MOVE / DUPLICATE ==================== */
  const adjustBlockIndent = (delta) => {
    const block = getClosestEditableBlock() || getTopLevelBlock();
    if (!block) return;

    // Inside a table: Tab moves to next/prev cell
    if (block.tagName === "TD" || block.tagName === "TH") {
      const table = block.closest("table");
      if (!table) return;
      const cells = Array.from(table.querySelectorAll("th, td"));
      const idx = cells.indexOf(block);
      const next = cells[idx + delta];
      if (next) setCaretToEnd(next);
      return;
    }

    let current = 0;
    for (let lvl = 1; lvl <= 6; lvl++) {
      if (block.classList.contains(`nt-indent-${lvl}`)) {
        current = lvl;
        block.classList.remove(`nt-indent-${lvl}`);
      }
    }
    const nextLevel = Math.max(0, Math.min(6, current + delta));
    if (nextLevel > 0) {
      block.classList.add(`nt-indent-${nextLevel}`);
    }
    syncToTextarea();
  };

  const moveTopBlock = (direction) => {
    const top = getTopLevelBlock();
    if (!top || !top.parentNode) return;
    if (direction < 0 && top.previousElementSibling) {
      top.parentNode.insertBefore(top, top.previousElementSibling);
      setCaretToEnd(top);
      syncToTextarea();
    } else if (direction > 0 && top.nextElementSibling) {
      top.parentNode.insertBefore(top.nextElementSibling, top);
      setCaretToEnd(top);
      syncToTextarea();
    }
  };

  const duplicateTopBlock = () => {
    const top = getTopLevelBlock();
    if (!top || !top.parentNode) return;
    const clone = top.cloneNode(true);
    if (clone.id) clone.removeAttribute("id");
    top.parentNode.insertBefore(clone, top.nextSibling);
    setCaretToEnd(clone);
    syncToTextarea();
  };

  /* ==================== BUBBLE TOOLBAR VISIBILITY ==================== */
  const updateBubbleMenu = () => {
    if (!bubbleMenu) return;
    const sel = window.getSelection();
    if (
      !sel ||
      sel.isCollapsed ||
      !sel.rangeCount ||
      !editor.contains(sel.anchorNode) ||
      !editor.contains(sel.focusNode) ||
      sel.toString().trim() === ""
    ) {
      hideBubbleMenu();
      return;
    }
    const range = sel.getRangeAt(0);
    const rect = range.getBoundingClientRect();
    if (!rect || (rect.width === 0 && rect.height === 0)) {
      hideBubbleMenu();
      return;
    }
    bubbleMenu.hidden = false;
    positionPopover(bubbleMenu, rect, true);
  };

  const syncTopBarIndicators = () => {
    const block = getClosestEditableBlock();
    if (blockSelect && block) {
      const map = { P: "p", H1: "h1", H2: "h2", H3: "h3", BLOCKQUOTE: "quote", PRE: "code" };
      blockSelect.value = map[block.tagName] || "p";
    }
    shell.querySelectorAll("[data-nt-cmd]").forEach((btn) => {
      const cmd = btn.dataset.ntCmd;
      let active = false;
      try {
        if (["bold", "italic", "underline", "strikeThrough"].includes(cmd)) {
          active = document.queryCommandState(cmd);
        }
      } catch (_e) {}
      btn.classList.toggle("is-active", active);
    });
  };

  /* ==================== EVENT WIRING ==================== */
  // Build Color Popover swatches
  if (colorPopover) {
    const textWrap = colorPopover.querySelector("[data-nt-text-colors]");
    const bgWrap = colorPopover.querySelector("[data-nt-bg-colors]");
    COLORS.forEach((c) => {
      if (textWrap) {
        const b = document.createElement("button");
        b.type = "button";
        b.className = "nt-color-chip";
        b.title = `Warna teks: ${c.label}`;
        b.innerHTML = `<span style="color:${c.swatch};font-weight:700;">A</span>`;
        b.addEventListener("mousedown", (e) => {
          e.preventDefault();
          restoreSelection();
          applyColorToSelectionOrBlock("text", c.key);
          colorPopover.hidden = true;
        });
        textWrap.appendChild(b);
      }
      if (bgWrap) {
        const b = document.createElement("button");
        b.type = "button";
        b.className = "nt-color-chip";
        b.title = `Background: ${c.label}`;
        b.innerHTML = `<span class="nt-bg-dot" style="background:${c.bgSwatch};"></span>`;
        b.addEventListener("mousedown", (e) => {
          e.preventDefault();
          restoreSelection();
          applyColorToSelectionOrBlock("bg", c.key);
          colorPopover.hidden = true;
        });
        bgWrap.appendChild(b);
      }
    });
  }

  // Topbar & Bubble buttons
  shell.querySelectorAll("[data-nt-cmd]").forEach((btn) => {
    btn.addEventListener("mousedown", (e) => {
      e.preventDefault();
      saveSelection();
    });
    btn.addEventListener("click", () => {
      runCommand(btn.dataset.ntCmd, btn.dataset.ntVal || "");
      syncTopBarIndicators();
    });
  });

  if (blockSelect) {
    blockSelect.addEventListener("change", () => {
      const val = blockSelect.value;
      editor.focus();
      const block = getClosestEditableBlock() || getTopLevelBlock();
      const text = (block?.textContent || "").replace(/\u00a0/g, " ").trim();
      replaceOrInsertBlock(block, val, text);
    });
  }

  if (insertTriggerBtn) {
    insertTriggerBtn.addEventListener("mousedown", (e) => {
      e.preventDefault();
      saveSelection();
    });
    insertTriggerBtn.addEventListener("click", () => {
      editor.focus();
      ensureEditorHasBlock();
      if (activeMenuMode === "slash") {
        closeFloatingMenus();
      } else {
        openSlashMenu("", getClosestEditableBlock() || editor.lastElementChild);
      }
    });
  }

  if (guideToggleBtn && guideDrawer) {
    guideToggleBtn.addEventListener("click", () => {
      const open = guideDrawer.hidden;
      guideDrawer.hidden = !open;
      guideToggleBtn.setAttribute("aria-expanded", String(open));
      guideToggleBtn.classList.toggle("is-active", open);
    });
  }

  if (clearBtn) {
    clearBtn.addEventListener("click", () => {
      if (!isEditorVisuallyEmpty() && !window.confirm("Kosongkan seluruh isi firman di editor?")) {
        return;
      }
      editor.innerHTML = "";
      ensureEditorHasBlock();
      setCaretToStart(editor.firstElementChild);
      syncToTextarea();
    });
  }

  // Click anywhere in empty canvas area focuses editable block cleanly
  editor.addEventListener("mousedown", (event) => {
    // Toggle To-do checkbox
    const todoBox = event.target.closest(".nt-todo-box");
    if (todoBox) {
      event.preventDefault();
      const row = todoBox.closest(".nt-todo");
      if (row) {
        const nextChecked = row.dataset.checked !== "1";
        row.dataset.checked = nextChecked ? "1" : "0";
        row.classList.toggle("is-checked", nextChecked);
        todoBox.textContent = nextChecked ? "✓" : "";
        syncToTextarea();
      }
      return;
    }

    // Cycle Callout icon
    const calloutIcon = event.target.closest(".nt-callout-icon");
    if (calloutIcon) {
      event.preventDefault();
      const curIdx = CALLOUT_ICONS.indexOf(calloutIcon.textContent.trim());
      calloutIcon.textContent = CALLOUT_ICONS[(curIdx + 1) % CALLOUT_ICONS.length];
      syncToTextarea();
      return;
    }

    if (event.target === editor) {
      ensureEditorHasBlock();
    }
  });

  // Main Keyboard Handler
  editor.addEventListener("keydown", (event) => {
    const mod = event.ctrlKey || event.metaKey;
    const keyLower = event.key.toLowerCase();

    // 1. Floating Slash / Mention menu keyboard navigation
    if (activeMenuMode && slashMenu && !slashMenu.hidden) {
      if (event.key === "ArrowDown") {
        event.preventDefault();
        if (menuFilteredItems.length > 0) {
          menuActiveIndex = (menuActiveIndex + 1) % menuFilteredItems.length;
          renderMenuItems(menuFilteredItems, slashQueryLabel?.textContent || "");
          slashList?.querySelector(".nt-menu-item.is-active")?.scrollIntoView({ block: "nearest" });
        }
        return;
      }
      if (event.key === "ArrowUp") {
        event.preventDefault();
        if (menuFilteredItems.length > 0) {
          menuActiveIndex = (menuActiveIndex - 1 + menuFilteredItems.length) % menuFilteredItems.length;
          renderMenuItems(menuFilteredItems, slashQueryLabel?.textContent || "");
          slashList?.querySelector(".nt-menu-item.is-active")?.scrollIntoView({ block: "nearest" });
        }
        return;
      }
      if (event.key === "Enter" && !event.shiftKey) {
        if (menuFilteredItems.length > 0) {
          event.preventDefault();
          executeMenuItem(menuFilteredItems[menuActiveIndex]);
          return;
        }
        closeFloatingMenus();
      }
      if (event.key === "Escape") {
        event.preventDefault();
        closeFloatingMenus();
        return;
      }
    }

    // 2. Inline Formatting Shortcuts
    if (mod && !event.shiftKey && keyLower === "b") { event.preventDefault(); runCommand("bold"); return; }
    if (mod && !event.shiftKey && keyLower === "i") { event.preventDefault(); runCommand("italic"); return; }
    if (mod && !event.shiftKey && keyLower === "u") { event.preventDefault(); runCommand("underline"); return; }
    if (mod && !event.shiftKey && keyLower === "e") { event.preventDefault(); runCommand("code"); return; }
    if (mod && !event.shiftKey && keyLower === "k") { event.preventDefault(); runCommand("link"); return; }
    if (mod && event.shiftKey && keyLower === "s") { event.preventDefault(); runCommand("strikeThrough"); return; }
    if (mod && event.shiftKey && keyLower === "h") { event.preventDefault(); runCommand("quickColor"); return; }
    if (mod && event.shiftKey && keyLower === "e") { event.preventDefault(); runCommand("math"); return; }
    if (mod && event.shiftKey && keyLower === "m") { event.preventDefault(); runCommand("comment"); return; }

    // 3. Block Navigation Shortcuts
    if (mod && event.shiftKey && event.key === "ArrowUp") {
      event.preventDefault();
      moveTopBlock(-1);
      return;
    }
    if (mod && event.shiftKey && event.key === "ArrowDown") {
      event.preventDefault();
      moveTopBlock(1);
      return;
    }
    if (mod && !event.shiftKey && keyLower === "d") {
      event.preventDefault();
      duplicateTopBlock();
      return;
    }

    // 4. Tab / Shift+Tab Indent & Outdent
    if (event.key === "Tab") {
      event.preventDefault();
      adjustBlockIndent(event.shiftKey ? -1 : 1);
      return;
    }

    // 5. Space -> Block-start or Inline Markdown auto-format
    if (event.key === " ") {
      if (tryBlockStartAutoFormat() || tryInlineAutoFormat()) {
        event.preventDefault();
        syncTopBarIndicators();
        return;
      }
    }

    // 6. Enter vs Shift+Enter
    if (event.key === "Enter") {
      if (event.shiftKey) {
        // Stay inside current block with <br>
        event.preventDefault();
        document.execCommand("insertLineBreak", false);
        syncToTextarea();
        return;
      }

      const block = getClosestEditableBlock();
      const trimmed = (block?.textContent || "").replace(/\u00a0/g, " ").trim();

      // Convert trailing `/turn <type>` command at end of line
      const turnInlineMatch = trimmed.match(/^(.*?)\s*\/turn\s+([a-z0-9]+)$/i);
      if (turnInlineMatch && block) {
        event.preventDefault();
        const keptText = turnInlineMatch[1].trim();
        const targetType = turnInlineMatch[2].toLowerCase();
        const topTarget = block.closest("blockquote, .nt-callout, .nt-todo, .nt-synced, details.nt-toggle, pre.nt-code") || block;
        replaceOrInsertBlock(topTarget, targetType, keptText);
        return;
      }

      // Inside To-do: Enter creates next To-do, or exits to <p> when empty
      const todoRow = block?.closest(".nt-todo");
      if (todoRow) {
        event.preventDefault();
        const todoText = (todoRow.querySelector(".nt-todo-text")?.textContent || "").trim();
        if (todoText === "") {
          replaceOrInsertBlock(todoRow, "p", "");
        } else {
          const nextTodo = buildBlockElement("todo", "");
          todoRow.parentNode.insertBefore(nextTodo.root, todoRow.nextSibling);
          setCaretToStart(nextTodo.focus);
          syncToTextarea();
        }
        return;
      }

      // Inside Blockquote / Callout / Synced: Enter on empty line exits cleanly to <p> below
      const container = block?.closest("blockquote, .nt-callout, .nt-synced");
      if (container && trimmed === "") {
        event.preventDefault();
        const p = createEmptyParagraph();
        if (block && block !== container && container.querySelectorAll("p").length > 1) {
          block.remove();
          container.parentNode.insertBefore(p, container.nextSibling);
        } else if ((container.textContent || "").replace("💡", "").replace("↻ Blok Sinkronisasi", "").trim() === "") {
          container.parentNode.replaceChild(p, container);
        } else {
          container.parentNode.insertBefore(p, container.nextSibling);
        }
        setCaretToStart(p);
        syncToTextarea();
        return;
      }
    }
  });

  // Live Input Listener: detect `---` immediate divider + `/` slash command + `@` mention
  editor.addEventListener("input", () => {
    ensureEditorHasBlock();

    const sel = window.getSelection();
    if (sel && sel.rangeCount && sel.isCollapsed) {
      const node = sel.anchorNode;
      if (node && node.nodeType === Node.TEXT_NODE && !node.parentElement?.closest("pre, code")) {
        const offset = sel.anchorOffset;
        const textBefore = (node.textContent || "").slice(0, offset);

        // Immediate divider `---` without needing Space
        const curBlock = getClosestEditableBlock();
        if (curBlock && curBlock.tagName === "P" && (curBlock.textContent || "").trim() === "---") {
          replaceOrInsertBlock(curBlock, "divider");
          closeFloatingMenus();
          return;
        }

        // Detect `/query`
        const slashMatch = textBefore.match(/(?:^|\s)\/([a-zA-Z0-9 ]{0,24})$/);
        if (slashMatch) {
          openSlashMenu(slashMatch[1], curBlock);
          syncToTextarea();
          return;
        }

        // Detect `@query`
        const mentionMatch = textBefore.match(/(?:^|\s)@([^\s@]{0,24})$/);
        if (mentionMatch) {
          openMentionMenu(mentionMatch[1], curBlock);
          syncToTextarea();
          return;
        }
      }
    }

    if (activeMenuMode) {
      closeFloatingMenus();
    }

    syncToTextarea();
    syncTopBarIndicators();
  });

  // Smart Paste Handler:
  // 1) Paste URL onto highlighted text -> auto-link!
  // 2) Paste multi-line plain/Notion text -> preserves Enter & Tab cleanly!
  editor.addEventListener("paste", (event) => {
    const plain = event.clipboardData?.getData("text/plain");
    if (typeof plain !== "string" || plain === "") return;

    const sel = window.getSelection();
    const trimmed = plain.trim();

    // Case 1: Pasting a URL directly onto selected text
    if (sel && !sel.isCollapsed && /^https?:\/\/\S+$/i.test(trimmed)) {
      event.preventDefault();
      document.execCommand("createLink", false, trimmed);
      const anchor = sel.anchorNode?.parentElement?.closest("a");
      if (anchor) {
        anchor.target = "_blank";
        anchor.rel = "noopener noreferrer";
      }
      syncToTextarea();
      return;
    }

    // Case 2: Clean multi-line paste preserving Enter & Tab indentation
    event.preventDefault();
    const lines = plain.replace(/\r\n?/g, "\n").split("\n");
    const html = lines
      .map((rawLine) => {
        const indentMatch = rawLine.match(/^([ \t]+)/);
        let indentLevel = 0;
        if (indentMatch) {
          const prefix = indentMatch[1];
          const tabs = (prefix.match(/\t/g) || []).length;
          const spaces = prefix.replace(/\t/g, "").length;
          indentLevel = Math.min(6, tabs + Math.floor(spaces / 2));
        }
        const safe = rawLine
          .trim()
          .replace(/&/g, "&amp;")
          .replace(/</g, "&lt;")
          .replace(/>/g, "&gt;");
        const cls = indentLevel > 0 ? ` class="nt-indent-${indentLevel}"` : "";
        return safe === "" ? "<p><br></p>" : `<p${cls}>${safe}</p>`;
      })
      .join("");

    document.execCommand("insertHTML", false, html);
    ensureEditorHasBlock();
    syncToTextarea();
  });

  document.addEventListener("selectionchange", () => {
    if (document.activeElement === editor) {
      updateBubbleMenu();
      syncTopBarIndicators();
    }
  });

  document.addEventListener("mousedown", (event) => {
    if (!shell.contains(event.target)) {
      closeFloatingMenus();
      hideBubbleMenu();
    } else if (
      colorPopover &&
      !colorPopover.hidden &&
      !colorPopover.contains(event.target) &&
      !event.target.closest('[data-nt-cmd="openColors"]')
    ) {
      colorPopover.hidden = true;
    }
  });

  if (form) {
    form.addEventListener("submit", () => {
      closeFloatingMenus();
      hideBubbleMenu();
      syncToTextarea();
    });
  }

  // Initial bootstrap so empty sermons are immediately clickable & editable from 0
  ensureEditorHasBlock();
  syncToTextarea();
})();
