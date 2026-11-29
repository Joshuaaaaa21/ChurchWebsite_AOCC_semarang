# 04 — Dokumentasi Skema Database
## Website Resmi & Dashboard Admin AOCC

**Versi Dokumen:** 3.0 (Audit-Aligned — 11 Tabel Domain Logis, Bebas Duplikasi, Cross-DB)  
**Tanggal:** 24 November 2026  
**Database Awal:** SQLite 3 (`WAL`, `DB_FOREIGN_KEYS=true`, `busy_timeout=5000`, `synchronous=NORMAL`, `transaction_mode=IMMEDIATE`)  
**Target Upgrade:** MySQL 8+ / MariaDB 10.6+ (`InnoDB`, `utf8mb4_unicode_ci`)

---

## 1. Evaluasi & Ringkasan 11 Tabel Domain

Skema v3.0 tidak memaksakan jumlah tabel tertentu secara artifisial. Setiap tabel memiliki tanggung jawab tunggal yang jelas sesuai 7 section website publik dan bebas duplikasi data:

| No | Tabel | Section / Fungsi | Perubahan dari v2.0 |
| :-: | :--- | :--- | :--- |
| 1 | `users` | 3 admin setara (login `username` + `password`) | Tetap |
| 2 | `site_contents` | Identitas gereja terpusat, Section 1 (Welcome Home), dan teks/daftar Section 2 (Tentang) | Tambah tipe `list` (JSON array terstruktur, tanpa raw HTML) & section `identity` |
| 3 | `pastors` | Foto & profil pendeta (Section 2 Tentang) | **Baru di v3.0** |
| 4 | `social_links` | Media sosial dinamis (Section 2 Tentang) | **Baru di v3.0** |
| 5 | `contact_persons` | Narahubung terpusat untuk **Tentang**, **Bertumbuh Bersama**, dan **Acara** | **Baru di v3.0** (menghilangkan duplikasi di 3 section) |
| 6 | `worship_categories` | 6 kategori Ibadah (Section 3) | Tetap (terpisah tegas dari `growth_groups`) |
| 7 | `worship_contents` | Detail venue, alamat, dan jadwal Ibadah (`1:N` terhadap `worship_categories`) | Pisah `venue_name` & `address`, dukung multi-jadwal per kategori |
| 8 | `growth_groups` | 3 kelompok **Bertumbuh Bersama** (Section 4): Youth, Profesional Muda, Keluarga | **Baru di v3.0** |
| 9 | `sermons` | Daftar sermon tanpa kategori (Section 5, terbaru paling kiri) | Pisah `sermon_date` + `sermon_time` opsional, `youtube_url` + `youtube_video_id`, `display_order` opsional |
| 10 | `events` | Agenda acara tanpa RSVP/tiket (Section 6) | Tambah `contact_person_id`, `venue_name` + `address` opsional, `short_description` & `description` |
| 11 | `contact_messages` | Pesan pengunjung Hubungi Kami + status email Gmail (Section 7) | `sender_phone` **wajib**, `purpose` + `purpose_other`, tambah `email_retry_count` & error tersanitasi |

### Keputusan Evaluasi Penting
1. **Ibadah Multi-Jadwal (`worship_contents` `1:N` terhadap `worship_categories`):** Satu kategori (misalnya *Ibadah Raya*) bisa memiliki lebih dari 1 jadwal/sesi (Pagi & Sore) tanpa perlu membuat tabel ketiga (`worship_schedules`). Setiap baris `worship_contents` merepresentasikan satu sesi/jadwal lengkap beserta `venue_name`, `address`, `schedule_text`, dan `display_order`.
2. **Pemisahan `Youth` Ibadah vs `Youth` Bertumbuh Bersama:** Walaupun sama-sama bernama *Youth*, kategori ibadah di `worship_categories` dan kelompok pertumbuhan di `growth_groups` adalah entitas dan konteks berbeda sehingga disimpan di tabel terpisah.
3. **Tanpa HTML Mentah di `site_contents`:** Untuk konten daftar (seperti *Misi* atau *Prinsip Pelayanan*), gunakan `content_type = 'list'` berisi JSON array teks biasa (misal `["Poin 1", "Poin 2"]` atau `[{"title":"...","body":"..."}]`) yang dirender melalui Blade ter-escape (`{{ }}`), **bukan** HTML mentah (`{!! !!}`).
4. **Kompatibilitas SQLite ↔ MySQL/MariaDB:** Tidak memakai native MySQL `ENUM`, tidak memakai `BLOB`, tidak memakai fungsi SQL khusus vendor, `DB_FOREIGN_KEYS=true`, dan tidak menggunakan `softDeletes()`.

---

## 2. Detail Struktur 11 Tabel

### 2.1 `users`
| Kolom | Blueprint Laravel | Null | Default | Keterangan |
| :--- | :--- | :-: | :--- | :--- |
| `id` | `id()` | NO | — | Primary Key |
| `name` | `string('name', 120)` | NO | — | Nama tampilan admin |
| `username` | `string('username', 50)->unique()` | NO | — | **UNIQUE.** Kredensial login |
| `email` | `string('email', 150)->nullable()->unique()` | YES | `NULL` | Opsional internal |
| `password` | `string('password')` | NO | — | Hash Bcrypt (`BCRYPT_ROUNDS=12`) |
| `is_active` | `boolean('is_active')->default(true)` | NO | `1` | Status aktif akses admin |
| `last_login_at` | `dateTime('last_login_at')->nullable()` | YES | `NULL` | Waktu login terakhir |
| `remember_token` | `rememberToken()` | YES | `NULL` | Token remember bawaan Laravel |
| `created_at` / `updated_at` | `timestamps()` | YES | `NULL` | Timestamps |

---

### 2.2 `site_contents`
Menyimpan identitas gereja terpusat (tidak hardcoded di banyak file), Section 1 (*Welcome Home*), dan konten teks/daftar Section 2 (*Tentang*: informasi gereja, visi, misi, Prinsip Pelayanan, Information AOC/AOCC, Gerakan Gereja).

| Kolom | Blueprint Laravel | Null | Default | Keterangan |
| :--- | :--- | :-: | :--- | :--- |
| `id` | `id()` | NO | — | Primary Key |
| `section` | `string('section', 50)` | NO | — | `identity` \| `welcome` \| `about` |
| `key` | `string('key', 100)->unique()` | NO | — | **UNIQUE.** Contoh: `church_short_name`, `church_full_name`, `welcome_title`, `welcome_cta_label`, `about_overview`, `about_vision`, `about_mission`, `about_ministry_principles`, `about_aocc_info`, `about_church_movement` |
| `label` | `string('label', 120)` | NO | — | Label ramah pengguna di form dashboard |
| `content_type` | `string('content_type', 20)->default('text')` | NO | `'text'` | `text` \| `longtext` \| `list` \| `url` \| `image` \| `email` |
| `value` | `longText('value')->nullable()` | YES | `NULL` | Teks biasa, URL, path gambar, atau JSON array terstruktur (`list`) — **tanpa HTML mentah** |
| `updated_by` | `foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete()` | YES | `NULL` | Admin pengubah terakhir |
| `created_at` / `updated_at` | `timestamps()` | YES | `NULL` | Timestamps |

- **Index:** `idx_site_contents_section_key (section, key)`.

---

### 2.3 `pastors`
| Kolom | Blueprint Laravel | Null | Default | Keterangan |
| :--- | :--- | :-: | :--- | :--- |
| `id` | `id()` | NO | — | Primary Key |
| `name` | `string('name', 120)` | NO | — | Nama pendeta |
| `role_title` | `string('role_title', 120)` | NO | — | Jabatan pelayanan |
| `bio` | `longText('bio')->nullable()` | YES | `NULL` | Informasi/biografi pendeta (plain text) |
| `photo_path` | `string('photo_path', 255)->nullable()` | YES | `NULL` | Path foto di storage `public` (BUKAN BLOB) |
| `photo_alt` | `string('photo_alt', 160)->nullable()` | YES | `NULL` | Alt text foto |
| `display_order` | `unsignedSmallInteger('display_order')->default(0)` | NO | `0` | Urutan tampilan (`ASC`) |
| `is_published` | `boolean('is_published')->default(true)` | NO | `1` | Status tampil/sembunyi |
| `updated_by` | `foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete()` | YES | `NULL` | Admin pengubah terakhir |
| `created_at` / `updated_at` | `timestamps()` | YES | `NULL` | Timestamps |

- **Index:** `idx_pastors_pub_order (is_published, display_order)`.

---

### 2.4 `social_links`
| Kolom | Blueprint Laravel | Null | Default | Keterangan |
| :--- | :--- | :-: | :--- | :--- |
| `id` | `id()` | NO | — | Primary Key |
| `platform` | `string('platform', 50)` | NO | — | Identifier platform (`instagram`, `youtube`, `tiktok`, `whatsapp`, dll.) |
| `label` | `string('label', 100)` | NO | — | Nama/handle yang tampil di website |
| `url` | `string('url', 2048)` | NO | — | URL valid (`http`/`https`) |
| `display_order` | `unsignedSmallInteger('display_order')->default(0)` | NO | `0` | Urutan tampilan (`ASC`) |
| `is_published` | `boolean('is_published')->default(true)` | NO | `1` | Status tampil/sembunyi |
| `updated_by` | `foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete()` | YES | `NULL` | Admin pengubah terakhir |
| `created_at` / `updated_at` | `timestamps()` | YES | `NULL` | Timestamps |

- **Index:** `idx_social_links_pub_order (is_published, display_order)`.

---

### 2.5 `contact_persons`
Master narahubung terpusat yang dipakai ulang di **Tentang** (`show_in_about = true`), **Bertumbuh Bersama** (`growth_groups.contact_person_id`), dan **Acara** (`events.contact_person_id`).

| Kolom | Blueprint Laravel | Null | Default | Keterangan |
| :--- | :--- | :-: | :--- | :--- |
| `id` | `id()` | NO | — | Primary Key |
| `name` | `string('name', 120)` | NO | — | Nama narahubung |
| `role_label` | `string('role_label', 120)->nullable()` | YES | `NULL` | Peran/divisi pelayanan |
| `phone_number` | `string('phone_number', 30)` | NO | — | Nomor HP/WhatsApp |
| `whatsapp_url` | `string('whatsapp_url', 255)->nullable()` | YES | `NULL` | URL WhatsApp opsional (`https://wa.me/...`) |
| `show_in_about` | `boolean('show_in_about')->default(false)` | NO | `0` | Tampil pada daftar narahubung di Section 2 Tentang |
| `display_order` | `unsignedSmallInteger('display_order')->default(0)` | NO | `0` | Urutan tampilan (`ASC`) |
| `is_active` | `boolean('is_active')->default(true)` | NO | `1` | Status aktif narahubung |
| `updated_by` | `foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete()` | YES | `NULL` | Admin pengubah terakhir |
| `created_at` / `updated_at` | `timestamps()` | YES | `NULL` | Timestamps |

- **Index:** `idx_contact_persons_about (is_active, show_in_about, display_order)`.

---

### 2.6 `worship_categories`
| Kolom | Blueprint Laravel | Null | Default | Keterangan |
| :--- | :--- | :-: | :--- | :--- |
| `id` | `id()` | NO | — | Primary Key |
| `name` | `string('name', 100)` | NO | — | `Kids`, `Teens`, `Youth`, `Ibadah Raya`, `Kaum Pria`, `Kaum Wanita` |
| `slug` | `string('slug', 120)->unique()` | NO | — | **UNIQUE.** Identifier modal |
| `short_description` | `string('short_description', 255)->nullable()` | YES | `NULL` | Ringkasan singkat kartu |
| `display_order` | `unsignedSmallInteger('display_order')->default(0)` | NO | `0` | Urutan tampil (`ASC`) |
| `is_published` | `boolean('is_published')->default(true)` | NO | `1` | Status tampil/sembunyi |
| `created_at` / `updated_at` | `timestamps()` | YES | `NULL` | Timestamps |

- **Index:** `idx_worship_categories_pub_order (is_published, display_order)`.

---

### 2.7 `worship_contents`
| Kolom | Blueprint Laravel | Null | Default | Keterangan |
| :--- | :--- | :-: | :--- | :--- |
| `id` | `id()` | NO | — | Primary Key |
| `worship_category_id` | `foreignId('worship_category_id')->constrained()->cascadeOnDelete()` | NO | — | FK ke `worship_categories.id` (`1:N` mendukung multi-jadwal) |
| `title` | `string('title', 160)` | NO | — | Judul ibadah/sesi |
| `venue_name` | `string('venue_name', 160)` | NO | — | Nama tempat/ruangan/gedung (terpisah dari `address`) |
| `address` | `text('address')` | NO | — | Alamat lengkap lokasi ibadah |
| `schedule_text` | `string('schedule_text', 255)` | NO | — | Waktu ibadah (misal: `Setiap Minggu, 09:00 WIB`) |
| `description` | `longText('description')->nullable()` | YES | `NULL` | Informasi tambahan opsional |
| `image_path` | `string('image_path', 255)->nullable()` | YES | `NULL` | Path gambar opsional (BUKAN BLOB) |
| `image_alt` | `string('image_alt', 160)->nullable()` | YES | `NULL` | Alt text gambar |
| `external_url` | `string('external_url', 2048)->nullable()` | YES | `NULL` | Tautan eksternal opsional (misal Google Maps) |
| `external_link_label` | `string('external_link_label', 100)->nullable()` | YES | `NULL` | Label tombol tautan |
| `display_order` | `unsignedSmallInteger('display_order')->default(0)` | NO | `0` | Urutan jadwal dalam kategori (`ASC`) |
| `is_published` | `boolean('is_published')->default(true)` | NO | `1` | Status publikasi |
| `updated_by` | `foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete()` | YES | `NULL` | Admin pengubah terakhir |
| `created_at` / `updated_at` | `timestamps()` | YES | `NULL` | Timestamps |

- **Index:** `idx_worship_contents_cat_pub_order (worship_category_id, is_published, display_order)`.

---

### 2.8 `growth_groups`
Section 4 **Bertumbuh Bersama** (3 kelompok: `Youth`, `Profesional Muda`, `Keluarga`).

| Kolom | Blueprint Laravel | Null | Default | Keterangan |
| :--- | :--- | :-: | :--- | :--- |
| `id` | `id()` | NO | — | Primary Key |
| `name` | `string('name', 100)` | NO | — | `Youth`, `Profesional Muda`, `Keluarga` |
| `slug` | `string('slug', 120)->unique()` | NO | — | **UNIQUE.** Identifier modal |
| `short_description` | `string('short_description', 255)->nullable()` | YES | `NULL` | Ringkasan kartu |
| `description` | `longText('description')` | NO | — | Informasi lengkap kelompok |
| `venue_name` | `string('venue_name', 160)` | NO | — | Nama tempat pertemuan |
| `address` | `text('address')` | NO | — | Alamat pertemuan |
| `schedule_text` | `string('schedule_text', 255)` | NO | — | Waktu pertemuan |
| `contact_person_id` | `foreignId('contact_person_id')->nullable()->constrained('contact_persons')->nullOnDelete()` | YES | `NULL` | Relasi narahubung terpusat |
| `image_path` | `string('image_path', 255)->nullable()` | YES | `NULL` | Path gambar opsional (BUKAN BLOB) |
| `image_alt` | `string('image_alt', 160)->nullable()` | YES | `NULL` | Alt text gambar |
| `display_order` | `unsignedSmallInteger('display_order')->default(0)` | NO | `0` | Urutan tampilan (`ASC`) |
| `is_published` | `boolean('is_published')->default(true)` | NO | `1` | Status publikasi |
| `updated_by` | `foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete()` | YES | `NULL` | Admin pengubah terakhir |
| `created_at` / `updated_at` | `timestamps()` | YES | `NULL` | Timestamps |

- **Index:** `idx_growth_groups_pub_order (is_published, display_order)`, `idx_growth_groups_contact_person (contact_person_id)`.

---

### 2.9 `sermons`
Section 5 **Sermon** — tanpa kategori, urutan default terbaru paling kiri (`sermon_date DESC, sermon_time DESC, id DESC`; jika `display_order` dipakai untuk pin manual, urutkan dengan aturan eksplisit yang konsisten).

| Kolom | Blueprint Laravel | Null | Default | Keterangan |
| :--- | :--- | :-: | :--- | :--- |
| `id` | `id()` | NO | — | Primary Key |
| `title` | `string('title', 200)` | NO | — | Judul sermon |
| `slug` | `string('slug', 220)->unique()` | NO | — | **UNIQUE.** Slug sermon |
| `speaker_name` | `string('speaker_name', 120)` | NO | — | Nama pembicara |
| `sermon_date` | `date('sermon_date')` | NO | — | Tanggal sermon/publikasi |
| `sermon_time` | `time('sermon_time')->nullable()` | YES | `NULL` | Waktu sermon (opsional — `NULL` jika tidak tersedia) |
| `youtube_url` | `string('youtube_url', 2048)` | NO | — | URL YouTube tervalidasi host |
| `youtube_video_id` | `string('youtube_video_id', 20)` | NO | — | ID video 11 karakter hasil ekstraksi aman untuk embed `youtube-nocookie.com` & fallback thumbnail YouTube |
| `thumbnail_path` | `string('thumbnail_path', 255)->nullable()` | YES | `NULL` | Override thumbnail lokal opsional (jika `NULL`, gunakan thumbnail YouTube dari `youtube_video_id`) |
| `thumbnail_alt` | `string('thumbnail_alt', 160)->nullable()` | YES | `NULL` | Alt text thumbnail |
| `summary` | `longText('summary')` | NO | — | Ringkasan sermon |
| `display_order` | `unsignedSmallInteger('display_order')->nullable()` | YES | `NULL` | Urutan khusus opsional bila dibutuhkan |
| `is_published` | `boolean('is_published')->default(false)` | NO | `0` | Status publikasi (default draft) |
| `created_by` / `updated_by` | `foreignId(...)->nullable()->constrained('users')->nullOnDelete()` | YES | `NULL` | Jejak admin |
| `created_at` / `updated_at` | `timestamps()` | YES | `NULL` | Timestamps |

- **Index:** `idx_sermons_pub_date_time (is_published, sermon_date, sermon_time)`.

---

### 2.10 `events`
Section 6 **Acara** — tanpa RSVP, tiket, atau pendaftaran acara.

| Kolom | Blueprint Laravel | Null | Default | Keterangan |
| :--- | :--- | :-: | :--- | :--- |
| `id` | `id()` | NO | — | Primary Key |
| `title` | `string('title', 200)` | NO | — | Judul acara |
| `slug` | `string('slug', 220)->unique()` | NO | — | **UNIQUE.** Slug acara |
| `thumbnail_path` | `string('thumbnail_path', 255)->nullable()` | YES | `NULL` | Path thumbnail acara (BUKAN BLOB) |
| `thumbnail_alt` | `string('thumbnail_alt', 160)->nullable()` | YES | `NULL` | Alt text thumbnail |
| `short_description` | `string('short_description', 300)` | NO | — | Deskripsi pendek pada kartu |
| `description` | `longText('description')` | NO | — | Deskripsi lengkap pada modal detail |
| `venue_name` | `string('venue_name', 255)` | NO | — | Nama lokasi/tempat acara |
| `address` | `text('address')->nullable()` | YES | `NULL` | Alamat lengkap (opsional jika diperlukan) |
| `starts_at` | `dateTime('starts_at')` | NO | — | Waktu mulai acara (WIB) |
| `ends_at` | `dateTime('ends_at')->nullable()` | YES | `NULL` | Waktu selesai acara (opsional) |
| `external_url` | `string('external_url', 2048)->nullable()` | YES | `NULL` | Tautan eksternal (`http`/`https`) |
| `external_link_label` | `string('external_link_label', 100)->nullable()` | YES | `NULL` | Teks tombol tautan |
| `contact_person_id` | `foreignId('contact_person_id')->nullable()->constrained('contact_persons')->nullOnDelete()` | YES | `NULL` | Relasi narahubung acara |
| `is_published` | `boolean('is_published')->default(false)` | NO | `0` | Status publikasi (default draft) |
| `created_by` / `updated_by` | `foreignId(...)->nullable()->constrained('users')->nullOnDelete()` | YES | `NULL` | Jejak admin |
| `created_at` / `updated_at` | `timestamps()` | YES | `NULL` | Timestamps |

- **Index:** `idx_events_pub_starts_at (is_published, starts_at)`, `idx_events_contact_person (contact_person_id)`.

---

### 2.11 `contact_messages`
Section 7 **Hubungi Kami**.

| Kolom | Blueprint Laravel | Null | Default | Keterangan |
| :--- | :--- | :-: | :--- | :--- |
| `id` | `id()` | NO | — | Primary Key |
| `sender_name` | `string('sender_name', 120)` | NO | — | Nama lengkap (wajib) |
| `sender_phone` | `string('sender_phone', 30)` | NO | — | Nomor handphone (**wajib**) |
| `sender_email` | `string('sender_email', 150)` | NO | — | Email pengirim (wajib, untuk `Reply-To`) |
| `purpose` | `string('purpose', 80)` | NO | — | Pilihan keperluan (termasuk `lainnya`; daftar pilihan menunggu konfirmasi PL) |
| `purpose_other` | `string('purpose_other', 150)->nullable()` | YES | `NULL` | Keterangan tambahan jika memilih `lainnya` |
| `message` | `longText('message')` | NO | — | Isi pesan (plain text) |
| `status` | `string('status', 20)->default('unread')` | NO | `'unread'` | `unread` \| `read` \| `archived` |
| `read_at` | `dateTime('read_at')->nullable()` | YES | `NULL` | Waktu dibaca admin |
| `read_by` | `foreignId('read_by')->nullable()->constrained('users')->nullOnDelete()` | YES | `NULL` | Admin pembaca pertama |
| `email_delivery_status` | `string('email_delivery_status', 20)->default('pending')` | NO | `'pending'` | `pending` \| `sent` \| `failed` |
| `email_sent_at` | `dateTime('email_sent_at')->nullable()` | YES | `NULL` | Waktu email berhasil dikirim |
| `email_retry_count` | `unsignedSmallInteger('email_retry_count')->default(0)` | NO | `0` | Jumlah percobaan pengiriman email |
| `email_error` | `text('email_error')->nullable()` | YES | `NULL` | Pesan error tersanitasi (maks ~500 char, tanpa stack trace/credential) |
| `ip_address` | `string('ip_address', 45)->nullable()` | YES | `NULL` | IP pengirim untuk rate-limit & audit |
| `created_at` / `updated_at` | `timestamps()` | YES | `NULL` | Timestamps |

- **Index:** `idx_contact_messages_status_created (status, created_at)`, `idx_contact_messages_email_status (email_delivery_status)`.

---

## 3. Audit Migration Existing (`backend/database/migrations/`) & Rencana Transisi Aman

Saat ini di `backend/database/migrations/` terdapat **12 file migration** dari commit awal `86a8caf` (belum diubah):
- Default Laravel (3 file): `0001_01_01_000000_create_users_table.php`, `0001_01_01_000001_create_cache_table.php`, `0001_01_01_000002_create_jobs_table.php`
- Domain prototipe lama (9 file): `churches`, `about_contents`, `pastors`, `contact_people` (`contact_persons`), `daily_verses`, `service_categories`, `church_services` (`services`), `sermons`, `events`.

### Rekomendasi Transisi (Baru Dilakukan Setelah Persetujuan Project Leader)
1. **Jangan menghapus commit `86a8caf` atau menjalankan `migrate:fresh` pada data aktual.**
2. Karena database lokal saat ini hanya berisi data dummy seeder Jakarta Utara (belum ada data produksi), opsi paling bersih adalah membuat **branch implementasi baru** setelah seluruh keputusan di [09_DECISIONS_AND_ASSUMPTIONS.md](09_DECISIONS_AND_ASSUMPTIONS.md) disetujui, lalu menyusun migration v3.0 yang terverifikasi untuk 11 tabel di atas dengan backup database lokal terlebih dahulu.
3. Tabel `pastors` dan `contact_persons` dari konsep lama tetap selaras secara semangat dan akan disempurnakan kolomnya; tabel `daily_verses`, `churches`, `about_contents`, `service_categories`, dan `services` tidak diperlukan lagi di v3.0 (setelah disetujui Project Leader).
