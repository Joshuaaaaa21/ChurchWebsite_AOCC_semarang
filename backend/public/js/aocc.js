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
    const heroSubtitle = document.getElementById("heroSubtitle");
    const heroCta = document.getElementById("heroCta");
    const heroCtaText = document.getElementById("heroCtaText");

    if (heroBgImg && config.hero.backgroundImage) {
      heroBgImg.src = config.hero.backgroundImage;
      heroBgImg.dataset.fallback = config.hero.fallbackImage || heroBgImg.dataset.fallback;
      if (config.hero.backgroundAlt) heroBgImg.alt = config.hero.backgroundAlt;
    }
    if (heroTitle && config.hero.scriptTitle) heroTitle.textContent = config.hero.scriptTitle;
    if (heroSubtitle && config.hero.subtitle) heroSubtitle.textContent = config.hero.subtitle;
    if (heroCta && config.hero.ctaHref) heroCta.href = config.hero.ctaHref;
    if (heroCtaText && config.hero.ctaLabel) heroCtaText.textContent = config.hero.ctaLabel;
  }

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
        const waHref = item.whatsappUrl || (config.contact && config.contact.phoneHref) || "https://wa.me/6282226604645";
        return `
        <article class="ibadah-card${item.heroImage ? " has-banner" : ""}">
          <div class="ibadah-card-tools">
            <a
              href="${escapeHtml(waHref)}"
              target="_blank"
              rel="noopener noreferrer"
              class="wa-icon-btn"
              title="Hubungi via WhatsApp"
              aria-label="Hubungi WhatsApp ${escapeHtml(item.title)}"
            >
              <img src="/assets/icons/whatsapp.png" alt="" width="22" height="22" aria-hidden="true">
            </a>
          </div>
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
      .map((group, idx) => {
        const waHref = group.whatsappUrl || (config.contact && config.contact.phoneHref) || "https://wa.me/6282226604645";
        return `
        <article class="beranda-row-wrap">
          <button type="button" class="beranda-row" data-beranda="${idx}">
            <span class="beranda-num">${escapeHtml(group.num)}</span>
            <span class="beranda-title">${escapeHtml(group.title)}</span>
            <span class="arrow-circle" aria-hidden="true">
              <img src="/assets/icons/arrow-up-right-dark.svg" alt="" width="24" height="24">
            </span>
          </button>
          <a
            href="${escapeHtml(waHref)}"
            target="_blank"
            rel="noopener noreferrer"
            class="wa-icon-btn beranda-wa-btn"
            title="Hubungi via WhatsApp"
            aria-label="Hubungi WhatsApp Komsel ${escapeHtml(group.title)}"
          >
            <img src="/assets/icons/whatsapp.png" alt="" width="22" height="22" aria-hidden="true">
          </a>
        </article>
      `;
      })
      .join("");
  }

  /* 04 SERMON Grid — Max 3 Visible Cards + Horizontal Slider + Month/Year 2026 Filter */
  const sermons = Array.isArray(config.sermons) ? config.sermons : [];
  const sermonGrid = document.getElementById("sermonGrid");
  const sermonMonthFilter = document.getElementById("sermonMonthFilter");
  const sermonYearFilter = document.getElementById("sermonYearFilter");
  const sermonNavArrows = document.getElementById("sermonNavArrows");
  const sermonPrevBtn = document.getElementById("sermonPrevBtn");
  const sermonNextBtn = document.getElementById("sermonNextBtn");

  const monthNamesId = {
    1: "Januari", 2: "Februari", 3: "Maret", 4: "April",
    5: "Mei", 6: "Juni", 7: "Juli", 8: "Agustus",
    9: "September", 10: "Oktober", 11: "November", 12: "Desember"
  };

  const updateSermonArrowState = () => {
    if (!sermonGrid || !sermonPrevBtn || !sermonNextBtn) return;
    const maxScroll = Math.max(0, sermonGrid.scrollWidth - sermonGrid.clientWidth - 4);
    sermonPrevBtn.disabled = sermonGrid.scrollLeft <= 4;
    sermonNextBtn.disabled = sermonGrid.scrollLeft >= maxScroll;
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

    sermonGrid.classList.toggle("is-slider", filtered.length > 3);
    if (sermonNavArrows) {
      sermonNavArrows.hidden = filtered.length <= 3;
    }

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
        const titleHtml = Array.isArray(sermon.cardTitleLines)
          ? sermon.cardTitleLines.map(escapeHtml).join("<br>")
          : escapeHtml(sermon.title);
        return `
          <article class="sermon-card">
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
              <a
                href="${escapeHtml(ytUrl)}"
                target="_blank"
                rel="noopener noreferrer"
                class="yt-pill"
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
              <h3 class="sermon-title">${titleHtml}</h3>
              <hr class="card-divider">
              <div class="sermon-meta-stack">
                <div class="meta-row">
                  <span class="meta-row-key">Pembicara</span>
                  <span class="meta-row-val">${escapeHtml(sermon.speaker)}</span>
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
    requestAnimationFrame(updateSermonArrowState);
  };

  renderSermons();

  if (sermonMonthFilter) {
    sermonMonthFilter.addEventListener("change", renderSermons);
  }
  if (sermonYearFilter) {
    sermonYearFilter.addEventListener("change", renderSermons);
  }
  if (sermonGrid) {
    sermonGrid.addEventListener("scroll", updateSermonArrowState, { passive: true });
    window.addEventListener("resize", updateSermonArrowState, { passive: true });
  }
  if (sermonPrevBtn && sermonGrid) {
    sermonPrevBtn.addEventListener("click", () => {
      sermonGrid.scrollBy({ left: -Math.max(320, sermonGrid.clientWidth * 0.9), behavior: "smooth" });
    });
  }
  if (sermonNextBtn && sermonGrid) {
    sermonNextBtn.addEventListener("click", () => {
      sermonGrid.scrollBy({ left: Math.max(320, sermonGrid.clientWidth * 0.9), behavior: "smooth" });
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
    const updateHeaderState = () => {
      header.classList.toggle("scrolled", window.scrollY > 40);

      if (sections.length === 0) return;
      const scrollPos = window.scrollY + 220;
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

    window.addEventListener("scroll", updateHeaderState, { passive: true });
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
        const btn = event.target.closest("[data-sermon]");
        if (!btn) return;

        const sermon = sermons[Number(btn.dataset.sermon)];
        if (!sermon) return;

        const ytId = sermon.youtubeVideoId || extractYouTubeId(sermon.youtubeUrl);
        const ytUrl = sermon.youtubeUrl || (config.contact && config.contact.youtubeChannelUrl) || "#";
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
            <div style="display:flex;flex-direction:column;gap:32px">
              <div class="modal-sermon-header-row">
                <h2 id="modalHeading" class="modal-heading-left">${escapeHtml(sermon.title)}</h2>
                <a href="${escapeHtml(ytUrl)}" target="_blank" rel="noopener noreferrer" class="pill-btn pill-btn-dark modal-sermon-yt-cta">
                  <span>Tonton di YouTube</span>
                  <img src="/assets/icons/arrow-up-right-white.svg" alt="" width="18" height="18" aria-hidden="true">
                </a>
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
                  <span class="modal-kv-label">Jam</span>
                  <span class="modal-kv-colon">:</span>
                  <span class="modal-kv-text">${escapeHtml(sermon.timeLabel || "17:00")}</span>
                </div>
              </div>
              <hr class="card-divider">
              <div class="modal-sermon-firman">
                <h3>Isi Firman</h3>
                <p>${escapeHtml(sermon.summary)}</p>
              </div>
            </div>
          `,
          "is-wide",
          btn
        );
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
