# 01 — Software Requirements Specification (SRS)
## Website Resmi & Dashboard Admin AOCC

**Versi Dokumen:** 3.0 (Audit-Aligned & Monolithic Low-Resource Architecture)  
**Tanggal:** 24 November 2026  
**Status:** Revisi v3.0 — Diselaraskan terhadap [08_REQUIREMENTS_AUDIT.md](08_REQUIREMENTS_AUDIT.md) *(masih terdapat beberapa pertanyaan terbuka pada [09_DECISIONS_AND_ASSUMPTIONS.md](09_DECISIONS_AND_ASSUMPTIONS.md))*  
**Identitas Proyek:**
- **Nama singkat:** AOCC
- **Nama lengkap sementara:** Alfa Omega Church Community *(⚠️ belum diverifikasi terhadap identitas legal resmi gereja — dilarang menanam nama lengkap secara hardcoded di banyak file; wajib dikelola terpusat melalui `site_contents`)*

---

## 1. Tujuan Sistem & Batasan Infrastruktur

Sistem Informasi Website Resmi **AOCC** dibangun untuk operasional nyata gereja dengan prinsip kesederhanaan, keamanan, dan efisiensi pada **VPS produksi berkapasitas RAM 1 GB**:

1. **Website Publik (One-Page 7 Section)** berbasis Laravel Blade, HTML, CSS, dan JavaScript sebagai pusat informasi gereja.
2. **Dashboard Admin Terpisah** (desain custom Figma, tanpa Filament) dalam satu aplikasi Laravel yang sama (*single-origin*) untuk pengelolaan konten oleh 3 admin.
3. **Database Terpusat yang Ringan (`SQLite` awal, migrasi-ready ke `MySQL/MariaDB`)** dengan 11 tabel domain yang logis dan bebas duplikasi.
4. **Sistem Pesan Pengunjung (Hubungi Kami)** yang menyimpan pesan ke database terlebih dahulu lalu mengirim notifikasi via Gmail SMTP secara sinkron (`QUEUE_CONNECTION=sync`) tanpa kehilangan data bila SMTP gagal.

### Ringkasan Perubahan Utama v2.0 → v3.0
- Memperluas website dari 6 section menjadi **7 section** dengan menambahkan **Section 4: Bertumbuh Bersama** (`growth_groups`).
- Memodelkan seluruh 8 elemen **Section 2: Tentang** (termasuk `pastors`, `social_links`, `contact_persons`, serta teks/daftar terstruktur tanpa HTML mentah).
- Memisahkan `venue_name` dan `address` pada Ibadah, mendukung multi-jadwal per kategori.
- Menyelaraskan **Sermon** (tanggal + waktu opsional, validasi host YouTube + `youtube_video_id`, urutan opsional), **Acara** (tambah narahubung + alamat opsional + rekomendasi fallback acara terakhir), dan **Hubungi Kami** (`sender_phone` wajib, pilihan `purpose` + `Lainnya`, retry tracking & sanitasi error).
- Mengoreksi arsitektur routing dari REST API terpisah menjadi **monolitik Laravel `routes/web.php` single-origin** dengan preloading data modal di halaman awal.

---

## 2. Pengguna & Peran (Actors)

| Peran | Deskripsi | Hak Akses |
| :--- | :--- | :--- |
| **Pengunjung Publik** | Jemaat, simpatisan, atau masyarakat umum. | Melihat konten publik berstatus *published* pada 7 section, membuka modal detail, dan mengirim pesan melalui formulir Hubungi Kami. Tidak memiliki akun. |
| **Admin (3 Akun)** | Pengurus/tim media AOCC yang diprovisikan di database melalui Artisan CLI. | Ketiga akun memiliki **hak akses setara (penuh)** untuk mengelola seluruh konten website, narahubung, profil pendeta, media sosial, dan pesan pengunjung. |

> **Batasan Akun:** Tidak ada registrasi publik, tidak ada tabel `roles`/`permissions`, dan tidak ada fitur lupa password mandiri pada tahap awal.

---

## 3. Kebutuhan Fungsional (Functional Requirements)

### 3.1 Website Publik (7 Section dalam Satu Halaman)

| ID | Section | Kebutuhan Fungsional |
| :--- | :--- | :--- |
| **FR-PUB-01** | **1. Welcome Home** | Menampilkan teks utama `WELCOME HOME` (serta subjudul opsional dari `site_contents`) dan tombol **Jadwal Ibadah** yang melakukan navigasi langsung (*anchor scroll* frontend murni) ke section **Ibadah** tanpa request backend tambahan. |
| **FR-PUB-02** | **2. Tentang** | Menampilkan 8 komponen: (1) Informasi umum gereja, (2) Visi dan misi, (3) Foto & informasi pendeta (dari `pastors`), (4) Prinsip Pelayanan, (5) Information AOC/AOCC, (6) Gerakan Gereja, (7) Narahubung (dari `contact_persons` bertanda tampil di Tentang), dan (8) Media sosial dinamis (dari `social_links`). Mendukung teks biasa dan daftar terstruktur yang di-escape aman (tanpa raw HTML). |
| **FR-PUB-03** | **3. Ibadah** | Menampilkan 6 kategori terkelola & dapat diurutkan dari `worship_categories`: **Kids**, **Teens**, **Youth**, **Ibadah Raya**, **Kaum Pria**, dan **Kaum Wanita**. Klik kategori membuka modal berisi **nama tempat/venue (`venue_name`)**, **alamat (`address`)**, **waktu ibadah (`schedule_text`)**, dan informasi tambahan. Mendukung 1 atau lebih jadwal per kategori. |
| **FR-PUB-04** | **4. Bertumbuh Bersama** | Menampilkan 3 kelompok terkelola dari tabel terpisah `growth_groups`: **Youth**, **Profesional Muda**, dan **Keluarga** *(terpisah dari kategori Youth pada Ibadah)*. Klik kelompok membuka modal berisi informasi kelompok, nama tempat/venue, alamat, waktu, dan **narahubung** (relasi ke `contact_persons`). |
| **FR-PUB-05** | **5. Sermon** | Ditampilkan sebagai **kartu geser** (*horizontal slider*), **tanpa kategori**, dengan urutan default **terbaru di paling kiri**. Setiap kartu menampilkan thumbnail/foto YouTube, judul, pembicara, tanggal (dan waktu apabila tersedia), serta ringkasan. Klik kartu membuka modal detail sermon dan **video YouTube terhubung** (embed aman `youtube-nocookie.com`). |
| **FR-PUB-06** | **6. Acara** | Setiap kartu menampilkan thumbnail, judul, deskripsi pendek, lokasi, dan waktu. Klik kartu membuka modal berisi deskripsi lengkap, tautan eksternal, **narahubung** (relasi ke `contact_persons`), lokasi/alamat, dan waktu mulai/selesai. Homepage memprioritaskan acara mendatang; bila kosong, disiapkan rekomendasi fallback beberapa acara terakhir *(menunggu konfirmasi Project Leader)*. **Tidak ada** sistem RSVP, tiket, atau pendaftaran acara. |
| **FR-PUB-07** | **7. Hubungi Kami** | Menyediakan formulir dengan 5 field: **Nama lengkap** (wajib), **Nomor handphone** (wajib), **Email** (wajib), **Keperluan** (pilihan termasuk opsi *Lainnya*, daftar pilihan menunggu konfirmasi), dan **Isi pesan** (wajib). Backend memvalidasi input, menyimpan pesan ke `contact_messages` terlebih dahulu, lalu mencoba mengirim notifikasi Gmail SMTP secara sinkron dengan `Reply-To` alamat pengunjung. |
| **FR-PUB-08** | **Filter Publikasi & Preloading** | Halaman publik hanya menampilkan data berstatus `is_published = true` / `is_active = true`. Data untuk modal pada 7 section di-preload saat render awal `GET /` (dengan batas jumlah sermon & acara) agar klik modal tidak memicu query/request PHP-FPM baru. |

### 3.2 Autentikasi Admin

| ID | Kebutuhan | Detail |
| :--- | :--- | :--- |
| **FR-AUTH-01** | Login Berbasis Session (`web`) | Login di `/admin/login` menggunakan `username` + `password` pada guard `web` (`SESSION_DRIVER=file`) dengan CSRF dan rate limit. |
| **FR-AUTH-02** | Provisioning 3 Akun Admin | Pembuatan dan rotasi password akun admin dilakukan melalui Artisan command interaktif (`php artisan aocc:provision-admins`), tanpa kredensial di source code/Git. |
| **FR-AUTH-03** | Proteksi Seluruh Route Admin | Seluruh halaman dan mutasi dashboard admin dilindungi middleware `web`, `auth`, `active_admin` (`is_active = true`), dan `VerifyCsrfToken`. |
| **FR-AUTH-04** | Logout Aman | `POST /admin/logout` menginvalidasi session aktif dan meregenerasi CSRF token. |

### 3.3 Dashboard Admin (Custom Figma — Tanpa Filament)

| ID | Modul Pengelolaan | Kemampuan Admin |
| :--- | :--- | :--- |
| **FR-ADM-01** | Konten Situs (`site_contents`) | Mengubah konten teks/daftar terstruktur untuk Welcome Home & Tentang (informasi gereja, visi, misi, Prinsip Pelayanan, Information AOC/AOCC, Gerakan Gereja) serta identitas gereja terpusat. |
| **FR-ADM-02** | Profil Pendeta (`pastors`) | CRUD lengkap profil & foto pendeta, urutan tampilan, dan status publikasi. |
| **FR-ADM-03** | Narahubung (`contact_persons`) | CRUD terpusat narahubung yang dipakai ulang oleh Tentang, Bertumbuh Bersama, dan Acara, termasuk flag tampil di Tentang dan status aktif. |
| **FR-ADM-04** | Media Sosial (`social_links`) | CRUD dinamis tautan media sosial, urutan tampilan, dan status publikasi. |
| **FR-ADM-05** | Ibadah (`worship_categories` & `worship_contents`) | Kelola 6 kategori ibadah (nama, urutan, publikasi) serta CRUD 1 atau lebih jadwal/konten per kategori (venue, alamat, waktu, info tambahan). |
| **FR-ADM-06** | Bertumbuh Bersama (`growth_groups`) | CRUD & pengurutan 3 kelompok pertumbuhan beserta tempat, alamat, waktu, dan pemilihan narahubung. |
| **FR-ADM-07** | Sermon (`sermons`) | CRUD sermon (paginated), validasi URL YouTube, ekstraksi otomatis video ID, tanggal & waktu opsional, thumbnail opsional, urutan khusus opsional, dan publikasi. |
| **FR-ADM-08** | Acara (`events`) | CRUD acara (paginated), waktu mulai & selesai opsional, lokasi & alamat opsional, tautan eksternal, pemilihan narahubung, dan publikasi. |
| **FR-ADM-09** | Pesan Pengunjung (`contact_messages`) | Melihat daftar pesan (paginated), membaca detail, mengubah status (`unread`/`read`/`archived`), melihat status & jumlah percobaan email serta pesan error tersanitasi, memicu kirim ulang email secara aman (rate limited & status-checked), serta menghapus pesan spam. |

---

## 4. Kebutuhan Non-Fungsional (Non-Functional Requirements)

| Kategori | ID | Spesifikasi |
| :--- | :--- | :--- |
| **Efisiensi VPS 1 GB** | **NFR-RES-01** | Berjalan hanya dengan 2 daemon utama di VPS produksi (**Nginx** + **PHP-FPM `ondemand`**); `DB_CONNECTION=sqlite`, `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`; tanpa Redis, Docker, Octane, queue worker permanen, atau Node.js di VPS. |
| **Keamanan Autentikasi & Session** | **NFR-SEC-01** | Password di-hash dengan Bcrypt (minimal 12 rounds); cookie session `HttpOnly`, `SameSite=Lax`, `Secure=true` di produksi HTTPS; `serialization=json`; rate limit login; proteksi CSRF pada seluruh form/mutasi session. |
| **Keamanan Aplikasi (XSS/SQLi/Upload)** | **NFR-SEC-02** | Output Blade wajib di-escape (`{{ }}`) secara default, menghindari raw HTML; seluruh query memakai Eloquent/parameterized binding; URL YouTube divalidasi ketat berdasarkan host yang diizinkan; upload file hanya menerima gambar (`jpg,jpeg,png,webp`, maks 2 MB, menolak `.svg`/`.php`) dengan proteksi direktori `/storage/` di Nginx. |
| **Keamanan Kredensial & Data** | **NFR-SEC-03** | File `.env`, kredensial Gmail, dan database SQLite lokal tidak boleh masuk Git dan harus berada di luar webroot publik (`backend/public/`). |
| **Keamanan Email** | **NFR-SEC-04** | Alamat `From:` selalu menggunakan alamat SMTP gereja; alamat email pengunjung diletakkan di `Reply-To:`; error SMTP disanitasi sebelum disimpan di DB; endpoint kirim ulang dilindungi rate limit dan validasi status. |
| **Keandalan & Backup** | **NFR-REL-01** | Pesan Hubungi Kami wajib tersimpan di database sebelum percobaan SMTP. Database SQLite wajib memiliki backup berkala konsisten (`.backup`) + backup gambar upload ke lokasi off-site serta prosedur restore teruji. |
| **Performa & Portabilitas** | **NFR-PRF-01** | Pagination wajib untuk daftar panjang (`per_page <= 50`), *eager loading* untuk mencegah N+1, migrasi standar yang kompatibel SQLite dan MySQL/MariaDB, serta seluruh variabel `.env` wajib benar-benar terhubung ke `backend/config/*.php`. |

---

## 5. Di Luar Ruang Lingkup (Out of Scope)

- REST API stateless terpisah (kecuali ada kebutuhan klien eksternal di masa depan).
- Framework frontend SPA (React, Vue, Inertia, Livewire) & admin generator (Filament, Nova).
- Sistem RSVP, tiket, kuota, atau pendaftaran acara; kategori pada Sermon; registrasi publik; tabel `roles`/`permissions`; tabel `media` terpisah.
- Service berat di VPS 1 GB: Redis, Memcached, Elasticsearch, MongoDB, Docker, Laravel Octane, queue worker permanen, server database terpisah pada tahap awal, dan mail server mandiri.
