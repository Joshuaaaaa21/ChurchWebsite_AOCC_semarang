# AOCC — Website Resmi Gereja AOCC Semarang

Repository resmi pengembangan **Website Publik** dan **Dashboard Admin** untuk **AOCC Semarang**.  
Repository ini dirancang untuk menjadi fondasi kolaborasi tim yang terstruktur, ringan untuk kebutuhan VPS produksi berkapasitas **RAM 1 GB**, aman, dan mudah dikembangkan secara bertahap.

---

## Tentang Proyek

Website AOCC Semarang dibangun untuk kebutuhan operasional nyata gereja dengan tujuan:

- Menyampaikan informasi resmi gereja secara jelas dan terpusat.
- Memudahkan jemaat dan pengunjung mengetahui jadwal serta lokasi ibadah.
- Menyediakan informasi kelompok pertumbuhan (*Bertumbuh Bersama*).
- Menampilkan daftar sermon dan agenda acara gereja secara terkini.
- Memudahkan pengunjung menghubungi gereja melalui formulir kontak yang tersimpan rapi dan diteruskan ke email gereja.
- Menyediakan dashboard admin terpisah (desain custom dari Figma) untuk mengelola seluruh konten website secara terpusat.

---

## Fitur Website

Website publik dirancang sebagai halaman terpadu dengan **tujuh section utama**:

1. **Welcome Home** — Menampilkan sambutan utama `WELCOME HOME` beserta tombol **Jadwal Ibadah** yang mengarahkan pengunjung langsung ke section Ibadah.
2. **Tentang** — Memuat informasi umum gereja, visi dan misi, foto serta informasi pendeta, prinsip pelayanan, informasi AOCC, gerakan gereja, narahubung, dan tautan media sosial.
3. **Ibadah** — Menampilkan enam kategori ibadah yang dapat dikelola dan diurutkan: **Kids**, **Teens**, **Youth**, **Ibadah Raya**, **Kaum Pria**, dan **Kaum Wanita**.
4. **Bertumbuh Bersama** — Menampilkan tiga kelompok pertumbuhan: **Youth**, **Profesional Muda**, dan **Keluarga**.
5. **Sermon** — Ditampilkan dalam bentuk kartu geser (tanpa kategori, urutan terbaru di paling kiri) berisi thumbnail/foto YouTube, judul, pembicara, tanggal (dan waktu apabila tersedia), URL YouTube, serta ringkasan sermon.
6. **Acara** — Menampilkan informasi acara berupa thumbnail gambar, judul, deskripsi singkat, lokasi, waktu, serta detail lengkap beserta tautan eksternal dan narahubung (tanpa sistem RSVP, tiket, atau pendaftaran acara).
7. **Hubungi Kami** — Formulir pesan pengunjung (nama lengkap, nomor handphone, email, keperluan, isi pesan) yang dirancang menyimpan pesan ke database terlebih dahulu lalu mengirim notifikasi ke Gmail gereja.

Beberapa item pada section **Ibadah**, **Bertumbuh Bersama**, **Sermon**, dan **Acara** dapat diklik untuk membuka **modal/pop-up** yang menampilkan informasi lebih lengkap (seperti alamat, jadwal, narahubung, tautan eksternal, atau video YouTube terkait).

---

## Teknologi

Pemisahan status teknologi pada kondisi repository saat ini:

### Sudah Tersedia di Repository (`/backend`)
- **Laravel 13** (`laravel/framework: ^13.17`) — kerangka kerja backend utama.
- **PHP 8.3+** — target versi runtime pada `backend/composer.json`.
- **SQLite** — konfigurasi default awal Laravel (skema final hasil audit masih menunggu implementasi).
- **HTML, CSS, JavaScript** — template Blade, Tailwind CSS v4, dan Vite (masih berupa prototipe awal Fase 1, bukan frontend final).
- **Git & GitHub** — manajemen versi dan kolaborasi tim.

### Direncanakan / Belum Diimplementasikan
- **Skema Database Final & Migration v3** — penyesuaian tabel hasil audit untuk 7 section (SQLite awal, siap migrasi ke MySQL/MariaDB saat skala meningkat).
- **Autentikasi Session 3 Admin & CRUD Dashboard Custom Figma** — login `username` + `password` tanpa Filament dan tanpa registrasi publik.
- **Gmail SMTP Integration** — pengiriman notifikasi pesan pengunjung dari formulir Hubungi Kami dengan pencatatan status pengiriman.
- **Nginx & PHP-FPM (`ondemand`)** — target arsitektur web server dan runtime pada VPS produksi berkapasitas RAM 1 GB.

---

## Arsitektur

Seluruh sistem menggunakan **satu backend Laravel monolitik terpusat** (single-origin) untuk menjaga kesederhanaan, keamanan autentikasi session, dan efisiensi memori pada VPS RAM 1 GB:

- **Website Publik:** Menyajikan 7 section informasi gereja dalam satu domain yang sama dengan backend; asset statis (HTML, CSS, JS, gambar) dibangun di komputer lokal dan dilayani langsung oleh Nginx.
- **Dashboard Admin:** Antarmuka pengelolaan konten custom Figma yang dilindungi autentikasi session Laravel (3 admin dengan hak akses setara).
- **Backend Laravel (`/backend`):** Menangani routing, validasi input di server (*FormRequest*), logika bisnis (*Service*), autentikasi, dan penyimpanan file gambar.
- **Database:** Direncanakan menggunakan **SQLite** (mode WAL, foreign keys aktif, berada di luar webroot publik dan di luar Git) dengan migrasi standar agar mudah dimigrasi ke MySQL/MariaDB di masa depan.
- **Email Notification:** Menggunakan **Gmail SMTP** secara sinkron (`QUEUE_CONNECTION=sync`, tanpa queue worker permanen); pesan selalu disimpan ke database terlebih dahulu sebelum percobaan kirim email agar pesan tidak hilang bila SMTP gagal.
- **Efisiensi Resource:** Menggunakan `SESSION_DRIVER=file`, `CACHE_STORE=file`, dan `QUEUE_CONNECTION=sync` tanpa memasang Redis, Docker, Octane, atau daemon database terpisah pada VPS RAM 1 GB.

---

## Struktur Repository

Struktur folder aktual setelah restrukturisasi backend:

```text
.
├── backend/                    # Aplikasi Laravel 13 (backend utama)
│   ├── app/                    # Controllers, Models, Providers
│   ├── bootstrap/              # Bootstrap aplikasi & cache runtime (ignored)
│   ├── config/                 # Konfigurasi Laravel (app, auth, database, mail, dll.)
│   ├── database/               # Factories, migrations, seeders (SQLite lokal ignored)
│   ├── public/                 # Document root web server (index.php)
│   ├── resources/              # Views Blade, CSS, JS
│   ├── routes/                 # Definisi route web & console
│   ├── storage/                # Logs, sessions, cache, uploads lokal (ignored)
│   ├── tests/                  # PHPUnit Feature & Unit tests
│   ├── .env.example            # Template environment variables (tanpa secret)
│   ├── .gitignore              # Aturan ignore khusus Laravel backend
│   ├── .npmrc                  # Konfigurasi keamanan npm
│   ├── artisan                 # CLI Laravel
│   ├── composer.json           # Dependency PHP
│   ├── composer.lock           # Lock file Composer
│   ├── package.json            # Dependency build asset lokal
│   ├── package-lock.json       # Lock file npm
│   ├── phpunit.xml             # Konfigurasi PHPUnit
│   └── vite.config.js          # Konfigurasi Vite
├── docs/                       # Dokumentasi teknis, ERD, API & hasil audit
│   ├── 01_SRS.md
│   ├── 02_ARCHITECTURE.md
│   ├── 03_ERD.dbml
│   ├── 04_DATABASE_SCHEMA.md
│   ├── 05_API_CONTRACT.md
│   ├── 06_AGENT_RULES.md
│   ├── 07_LOW_RESOURCE_ARCHITECTURE.md
│   ├── 08_REQUIREMENTS_AUDIT.md
│   └── 09_DECISIONS_AND_ASSUMPTIONS.md
├── .editorconfig               # Standar format editor lintas tim
├── .gitattributes              # Aturan line-ending & diff Git
├── .gitignore                  # Aturan ignore root repository
└── README.md                   # Dokumentasi utama repository
```

> Catatan: Beberapa file tooling developer lokal (`AGENTS.md`, `boost.json`, `.mcp.json`, `.claude/`) masih berada di root sebagai kandidat review sebelum dibersihkan lebih lanjut.

---

## Development Status

Status faktual proyek saat ini:

| Tahapan | Status | Keterangan |
| :--- | :--- | :--- |
| Audit awal repository | **Selesai** | Struktur commit awal (`86a8caf`) dan environment lokal telah diaudit. |
| Dokumentasi arsitektur & ERD | **Selesai (Revisi v3.0)** | Seluruh dokumen `docs/01`–`07` telah diselaraskan terhadap hasil audit (7 section, 11 tabel, routing monolitik) dengan daftar keputusan & pertanyaan terbuka di [`docs/09_DECISIONS_AND_ASSUMPTIONS.md`](docs/09_DECISIONS_AND_ASSUMPTIONS.md). |
| Audit requirements & risiko | **Selesai** | Didokumentasikan di [`docs/08_REQUIREMENTS_AUDIT.md`](docs/08_REQUIREMENTS_AUDIT.md). |
| Restrukturisasi backend ke `/backend` | **Selesai** | Seluruh aplikasi Laravel telah dipindahkan ke `backend/`, `.gitignore` diperketat, dan `README.md` utama dibuat. |
| Implementasi migration final | **Belum dilakukan** | Menunggu konfirmasi 7 keputusan pada laporan audit dan ketersediaan PHP lokal; migration yang ada di `backend/database/migrations/` masih berasal dari prototipe awal `86a8caf`. |
| Autentikasi admin & CRUD | **Belum dilakukan** | Belum diimplementasikan. |
| Integrasi Gmail SMTP | **Belum dilakukan** | Belum diimplementasikan. |
| Frontend final (custom Figma) | **Belum dilakukan** | Tampilan di `backend/resources/views/` masih prototipe awal, belum desain final Figma. |
| Deployment ke VPS produksi | **Belum dilakukan** | Menunggu implementasi backend, pengujian, dan verifikasi spesifikasi VPS 1 GB. |

---

## Local Development

### Prasyarat Komputer Lokal
Sebelum menjalankan backend di komputer lokal, pastikan prasyarat berikut sudah terpasang dan aktif di `PATH`:
- **PHP 8.3 atau lebih baru** (dengan ekstensi `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `curl`, `bcmath`).
- **Composer** (versi 2.x).
- **Git** dan **Node.js / npm** (untuk build asset frontend lokal apabila dibutuhkan).

> **Catatan Environment Lokal Saat Ini:** Pada audit terakhir di mesin pengembangan utama, `php` dan `composer` belum terdeteksi di `PATH` aktif. Pastikan keduanya sudah terpasang (misalnya melalui Laragon atau Laravel Herd) sebelum menjalankan perintah Artisan dan Composer.

### Langkah Menjalankan Backend

1. **Masuk ke folder backend:**
   ```bash
   cd backend
   ```
2. **Install dependency PHP (Composer):**
   ```bash
   composer install
   ```
3. **Salin template environment:**
   ```bash
   cp .env.example .env
   ```
   *(Di PowerShell Windows: `Copy-Item .env.example .env`)*
4. **Konfigurasikan `.env` lokal** (sesuaikan `APP_NAME`, `APP_URL`, koneksi database SQLite/lokal, dan pengaturan mail lokal seperti `MAIL_MAILER=log`).
5. **Generate application key** (jika `APP_KEY` pada `.env` masih kosong):
   ```bash
   php artisan key:generate
   ```
6. **Siapkan file database SQLite lokal** sesuai rancangan yang sedang digunakan (pastikan file `backend/database/database.sqlite` tersedia secara lokal dan tidak masuk Git).
7. **Jalankan migration hanya setelah file migration ditinjau dan disetujui:**
   ```bash
   php artisan migrate
   ```
   > **Peringatan:** Jangan menjalankan `php artisan migrate:fresh` atau perintah yang menghapus data tanpa persetujuan dan backup terlebih dahulu.
8. **Jalankan Laravel development server:**
   ```bash
   php artisan serve
   ```

---

## Environment Variables

- Seluruh kredensial dan konfigurasi sensitif (`APP_KEY`, kredensial database, `MAIL_USERNAME`, App Password `MAIL_PASSWORD`, alamat email tujuan, serta pengaturan cookie produksi) **wajib disimpan hanya di file `backend/.env`** pada masing-masing komputer lokal atau server produksi.
- File `backend/.env` dan `backend/database/*.sqlite*` sudah dilindungi oleh `.gitignore` agar **tidak pernah terunggah ke GitHub**.
- Gunakan [`backend/.env.example`](backend/.env.example) sebagai referensi struktur variabel tanpa menuliskan password atau secret asli.

---

## Contribution & Git Workflow

Agar kolaborasi tim tetap aman dan terkontrol:

1. **Gunakan branch terpisah** untuk setiap pekerjaan atau fitur (misalnya `feat/auth-admin`, `fix/contact-validation`, `docs/update-erd`).
2. **Jangan melakukan direct push ke branch utama** (`main` / `master`) saat pengembangan fitur berjalan bersama tim.
3. **Buat Pull Request (PR)** untuk setiap perubahan yang siap digabungkan.
4. **Tinjau perubahan sebelum merge** (periksa diff, validasi keamanan, serta hasil test PHPUnit apabila environment sudah siap).
5. **Dilarang keras melakukan commit file `.env`, credential asli, log lokal, atau database SQLite aktual.**

---

## Documentation

Seluruh dokumentasi perancangan dan audit proyek tersedia di folder `docs/`:

- [01 — Software Requirements Specification (SRS)](docs/01_SRS.md)
- [02 — Arsitektur Sistem & Aliran Data](docs/02_ARCHITECTURE.md)
- [03 — Entity Relationship Diagram (DBML)](docs/03_ERD.dbml)
- [04 — Dokumentasi Skema Database](docs/04_DATABASE_SCHEMA.md)
- [05 — API Contract & Endpoint Specification](docs/05_API_CONTRACT.md)
- [06 — Agent & Engineering Rules](docs/06_AGENT_RULES.md)
- [07 — Low-Resource Architecture Guide (VPS RAM 1 GB)](docs/07_LOW_RESOURCE_ARCHITECTURE.md)
- [08 — Requirements, Architecture & Security Audit Report](docs/08_REQUIREMENTS_AUDIT.md)
- [09 — Decisions, Assumptions & Open Questions](docs/09_DECISIONS_AND_ASSUMPTIONS.md)
