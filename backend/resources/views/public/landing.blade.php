@extends('layouts.app')

@section('title', ($siteConfig['brand']['name'] ?? 'AOCC Semarang').' — Alfa-Omega Community Church')
@section('opening_intro', '1')

@section('content')
    @php
        $brand = $siteConfig['brand'] ?? [];
        $hero = $siteConfig['hero'] ?? [];
        $about = $siteConfig['about'] ?? [];
        $location = $siteConfig['churchLocation'] ?? [];
        $contact = $siteConfig['contact'] ?? [];
        $logoUrl = asset('assets/images/brand/aocc-logo-raw.png');
    @endphp

    <!-- ================= OPENING CINEMATIC INTRO STAGE ================= -->
    <div class="aocc-intro-stage" id="aoccIntroStage" hidden>
        <div class="aocc-intro-ambient" aria-hidden="true"></div>
        <div class="aocc-intro-logo" id="aoccIntroLogo" style="--logo-mask-url: url('{{ $logoUrl }}');" aria-hidden="true">
            <div class="aocc-logo-pieces">
                <img src="{{ $logoUrl }}" alt="" class="aocc-logo-piece piece-a" width="450" height="450" decoding="sync">
                <img src="{{ $logoUrl }}" alt="" class="aocc-logo-piece piece-o" width="450" height="450" decoding="sync">
                <img src="{{ $logoUrl }}" alt="" class="aocc-logo-piece piece-c1" width="450" height="450" decoding="sync">
                <img src="{{ $logoUrl }}" alt="" class="aocc-logo-piece piece-c2" width="450" height="450" decoding="sync">
                <img src="{{ $logoUrl }}" alt="" class="aocc-logo-piece piece-chev-bottom" width="450" height="450" decoding="sync">
                <img src="{{ $logoUrl }}" alt="" class="aocc-logo-piece piece-chev-mid" width="450" height="450" decoding="sync">
                <img src="{{ $logoUrl }}" alt="" class="aocc-logo-piece piece-chev-top" width="450" height="450" decoding="sync">
                <img src="{{ $logoUrl }}" alt="" class="aocc-logo-piece piece-sub-left" width="450" height="450" decoding="sync">
                <img src="{{ $logoUrl }}" alt="" class="aocc-logo-piece piece-sub-right" width="450" height="450" decoding="sync">
            </div>
            <div class="aocc-logo-unified">
                <img src="{{ $logoUrl }}" alt="" class="aocc-logo-solid-img" width="450" height="450" decoding="sync">
                <span class="aocc-logo-sheen"></span>
            </div>
        </div>
        <button type="button" class="aocc-intro-skip" id="aoccIntroSkipBtn" aria-label="Lewati animasi pembuka">
            <span>Lewati</span>
            <span class="aocc-intro-skip-arrow" aria-hidden="true">&rarr;</span>
        </button>
    </div>

    <!-- ================= NAVBAR ================= -->
    <header class="site-header" id="siteHeader">
        <div class="nav-shell">
            <a href="#hero" class="brand-logo" id="navbarBrandLogo" aria-label="{{ $brand['name'] ?? 'AOCC Semarang' }}">
                <span class="brand-logo-frame" id="navbarBrandLogoFrame">
                    <img src="{{ $logoUrl }}" alt="{{ $brand['name'] ?? 'AOCC Semarang' }}" class="brand-logo-img" width="152" height="32">
                </span>
            </a>
            <nav class="nav-links" aria-label="Navigasi Utama">
                <a href="#tentang" class="nav-link active" data-section="tentang">Tentang</a>
                <a href="#ibadah" class="nav-link" data-section="ibadah">Ibadah</a>
                <a href="#beranda" class="nav-link" data-section="beranda">Beranda</a>
                <a href="#sermon" class="nav-link" data-section="sermon">Sermon</a>
                <a href="#acara" class="nav-link" data-section="acara">Acara</a>
                <a href="{{ route('artikel') }}" class="nav-link">Artikel</a>
            </nav>
            <div class="nav-actions">
                <a href="#pendaftaran" class="pill-btn pill-btn-white nav-cta">
                    <span>Hubungi Kami</span>
                    <img src="{{ asset('assets/icons/arrow-up-right-dark.svg') }}" alt="" class="icon-img" width="20" height="20" aria-hidden="true">
                </a>
                <button class="mobile-menu-btn" id="mobileMenuBtn" type="button" aria-label="Buka Menu" aria-expanded="false">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
        <nav class="mobile-nav" id="mobileNav" aria-label="Navigasi Mobile" hidden>
            <a href="#tentang" class="mobile-nav-link">Tentang</a>
            <a href="#ibadah" class="mobile-nav-link">Ibadah</a>
            <a href="#beranda" class="mobile-nav-link">Beranda</a>
            <a href="#sermon" class="mobile-nav-link">Sermon</a>
            <a href="#acara" class="mobile-nav-link">Acara</a>
            <a href="{{ route('artikel') }}" class="mobile-nav-link">Artikel</a>
            <a href="#pendaftaran" class="pill-btn pill-btn-white mobile-nav-cta">
                <span>Hubungi Kami</span>
                <img src="{{ asset('assets/icons/arrow-up-right-dark.svg') }}" alt="" class="icon-img" width="20" height="20" aria-hidden="true">
            </a>
        </nav>
    </header>

    <main>
        <!-- ================= HERO ================= -->
        <section class="hero-section" id="hero">
            <div class="hero-bg" aria-hidden="true">
                <img
                    id="heroBgImg"
                    class="hero-bg-img"
                    src="{{ $hero['backgroundImage'] ?? asset('assets/images/hero/hero-worship-bg.png') }}"
                    data-fallback="{{ asset('assets/images/hero/hero-placeholder.svg') }}"
                    alt="{{ $hero['backgroundAlt'] ?? 'Suasana ibadah penyembahan di AOCC Semarang' }}"
                    width="1440"
                    height="970"
                    fetchpriority="high"
                >
                <div class="hero-overlay"></div>
            </div>
            <div class="hero-intro-curtain" id="heroIntroCurtain" aria-hidden="true"></div>
            <div class="container hero-content">
                <div class="hero-title-wrap" id="heroTitleWrap">
                    <h1 class="hero-script" id="heroTitle">{{ $hero['scriptTitle'] ?? 'Welcome Home' }}</h1>
                    <span class="hero-script hero-title-glow" id="heroTitleGlow" aria-hidden="true" hidden>{{ $hero['scriptTitle'] ?? 'Welcome Home' }}</span>
                    <span class="hero-ink-spark" id="heroInkSpark" aria-hidden="true" hidden></span>
                </div>
                <div class="hero-sub-group">
                    <p class="hero-subtitle" id="heroSubtitle" data-cms-key="hero_subtitle">{{ $hero['subtitle'] ?? '' }}</p>
                    <a href="#pendaftaran" class="pill-btn pill-btn-white" id="heroCta">
                        <span id="heroCtaText">{{ $hero['ctaLabel'] ?? 'Daftar Sebagai Anggota' }}</span>
                        <img src="{{ asset('assets/icons/arrow-up-right-dark.svg') }}" alt="" class="icon-img" width="20" height="20" aria-hidden="true">
                    </a>
                </div>
            </div>
        </section>

        <!-- ================= 01 TENTANG KAMI ================= -->
        <section class="section" id="tentang">
            <div class="container about-intro-inner">
                <div class="eyebrow eyebrow-centered">
                    <span class="eyebrow-num">01</span>
                    <span class="eyebrow-line"></span>
                    <span class="eyebrow-label">TENTANG KAMI</span>
                </div>
                <p class="about-lead" id="aboutLead">{{ $about['lead'] ?? '' }}</p>
            </div>
        </section>

        <section class="about-row-section" aria-label="Visi, Misi, dan Gembala">
            <div class="container">
                <div class="about-grid">
                    <div class="vision-mission-stack">
                        <article class="vm-card">
                            <span class="vm-kicker">VISI</span>
                            <p class="vm-text" id="aboutVision">{{ $about['vision'] ?? '' }}</p>
                        </article>
                        <article class="vm-card">
                            <span class="vm-kicker">MISI</span>
                            <p class="vm-text" id="aboutMission">{{ $about['mission'] ?? '' }}</p>
                        </article>
                    </div>
                    <figure class="pastor-card">
                        <img
                            id="pastorPhoto"
                            class="pastor-photo"
                            src="{{ $about['pastor']['photo'] ?? asset('assets/images/pastors/pdt-henoch-edi.png') }}"
                            data-fallback="{{ asset('assets/images/pastors/pastor-placeholder.svg') }}"
                            alt="{{ $about['pastor']['alt'] ?? 'Gembala AOCC Semarang' }}"
                            width="608"
                            height="677"
                            loading="lazy"
                        >
                        <div class="pastor-caption-wrap">
                            <figcaption class="pastor-caption" id="pastorCaption">{{ $about['pastor']['caption'] ?? 'Gembala : Pdt. Henoch Edi' }}</figcaption>
                        </div>
                    </figure>
                </div>
            </div>
        </section>

        <!-- ================= MENGENAL KAMI LEBIH DEKAT ================= -->
        <section class="dark-band-outer" aria-labelledby="discoverHeading">
            <div class="dark-band">
                <div class="container discover-inner">
                    <h2 id="discoverHeading" class="section-heading-serif heading-xl heading-white text-center">
                        Mengenal Kami Lebih Dekat
                    </h2>
                    <div class="discover-grid">
                        <div class="discover-col-left">
                            <button type="button" class="discover-card-dark" data-discover="prinsip">
                                <span class="discover-label">Prinsip Pelayanan</span>
                                <span class="arrow-circle" aria-hidden="true">
                                    <img src="{{ asset('assets/icons/arrow-up-right-white.svg') }}" alt="" width="24" height="24">
                                </span>
                            </button>
                            <button type="button" class="discover-card-dark" data-discover="informasi">
                                <span class="discover-label">Informasi AOCC</span>
                                <span class="arrow-circle" aria-hidden="true">
                                    <img src="{{ asset('assets/icons/arrow-up-right-white.svg') }}" alt="" width="24" height="24">
                                </span>
                            </button>
                            <button type="button" class="discover-card-dark" data-discover="gerakan">
                                <span class="discover-label">Gerakan Gereja</span>
                                <span class="arrow-circle" aria-hidden="true">
                                    <img src="{{ asset('assets/icons/arrow-up-right-white.svg') }}" alt="" width="24" height="24">
                                </span>
                            </button>
                        </div>
                        <div class="discover-col-right">
                            <button type="button" class="discover-card-light" data-discover="narahubung">
                                <span class="discover-label">Hubungi Narahubung</span>
                                <span class="arrow-circle" aria-hidden="true">
                                    <img src="{{ asset('assets/icons/arrow-up-right-white.svg') }}" alt="" width="24" height="24">
                                </span>
                            </button>
                            <button type="button" class="discover-card-light" data-discover="medsos">
                                <span class="discover-label">Media Sosial</span>
                                <span class="arrow-circle" aria-hidden="true">
                                    <img src="{{ asset('assets/icons/arrow-up-right-white.svg') }}" alt="" width="24" height="24">
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 02 IBADAH ================= -->
        <section class="section" id="ibadah">
            <div class="container">
                <div class="section-head">
                    <div class="eyebrow">
                        <span class="eyebrow-num">02</span>
                        <span class="eyebrow-line"></span>
                        <span class="eyebrow-label">IBADAH</span>
                    </div>
                    <h2 class="section-heading-serif heading-xl">Temukan ibadah yang tepat<br>untuk Anda.</h2>
                </div>
                <div class="ibadah-grid" id="ibadahGrid"></div>
            </div>
        </section>

        <!-- ================= 03 BERANDA (BERTUMBUH BERSAMA) ================= -->
        <section class="section section-soft" id="beranda">
            <div class="container">
                <div class="section-head">
                    <div class="eyebrow">
                        <span class="eyebrow-num">03</span>
                        <span class="eyebrow-line"></span>
                        <span class="eyebrow-label">BERANDA</span>
                    </div>
                    <h2 class="section-heading-serif heading-xl">Bertumbuh Bersama Anda</h2>
                </div>
                <div class="beranda-list" id="berandaList"></div>
            </div>
        </section>

        <!-- ================= 04 SERMON ================= -->
        <section class="dark-band-outer" id="sermon">
            <div class="dark-band">
                <div class="container">
                    <div class="section-header-split">
                        <div class="section-head">
                            <div class="eyebrow eyebrow-dark">
                                <span class="eyebrow-num">04</span>
                                <span class="eyebrow-line"></span>
                                <span class="eyebrow-label">SERMON</span>
                            </div>
                            <h2 class="section-heading-serif heading-xl heading-white">Firman Hidup, Setiap Waktu</h2>
                        </div>
                        <a href="{{ $contact['youtubeChannelUrl'] ?? 'https://www.youtube.com/@AOCCSemarang' }}" id="sermonMoreLink" target="_blank" rel="noopener noreferrer" class="pill-btn pill-btn-white">
                            <span>Selanjutnya</span>
                            <img src="{{ asset('assets/icons/arrow-up-right-dark.svg') }}" alt="" class="icon-img" width="20" height="20" aria-hidden="true">
                        </a>
                    </div>

                    <div class="sermon-controls-bar">
                        <div class="sermon-filters" role="group" aria-label="Filter Khotbah">
                            <label class="sermon-filter-field" for="sermonMonthFilter">
                                <span class="sermon-filter-label">Bulan</span>
                                <select id="sermonMonthFilter" name="sermon_month" class="sermon-filter-select">
                                    <option value="all">Semua Bulan</option>
                                    <option value="1">Januari</option>
                                    <option value="2">Februari</option>
                                    <option value="3">Maret</option>
                                    <option value="4">April</option>
                                    <option value="5">Mei</option>
                                    <option value="6">Juni</option>
                                    <option value="7">Juli</option>
                                    <option value="8">Agustus</option>
                                    <option value="9">September</option>
                                    <option value="10">Oktober</option>
                                    <option value="11">November</option>
                                    <option value="12">Desember</option>
                                </select>
                            </label>
                            <label class="sermon-filter-field" for="sermonYearFilter">
                                <span class="sermon-filter-label">Tahun</span>
                                <select id="sermonYearFilter" name="sermon_year" class="sermon-filter-select">
                                    <option value="2026" selected>2026</option>
                                </select>
                            </label>
                        </div>

                        <div class="sermon-slider-tools" id="sermonSliderTools" hidden>
                            <span class="sermon-slider-hint" id="sermonSliderHint"></span>
                            <div class="sermon-nav-arrows" id="sermonNavArrows" hidden>
                                <button type="button" class="sermon-nav-btn" id="sermonPrevBtn" aria-label="Geser khotbah ke kiri">
                                    <img src="{{ asset('assets/icons/chevron-left.svg') }}" alt="" width="22" height="22" aria-hidden="true">
                                </button>
                                <button type="button" class="sermon-nav-btn sermon-nav-next" id="sermonNextBtn" aria-label="Geser khotbah ke kanan">
                                    <img src="{{ asset('assets/icons/chevron-left.svg') }}" alt="" width="22" height="22" aria-hidden="true">
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="sermon-grid" id="sermonGrid" aria-label="Daftar Khotbah"></div>
                    <p class="visually-hidden" id="sermonSliderStatus" role="status" aria-live="polite"></p>
                </div>
            </div>
        </section>

        <!-- ================= 05 ACARA ================= -->
        <section class="section" id="acara">
            <div class="container">
                <div class="section-header-split">
                    <div class="section-head">
                        <div class="eyebrow">
                            <span class="eyebrow-num">05</span>
                            <span class="eyebrow-line"></span>
                            <span class="eyebrow-label">ACARA</span>
                        </div>
                        <h2 class="section-heading-serif heading-xl">Acara yang <em>akan datang</em>.</h2>
                    </div>
                    <a href="#pendaftaran" class="pill-btn pill-btn-dark">
                        <span>Selanjutnya</span>
                        <img src="{{ asset('assets/icons/arrow-up-right-white.svg') }}" alt="" class="icon-img" width="20" height="20" aria-hidden="true">
                    </a>
                </div>
                <div class="event-grid" id="eventGrid"></div>
            </div>
        </section>

        <!-- ================= 06 PENDAFTARAN ANGGOTA ================= -->
        <section class="section section-soft" id="pendaftaran">
            <div class="container">
                <div class="section-head">
                    <div class="eyebrow">
                        <span class="eyebrow-num">06</span>
                        <span class="eyebrow-line"></span>
                        <span class="eyebrow-label">PENDAFTARAN ANGGOTA</span>
                    </div>
                    <h2 class="section-heading-serif heading-xl">Daftar Sebagai Anggota AOCC</h2>
                </div>

                <div class="registration-grid">
                    <div class="panel-card">
                        <form id="registrationForm" class="registration-form" method="POST" action="{{ route('member-registrations.store') }}" novalidate>
                            @csrf
                            <input type="hidden" name="form_loaded_at" value="{{ now()->timestamp }}">
                            <div aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;">
                                <label for="website_hp">Website</label>
                                <input type="text" id="website_hp" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="form-fields-stack">
                                <div class="form-row-2">
                                    <div class="form-field">
                                        <label for="firstName">Nama Depan</label>
                                        <input type="text" id="firstName" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required>
                                    </div>
                                    <div class="form-field">
                                        <label for="lastName">Nama Belakang</label>
                                        <input type="text" id="lastName" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required>
                                    </div>
                                </div>
                                <div class="form-row-2">
                                    <div class="form-field">
                                        <label for="churchOrigin">Asal Gereja</label>
                                        <input type="text" id="churchOrigin" name="church_origin" value="{{ old('church_origin') }}" autocomplete="organization" required>
                                    </div>
                                    <div class="form-field">
                                        <label for="memberStatus">Status</label>
                                        <input type="text" id="memberStatus" name="member_status" value="{{ old('member_status') }}" required>
                                    </div>
                                </div>
                                <div class="form-field">
                                    <label for="birthInfo">Tempat Tanggal Lahir</label>
                                    <input type="text" id="birthInfo" name="birth_info" value="{{ old('birth_info') }}" autocomplete="bday" required>
                                </div>
                                <div class="form-field">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                                </div>
                                <div class="form-field">
                                    <label for="phone">Nomor Telepon</label>
                                    <div class="phone-input-wrap">
                                        <span class="phone-prefix">+62</span>
                                        <span class="phone-divider" aria-hidden="true"></span>
                                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel-national" required>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="pill-btn pill-btn-dark submit-btn">
                                <span>Daftar</span>
                                <img src="{{ asset('assets/icons/arrow-right-white.svg') }}" alt="" class="icon-img" width="16" height="16" aria-hidden="true">
                            </button>
                            <p
                                class="form-status @if(session('registration_success')) is-success @elseif($errors->any()) is-error @endif"
                                id="formStatus"
                                role="status"
                                aria-live="polite"
                            >{{ session('registration_success') ?? ($errors->any() ? $errors->first() : '') }}</p>
                        </form>
                    </div>

                    <aside class="panel-card contact-sidebar" id="narahubung">
                        <div class="contact-block">
                            <span class="contact-kicker">KONTAK KAMI</span>
                            <ul class="info-list" id="contactInfoList"></ul>
                        </div>
                        <hr class="card-divider">
                        <div class="contact-block">
                            <span class="contact-kicker">MEDIA SOSIAL</span>
                            <ul class="info-list" id="socialLinksList"></ul>
                        </div>
                    </aside>
                </div>
            </div>
        </section>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-top">
                <h2 class="footer-headline">Sampai Bertemu<br>di <em>{{ $brand['name'] ?? 'AOCC Semarang' }}</em>.</h2>
                <div class="footer-cols">
                    <div class="footer-col-address">
                        <span class="footer-kicker">ALAMAT</span>
                        <p class="footer-text" id="footerAddress">{{ $location['address'] ?? '' }}</p>
                        <p class="footer-text" id="footerCity">{{ $location['city'] ?? 'Semarang, Jawa Tengah' }}</p>
                    </div>
                    <div class="footer-col-links">
                        <span class="footer-kicker">TAUTAN</span>
                        <ul class="footer-links">
                            <li><a href="#tentang">Tentang</a></li>
                            <li><a href="#ibadah">Ibadah</a></li>
                            <li><a href="#sermon">Sermon</a></li>
                            <li><a href="#acara">Acara</a></li>
                            <li><a href="#narahubung">Narahubung</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="footer-bottom">
                <a href="#hero" class="brand-logo" aria-label="{{ $brand['name'] ?? 'AOCC Semarang' }}">
                    <span class="brand-logo-frame">
                        <img src="{{ asset('assets/images/brand/aocc-logo-raw.png') }}" alt="{{ $brand['name'] ?? 'AOCC Semarang' }}" class="brand-logo-img" width="152" height="32" loading="lazy">
                    </span>
                </a>
                <p class="footer-copy" id="footerCopy">{{ $brand['copyright'] ?? '© 2026 AOCC Semarang' }}</p>
            </div>
        </div>
    </footer>

    <!-- ================= NATIVE TOP-LAYER MODAL DIALOG ================= -->
    <dialog class="aocc-modal" id="detailModal" closedby="any" aria-labelledby="modalHeading">
        <button class="modal-close-btn" id="modalCloseBtn" type="button" aria-label="Tutup Pop-up">✕</button>
        <div class="modal-content-root" id="modalContent"></div>
    </dialog>
@endsection
