@extends('layouts.app')

@section('title', 'Artikel — '.$brandName)

@section('content')
    <!-- ================= FLOATING NAVBAR ================= -->
    <header class="site-header is-floating" id="siteHeader">
        <div class="nav-shell">
            <a href="{{ route('home') }}" class="brand-logo" aria-label="{{ $brandName }}">
                <span class="brand-logo-frame">
                    <img src="{{ asset('assets/images/brand/aocc-logo-raw.png') }}" alt="{{ $brandName }}" class="brand-logo-img" width="152" height="32">
                </span>
            </a>
            <nav class="nav-links" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}#tentang" class="nav-link">Tentang</a>
                <a href="{{ route('home') }}#ibadah" class="nav-link">Ibadah</a>
                <a href="{{ route('home') }}#beranda" class="nav-link">Beranda</a>
                <a href="{{ route('home') }}#sermon" class="nav-link">Sermon</a>
                <a href="{{ route('home') }}#acara" class="nav-link">Acara</a>
                <a href="{{ route('artikel') }}" class="nav-link active" aria-current="page">Artikel</a>
            </nav>
            <div class="nav-actions">
                <a href="{{ route('home') }}#pendaftaran" class="pill-btn pill-btn-white nav-cta">
                    <span>Hubungi Kami</span>
                    <img src="{{ asset('assets/icons/arrow-up-right-dark.svg') }}" alt="" class="icon-img" width="20" height="20" aria-hidden="true">
                </a>
                <button class="mobile-menu-btn" id="mobileMenuBtn" type="button" aria-label="Buka Menu" aria-expanded="false">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
        <nav class="mobile-nav" id="mobileNav" aria-label="Navigasi Mobile" hidden>
            <a href="{{ route('home') }}#tentang" class="mobile-nav-link">Tentang</a>
            <a href="{{ route('home') }}#ibadah" class="mobile-nav-link">Ibadah</a>
            <a href="{{ route('home') }}#beranda" class="mobile-nav-link">Beranda</a>
            <a href="{{ route('home') }}#sermon" class="mobile-nav-link">Sermon</a>
            <a href="{{ route('home') }}#acara" class="mobile-nav-link">Acara</a>
            <a href="{{ route('artikel') }}" class="mobile-nav-link active">Artikel</a>
            <a href="{{ route('home') }}#pendaftaran" class="pill-btn pill-btn-white mobile-nav-cta">
                <span>Hubungi Kami</span>
                <img src="{{ asset('assets/icons/arrow-up-right-dark.svg') }}" alt="" class="icon-img" width="20" height="20" aria-hidden="true">
            </a>
        </nav>
    </header>

    <main class="artikel-main">
        <div class="container">
            <div class="artikel-layout">
                <!-- Left Sticky KONTEKS Sidebar -->
                <aside class="artikel-toc-card" aria-label="Daftar Isi Artikel">
                    <h2 class="artikel-toc-heading">Konteks</h2>
                    <hr class="card-divider">
                    <div class="artikel-toc-wrap">
                        <ul class="artikel-toc-list">
                            <li>
                                <a href="#tentang-aocc" class="artikel-toc-link is-active" data-toc="tentang-aocc">
                                    <img src="{{ asset('assets/icons/toc-dot-active.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                                    <span>Tentang AOCC Semarang</span>
                                </a>
                            </li>
                            <li>
                                <a href="#prinsip-bethel" class="artikel-toc-link" data-toc="prinsip-bethel">
                                    <img src="{{ asset('assets/icons/toc-dot-active.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                                    <span>Prinsip Pelayanan BETHEL</span>
                                </a>
                            </li>
                            <li>
                                <a href="#gerakan-gereja" class="artikel-toc-link" data-toc="gerakan-gereja">
                                    <img src="{{ asset('assets/icons/toc-dot-active.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                                    <span>Gerakan 5 Tujuan Gereja</span>
                                </a>
                            </li>
                            <li>
                                <a href="#menjadi-bagian" class="artikel-toc-link" data-toc="menjadi-bagian">
                                    <img src="{{ asset('assets/icons/toc-dot-active.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                                    <span>Menjadi Bagian dari AOCC</span>
                                </a>
                            </li>
                        </ul>
                        <div class="artikel-toc-track" aria-hidden="true">
                            <div class="artikel-toc-indicator" id="artikelTocIndicator"></div>
                        </div>
                    </div>
                </aside>

                <!-- Right Article Content -->
                <article class="artikel-content">
                    <div class="artikel-hero-wrap">
                        <img
                            src="{{ asset('assets/images/artikel/aocc-building.png') }}"
                            alt="Gedung AOCC — {{ $brandFullName }}"
                            class="artikel-hero-img"
                            width="880"
                            height="480"
                            fetchpriority="high"
                        >
                    </div>

                    <div class="artikel-body">
                        <h1 class="artikel-title">{{ $informasiTitle }}</h1>

                        <section class="artikel-section" id="tentang-aocc">
                            <h2>Tentang {{ $brandName }}</h2>
                            <p>{{ $informasiIntro }}</p>
                        </section>

                        <section class="artikel-section" id="prinsip-bethel">
                            <h2>Prinsip Pelayanan (BETHEL)</h2>
                            <ul>
                                @foreach($prinsipRows as $row)
                                    <li><strong>{{ $row['label'] }}:</strong> {{ $row['text'] }}</li>
                                @endforeach
                            </ul>
                        </section>

                        <section class="artikel-section" id="gerakan-gereja">
                            <h2>{{ $gerakanTitle }}</h2>
                            <ul>
                                @foreach($gerakanRows as $row)
                                    <li><strong>{{ $row['label'] }}:</strong> {{ $row['text'] }}</li>
                                @endforeach
                            </ul>
                        </section>

                        <section class="artikel-section" id="menjadi-bagian">
                            <h2>Menjadi Bagian dari AOCC</h2>
                            <p>{{ $informasiClosing }}</p>
                        </section>
                    </div>
                </article>
            </div>
        </div>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-top">
                <h2 class="footer-headline">Sampai Bertemu<br>di <em>{{ $brandName }}</em>.</h2>
                <div class="footer-cols">
                    <div class="footer-col-address">
                        <span class="footer-kicker">ALAMAT</span>
                        <p class="footer-text">{{ $churchAddress }}</p>
                        <p class="footer-text">Semarang, Jawa Tengah</p>
                    </div>
                    <div class="footer-col-links">
                        <span class="footer-kicker">TAUTAN</span>
                        <ul class="footer-links">
                            <li><a href="{{ route('home') }}#tentang">Tentang</a></li>
                            <li><a href="{{ route('home') }}#ibadah">Ibadah</a></li>
                            <li><a href="{{ route('home') }}#sermon">Sermon</a></li>
                            <li><a href="{{ route('home') }}#acara">Acara</a></li>
                            <li><a href="{{ route('home') }}#narahubung">Narahubung</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="footer-bottom">
                <a href="{{ route('home') }}" class="brand-logo" aria-label="{{ $brandName }}">
                    <span class="brand-logo-frame">
                        <img src="{{ asset('assets/images/brand/aocc-logo-raw.png') }}" alt="{{ $brandName }}" class="brand-logo-img" width="152" height="32" loading="lazy">
                    </span>
                </a>
                <p class="footer-copy">© {{ now()->year }} {{ $brandName }}</p>
            </div>
        </div>
    </footer>
@endsection
