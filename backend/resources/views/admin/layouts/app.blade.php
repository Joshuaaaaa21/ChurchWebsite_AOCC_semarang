<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin AOCC Semarang')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <span class="admin-brand-mark" aria-hidden="true">AO</span>
                <div>
                    <div class="admin-brand-title">AOCC Semarang</div>
                    <div class="admin-brand-sub">Admin CMS Panel</div>
                </div>
            </div>

            <nav class="admin-nav" aria-label="Menu Admin">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    <span class="admin-nav-link-inner">
                        <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                        <span>Dashboard</span>
                    </span>
                </a>
                <a href="{{ route('admin.registrations.index') }}" class="admin-nav-link {{ request()->routeIs('admin.registrations.*') ? 'is-active' : '' }}">
                    <span class="admin-nav-link-inner">
                        <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg>
                        <span>Pendaftaran Anggota</span>
                    </span>
                    @if (($unreadRegistrationCount ?? 0) > 0)
                        <span class="nav-count-pill" title="Belum dibaca">{{ $unreadRegistrationCount }}</span>
                    @endif
                </a>

                <div class="admin-nav-section">Konten Gereja</div>
                <a href="{{ route('admin.site-contents.index') }}" class="admin-nav-link {{ request()->routeIs('admin.site-contents.*') ? 'is-active' : '' }}">
                    <span class="admin-nav-link-inner">
                        <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 5h16M4 12h16M4 19h10"/></svg>
                        <span>Profil &amp; Konten Situs</span>
                    </span>
                </a>
                <a href="{{ route('admin.pastors.index') }}" class="admin-nav-link {{ request()->routeIs('admin.pastors.*') ? 'is-active' : '' }}">
                    <span class="admin-nav-link-inner">
                        <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 20c1.5-4 5-6 8-6s6.5 2 8 6"/></svg>
                        <span>Gembala / Pendeta</span>
                    </span>
                </a>
                <a href="{{ route('admin.worship-categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.worship-categories.*') ? 'is-active' : '' }}">
                    <span class="admin-nav-link-inner">
                        <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/></svg>
                        <span>Kategori Ibadah</span>
                    </span>
                </a>
                <a href="{{ route('admin.worship-contents.index') }}" class="admin-nav-link {{ request()->routeIs('admin.worship-contents.*') ? 'is-active' : '' }}">
                    <span class="admin-nav-link-inner">
                        <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        <span>Jadwal &amp; Sesi Ibadah</span>
                    </span>
                </a>
                <a href="{{ route('admin.growth-groups.index') }}" class="admin-nav-link {{ request()->routeIs('admin.growth-groups.*') ? 'is-active' : '' }}">
                    <span class="admin-nav-link-inner">
                        <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-3-3.87M9 21v-2a4 4 0 0 0-4-4H4"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span>Beranda / Komsel</span>
                    </span>
                </a>
                <a href="{{ route('admin.sermons.index') }}" class="admin-nav-link {{ request()->routeIs('admin.sermons.*') ? 'is-active' : '' }}">
                    <span class="admin-nav-link-inner">
                        <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="3"/><path d="M10 9l5 3-5 3V9z"/></svg>
                        <span>Sermon / Khotbah</span>
                    </span>
                </a>
                <a href="{{ route('admin.events.index') }}" class="admin-nav-link {{ request()->routeIs('admin.events.*') ? 'is-active' : '' }}">
                    <span class="admin-nav-link-inner">
                        <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                        <span>Acara Gereja</span>
                    </span>
                </a>

                <div class="admin-nav-section">Kontak &amp; Medsos</div>
                <a href="{{ route('admin.contact-persons.index') }}" class="admin-nav-link {{ request()->routeIs('admin.contact-persons.*') ? 'is-active' : '' }}">
                    <span class="admin-nav-link-inner">
                        <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <span>Narahubung</span>
                    </span>
                </a>
                <a href="{{ route('admin.social-links.index') }}" class="admin-nav-link {{ request()->routeIs('admin.social-links.*') ? 'is-active' : '' }}">
                    <span class="admin-nav-link-inner">
                        <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.59 13.51l6.83 3.98M15.41 6.51l-6.82 3.98"/></svg>
                        <span>Media Sosial</span>
                    </span>
                </a>
            </nav>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <h1 class="admin-topbar-title">@yield('page_title', 'Panel Admin')</h1>
                <div class="admin-topbar-actions">
                    <span class="admin-user-pill">Masuk sebagai <strong>{{ auth()->user()?->name }}</strong></span>
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">Lihat Website ↗</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="admin-content">
                @if (session('status'))
                    <div class="alert alert-success" role="status">{{ session('status') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error" role="alert">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        <strong>Terdapat kesalahan input:</strong>
                        <ul style="margin: 6px 0 0 18px; padding: 0;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
