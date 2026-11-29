# 07 — Low-Resource Backend & VPS Architecture Guide
## Optimasi Website & Dashboard Admin AOCC untuk VPS RAM 1 GB

**Versi Dokumen:** 3.0 (Audit-Aligned — Security Hardening Nginx, Config Wiring & 11 Tabel)  
**Tanggal:** 24 November 2026  
**Target Infrastruktur:** VPS Produksi dengan RAM 1 GB  
**Prinsip Utama:** Berjalan dengan resource minimal, aman, terukur, mudah di-backup, dan siap di-upgrade — bukan menumpuk teknologi sebanyak mungkin.

---

## 1. Alasan Pemilihan SQLite sebagai Database Awal

Pada VPS dengan **RAM 1 GB**, daemon database terpisah (MySQL 8 / MariaDB) umumnya memakan **250–450 MB RAM permanen**, belum termasuk OS, Nginx, dan PHP-FPM. Untuk profil beban kerja AOCC:
- **Read-heavy:** Pengunjung membuka 1 halaman publik (`GET /` dengan data modal ter-preload sehingga klik modal tidak memicu query tambahan).
- **Write sangat rendah:** Hanya 3 admin memperbarui konten secara berkala + pengiriman formulir Hubungi Kami.
- **Session & Cache memakai `file` driver:** SQLite tidak terbebani operasi tulis pada setiap request HTTP.

### Koreksi Wajib Konfigurasi SQLite pada Laravel 13 (`backend/config/database.php`)
> **Temuan Audit (`ARCH-01`):** Pada repository aktual, `backend/config/database.php:41-44` saat ini masih hardcoded `null` / `'DEFERRED'`. Saat masuk tahap implementasi fondasi, `connections.sqlite` **wajib** disambungkan ke `env()` agar variabel `.env` benar-benar bekerja:
- `'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true)` *(sudah aktif di baris 40)*
- `'busy_timeout' => (int) env('DB_SQLITE_BUSY_TIMEOUT', 5000)`
- `'journal_mode' => env('DB_SQLITE_JOURNAL_MODE', 'WAL')`
- `'synchronous' => env('DB_SQLITE_SYNCHRONOUS', 'NORMAL')`
- `'transaction_mode' => env('DB_SQLITE_TRANSACTION_MODE', 'IMMEDIATE')`

Begitu juga di `backend/config/app.php:68` (`'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta')`) dan `backend/config/mail.php:48` (`'timeout' => (int) env('MAIL_TIMEOUT', 10)`).

### Lokasi & Keamanan File SQLite
- **Wajib di luar webroot `backend/public/`** dan **wajib di luar Git repository**.
- **Rekomendasi lokasi VPS produksi:** `/var/lib/aocc/aocc.sqlite` (milik `www-data:www-data`, direktori `750`, file `640`).
- **Lokasi lokal pengembangan:** `backend/database/database.sqlite` (sudah di-ignore di `backend/database/.gitignore` dan `.gitignore` root).

---

## 2. Service yang Digunakan vs. Sengaja Tidak Digunakan

### 2.1 Service Aktif di VPS Produksi (Hanya 2 Daemon Aplikasi)

| Service | Peran | Alasan Dipakai |
| :--- | :--- | :--- |
| **Nginx** | HTTPS, kompresi gzip, penyajian langsung asset statis (CSS/JS/WebP), proteksi `/storage/`, reverse proxy ke PHP-FPM | Hemat RAM (~15–30 MB), melayani file statis tanpa membangunkan PHP. |
| **PHP-FPM (`ondemand`)** | Menjalankan Laravel 13 (PHP 8.3+) pada `backend/routes/web.php` | Worker hanya dibuat saat ada request dinamis dan otomatis dimatikan saat idle. |
| **Cron (OS bawaan)** | Backup berkala SQLite (`.backup`) + sinkronisasi gambar upload | Bawaan Linux, hampir nol RAM. |
| **Gmail SMTP (eksternal)** | Mengirim notifikasi pesan Hubungi Kami (`From:` gereja, `Reply-To:` pengunjung) | Nol RAM mail server lokal & reputasi kirim terjaga. |

### 2.2 Service yang Sengaja TIDAK Digunakan pada Tahap Awal
- MySQL/MariaDB server terpisah (tahap awal), Redis/Memcached, Elasticsearch, MongoDB, Docker di VPS 1 GB, Laravel Octane, queue worker permanen (`queue:work` / Horizon), Node.js/Vite dev server di VPS, mail server mandiri, dan arsitektur microservice.

---

## 3. Audit Dependency Aplikasi

### 3.1 Production Dependencies (`backend/composer.json` — `require`)
Di VPS produksi wajib jalankan `composer install --no-dev --optimize-autoloader`:
- `php: ^8.3`
- `laravel/framework: ^13.17`
- `laravel/tinker: ^3.0` (ringan, CLI-only, nol RAM saat HTTP request)

### 3.2 Development-Only Dependencies (TIDAK Diinstal/Dijalankan di VPS)
- **PHP (`require-dev`):** `phpunit/phpunit`, `fakerphp/faker`, `mockery/mockery`, `laravel/pint`, `laravel/pail`, `laravel/pao`, `laravel/boost`, `nunomaduro/collision`.
- **Frontend (`backend/package.json` — build di komputer lokal saja):** `vite`, `tailwindcss`, `@tailwindcss/vite`, `laravel-vite-plugin` (`gsap`/`swiper` dievaluasi saat integrasi desain Figma — hapus jika tidak diperlukan).

---

## 4. Perkiraan Budget RAM & Konfigurasi Konservatif VPS 1 GB

> **Penting:** Angka berikut adalah **estimasi awal** (bukan jaminan kapasitas). Semua parameter wajib dievaluasi ulang berdasarkan pengukuran nyata di VPS produksi.

### 4.1 Estimasi Alokasi RAM (Total 1024 MB)
- **OS Linux + systemd + SSH + journald:** ~180–250 MB
- **Nginx (1 master + 1 worker):** ~15–30 MB
- **PHP-FPM Master + OPcache shared memory (64 MB):** ~80–100 MB
- **PHP-FPM Workers (`ondemand`, 0 saat idle; maks 2 aktif × ~40–65 MB):** 0 MB (idle) hingga ~130 MB
- **Buffer / Linux Page Cache / Cadangan Lonjakan:** ~400–550 MB
- **Swap File (direkomendasikan 1 GB di SSD):** Pengaman darurat lonjakan sesaat.

### 4.2 Rekomendasi Konfigurasi PHP-FPM (`/etc/php/8.3/fpm/pool.d/aocc.conf`)

```ini
[aocc]
user = www-data
group = www-data
listen = /run/php/php8.3-fpm-aocc.sock
listen.owner = www-data
listen.group = www-data
listen.mode = 0660

pm = ondemand
pm.max_children = 2
pm.process_idle_timeout = 10s
pm.max_requests = 300
request_terminate_timeout = 30s
```

**Cara Mengukur:** Jalankan `ps --no-headers -o rss,cmd -C php-fpm8.3` saat aplikasi menerima request untuk melihat RSS riil per worker sebelum mempertimbangkan menaikkan `pm.max_children`.

### 4.3 Rekomendasi Konfigurasi PHP & OPcache (`/etc/php/8.3/fpm/conf.d/99-aocc.ini`)

```ini
memory_limit = 128M
max_execution_time = 30
max_input_time = 30
upload_max_filesize = 3M
post_max_size = 5M
expose_php = Off

opcache.enable = 1
opcache.enable_cli = 0
opcache.memory_consumption = 64
opcache.interned_strings_buffer = 8
opcache.max_accelerated_files = 10000
opcache.validate_timestamps = 0
opcache.revalidate_freq = 0
```

> **Checklist Deploy Wajib:** Karena `opcache.validate_timestamps = 0`, setiap kali kode baru di-deploy wajib menjalankan `systemctl reload php8.3-fpm`.

### 4.4 Rekomendasi Konfigurasi Nginx (`/etc/nginx/sites-available/aocc`) — Hardened v3.0

Perbaikan keamanan dari audit (`ARCH-02` & `ARCH-03`):
1. **Memperbaiki bug `add_header` inheritance Nginx:** Header keamanan (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Strict-Transport-Security`) diulang secara konsisten di blok `location` yang memiliki `add_header Cache-Control`.
2. **Proteksi khusus direktori upload `/storage/`:** Blokir keras eksekusi `.php`/`.phtml`/`.phar` dan tolak `.svg` di `/storage/` untuk mencegah RCE dan Stored XSS.
3. **Document root sesuai struktur `/backend/`:** `root /var/www/aocc/backend/public;`.

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name domain-resmi-aocc.org www.domain-resmi-aocc.org;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name domain-resmi-aocc.org www.domain-resmi-aocc.org;

    root /var/www/aocc/backend/public;
    index index.php;

    ssl_certificate     /etc/letsencrypt/live/domain-resmi-aocc.org/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/domain-resmi-aocc.org/privkey.pem;

    client_max_body_size 5M;
    client_body_timeout 15s;
    send_timeout 15s;

    # Header keamanan default (diterapkan juga ulang di location yg memakai add_header)
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_comp_level 5;
    gzip_types text/plain text/css application/json application/javascript text/xml application/xml image/svg+xml;

    # Proteksi ketat direktori upload (/storage): blokir PHP & SVG, sajikan gambar aman langsung
    location ^~ /storage/ {
        location ~* \.(?:php|phtml|phar|svg)$ {
            deny all;
            return 404;
        }
        expires 30d;
        add_header Cache-Control "public, max-age=2592000";
        add_header X-Frame-Options "SAMEORIGIN" always;
        add_header X-Content-Type-Options "nosniff" always;
        add_header Referrer-Policy "strict-origin-when-cross-origin" always;
        add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
        access_log off;
        try_files $uri =404;
    }

    # Asset statis hasil build lokal (/build, font, ikon)
    location ~* \.(?:css|js|webp|jpg|jpeg|png|ico|woff2)$ {
        expires 30d;
        add_header Cache-Control "public, max-age=2592000, immutable";
        add_header X-Frame-Options "SAMEORIGIN" always;
        add_header X-Content-Type-Options "nosniff" always;
        add_header Referrer-Policy "strict-origin-when-cross-origin" always;
        add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
        access_log off;
        try_files $uri =404;
    }

    # Blokir file tersembunyi & file sensitif
    location ~ /\.(?!well-known).* {
        deny all;
        return 404;
    }

    location ~* \.(?:sqlite|sqlite3|db|sql|log|bak)$ {
        deny all;
        return 404;
    }

    # Routing monolitik Laravel (routes/web.php)
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm-aocc.sock;
        fastcgi_read_timeout 30s;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

---

## 5. Perintah Pemeriksaan Kapasitas VPS (Read-Only & Aman)

Jalankan perintah non-destruktif berikut di VPS sebelum konfigurasi final:

```bash
cat /etc/os-release && uname -a
free -h && swapon --show
nproc && lscpu | grep -E "Model name|CPU\(s\):"
df -h && df -i
ps aux --sort=-%mem | head -n 15
php -v
php -m | grep -iE "pdo|sqlite|mbstring|openssl|tokenizer|xml|ctype|fileinfo|curl|bcmath|gd|opcache"
which nginx php-fpm8.3 php-fpm8.4 sqlite3 certbot 2>&1
nginx -v 2>&1
systemctl is-active nginx php8.3-fpm php8.4-fpm 2>&1
```

**Syarat Wajib Laravel 13:** PHP >= 8.3 dengan ekstensi `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `curl`, `bcmath`, `opcache`.

---

## 6. Risiko & Kompromi Setiap Pilihan Arsitektur

| Keputusan | Manfaat Utama | Risiko / Kompromi | Mitigasi |
| :--- | :--- | :--- | :--- |
| **SQLite (awal)** | Hemat ~250–450 MB RAM, nol daemon DB | 1 writer aktif per milidetik (`SQLITE_BUSY` jika write serentak tinggi); single-server | `WAL`, `busy_timeout=5000`, `transaction_mode=IMMEDIATE`, session/cache di `file`, migrasi cross-DB siap MySQL/MariaDB. |
| **`SESSION_DRIVER=file` & `CACHE_STORE=file`** | Nol write lock ke SQLite, tanpa Redis | Hanya untuk 1 VPS; file session bisa menumpuk jika route GET publik memakai session | Route GET lanjutan read-only tanpa `StartSession`, pantau `df -i` (inode) secara berkala. |
| **`QUEUE_CONNECTION=sync`** | Hemat ~40–60 MB RAM (tanpa worker permanen) | Pengunjung menunggu ~1–5 detik saat kirim form Hubungi Kami | Simpan DB dulu, `MAIL_TIMEOUT=10` (terhubung ke `config/mail.php`), tangkap error tersanitasi, tombol resend aman di admin. |
| **`pm.max_children = 2` (`ondemand`)** | Melindungi VPS 1 GB dari OOM Killer | Request dinamis ke-3+ antre singkat saat 2 worker penuh | Preload data modal 7 section di `GET /` (klik modal = 0 request PHP), static asset dilayani langsung Nginx. |

---

## 7. Strategi Backup & Restore (Database + Gambar Upload)

> **Peringatan:** Jangan pernah memakai `cp` mentah pada SQLite aktif mode WAL. Gunakan `sqlite3 ... ".backup ..."` dan izin direktori backup **`700`** (hanya root/operator) karena berisi data jemaat & hash admin.

### 7.1 Backup Berkala (Lokal + Off-Site Terenkripsi)
```bash
# Contoh skrip backup (/usr/local/bin/aocc-backup.sh — jalankan via cron setelah disetujui)
TIMESTAMP=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/var/backups/aocc"
DB_FILE="/var/lib/aocc/aocc.sqlite"
UPLOAD_DIR="/var/www/aocc/backend/storage/app/public"

mkdir -p "$BACKUP_DIR"
chmod 700 "$BACKUP_DIR"

# 1. Backup SQLite konsisten
sqlite3 "$DB_FILE" ".timeout 5000" ".backup '${BACKUP_DIR}/aocc_${TIMESTAMP}.sqlite'"
gzip -9 "${BACKUP_DIR}/aocc_${TIMESTAMP}.sqlite"

# 2. Backup arsip gambar upload (foto pendeta, poster acara, thumbnail sermon)
tar -czf "${BACKUP_DIR}/uploads_${TIMESTAMP}.tar.gz" -C "$UPLOAD_DIR" .

# 3. Retensi lokal 14 hari
find "$BACKUP_DIR" -name "aocc_*.sqlite.gz" -mtime +14 -delete
find "$BACKUP_DIR" -name "uploads_*.tar.gz" -mtime +14 -delete
```
- **Salinan Off-Site Wajib:** Sinkronkan `/var/backups/aocc/` ke penyimpanan di luar VPS (misal Google Drive gereja / Cloudflare R2 / Backblaze B2 via `rclone` terenkripsi, atau `rsync`/`scp` ke mesin cadangan).

### 7.2 Prosedur Restore (Hanya dengan Persetujuan Eksplisit)
1. Aktifkan maintenance: `cd /var/www/aocc/backend && php artisan down`.
2. Dekompresi ke `/tmp/aocc_restore_test.sqlite` dan verifikasi `sqlite3 /tmp/aocc_restore_test.sqlite "PRAGMA integrity_check;"` (wajib hasil `ok`).
3. Cadangkan file database produksi saat ini (termasuk `-wal` & `-shm`) ke folder darurat.
4. Ganti `/var/lib/aocc/aocc.sqlite`, hapus `-wal`/`-shm` lama, set `chown www-data:www-data` & `chmod 640`.
5. Pulihkan gambar upload jika diperlukan, jalankan `php artisan up`, lalu verifikasi homepage & login admin.

---

## 8. Rencana Pengujian & Evaluasi (Tanpa Klaim Kapasitas Sebelum Diuji)

| Area | Metode Uji | Kriteria Lulus |
| :--- | :--- | :--- |
| **RAM Idle & Beban Bersamaan** | `free -h`, `vmstat 1`, `ps --no-headers -o rss,cmd -C php-fpm8.3` saat idle & uji 5–20 request paralel | Tidak memicu OOM Killer; swap minimal; worker mati setelah idle 10s. |
| **Homepage 7 Section & Modal** | Query log lokal + DevTools Network | Nol N+1 query; klik modal Ibadah/Bertumbuh Bersama/Sermon/Acara memicu **0 request PHP baru**. |
| **Auth, CSRF, XSS, Upload** | PHPUnit Feature Tests | Semua route admin menolak unauthenticated; XSS escaped; host YouTube ilegal ditolak; `.svg`/`.php` ditolak. |
| **Hubungi Kami & Resend Email** | PHPUnit + simulasi SMTP gagal | Pesan tetap tersimpan saat SMTP gagal; `Reply-To` = pengunjung; resend ditolak bila sudah `sent` & terkena rate limit. |
| **Concurrent Writes SQLite** | Uji kirim paralel beberapa pesan kontak + simpan konten admin | Nol error `SQLITE_BUSY` berkat `WAL` + `busy_timeout=5000`. |
| **Backup & Restore** | Simulasi `.backup` + `PRAGMA integrity_check` + restore di staging | Seluruh 11 tabel & gambar upload pulih 100%. |

---

## 9. Indikator Upgrade & Langkah Migrasi SQLite → MySQL/MariaDB

### Indikator Kapan Harus Upgrade VPS / Pindah ke MySQL/MariaDB
1. Error `SQLITE_BUSY` muncul berulang meski `WAL` + `busy_timeout` aktif.
2. Pemakaian RAM aktif rutin >75–80% atau swap aktif terus-menerus pada jam ibadah/acara besar.
3. Antrean request di PHP-FPM (`pm.max_children=2`) menyebabkan timeout berulang di log Nginx.
4. Muncul kebutuhan fitur baru yang menuntut background queue worker berat atau arsitektur multi-server.

### Langkah Migrasi SQLite → MySQL/MariaDB (11 Tabel)
1. Siapkan MySQL 8+ / MariaDB 10.6+ (`utf8mb4_unicode_ci`) pada VPS yang sudah di-upgrade atau managed DB.
2. `php artisan down` dan buat backup final SQLite via `.backup`.
3. Ubah `.env` ke `DB_CONNECTION=mysql` (atau `mariadb`) + kredensial server DB.
4. Jalankan `php artisan migrate --force` di database tujuan.
5. Transfer data secara berurutan sesuai ketergantungan FK:
   - Tahap 1 (Induk): `users` → `contact_persons`, `worship_categories`
   - Tahap 2 (Anak): `site_contents`, `pastors`, `social_links`, `worship_contents`, `growth_groups`, `sermons`, `events`, `contact_messages`
   - Reset auto-increment sequence pada seluruh tabel.
6. Verifikasi jumlah baris, relasi FK, login admin, dan tampilan 7 section publik.
7. Jalankan `php artisan config:cache` dan `php artisan up`.
