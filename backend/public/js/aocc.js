document.addEventListener("DOMContentLoaded", () => {
  const serverConfigEl = document.getElementById("aocc-site-config");
  let parsedServerConfig = {};
  if (serverConfigEl && serverConfigEl.textContent) {
    try {
      parsedServerConfig = JSON.parse(serverConfigEl.textContent);
    } catch (_e) {
      parsedServerConfig = {};
    }
  }
  const config =
    parsedServerConfig && Object.keys(parsedServerConfig).length > 0
      ? parsedServerConfig
      : window.AOCC_SITE_CONFIG || {};

  /* ---------- Utilities ---------- */
  const escapeHtml = (value) =>
    String(value ?? "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");

  const extractYouTubeId = (url) => {
    if (!url || typeof url !== "string") return null;
    const match = url.match(
      /(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/shorts\/|youtube\.com\/live\/)([a-zA-Z0-9_-]{11})/
    );
    return match ? match[1] : null;
  };

  const resolveSermonThumbnail = (sermon) => {
    const custom = sermon.thumbnail;
    const ytId = sermon.youtubeVideoId || extractYouTubeId(sermon.youtubeUrl);
    if (sermon.hasCustomUpload && custom) {
      return custom;
    }
    if (ytId) {
      return sermon.youtubeThumbnail || `https://i.ytimg.com/vi/${ytId}/hqdefault.jpg`;
    }
    return custom || sermon.fallbackImage || "assets/images/sermons/sermon-1-placeholder.svg";
  };

  const attachImageFallback = (img) => {
    if (!img || img.dataset.fallbackBound) return;
    img.dataset.fallbackBound = "true";
    img.addEventListener("error", () => {
      const fallback = img.dataset.fallback;
      if (fallback && img.getAttribute("src") !== fallback) {
        img.src = fallback;
      }
    });
  };

  const buildContactItemsHtml = () => {
    const c = config.contact || {};
    const phoneHref = c.phoneHref || "https://wa.me/6282226604645";
    const phoneExternal = phoneHref.startsWith("http")
      ? ' target="_blank" rel="noopener noreferrer"'
      : "";
    return `
      <li>
        <a href="${escapeHtml(phoneHref)}"${phoneExternal} class="info-item">
          <span class="info-icon-circle">
            <img src="assets/icons/whatsapp.png" alt="WhatsApp" width="24" height="24">
          </span>
          <span>${escapeHtml(c.phoneDisplay || "082226604645")}</span>
        </a>
      </li>
      <li>
        <a href="mailto:${escapeHtml(c.email || "gbtngesrep@gmail.com")}" class="info-item">
          <span class="info-icon-circle">
            <img src="assets/icons/gmail.png" alt="Email" width="20" height="16">
          </span>
          <span>${escapeHtml(c.email || "gbtngesrep@gmail.com")}</span>
        </a>
      </li>
    `;
  };

  const buildSocialItemsHtml = () => {
    const links = (config.contact && config.contact.socialLinks) || [];
    return links
      .map((item) => {
        const size = item.platform === "youtube" ? 'width="20" height="20"' : 'width="20" height="20"';
        return `
          <li>
            <a href="${escapeHtml(item.url)}" target="_blank" rel="noopener noreferrer" class="info-item">
              <span class="info-icon-circle">
                <img src="${escapeHtml(item.iconSrc)}" alt="${escapeHtml(item.platform)}" ${size}>
              </span>
              <span>${escapeHtml(item.label)}</span>
            </a>
          </li>
        `;
      })
      .join("");
  };

  const buildDualContactPillsHtml = () => {
    const c = config.contact || {};
    const phoneHref = c.phoneHref || "https://wa.me/6282226604645";
    const phoneExternal = phoneHref.startsWith("http")
      ? ' target="_blank" rel="noopener noreferrer"'
      : "";
    return `
      <div class="modal-contact-grid">
        <a href="${escapeHtml(phoneHref)}"${phoneExternal} class="modal-contact-pill">
          <span class="info-icon-circle">
            <img src="assets/icons/whatsapp.png" alt="WhatsApp" width="26" height="26">
          </span>
          <span>${escapeHtml(c.phoneDisplay || "082226604645")}</span>
        </a>
        <a href="mailto:${escapeHtml(c.email || "gbtngesrep@gmail.com")}" class="modal-contact-pill">
          <span class="info-icon-circle">
            <img src="assets/icons/gmail.png" alt="Email" width="21" height="18">
          </span>
          <span>${escapeHtml(c.email || "gbtngesrep@gmail.com")}</span>
        </a>
      </div>
    `;
  };

  /* ---------- Hydrate Landing Page Sections ---------- */
  if (config.hero) {
    const heroBgImg = document.getElementById("heroBgImg");
    const heroTitle = document.getElementById("heroTitle");
    const heroTitleGlow = document.getElementById("heroTitleGlow");
    const heroSubtitle = document.getElementById("heroSubtitle");
    const heroCta = document.getElementById("heroCta");
    const heroCtaText = document.getElementById("heroCtaText");

    if (heroBgImg && config.hero.backgroundImage) {
      heroBgImg.src = config.hero.backgroundImage;
      heroBgImg.dataset.fallback = config.hero.fallbackImage || heroBgImg.dataset.fallback;
      if (config.hero.backgroundAlt) heroBgImg.alt = config.hero.backgroundAlt;
    }
    if (heroTitle && config.hero.scriptTitle) {
      heroTitle.textContent = config.hero.scriptTitle;
      if (heroTitleGlow) heroTitleGlow.textContent = config.hero.scriptTitle;
    }
    if (heroSubtitle && typeof config.hero.subtitle === "string") {
      heroSubtitle.textContent = config.hero.subtitle;
    }
    if (heroCta && config.hero.ctaHref) heroCta.href = config.hero.ctaHref;
    if (heroCtaText && config.hero.ctaLabel) heroCtaText.textContent = config.hero.ctaLabel;
  }

  /* ---------- Cinematic Opening Animation Engine (Homepage Only) ---------- */
  const initOpeningIntro = () => {
    const root = document.documentElement;
    const introStage = document.getElementById("aoccIntroStage");
    const introLogo = document.getElementById("aoccIntroLogo");
    const skipBtn = document.getElementById("aoccIntroSkipBtn");
    const targetLogoFrame = document.getElementById("navbarBrandLogoFrame");
    const heroTitle = document.getElementById("heroTitle");
    const heroTitleGlow = document.getElementById("heroTitleGlow");

    if (!root.classList.contains("aocc-intro-active")) {
      if (introStage) introStage.hidden = true;
      if (heroTitleGlow) heroTitleGlow.hidden = true;
      return;
    }

    const reducedMotion =
      window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (reducedMotion || !introStage || !introLogo) {
      root.classList.remove("aocc-intro-active", "aocc-logo-docked");
      delete root.dataset.introStage;
      if (introStage) introStage.hidden = true;
      if (heroTitleGlow) heroTitleGlow.hidden = true;
      return;
    }

    if (heroTitle && heroTitleGlow) {
      heroTitleGlow.textContent = heroTitle.textContent || "";
    }

    introStage.hidden = false;
    if (heroTitleGlow) heroTitleGlow.hidden = false;
    window.scrollTo({ top: 0, behavior: "auto" });

    const timers = [];
    let finished = false;

    const schedule = (ms, fn) => {
      const id = window.setTimeout(() => {
        if (!finished) fn();
      }, ms);
      timers.push(id);
    };

    const setStage = (stage) => {
      root.dataset.introStage = stage;
    };

    const applyLogoDockMetrics = () => {
      if (!targetLogoFrame || !introLogo) return;
      const targetRect = targetLogoFrame.getBoundingClientRect();
      const baseWidth = introLogo.offsetWidth;
      if (!targetRect.width || !baseWidth) return;

      const centerX = window.innerWidth / 2;
      const centerY = window.innerHeight / 2;
      const targetCenterX = targetRect.left + targetRect.width / 2;
      const targetCenterY = targetRect.top + targetRect.height / 2;
      const scale = targetRect.width / baseWidth;

      introLogo.style.setProperty("--dock-dx", `${(targetCenterX - centerX).toFixed(2)}px`);
      introLogo.style.setProperty("--dock-dy", `${(targetCenterY - centerY).toFixed(2)}px`);
      introLogo.style.setProperty("--dock-scale", scale.toFixed(4));
    };

    const handleResize = () => {
      if (!finished) applyLogoDockMetrics();
    };

    const handleKeydown = (event) => {
      if (event.key === "Escape") {
        finishIntro();
      }
    };

    const finishIntro = () => {
      if (finished) return;
      finished = true;
      timers.forEach((id) => window.clearTimeout(id));
      window.removeEventListener("resize", handleResize);
      window.removeEventListener("keydown", handleKeydown);

      try {
        sessionStorage.setItem("aocc_intro_played", "1");
      } catch (_err) {
        // Ignore private browsing storage limits
      }

      root.classList.remove("aocc-intro-active", "aocc-logo-docked");
      delete root.dataset.introStage;
      introStage.hidden = true;
      if (heroTitleGlow) heroTitleGlow.hidden = true;
      introLogo.style.removeProperty("--dock-dx");
      introLogo.style.removeProperty("--dock-dy");
      introLogo.style.removeProperty("--dock-scale");
    };

    window.addEventListener("resize", handleResize, { passive: true });
    window.addEventListener("keydown", handleKeydown);
    if (skipBtn) {
      skipBtn.addEventListener("click", finishIntro, { once: true });
    }

    // Start choreography on the next painted frame so CSS transitions always trigger cleanly
    requestAnimationFrame(() => {
      requestAnimationFrame(() => {
        if (finished) return;
        setStage("logo-assemble");
        schedule(1200, () => setStage("logo-lock"));
        schedule(1540, () => {
          applyLogoDockMetrics();
          setStage("logo-dock");
        });
        schedule(2080, () => setStage("title-write"));
        schedule(2320, () => {
          root.classList.add("aocc-logo-docked");
        });
        schedule(3220, () => setStage("title-glow"));
        schedule(3550, () => setStage("subtext"));
        schedule(3950, () => setStage("navbar"));
        schedule(4250, () => setStage("background"));
        schedule(5550, finishIntro);
      });
    });

    // Hard safety failsafe so content is guaranteed visible even if a tab is backgrounded
    schedule(7500, finishIntro);
  };

  initOpeningIntro();

  if (config.about) {
    const aboutLead = document.getElementById("aboutLead");
    const aboutVision = document.getElementById("aboutVision");
    const aboutMission = document.getElementById("aboutMission");
    const pastorPhoto = document.getElementById("pastorPhoto");
    const pastorCaption = document.getElementById("pastorCaption");

    if (aboutLead && config.about.lead) aboutLead.textContent = config.about.lead;
    if (aboutVision && config.about.vision) aboutVision.textContent = config.about.vision;
    if (aboutMission && config.about.mission) aboutMission.textContent = config.about.mission;
    if (config.about.pastor) {
      if (pastorPhoto && config.about.pastor.photo) {
        pastorPhoto.src = config.about.pastor.photo;
        pastorPhoto.dataset.fallback =
          config.about.pastor.fallbackImage || pastorPhoto.dataset.fallback;
        if (config.about.pastor.alt) pastorPhoto.alt = config.about.pastor.alt;
      }
      if (pastorCaption && config.about.pastor.caption) {
        pastorCaption.textContent = config.about.pastor.caption;
      }
    }
  }

  /* 02 IBADAH Grid */
  const services = config.services || {};
  const ibadahGrid = document.getElementById("ibadahGrid");
  if (ibadahGrid && Object.keys(services).length > 0) {
    ibadahGrid.innerHTML = Object.entries(services)
      .map(([key, item]) => {
        const bannerHtml = item.heroImage
          ? `
            <div class="ibadah-card-banner">
              <img
                src="${escapeHtml(item.heroImage)}"
                alt="${escapeHtml(item.title)}"
                class="ibadah-card-banner-img"
                loading="lazy"
                onerror="this.closest('.ibadah-card-banner')?.remove()"
              >
            </div>
          `
          : "";
        return `
        <article class="ibadah-card${item.heroImage ? " has-banner" : ""}">
          <button type="button" class="ibadah-card-trigger" data-ibadah="${escapeHtml(key)}">
            ${bannerHtml}
            <div class="ibadah-card-top-group">
              <div class="ibadah-top">
                <span class="ibadah-index">${escapeHtml(item.index)}</span>
                <span class="arrow-circle" aria-hidden="true">
                  <img src="/assets/icons/arrow-up-right-dark.svg" alt="" width="24" height="24">
                </span>
              </div>
              <div>
                <h3 class="ibadah-title">${escapeHtml(item.title)}</h3>
                <p class="ibadah-age">${escapeHtml(item.ageLabel)}</p>
              </div>
            </div>
            <div class="ibadah-meta">
              <div><span class="meta-label">HARI</span><span class="meta-value">${escapeHtml(item.day)}</span></div>
              <div><span class="meta-label">JAM</span><span class="meta-value">${escapeHtml(item.time)}</span></div>
              <div><span class="meta-label">LOKASI</span><span class="meta-value">${escapeHtml(item.location)}</span></div>
            </div>
          </button>
        </article>
      `;
      })
      .join("");
  }

  /* 03 BERANDA List */
  const growthGroups = Array.isArray(config.growthGroups) ? config.growthGroups : [];
  const berandaList = document.getElementById("berandaList");
  if (berandaList && growthGroups.length > 0) {
    berandaList.innerHTML = growthGroups
      .map((group, idx) => `
        <button type="button" class="beranda-row" data-beranda="${idx}">
          <span class="beranda-num">${escapeHtml(group.num)}</span>
          <span class="beranda-title">${escapeHtml(group.title)}</span>
          <span class="arrow-circle" aria-hidden="true">
            <img src="/assets/icons/arrow-up-right-dark.svg" alt="" width="24" height="24">
          </span>
        </button>
      `)
      .join("");
  }

  /* 04 SERMON Grid — Max 3 Visible Cards + Horizontal Slider + Month/Year 2026 Filter */
  const sermons = Array.isArray(config.sermons) ? config.sermons : [];
  const sermonGrid = document.getElementById("sermonGrid");
  const sermonMonthFilter = document.getElementById("sermonMonthFilter");
  const sermonYearFilter = document.getElementById("sermonYearFilter");
  const sermonSliderTools = document.getElementById("sermonSliderTools");
  const sermonSliderHint = document.getElementById("sermonSliderHint");
  const sermonSliderStatus = document.getElementById("sermonSliderStatus");
  const sermonNavArrows = document.getElementById("sermonNavArrows");
  const sermonPrevBtn = document.getElementById("sermonPrevBtn");
  const sermonNextBtn = document.getElementById("sermonNextBtn");
  const prefersReducedMotion = () =>
    Boolean(window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches);

  const monthNamesId = {
    1: "Januari", 2: "Februari", 3: "Maret", 4: "April",
    5: "Mei", 6: "Juni", 7: "Juli", 8: "Agustus",
    9: "September", 10: "Oktober", 11: "November", 12: "Desember"
  };

  let lastAnnouncedSermonIndex = -1;

  const getSermonStepSize = () => {
    if (!sermonGrid) return 360;
    const firstCard = sermonGrid.querySelector(".sermon-card");
    if (!firstCard) return Math.max(320, sermonGrid.clientWidth * 0.85);
    const styles = window.getComputedStyle(sermonGrid);
    const gap = parseFloat(styles.columnGap || styles.gap || "32") || 32;
    return firstCard.getBoundingClientRect().width + gap;
  };

  const updateSermonArrowState = (announce = false) => {
    if (!sermonGrid || !sermonPrevBtn || !sermonNextBtn) return;
    const maxScroll = Math.max(0, sermonGrid.scrollWidth - sermonGrid.clientWidth - 4);
    const prevWasFocused = document.activeElement === sermonPrevBtn;
    const nextWasFocused = document.activeElement === sermonNextBtn;
    const prevDisabled = sermonGrid.scrollLeft <= 4;
    const nextDisabled = sermonGrid.scrollLeft >= maxScroll;

    sermonPrevBtn.disabled = prevDisabled;
    sermonNextBtn.disabled = nextDisabled;

    // Redirect keyboard focus to the opposite arrow if the active button becomes disabled
    if (prevDisabled && prevWasFocused && !nextDisabled) {
      sermonNextBtn.focus();
    } else if (nextDisabled && nextWasFocused && !prevDisabled) {
      sermonPrevBtn.focus();
    }

    if (announce && sermonSliderStatus && sermonGrid.classList.contains("is-slider")) {
      const cards = sermonGrid.querySelectorAll(".sermon-card");
      if (cards.length > 0) {
        const step = Math.max(1, getSermonStepSize());
        const currentIdx = Math.min(cards.length - 1, Math.max(0, Math.round(sermonGrid.scrollLeft / step)));
        if (currentIdx !== lastAnnouncedSermonIndex) {
          lastAnnouncedSermonIndex = currentIdx;
          sermonSliderStatus.textContent = `Menampilkan khotbah mulai urutan ${currentIdx + 1} dari ${cards.length}`;
        }
      }
    }
  };

  const getCsrfToken = () => {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute("content") || "" : "";
  };

  const formatMetricCount = (num) => {
    const val = Math.max(0, Number(num) || 0);
    return new Intl.NumberFormat("id-ID").format(val);
  };

  const getSermonTitleSizeClass = (title) => {
    const len = String(title || "").trim().length;
    if (len > 70) return " is-xlong";
    if (len > 46) return " is-long";
    if (len > 28) return " is-medium";
    return "";
  };

  const readStoredIdSet = (storage, key) => {
    try {
      const parsed = JSON.parse(storage.getItem(key) || "[]");
      return new Set(Array.isArray(parsed) ? parsed.map(String) : []);
    } catch (_e) {
      return new Set();
    }
  };

  const writeStoredIdSet = (storage, key, set) => {
    try {
      storage.setItem(key, JSON.stringify(Array.from(set)));
    } catch (_e) {
      // Ignore storage quota / private mode restrictions
    }
  };

  const likedSermonIds = readStoredIdSet(window.localStorage, "aocc_liked_sermons");
  const viewedSermonIds = readStoredIdSet(window.sessionStorage, "aocc_viewed_sermons");

  const syncSermonViewsDom = (sermonId, count) => {
    const formatted = formatMetricCount(count);
    document.querySelectorAll(`[data-sermon-views="${sermonId}"]`).forEach((el) => {
      el.textContent = formatted;
      const badge = el.closest(".sermon-view-badge, .sermon-stat-pill");
      if (badge) {
        const label = `Dilihat ${formatted} kali`;
        badge.setAttribute("aria-label", label);
        if (badge.hasAttribute("title")) badge.setAttribute("title", label);
      }
    });
  };

  const syncSermonLikesDom = (sermonId, count) => {
    const formatted = formatMetricCount(count);
    document.querySelectorAll(`[data-sermon-likes="${sermonId}"]`).forEach((el) => {
      el.textContent = formatted;
    });
  };

  const recordSermonView = async (sermon) => {
    if (!sermon || !sermon.id) return;
    const key = String(sermon.id);
    if (viewedSermonIds.has(key)) return;
    viewedSermonIds.add(key);
    writeStoredIdSet(window.sessionStorage, "aocc_viewed_sermons", viewedSermonIds);

    sermon.viewsCount = (Number(sermon.viewsCount) || 0) + 1;
    syncSermonViewsDom(sermon.id, sermon.viewsCount);

    try {
      const res = await fetch(`/sermons/${encodeURIComponent(sermon.id)}/view`, {
        method: "POST",
        headers: {
          Accept: "application/json",
          "X-CSRF-TOKEN": getCsrfToken(),
        },
      });
      if (res.ok) {
        const data = await res.json().catch(() => null);
        if (data && typeof data.viewsCount === "number") {
          sermon.viewsCount = data.viewsCount;
          syncSermonViewsDom(sermon.id, data.viewsCount);
        }
      }
    } catch (_e) {
      // Keep optimistic view count silently if offline
    }
  };

  const toggleSermonLike = async (sermon, likeBtn) => {
    if (!sermon || !sermon.id || !likeBtn || likeBtn.dataset.busy === "true") return;
    likeBtn.dataset.busy = "true";

    const key = String(sermon.id);
    const wasLiked = likedSermonIds.has(key);
    const nextLiked = !wasLiked;
    const action = nextLiked ? "like" : "unlike";

    if (nextLiked) {
      likedSermonIds.add(key);
      sermon.likesCount = (Number(sermon.likesCount) || 0) + 1;
    } else {
      likedSermonIds.delete(key);
      sermon.likesCount = Math.max(0, (Number(sermon.likesCount) || 0) - 1);
    }
    writeStoredIdSet(window.localStorage, "aocc_liked_sermons", likedSermonIds);

    likeBtn.classList.toggle("is-liked", nextLiked);
    likeBtn.setAttribute("aria-pressed", String(nextLiked));
    const labelEl = likeBtn.querySelector("[data-like-label]");
    if (labelEl) labelEl.textContent = nextLiked ? "Disukai" : "Suka";

    if (nextLiked) {
      likeBtn.classList.remove("is-bursting");
      void likeBtn.offsetWidth;
      likeBtn.classList.add("is-bursting");
    }

    syncSermonLikesDom(sermon.id, sermon.likesCount);

    try {
      const res = await fetch(`/sermons/${encodeURIComponent(sermon.id)}/like`, {
        method: "POST",
        headers: {
          Accept: "application/json",
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": getCsrfToken(),
        },
        body: JSON.stringify({ action }),
      });
      if (res.ok) {
        const data = await res.json().catch(() => null);
        if (data && typeof data.likesCount === "number") {
          sermon.likesCount = data.likesCount;
          syncSermonLikesDom(sermon.id, data.likesCount);
        }
      }
    } catch (_e) {
      // Keep optimistic state if network is flaky
    } finally {
      delete likeBtn.dataset.busy;
    }
  };

  const renderSermons = () => {
    if (!sermonGrid) return;
    const selectedMonth = sermonMonthFilter ? sermonMonthFilter.value : "all";
    const selectedYear = sermonYearFilter ? Number(sermonYearFilter.value || 2026) : 2026;

    const filtered = sermons.filter((sermon) => {
      const yearOk = !sermon.year || Number(sermon.year) === selectedYear;
      const monthOk = selectedMonth === "all" || Number(sermon.month) === Number(selectedMonth);
      return yearOk && monthOk;
    });

    const isSlider = filtered.length > 3;
    sermonGrid.classList.toggle("is-slider", isSlider);
    if (isSlider) {
      sermonGrid.setAttribute("role", "region");
      sermonGrid.setAttribute("aria-roledescription", "carousel");
      sermonGrid.setAttribute("tabindex", "0");
    } else {
      sermonGrid.removeAttribute("role");
      sermonGrid.removeAttribute("aria-roledescription");
      sermonGrid.removeAttribute("tabindex");
    }

    if (sermonSliderTools) {
      sermonSliderTools.hidden = !isSlider;
    }
    if (sermonNavArrows) {
      sermonNavArrows.hidden = !isSlider;
    }
    if (sermonSliderHint) {
      sermonSliderHint.textContent = isSlider
        ? `Geser kanan / kiri · ${filtered.length} khotbah`
        : "";
    }
    lastAnnouncedSermonIndex = -1;

    if (filtered.length === 0) {
      const monthLabel = selectedMonth === "all" ? "" : ` bulan ${monthNamesId[Number(selectedMonth)] || ""}`;
      sermonGrid.innerHTML = `
        <div class="sermon-empty-state">
          <p>Belum ada khotbah yang dipublikasikan untuk${escapeHtml(monthLabel)} tahun ${escapeHtml(selectedYear)}.</p>
          <button type="button" class="pill-btn pill-btn-white" id="resetSermonFilterBtn">
            <span>Tampilkan Semua Bulan</span>
          </button>
        </div>
      `;
      document.getElementById("resetSermonFilterBtn")?.addEventListener("click", () => {
        if (sermonMonthFilter) sermonMonthFilter.value = "all";
        renderSermons();
      });
      return;
    }

    sermonGrid.innerHTML = filtered
      .map((sermon, idx) => {
        const originalIdx = sermons.indexOf(sermon);
        const thumbSrc = resolveSermonThumbnail(sermon);
        const ytUrl =
          sermon.youtubeUrl || (config.contact && config.contact.youtubeChannelUrl) || "#";
        const fallbackSrc =
          sermon.fallbackImage || `/assets/images/sermons/sermon-${(idx % 3) + 1}-placeholder.svg`;
        const titleSizeClass = getSermonTitleSizeClass(sermon.title);
        const viewsCount = Number(sermon.viewsCount) || 0;
        const timeDisplay = sermon.timeLabel || "09:00 WIB";
        const slideAttrs = isSlider
          ? ` role="group" aria-roledescription="slide" aria-label="${idx + 1} dari ${filtered.length}"`
          : "";
        return `
          <article class="sermon-card"${slideAttrs}>
            <div class="sermon-thumb">
              <button type="button" class="sermon-thumb-trigger" data-sermon="${originalIdx}" aria-label="Buka detail khotbah ${escapeHtml(sermon.title)}">
                <img
                  class="sermon-thumb-img"
                  src="${escapeHtml(thumbSrc)}"
                  data-fallback="${escapeHtml(fallbackSrc)}"
                  alt="${escapeHtml(sermon.thumbnailAlt || sermon.title)}"
                  width="400"
                  height="230"
                  loading="lazy"
                >
              </button>
              <span class="sermon-view-badge" title="Dilihat ${escapeHtml(formatMetricCount(viewsCount))} kali" aria-label="Dilihat ${escapeHtml(formatMetricCount(viewsCount))} kali">
                <svg class="sermon-eye-icon" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
                <span data-sermon-views="${escapeHtml(sermon.id)}">${escapeHtml(formatMetricCount(viewsCount))}</span>
              </span>
              <a
                href="${escapeHtml(ytUrl)}"
                target="_blank"
                rel="noopener noreferrer"
                class="yt-pill"
                data-sermon-yt="${originalIdx}"
                aria-label="Tonton ${escapeHtml(sermon.title)} di YouTube"
              >
                <span class="yt-pill-inner">
                  <img src="/assets/icons/youtube.svg" alt="" width="14" height="14" aria-hidden="true">
                  <span>YOUTUBE</span>
                </span>
                <img src="/assets/icons/arrow-up-right-dark.svg" alt="" width="13" height="13" aria-hidden="true">
              </a>
            </div>
            <button type="button" class="sermon-body" data-sermon="${originalIdx}">
              <div class="sermon-title-slot">
                <h3 class="sermon-title${titleSizeClass}">${escapeHtml(sermon.title)}</h3>
              </div>
              <hr class="card-divider">
              <div class="sermon-meta-stack">
                <div class="meta-row">
                  <span class="meta-row-key">Pembicara</span>
                  <span class="meta-row-val">${escapeHtml(sermon.speaker)}</span>
                </div>
                <div class="meta-row">
                  <span class="meta-row-key">Jam Ibadah</span>
                  <span class="meta-row-val">${escapeHtml(timeDisplay)}</span>
                </div>
                <div class="sermon-bottom-group">
                  <div class="meta-row">
                    <span class="meta-inline-pair">
                      <span class="meta-row-key">Tanggal</span>
                      <span class="meta-row-val">${escapeHtml(sermon.dateLabel)}</span>
                    </span>
                    <img src="/assets/icons/arrow-up-right-dark.svg" alt="" width="24" height="24" aria-hidden="true">
                  </div>
                  <span class="accent-bar-sm" aria-hidden="true"></span>
                </div>
              </div>
            </button>
          </article>
        `;
      })
      .join("");

    sermonGrid.querySelectorAll("img[data-fallback]").forEach(attachImageFallback);
    sermonGrid.scrollTo({ left: 0, behavior: "auto" });
    requestAnimationFrame(() => updateSermonArrowState(false));
  };

  renderSermons();

  if (sermonMonthFilter) {
    sermonMonthFilter.addEventListener("change", renderSermons);
  }
  if (sermonYearFilter) {
    sermonYearFilter.addEventListener("change", renderSermons);
  }
  if (sermonGrid) {
    let sermonScrollTimer = null;
    if ("onscrollend" in window) {
      sermonGrid.addEventListener("scrollend", () => updateSermonArrowState(true), { passive: true });
    } else {
      sermonGrid.addEventListener(
        "scroll",
        () => {
          window.clearTimeout(sermonScrollTimer);
          sermonScrollTimer = window.setTimeout(() => updateSermonArrowState(true), 120);
        },
        { passive: true }
      );
    }
    sermonGrid.addEventListener("scroll", () => updateSermonArrowState(false), { passive: true });
    window.addEventListener("resize", () => updateSermonArrowState(false), { passive: true });
  }
  if (sermonPrevBtn && sermonGrid) {
    sermonPrevBtn.addEventListener("click", () => {
      sermonGrid.scrollBy({
        left: -getSermonStepSize(),
        behavior: prefersReducedMotion() ? "auto" : "smooth",
      });
    });
  }
  if (sermonNextBtn && sermonGrid) {
    sermonNextBtn.addEventListener("click", () => {
      sermonGrid.scrollBy({
        left: getSermonStepSize(),
        behavior: prefersReducedMotion() ? "auto" : "smooth",
      });
    });
  }

  /* 05 ACARA Grid */
  const events = Array.isArray(config.events) ? config.events : [];
  const eventGrid = document.getElementById("eventGrid");
  if (eventGrid && events.length > 0) {
    eventGrid.innerHTML = events
      .map((ev, idx) => {
        const fallbackSrc =
          ev.fallbackImage || `assets/images/events/event-${(idx % 4) + 1}-placeholder.svg`;
        return `
          <button type="button" class="event-card" data-event="${idx}">
            <div class="event-poster">
              <img
                class="event-poster-img"
                src="${escapeHtml(ev.thumbnail || fallbackSrc)}"
                data-fallback="${escapeHtml(fallbackSrc)}"
                alt="${escapeHtml(ev.thumbnailAlt || ev.title)}"
                width="606"
                height="320"
                loading="lazy"
              >
              <div class="date-badge">
                <span class="date-day">${escapeHtml(ev.day)}</span>
                <span class="date-month">${escapeHtml(ev.month)}</span>
              </div>
            </div>
            <div class="event-body">
              <div class="event-title-group">
                <h3 class="event-title">${escapeHtml(ev.title)}</h3>
                <p class="event-desc">${escapeHtml(ev.summary)}</p>
              </div>
              <hr class="card-divider">
              <div class="event-meta-stack">
                <div class="meta-row">
                  <span class="meta-row-key">Lokasi</span>
                  <span class="meta-row-val">${escapeHtml(ev.location)}</span>
                </div>
                <span class="accent-bar-md" aria-hidden="true"></span>
                <div class="meta-row">
                  <span class="meta-inline-pair">
                    <span class="meta-row-key">Jam</span>
                    <span class="meta-row-val">${escapeHtml(ev.time)}</span>
                  </span>
                  <span class="arrow-circle" aria-hidden="true">
                    <img src="assets/icons/arrow-up-right-dark.svg" alt="" width="24" height="24">
                  </span>
                </div>
              </div>
            </div>
          </button>
        `;
      })
      .join("");
  }

  /* 06 Kontak, Social & Footer */
  const contactInfoList = document.getElementById("contactInfoList");
  if (contactInfoList) contactInfoList.innerHTML = buildContactItemsHtml();

  const socialLinksList = document.getElementById("socialLinksList");
  if (socialLinksList) socialLinksList.innerHTML = buildSocialItemsHtml();

  const sermonMoreLink = document.getElementById("sermonMoreLink");
  if (sermonMoreLink && config.contact && config.contact.youtubeChannelUrl) {
    sermonMoreLink.href = config.contact.youtubeChannelUrl;
  }

  if (config.churchLocation) {
    const footerAddress = document.getElementById("footerAddress");
    const footerCity = document.getElementById("footerCity");
    if (footerAddress) footerAddress.textContent = config.churchLocation.address;
    if (footerCity) footerCity.textContent = config.churchLocation.city;
  }

  document.querySelectorAll("img[data-fallback]").forEach(attachImageFallback);

  /* ---------- Sticky Floating Navbar & Scroll Spy ---------- */
  const header = document.getElementById("siteHeader");
  const mobileMenuBtn = document.getElementById("mobileMenuBtn");
  const mobileNav = document.getElementById("mobileNav");
  const navLinks = Array.from(document.querySelectorAll(".nav-link[data-section]"));
  const sections = navLinks
    .map((link) => document.getElementById(link.dataset.section))
    .filter(Boolean);

  if (header && !header.classList.contains("is-floating")) {
    let navRafId = null;

    const updateHeaderState = () => {
      navRafId = null;
      const y = window.scrollY || 0;
      const isScrolled = y > 6;
      const progress = isScrolled ? Math.min(1, Math.max(0, (y - 6) / 110)) : 0;

      header.classList.toggle("scrolled", isScrolled);
      header.style.setProperty("--nav-scroll-p", progress.toFixed(3));
      header.style.setProperty("--nav-bg-alpha", (isScrolled ? 0.16 + progress * 0.78 : 0).toFixed(3));

      if (sections.length === 0) return;
      const scrollPos = y + 220;
      let activeId = sections[0].id;
      for (const section of sections) {
        if (section.offsetTop <= scrollPos) {
          activeId = section.id;
        }
      }
      navLinks.forEach((link) => {
        link.classList.toggle("active", link.dataset.section === activeId);
      });
    };

    const scheduleHeaderUpdate = () => {
      if (navRafId !== null) return;
      navRafId = requestAnimationFrame(updateHeaderState);
    };

    window.addEventListener("scroll", scheduleHeaderUpdate, { passive: true });
    updateHeaderState();
  }

  if (mobileMenuBtn && mobileNav) {
    mobileMenuBtn.addEventListener("click", () => {
      const isHidden = mobileNav.hasAttribute("hidden");
      mobileNav.toggleAttribute("hidden", !isHidden);
      mobileMenuBtn.setAttribute("aria-expanded", String(isHidden));
    });

    mobileNav.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        mobileNav.setAttribute("hidden", "");
        mobileMenuBtn.setAttribute("aria-expanded", "false");
      });
    });
  }

  /* ---------- Native <dialog> Modal Engine (All 19 Figma Popups + Apple Spring Animation) ---------- */
  const modal = document.getElementById("detailModal");
  const modalCloseBtn = document.getElementById("modalCloseBtn");
  const modalContent = document.getElementById("modalContent");

  if (modal && modalContent) {
    let lastTriggerEl = null;
    let cleanupTimer = null;
    let supportsDisplayTransition;

    const canTransitionDisplay = () => {
      if (supportsDisplayTransition !== undefined) return supportsDisplayTransition;
      if (!window.CSS?.supports?.("transition-behavior", "allow-discrete") || !document.body) {
        return false;
      }
      const probe = document.createElement("div");
      probe.style.cssText = "transition: display 1s allow-discrete !important; display: block;";
      document.body.appendChild(probe);
      getComputedStyle(probe).display;
      probe.style.display = "none";
      supportsDisplayTransition = getComputedStyle(probe).display === "block";
      probe.remove();
      return supportsDisplayTransition;
    };

    const supportsTopLayerExit = () =>
      Boolean(window.CSS?.supports?.("overlay", "auto") && canTransitionDisplay());

    const clamp = (val, min, max) => Math.max(min, Math.min(max, val));

    const setModalOriginFromTrigger = (triggerEl) => {
      if (!triggerEl || !triggerEl.getBoundingClientRect) {
        modal.style.setProperty("--modal-origin-x", "0px");
        modal.style.setProperty("--modal-origin-y", "28px");
        return;
      }
      const rect = triggerEl.getBoundingClientRect();
      const cardCenterX = rect.left + rect.width / 2;
      const cardCenterY = rect.top + rect.height / 2;
      const dx = clamp((cardCenterX - window.innerWidth / 2) * 0.5, -280, 280);
      const dy = clamp((cardCenterY - window.innerHeight / 2) * 0.5, -220, 220);
      modal.style.setProperty("--modal-origin-x", `${Math.round(dx)}px`);
      modal.style.setProperty("--modal-origin-y", `${Math.round(dy)}px`);
    };

    const scheduleContentCleanup = () => {
      clearTimeout(cleanupTimer);
      cleanupTimer = setTimeout(() => {
        if (!modal.open) {
          modalContent.innerHTML = "";
          modal.classList.remove("is-wide", "is-compact");
        }
      }, 260);
    };

    const closeModal = async () => {
      if (!modal.open || modal.hasAttribute("data-closing")) return;
      if (lastTriggerEl) setModalOriginFromTrigger(lastTriggerEl);

      if (!supportsTopLayerExit()) {
        modal.setAttribute("data-closing", "");
        const animations = modal.getAnimations({ subtree: true });
        if (animations.length > 0) {
          await Promise.race([
            Promise.allSettled(animations.map((a) => a.finished)),
            new Promise((resolve) => setTimeout(resolve, 600))
          ]);
        }
        if (!modal.hasAttribute("data-closing")) return;
        modal.removeAttribute("data-closing");
      }

      modal.close();
    };

    modalCloseBtn.addEventListener("click", () => {
      closeModal();
    });

    modal.addEventListener("cancel", (event) => {
      if (lastTriggerEl) setModalOriginFromTrigger(lastTriggerEl);
      if (!supportsTopLayerExit()) {
        event.preventDefault();
        closeModal();
      }
    });

    modal.addEventListener("close", () => {
      modal.returnValue = "";
      scheduleContentCleanup();
    });

    /* Light-dismiss fallback for browsers lacking native dialog[closedby="any"] */
    if (!("closedBy" in HTMLDialogElement.prototype)) {
      const isOutsideDialog = (event, dialogEl) => {
        const rect = dialogEl.getBoundingClientRect();
        return (
          event.clientX < rect.left ||
          event.clientX > rect.right ||
          event.clientY < rect.top ||
          event.clientY > rect.bottom
        );
      };
      let pressedOutside = false;
      modal.addEventListener("pointerdown", (event) => {
        pressedOutside = isOutsideDialog(event, modal);
      });
      modal.addEventListener("pointerup", (event) => {
        if (pressedOutside && isOutsideDialog(event, modal)) {
          closeModal();
        }
      });
    }

    const showDialog = (html, sizeClass = "", triggerEl = null) => {
      clearTimeout(cleanupTimer);
      modal.removeAttribute("data-closing");
      lastTriggerEl = triggerEl;
      setModalOriginFromTrigger(triggerEl);

      modal.classList.remove("is-wide", "is-compact");
      if (sizeClass) modal.classList.add(sizeClass);
      modalContent.innerHTML = html;
      modalContent.querySelectorAll("img[data-fallback]").forEach(attachImageFallback);
      if (!modal.open) {
        modal.showModal();
      }
      modal.scrollTop = 0;
    };

    /* 1. Mengenal Kami Lebih Dekat (5 Popups) */
    document.querySelectorAll("[data-discover]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const key = btn.dataset.discover;
        const item = config.discoverPopups && config.discoverPopups[key];
        if (!item) return;

        if (item.type === "table") {
          const rowsHtml = item.rows
            .map((row, idx) => {
              const sep = idx < item.rows.length - 1 ? '<hr class="card-divider">' : "";
              return `
                <div class="modal-kv-row" style="--kv-label-width: ${escapeHtml(item.labelWidth || "200px")}">
                  <span class="modal-kv-label">${escapeHtml(row.label)}</span>
                  <span class="modal-kv-colon">:</span>
                  <span class="modal-kv-text">${escapeHtml(row.text)}</span>
                </div>
                ${sep}
              `;
            })
            .join("");

          showDialog(
            `
              <h2 id="modalHeading" class="modal-heading-center">${escapeHtml(item.title)}</h2>
              <hr class="card-divider">
              <div class="modal-outer-box">
                <div class="modal-inner-box">${rowsHtml}</div>
              </div>
            `,
            "is-wide",
            btn
          );
          return;
        }

        if (item.type === "article") {
          const bulletsHtml = item.bullets
            .map(
              (b) =>
                `<li><strong>${escapeHtml(b.lead)}</strong> ${escapeHtml(b.body)}</li>`
            )
            .join("");

          showDialog(
            `
              <h2 id="modalHeading" class="modal-heading-center">${escapeHtml(item.title)}</h2>
              <hr class="card-divider">
              <div class="modal-article-body">
                <p>${escapeHtml(item.introBeforeBold)}<strong>${escapeHtml(item.introBold)}</strong>${escapeHtml(item.introAfterBold)}</p>
                <div>
                  <p>${escapeHtml(item.listIntro)}</p>
                  <ul>${bulletsHtml}</ul>
                </div>
                <p>${escapeHtml(item.closing)}</p>
              </div>
            `,
            "is-wide",
            btn
          );
          return;
        }

        if (item.type === "contact") {
          const dynamicContacts = Array.isArray(item.contacts) && item.contacts.length > 0
            ? item.contacts
                .map(
                  (contact) => `
                    <li>
                      <a href="${escapeHtml(contact.whatsappUrl || "https://wa.me/6282226604645")}" target="_blank" rel="noopener noreferrer" class="info-item">
                        <span class="info-icon-circle">
                          <img src="/assets/icons/whatsapp.png" alt="WhatsApp" width="24" height="24">
                        </span>
                        <span>${escapeHtml(contact.name)} (${escapeHtml(contact.whatsappNumber)})</span>
                      </a>
                    </li>
                  `
                )
                .join("")
            : buildContactItemsHtml();

          showDialog(
            `
              <h2 id="modalHeading" class="modal-heading-center">${escapeHtml(item.title)}</h2>
              <hr class="card-divider">
              <div class="modal-soft-panel">
                <span class="contact-kicker">${escapeHtml(item.sectionLabel)}</span>
                <ul class="info-list">${dynamicContacts}</ul>
              </div>
            `,
            "is-compact",
            btn
          );
          return;
        }

        if (item.type === "social") {
          showDialog(
            `
              <h2 id="modalHeading" class="modal-heading-center">${escapeHtml(item.title)}</h2>
              <hr class="card-divider">
              <div class="modal-soft-panel">
                <span class="contact-kicker">${escapeHtml(item.sectionLabel)}</span>
                <ul class="info-list">${buildSocialItemsHtml()}</ul>
              </div>
            `,
            "is-compact",
            btn
          );
        }
      });
    });

    const buildModalCarouselHtml = (images, fallbackTitle) => {
      if (!Array.isArray(images) || images.length === 0) return "";
      const hasMultiple = images.length > 1;
      const dotsHtml = hasMultiple
        ? `<div class="carousel-dots" id="carouselDots">${images
            .map(
              (_, idx) =>
                `<button type="button" class="carousel-dot${idx === 0 ? " is-active" : ""}" data-slide="${idx}" aria-label="Foto ${idx + 1}"></button>`
            )
            .join("")}</div>`
        : "";
      const navHtml = hasMultiple
        ? `
          <button type="button" class="carousel-nav-btn carousel-nav-prev" id="carouselPrev" aria-label="Foto sebelumnya">
            <img src="/assets/icons/chevron-left.svg" alt="" width="28" height="28" aria-hidden="true">
          </button>
          <button type="button" class="carousel-nav-btn carousel-nav-next" id="carouselNext" aria-label="Foto berikutnya">
            <img src="/assets/icons/chevron-left.svg" alt="" width="28" height="28" aria-hidden="true">
          </button>
        `
        : "";
      return `
        <div class="modal-carousel">
          <div class="modal-carousel-stage">
            <img
              id="carouselImg"
              class="modal-carousel-img"
              src="${escapeHtml(images[0].src)}"
              alt="${escapeHtml(images[0].alt || fallbackTitle)}"
              width="832"
              height="450"
            >
            ${navHtml}
          </div>
          ${dotsHtml}
        </div>
      `;
    };

    const bindModalCarousel = (images, fallbackTitle) => {
      if (!Array.isArray(images) || images.length <= 1) return;
      const imgEl = document.getElementById("carouselImg");
      const prevBtn = document.getElementById("carouselPrev");
      const nextBtn = document.getElementById("carouselNext");
      const dots = Array.from(modalContent.querySelectorAll(".carousel-dot"));
      if (!imgEl) return;

      let activeSlide = 0;
      const renderSlide = (nextIdx) => {
        activeSlide = (nextIdx + images.length) % images.length;
        imgEl.src = images[activeSlide].src;
        imgEl.alt = images[activeSlide].alt || fallbackTitle;
        dots.forEach((d, idx) => d.classList.toggle("is-active", idx === activeSlide));
      };

      if (prevBtn) prevBtn.addEventListener("click", () => renderSlide(activeSlide - 1));
      if (nextBtn) nextBtn.addEventListener("click", () => renderSlide(activeSlide + 1));
      dots.forEach((dot) => {
        dot.addEventListener("click", () => renderSlide(Number(dot.dataset.slide)));
      });
    };

    /* 2. Ibadah (Popups with Banner/Gallery Carousel + WhatsApp Icon) */
    document.querySelectorAll("[data-ibadah]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const item = services[btn.dataset.ibadah];
        const loc = config.churchLocation || {};
        if (!item) return;

        const gallery =
          Array.isArray(item.gallery) && item.gallery.length > 0
            ? item.gallery
            : item.heroImage
            ? [{ src: item.heroImage, alt: `Banner ${item.title}` }]
            : [];

        const waHref = item.whatsappUrl || (config.contact && config.contact.phoneHref) || "https://wa.me/6282226604645";

        const sessionsHtml = (item.sessions || [])
          .map(
            (s) => `
              <div class="modal-session-block">
                <h3 class="modal-session-title">${escapeHtml(s.name)}</h3>
                <div class="modal-session-pill">
                  <span>${escapeHtml(s.day)}</span>
                  <span class="modal-session-sep" aria-hidden="true"></span>
                  <span>${escapeHtml(s.time)}</span>
                  <span class="modal-session-sep" aria-hidden="true"></span>
                  <span>${escapeHtml(s.room)}</span>
                </div>
                ${
                  s.image
                    ? `<div class="modal-session-media"><img src="${escapeHtml(s.image)}" alt="${escapeHtml(s.name)}" class="modal-session-img" loading="lazy"></div>`
                    : ""
                }
              </div>
            `
          )
          .join("");

        showDialog(
          `
          ${buildModalCarouselHtml(gallery, item.title)}
          <div class="modal-ibadah-header">
            <div class="modal-ibadah-header-text">
              <h2 id="modalHeading" class="modal-heading-left">${escapeHtml(loc.title || "GBT KAO Ngesrep (AOCC Semarang)")}</h2>
              <p class="modal-lead-copy">${escapeHtml(loc.address || "")}</p>
            </div>
            <div class="modal-action-row">
              <a href="${escapeHtml(loc.mapsUrl || "#")}" target="_blank" rel="noopener noreferrer" class="pill-btn pill-btn-dark">
                <img src="/assets/icons/location-pin.svg" alt="" width="20" height="20" aria-hidden="true">
                <span>Lihat Lokasi</span>
              </a>
              <a
                href="${escapeHtml(waHref)}"
                target="_blank"
                rel="noopener noreferrer"
                class="wa-icon-btn wa-icon-btn-lg"
                title="Hubungi via WhatsApp"
                aria-label="Hubungi WhatsApp ${escapeHtml(item.title)}"
              >
                <img src="/assets/icons/whatsapp.png" alt="" width="24" height="24" aria-hidden="true">
              </a>
            </div>
          </div>
          <hr class="card-divider">
          <div class="modal-ibadah-schedule-wrap">
            <span class="contact-kicker">${escapeHtml(item.categoryUpper || item.title)}</span>
            <div class="modal-schedule-list">${sessionsHtml}</div>
          </div>
        `,
          gallery.length > 0 ? "is-wide" : "",
          btn
        );

        bindModalCarousel(gallery, item.title);
      });
    });

    /* 3. Beranda / Bertumbuh Bersama (Carousel Popups + WhatsApp Icon) */
    document.querySelectorAll("[data-beranda]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const group = growthGroups[Number(btn.dataset.beranda)];
        if (!group) return;

        const images = Array.isArray(group.images) && group.images.length > 0 ? group.images : [];
        const waHref = group.whatsappUrl || (config.contact && config.contact.phoneHref) || "https://wa.me/6282226604645";

        showDialog(
          `
          ${buildModalCarouselHtml(images, group.title)}
          <hr class="card-divider">
          <div style="display:flex;flex-direction:column;gap:28px">
            <div class="modal-title-wa-row">
              <div style="display:flex;flex-direction:column;gap:12px">
                <h2 id="modalHeading" class="modal-heading-left">${escapeHtml(group.title)}</h2>
                <p class="modal-lead-copy">${escapeHtml(group.description)}</p>
              </div>
              <a
                href="${escapeHtml(waHref)}"
                target="_blank"
                rel="noopener noreferrer"
                class="wa-icon-btn wa-icon-btn-lg"
                title="Hubungi Narahubung via WhatsApp"
                aria-label="Hubungi WhatsApp Komsel ${escapeHtml(group.title)}"
              >
                <img src="/assets/icons/whatsapp.png" alt="" width="24" height="24" aria-hidden="true">
              </a>
            </div>
          </div>
        `,
          images.length > 0 ? "is-wide" : "",
          btn
        );

        bindModalCarousel(images, group.title);
      });
    });

    /* 4. Sermon Popups (Delegated so filtered cards always open the right sermon) */
    if (sermonGrid) {
      sermonGrid.addEventListener("click", (event) => {
        const ytLink = event.target.closest("[data-sermon-yt]");
        if (ytLink) {
          const ytSermon = sermons[Number(ytLink.dataset.sermonYt)];
          if (ytSermon) recordSermonView(ytSermon);
          return;
        }

        const btn = event.target.closest("[data-sermon]");
        if (!btn) return;

        const sermon = sermons[Number(btn.dataset.sermon)];
        if (!sermon) return;

        recordSermonView(sermon);

        const ytId = sermon.youtubeVideoId || extractYouTubeId(sermon.youtubeUrl);
        const ytUrl = sermon.youtubeUrl || (config.contact && config.contact.youtubeChannelUrl) || "#";
        const isLiked = likedSermonIds.has(String(sermon.id));
        const viewsCount = Number(sermon.viewsCount) || 0;
        const likesCount = Number(sermon.likesCount) || 0;
        const firmanHtml =
          sermon.summaryHtml && String(sermon.summaryHtml).trim() !== ""
            ? sermon.summaryHtml
            : sermon.summary
            ? `<p>${escapeHtml(sermon.summary).replace(/\n/g, "<br>")}</p>`
            : "<p>Ringkasan firman belum tersedia.</p>";

        const mediaHtml = ytId
          ? `
            <div class="modal-sermon-media">
              <iframe
                src="https://www.youtube-nocookie.com/embed/${encodeURIComponent(ytId)}?rel=0"
                title="${escapeHtml(sermon.title)}"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen
              ></iframe>
            </div>
          `
          : `
            <div class="modal-sermon-media is-poster">
              <img
                src="${escapeHtml(resolveSermonThumbnail(sermon))}"
                data-fallback="${escapeHtml(sermon.fallbackImage || "")}"
                alt="${escapeHtml(sermon.thumbnailAlt || sermon.title)}"
                width="872"
                height="489"
              >
              <a href="${escapeHtml(ytUrl)}" target="_blank" rel="noopener noreferrer" class="modal-yt-pill-lg">
                <span class="yt-pill-inner">
                  <img src="/assets/icons/youtube.svg" alt="" width="22" height="22" aria-hidden="true">
                  <span>YOUTUBE</span>
                </span>
                <img src="/assets/icons/arrow-up-right-dark.svg" alt="" width="20" height="20" aria-hidden="true">
              </a>
            </div>
          `;

        showDialog(
          `
            ${mediaHtml}
            <div style="display:flex;flex-direction:column;gap:28px">
              <div class="modal-sermon-header-row">
                <h2 id="modalHeading" class="modal-heading-left">${escapeHtml(sermon.title)}</h2>
                <div class="modal-sermon-actions">
                  <span class="sermon-stat-pill" aria-label="Dilihat ${escapeHtml(formatMetricCount(viewsCount))} kali">
                    <svg class="sermon-eye-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                      <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <span data-sermon-views="${escapeHtml(sermon.id)}">${escapeHtml(formatMetricCount(viewsCount))}</span>
                  </span>
                  <button
                    type="button"
                    class="sermon-like-btn${isLiked ? " is-liked" : ""}"
                    id="modalSermonLikeBtn"
                    aria-pressed="${isLiked ? "true" : "false"}"
                    aria-label="Sukai khotbah ${escapeHtml(sermon.title)}"
                  >
                    <span class="like-icon-wrap" aria-hidden="true">
                      <svg class="like-heart-svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                      </svg>
                      <span class="like-burst"><i></i><i></i><i></i><i></i><i></i><i></i></span>
                    </span>
                    <span class="like-label" data-like-label>${isLiked ? "Disukai" : "Suka"}</span>
                    <span class="like-count" data-sermon-likes="${escapeHtml(sermon.id)}">${escapeHtml(formatMetricCount(likesCount))}</span>
                  </button>
                  <a href="${escapeHtml(ytUrl)}" target="_blank" rel="noopener noreferrer" class="pill-btn pill-btn-dark modal-sermon-yt-cta">
                    <span>Tonton di YouTube</span>
                    <img src="/assets/icons/arrow-up-right-white.svg" alt="" width="18" height="18" aria-hidden="true">
                  </a>
                </div>
              </div>
              <div class="modal-sermon-meta">
                <div class="modal-kv-row" style="--kv-label-width: 150px">
                  <span class="modal-kv-label">Pembicara</span>
                  <span class="modal-kv-colon">:</span>
                  <span class="modal-kv-text">${escapeHtml(sermon.speaker)}</span>
                </div>
                <div class="modal-kv-row" style="--kv-label-width: 150px">
                  <span class="modal-kv-label">Tanggal</span>
                  <span class="modal-kv-colon">:</span>
                  <span class="modal-kv-text">${escapeHtml(sermon.fullDateLabel || sermon.dateLabel)}</span>
                </div>
                <div class="modal-kv-row" style="--kv-label-width: 150px">
                  <span class="modal-kv-label">Jam Ibadah</span>
                  <span class="modal-kv-colon">:</span>
                  <span class="modal-kv-text">${escapeHtml(sermon.timeLabel || "17:00 WIB")}</span>
                </div>
              </div>
              <hr class="card-divider">
              <div class="modal-sermon-firman">
                <h3 class="modal-sermon-firman-heading">Isi Firman</h3>
                <div class="modal-sermon-firman-body">${firmanHtml}</div>
              </div>
            </div>
          `,
          "is-wide",
          btn
        );

        const likeBtn = document.getElementById("modalSermonLikeBtn");
        if (likeBtn) {
          likeBtn.addEventListener("click", () => toggleSermonLike(sermon, likeBtn));
        }
      });
    }

    /* 5. Acara Popups (Synchronized Thumbnail + Gallery Carousel + WhatsApp) */
    document.querySelectorAll("[data-event]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const ev = events[Number(btn.dataset.event)];
        if (!ev) return;

        const gallery =
          Array.isArray(ev.gallery) && ev.gallery.length > 0
            ? ev.gallery
            : ev.thumbnail
            ? [{ src: ev.thumbnail, alt: ev.thumbnailAlt || ev.title }]
            : [];

        const waHref = ev.contactUrl || (config.contact && config.contact.phoneHref) || "https://wa.me/6282226604645";

        showDialog(
          `
          ${buildModalCarouselHtml(gallery, ev.title)}
          <div style="display:flex;flex-direction:column;gap:28px">
            <div style="display:flex;flex-direction:column;gap:14px">
              <h2 id="modalHeading" class="modal-heading-left">${escapeHtml(ev.title)}</h2>
              <p class="modal-lead-copy">${escapeHtml(ev.fullDescription || ev.summary)}</p>
            </div>
            <div class="modal-action-row">
              <a href="${escapeHtml(ev.ctaHref || "#pendaftaran")}" class="pill-btn pill-btn-dark" id="modalEventCta">
                <span>${escapeHtml(ev.ctaText || "Daftar Sebagai Anggota AOCC Semarang")}</span>
                <img src="/assets/icons/arrow-up-right-white.svg" alt="" width="20" height="20" aria-hidden="true">
              </a>
              <a
                href="${escapeHtml(waHref)}"
                target="_blank"
                rel="noopener noreferrer"
                class="wa-icon-btn wa-icon-btn-lg"
                title="Hubungi Narahubung Acara via WhatsApp"
                aria-label="Hubungi WhatsApp Acara ${escapeHtml(ev.title)}"
              >
                <img src="/assets/icons/whatsapp.png" alt="" width="24" height="24" aria-hidden="true">
              </a>
            </div>
          </div>
        `,
          gallery.length > 0 ? "is-wide" : "",
          btn
        );

        bindModalCarousel(gallery, ev.title);

        const eventCta = document.getElementById("modalEventCta");
        if (eventCta && (ev.ctaHref || "#pendaftaran").startsWith("#")) {
          eventCta.addEventListener("click", () => closeModal());
        }
      });
    });
  }

  /* ---------- Registration Form (06 Pendaftaran Anggota) ---------- */
  const regForm = document.getElementById("registrationForm");
  const formStatus = document.getElementById("formStatus");

  if (regForm && formStatus) {
    regForm.addEventListener("submit", async (e) => {
      e.preventDefault();

      const getVal = (snake, camel) => {
        const el = regForm.elements[snake] || regForm.elements[camel];
        return el ? String(el.value || "").trim() : "";
      };

      const firstName = getVal("first_name", "firstName");
      const lastName = getVal("last_name", "lastName");
      const churchOrigin = getVal("church_origin", "churchOrigin");
      const memberStatus = getVal("member_status", "memberStatus");
      const birthInfo = getVal("birth_info", "birthInfo");
      const email = getVal("email", "email");
      const phone = getVal("phone", "phone");

      formStatus.className = "form-status";

      if (!firstName || !lastName || !churchOrigin || !memberStatus || !birthInfo || !email || !phone) {
        formStatus.textContent = "Mohon lengkapi seluruh kolom pendaftaran terlebih dahulu.";
        formStatus.classList.add("is-error");
        return;
      }

      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        formStatus.textContent = "Format email belum valid. Mohon periksa kembali.";
        formStatus.classList.add("is-error");
        return;
      }

      const actionUrl = regForm.getAttribute("action");
      if (!actionUrl) {
        formStatus.textContent = `Terima kasih, ${firstName}! Data pendaftaran Anda telah tercatat (mode preview frontend).`;
        formStatus.classList.add("is-success");
        regForm.reset();
        return;
      }

      const submitBtn = regForm.querySelector('button[type="submit"]');
      const csrfMeta = document.querySelector('meta[name="csrf-token"]');
      const csrfToken = csrfMeta ? csrfMeta.getAttribute("content") : "";

      if (submitBtn) submitBtn.disabled = true;
      formStatus.textContent = "Mengirim pendaftaran Anda...";

      try {
        const response = await fetch(actionUrl, {
          method: "POST",
          headers: {
            Accept: "application/json",
            "X-CSRF-TOKEN": csrfToken || "",
          },
          body: new FormData(regForm),
        });

        const data = await response.json().catch(() => ({}));

        if (response.ok) {
          formStatus.textContent =
            data.message ||
            `Terima kasih, ${firstName}! Pendaftaran Anda berhasil dikirim.`;
          formStatus.classList.add("is-success");
          regForm.reset();
          const loadedAtInput = regForm.elements["form_loaded_at"];
          if (loadedAtInput) {
            loadedAtInput.value = String(Math.floor(Date.now() / 1000) - 5);
          }
          return;
        }

        const firstValidationError =
          data.errors && typeof data.errors === "object"
            ? Object.values(data.errors).flat()[0]
            : null;
        formStatus.textContent =
          firstValidationError ||
          data.message ||
          "Pendaftaran gagal dikirim. Mohon periksa kembali data Anda.";
        formStatus.classList.add("is-error");
      } catch (_err) {
        formStatus.textContent =
          "Terjadi gangguan koneksi saat mengirim data. Silakan coba beberapa saat lagi.";
        formStatus.classList.add("is-error");
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  }

  /* ---------- Artikel Page TOC Scroll Spy ---------- */
  const tocLinks = Array.from(document.querySelectorAll(".artikel-toc-link[data-toc]"));
  const tocIndicator = document.getElementById("artikelTocIndicator");
  if (tocLinks.length > 0) {
    const tocTargets = tocLinks
      .map((link) => document.getElementById(link.dataset.toc))
      .filter(Boolean);

    const updateArtikelToc = () => {
      const pos = window.scrollY + 200;
      let activeIndex = 0;
      tocTargets.forEach((sec, idx) => {
        if (sec.offsetTop <= pos) activeIndex = idx;
      });
      tocLinks.forEach((link, idx) => {
        link.classList.toggle("is-active", idx === activeIndex);
      });
      if (tocIndicator && tocTargets.length > 1) {
        const pct = (activeIndex / (tocTargets.length - 1)) * 210;
        tocIndicator.style.transform = `translateY(${pct}%)`;
      }
    };

    window.addEventListener("scroll", updateArtikelToc, { passive: true });
    updateArtikelToc();
  }
});
