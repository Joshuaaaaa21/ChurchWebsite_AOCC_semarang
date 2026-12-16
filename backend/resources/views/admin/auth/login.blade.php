<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — AOCC Semarang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @php
        $adminCssFile = base_path('public/css/admin.css');
        $adminCssVersion = is_file($adminCssFile) ? filemtime($adminCssFile) : 1;
    @endphp
    <link rel="stylesheet" href="{{ route('assets.serve', ['path' => 'css/admin.css']) }}?v={{ $adminCssVersion }}">
</head>
<body>
    <main class="login-page">
        <div class="login-card">
            <span class="login-brand-chip">AOCC Semarang · Admin CMS</span>
            <h1 class="login-title">Masuk Panel Admin</h1>
            <p class="login-sub">Gunakan akun admin gereja untuk mengelola konten dan data pendaftaran jemaat.</p>

            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.authenticate') }}" class="form-grid">
                @csrf
                <div class="field">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        autocorrect="off"
                        autocapitalize="none"
                        spellcheck="false"
                        enterkeyhint="next"
                        required
                        autofocus
                    >
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <div class="password-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            enterkeyhint="done"
                            required
                        >
                        <button
                            type="button"
                            class="password-toggle"
                            id="togglePassword"
                            aria-pressed="false"
                            aria-label="Tampilkan kata sandi"
                        >Tampil</button>
                    </div>
                </div>

                <label class="checkbox-field">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat sesi login</span>
                </label>

                <button type="submit" class="btn btn-primary">Masuk ke Dashboard</button>
                <a href="{{ route('home') }}" class="btn btn-secondary">Kembali ke Halaman Utama</a>
            </form>
        </div>
    </main>

    <script>
        (function () {
            const btn = document.getElementById('togglePassword');
            const input = document.getElementById('password');
            if (!btn || !input) return;
            btn.addEventListener('click', () => {
                const showing = input.type === 'text';
                input.type = showing ? 'password' : 'text';
                btn.setAttribute('aria-pressed', showing ? 'false' : 'true');
                btn.textContent = showing ? 'Tampil' : 'Sembunyi';
            });
        })();
    </script>
</body>
</html>
