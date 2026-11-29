# 02 — Arsitektur Sistem & Aliran Data
## Website Resmi & Dashboard Admin AOCC (Versi 3.0 — Monolitik Single-Origin untuk VPS RAM 1 GB)

**Versi Dokumen:** 3.0 (Koreksi Routing Monolitik, 7 Section & Verifikasi Config Laravel 13)  
**Tanggal:** 24 November 2026

> Lihat [07_LOW_RESOURCE_ARCHITECTURE.md](07_LOW_RESOURCE_ARCHITECTURE.md) untuk rincian tuning Nginx/PHP-FPM/OPcache/SQLite serta strategi backup & upgrade, dan [09_DECISIONS_AND_ASSUMPTIONS.md](09_DECISIONS_AND_ASSUMPTIONS.md) untuk daftar keputusan dan pertanyaan terbuka.

---

## 1. Gambaran Umum Arsitektur Monolitik Single-Origin

AOCC dibangun sebagai **satu aplikasi Laravel 13 monolitik** di folder `/backend/` dengan **satu origin/domain** (tanpa REST API terpisah dan tanpa CORS lintas origin):

- **Website Publik:** Laravel Blade + HTML + CSS + JavaScript (asset dibangun di komputer lokal).
- **Dashboard Admin:** Laravel Blade + HTML + CSS + JavaScript berdasarkan desain custom Figma (tanpa Filament).
- **Routing:** Terpusat di `backend/routes/web.php` menggunakan session & CSRF bawaan Laravel.
- **Runtime VPS Produksi (RAM 1 GB):** Hanya 2 daemon aktif — **Nginx** (HTTPS, static assets, proteksi `/storage/`) dan **PHP-FPM (`pm = ondemand`)**.
- **Database & Storage:** **SQLite** (WAL mode, foreign keys aktif, di luar `backend/public/`) + `SESSION_DRIVER=file` + `CACHE_STORE=file` + `QUEUE_CONNECTION=sync`.

```mermaid
flowchart TB
    subgraph Client["Browser Pengguna — Single Origin (HTTPS)"]
        PUB["Website Publik (7 Section)\nBlade + HTML/CSS/JS\nModal & Scroll = Interaksi Frontend Murni"]
        ADM["Dashboard Admin Custom Figma\nBlade + HTML/CSS/JS\nSession Cookie + CSRF Token"]
    end

    subgraph VPS["VPS Produksi — RAM 1 GB (Hanya 2 Service Utama)"]
        NGINX["Nginx\nHTTPS + Gzip + Static CSS/JS/WebP + Blokir .php/.svg di /storage"]

        subgraph PHPFPM["PHP-FPM (pm = ondemand, max_children mulai 2, OPcache ON)"]
            WEB["routes/web.php\nMiddleware: web, csrf, throttle, auth, active_admin"]
            CTRL["Thin Controllers\n(PublicController, AdminAuthController, Admin CRUD Controllers)"]
            REQ["FormRequest Validation\n(Input, YouTube Host, Image MIME/Size, Anti-Spam)"]
            SVC["Service Layer\n(HomePageService, ContactMessageService, YouTubeUrlService, ImageStorageService)"]
            MODELS["Eloquent ORM (11 Model Domain — Cross-DB Standard SQL)"]
        end

        subgraph Disk["Filesystem VPS (Di Luar Webroot backend/public/)"]
            SQLITE[("SQLite DB\n/var/lib/aocc/aocc.sqlite\nWAL + FK ON + busy_timeout=5000")]
            FILES["Session & Cache Files\nbackend/storage/framework/*"]
            UPLOADS["Gambar Upload\nbackend/storage/app/public/"]
        end
    end

    subgraph External["Layanan Eksternal"]
        GMAIL["Gmail SMTP (Timeout 10s)\nFrom: Gereja | Reply-To: Pengunjung"]
        YT["YouTube No-Cookie Embed\n(Dimuat di Browser Saat Modal Diklik)"]
        BACKUP["Backup Off-Site Terenkripsi\n(SQLite .backup + Upload Gambar)"]
    end

    PUB -->|GET / & POST /contact-messages| NGINX
    ADM -->|/admin/*| NGINX
    PUB -.->|Iframe saat modal Sermon dibuka| YT

    NGINX -->|File statis langsung| UPLOADS
    NGINX -->|Dynamic PHP via Unix Socket| PHPFPM

    WEB --> CTRL --> REQ --> SVC --> MODELS --> SQLITE
    SVC --> FILES
    SVC --> UPLOADS
    SVC -->|SMTP sinkron try/catch| GMAIL
    SQLITE -.->|Cron .backup| BACKUP
    UPLOADS -.->|Sinkronisasi berkala| BACKUP
```

---

## 2. Perubahan Arsitektur dari v2.0 ke v3.0

| Aspek | Rancangan v2.0 | Rancangan v3.0 (Hasil Audit) | Alasan Perubahan |
| :--- | :--- | :--- | :--- |
| **Pola Routing** | Memisahkan `/api/v1/public/*` dan `/admin/api/*` | **Monolitik `backend/routes/web.php`** (Blade + dukungan JSON opsional via `Accept: application/json`) | Menghilangkan ambiguitas `routes/api.php` vs CSRF, menghindari pembuatan session file pada GET statis, dan memangkas kompleksitas. |
| **Interaksi Modal Publik** | Tiap klik modal memanggil endpoint API baru | **Preloaded saat render awal `GET /`** (modal & tombol *Jadwal Ibadah* = interaksi frontend murni) | Menghemat worker PHP-FPM (`pm.max_children = 2`) dan membuat modal terbuka instan (0 ms). |
| **Jumlah Section & Tabel** | 6 section, dikunci kaku 7 tabel | **7 section** (tambah *Bertumbuh Bersama*), **11 tabel logis** (tambah `growth_groups`, `pastors`, `social_links`, `contact_persons`) | Menutup gap audit tanpa menduplikasi data narahubung di 3 section. |
| **Konfigurasi Laravel 13** | Menulis variabel `.env` tanpa memeriksa `config/*.php` | **Pemetaan wajib `.env` ↔ `backend/config/*.php`** (Bagian 5) | Mencegah bug *silent no-op* pada timezone, SQLite WAL/busy_timeout, dan SMTP timeout. |
| **Lokasi Aplikasi** | Root repository | **`/backend/`** (`docs/` tetap di root) | Sesuai hasil restrukturisasi repository. |

---

## 3. Pemisahan Tanggung Jawab (Frontend vs Backend)

| Aksi Pengguna | Layer Penanggung Jawab | Request ke Backend? |
| :--- | :--- | :---: |
| Klik tombol **Jadwal Ibadah** di Welcome Home | Frontend murni (anchor scroll ke `#ibadah`) | Tidak |
| Navigasi antar 7 section & geser kartu Sermon | Frontend murni (CSS/JS) | Tidak |
| Klik modal 6 kategori **Ibadah** & 3 kelompok **Bertumbuh Bersama** | Frontend murni (data sudah di-preload saat `GET /`) | Tidak |
| Klik modal **Sermon** / **Acara** yang tampil di homepage | Frontend murni (data preloaded; iframe YouTube `youtube-nocookie.com` baru di-mount saat modal dibuka) | Tidak |
| Memuat halaman utama `GET /` (7 section) | Backend (`HomePageService`, *eager loading*, batas item, opsional cache file singkat) | Ya (1 request) |
| Muat halaman lanjutan Sermon / Acara (jika ada tombol *Lihat Lainnya*) | Backend (`GET /sermons?page=2`, `GET /events?page=2` — paginated, tanpa session baru) | Ya (on-demand) |
| Kirim formulir **Hubungi Kami** | Backend (`POST /contact-messages`, CSRF + throttle + honeypot + DB write + SMTP sinkron) | Ya |
| Login/Logout & CRUD **Dashboard Admin** | Backend (`/admin/*`, middleware `web` + `auth` + `active_admin` + CSRF) | Ya |

---

## 4. Aliran Data Utama & Struktur Folder Target (`/backend`)

### 4.1 Aliran Formulir Hubungi Kami (Zero Message Loss + Anti-Spam)

```mermaid
sequenceDiagram
    actor Visitor as Pengunjung
    participant Form as Form Hubungi Kami (Blade)
    participant MW as Middleware (web + CSRF + throttle)
    participant Req as StoreContactMessageRequest
    participant Svc as ContactMessageService
    participant DB as SQLite (contact_messages)
    participant Gmail as Gmail SMTP (timeout=10s)

    Visitor->>Form: Isi Nama, No. HP, Email, Keperluan, Pesan
    Form->>MW: POST /contact-messages
    MW->>Req: Validasi field + honeypot + waktu isi minimum + sanitasi header
    Req-->>Form: (Jika invalid) 422 / Redirect with errors
    Req->>Svc: Payload tervalidasi
    Svc->>DB: INSERT contact_messages (status='unread', email_delivery_status='pending', email_retry_count=0)
    DB-->>Svc: Tersimpan aman (commit selesai)
    Svc->>Gmail: Kirim email (From=MAIL_FROM_ADDRESS, Reply-To=sender_email) dalam try/catch
    alt SMTP Berhasil
        Gmail-->>Svc: OK
        Svc->>DB: UPDATE email_delivery_status='sent', email_sent_at=NOW(), email_retry_count=1, email_error=NULL
    else SMTP Gagal / Timeout
        Gmail-->>Svc: Exception
        Svc->>DB: UPDATE email_delivery_status='failed', email_retry_count=1, email_error=pesan_tersanitasi
        Note over Svc,DB: Pesan TETAP tersimpan & bisa dikirim ulang dari Dashboard Admin!
    end
    Svc-->>Form: Sukses ("Terima kasih, pesan Anda telah kami terima.")
```

### 4.2 Struktur Target Direktori di Dalam `/backend/app/` (Untuk Tahap Implementasi)

```text
backend/app/
├── Console/Commands/
│   └── ProvisionAdminsCommand.php          # Provisioning & rotasi password 3 admin
├── Enums/
│   ├── ContactMessageStatus.php            # Unread, Read, Archived
│   ├── EmailDeliveryStatus.php             # Pending, Sent, Failed
│   ├── ContactPurpose.php                  # Daftar pilihan keperluan + Other (konfirmasi PL)
│   └── SiteContentType.php                 # Text, LongText, List, Url, Image, Email
├── Http/
│   ├── Controllers/
│   │   ├── Public/
│   │   │   ├── HomeController.php          # GET / (preload 7 section) + paginated load-more
│   │   │   └── ContactMessageController.php# POST /contact-messages
│   │   └── Admin/
│   │       ├── AuthController.php          # GET/POST /admin/login, POST /admin/logout
│   │       ├── DashboardController.php     # GET /admin
│   │       ├── SiteContentController.php
│   │       ├── PastorController.php
│   │       ├── ContactPersonController.php
│   │       ├── SocialLinkController.php
│   │       ├── WorshipCategoryController.php
│   │       ├── WorshipContentController.php
│   │       ├── GrowthGroupController.php
│   │       ├── SermonController.php
│   │       ├── EventController.php
│   │       └── ContactMessageController.php
│   ├── Middleware/
│   │   └── EnsureAdminIsActive.php
│   └── Requests/
│       ├── Public/
│       └── Admin/
├── Mail/
│   └── NewContactMessageMail.php           # From: Gereja, Reply-To: Pengunjung
├── Models/                                 # 11 Eloquent Models
└── Services/
    ├── AdminAuthService.php
    ├── ContactMessageService.php
    ├── HomePageService.php
    ├── ImageStorageService.php
    └── YouTubeUrlService.php               # Validasi host YouTube & ekstraksi video ID
```

---

## 5. Audit & Koreksi Wajib Konfigurasi Laravel 13 (`backend/config/*.php`)

Hasil pemeriksaan langsung terhadap file konfigurasi aktual di repository menunjukkan beberapa variabel `.env` **belum dibaca** oleh `backend/config/*.php`. Pada tahap implementasi fondasi nanti, setiap variabel di `backend/.env.example` **wajib** memiliki koneksi eksplisit berikut agar tidak menjadi *silent no-op*:

| File Konfigurasi | Kondisi Aktual di Repo | Penyesuaian Wajib Saat Implementasi | Variabel `.env` Terkait |
| :--- | :--- | :--- | :--- |
| `backend/config/app.php:68` | `'timezone' => 'UTC'` *(hardcoded)* | `'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta')` | `APP_TIMEZONE=Asia/Jakarta` |
| `backend/config/app.php:122-123` | `'driver' => env('APP_MAINTENANCE_DRIVER', 'file')`, `'store' => env('APP_MAINTENANCE_STORE', 'database')` | Pastikan `APP_MAINTENANCE_DRIVER=file` (tidak menyentuh tabel `cache`) | `APP_MAINTENANCE_DRIVER=file` |
| `backend/config/database.php:40` | `'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true)` | Sudah benar — pertahankan `true` | `DB_FOREIGN_KEYS=true` |
| `backend/config/database.php:41-44` | `'busy_timeout' => null`, `'journal_mode' => null`, `'synchronous' => null`, `'transaction_mode' => 'DEFERRED'` | Sambungkan ke `env()`: `busy_timeout => (int) env('DB_SQLITE_BUSY_TIMEOUT', 5000)`, `journal_mode => env('DB_SQLITE_JOURNAL_MODE', 'WAL')`, `synchronous => env('DB_SQLITE_SYNCHRONOUS', 'NORMAL')`, `transaction_mode => env('DB_SQLITE_TRANSACTION_MODE', 'IMMEDIATE')` | `DB_SQLITE_BUSY_TIMEOUT`, `DB_SQLITE_JOURNAL_MODE`, `DB_SQLITE_SYNCHRONOUS`, `DB_SQLITE_TRANSACTION_MODE` |
| `backend/config/mail.php:48` | `'timeout' => null` *(hardcoded)* | `'timeout' => (int) env('MAIL_TIMEOUT', 10)` | `MAIL_TIMEOUT=10` |
| `backend/config/mail.php:113-116` | Hanya ada `'from'`, belum ada alamat tujuan gereja | Tambahkan key config khusus (misal `'church_to' => env('MAIL_CHURCH_TO_ADDRESS')`) agar tetap bekerja setelah `php artisan config:cache` | `MAIL_CHURCH_TO_ADDRESS` |
| `backend/config/session.php:21,172,185,202,231` | Sudah membaca `SESSION_DRIVER`, `SESSION_SECURE_COOKIE`, `SESSION_HTTP_ONLY`, `SESSION_SAME_SITE`, dan `serialization => 'json'` | Set di `.env`: `SESSION_DRIVER=file`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax`, `SESSION_SECURE_COOKIE=true` (produksi) | `SESSION_*` |
| `backend/config/cache.php:18,134` | Sudah membaca `CACHE_STORE` dan `serializable_classes => false` | Set di `.env`: `CACHE_STORE=file` | `CACHE_STORE=file` |
| `backend/config/queue.php:16,124` | `'default' => env('QUEUE_CONNECTION', 'database')`, `'failed.driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids')` | Set di `.env`: `QUEUE_CONNECTION=sync`, `QUEUE_FAILED_DRIVER=null` (atau `file`) agar tidak mencari tabel `failed_jobs` | `QUEUE_CONNECTION=sync`, `QUEUE_FAILED_DRIVER=null` |
| `backend/bootstrap/app.php:9-13` | Hanya mendaftarkan `web: __DIR__.'/../routes/web.php'` & `commands` & `health: '/up'` | Tetap gunakan `routes/web.php` (tidak perlu `routes/api.php`); daftarkan alias middleware `active_admin` saat implementasi | — |

### Template Target `backend/.env.example` (Hanya Variabel yang Benar-Benar Dibaca Config)

```dotenv
APP_NAME="AOCC"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Jakarta

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID
APP_MAINTENANCE_DRIVER=file

BCRYPT_ROUNDS=12

LOG_CHANNEL=daily
LOG_LEVEL=debug

# Database — SQLite Awal (Di luar public/ & di luar Git)
DB_CONNECTION=sqlite
# Lokal: backend/database/database.sqlite | VPS Produksi: /var/lib/aocc/aocc.sqlite
DB_DATABASE=
DB_FOREIGN_KEYS=true
DB_SQLITE_BUSY_TIMEOUT=5000
DB_SQLITE_JOURNAL_MODE=WAL
DB_SQLITE_SYNCHRONOUS=NORMAL
DB_SQLITE_TRANSACTION_MODE=IMMEDIATE

# Session, Cache & Queue — Hemat RAM (VPS 1 GB)
SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
SESSION_SECURE_COOKIE=false

CACHE_STORE=file
QUEUE_CONNECTION=sync
QUEUE_FAILED_DRIVER=null

# Filesystem Upload Gambar (BUKAN BLOB)
FILESYSTEM_DISK=public

# Mail — Gmail SMTP (App Password hanya di .env server, JANGAN commit)
MAIL_MAILER=log
MAIL_SCHEME=smtps
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_TIMEOUT=10
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="${APP_NAME}"
MAIL_CHURCH_TO_ADDRESS="church-inbox@example.com"
```

> **Catatan Produksi:** Di server produksi, ubah `APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=warning`, `APP_URL=https://domain-resmi`, `SESSION_SECURE_COOKIE=true`, `MAIL_MAILER=smtp`, serta isi `MAIL_USERNAME`, `MAIL_PASSWORD` (Google App Password), `MAIL_FROM_ADDRESS`, dan `MAIL_CHURCH_TO_ADDRESS`.
