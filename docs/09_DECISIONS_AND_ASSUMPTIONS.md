# 09 — Decisions, Assumptions & Open Questions
## Catatan Keputusan Arsitektur, Asumsi Teknis, dan Pertanyaan Terbuka AOCC

**Versi Dokumen:** 3.0  
**Tanggal:** 24 November 2026  
**Referensi Audit:** [08_REQUIREMENTS_AUDIT.md](08_REQUIREMENTS_AUDIT.md)

Dokumen ini menjadi sumber rujukan tunggal agar tidak terjadi keputusan yang berubah-ubah, asumsi tersembunyi, atau klaim "final" selama masih ada pertanyaan terbuka yang membutuhkan konfirmasi Project Leader.

---

## 1. Keputusan yang Sudah Disepakati (Basis v3.0)

| ID | Area | Keputusan Final v3.0 | Dampak ke Dokumen |
| :-: | :--- | :--- | :--- |
| **DEC-01** | **Struktur Website** | Website publik memiliki tepat **7 section**: (1) Welcome Home, (2) Tentang, (3) Ibadah, (4) Bertumbuh Bersama, (5) Sermon, (6) Acara, (7) Hubungi Kami. | `01_SRS.md`, `02_ARCHITECTURE.md`, `05_API_CONTRACT.md` |
| **DEC-02** | **Identitas Gereja** | Nama singkat `AOCC`; nama lengkap sementara `Alfa Omega Church Community`; **dilarang hardcoded di banyak file** dan wajib dikelola terpusat di `site_contents` hingga identitas resmi diverifikasi. | `01_SRS.md`, `04_DATABASE_SCHEMA.md`, `06_AGENT_RULES.md` |
| **DEC-03** | **Pemisahan Tabel Domain** | Menggunakan **11 tabel logis** (`users`, `site_contents`, `pastors`, `social_links`, `contact_persons`, `worship_categories`, `worship_contents`, `growth_groups`, `sermons`, `events`, `contact_messages`). Tanpa `roles`/`permissions`/`media`/`sessions`/`cache`/`jobs`. | `03_ERD.dbml`, `04_DATABASE_SCHEMA.md` |
| **DEC-04** | **Ibadah vs Bertumbuh Bersama** | `worship_categories` (6 kategori) dan `growth_groups` (3 kelompok) dipisah di tabel berbeda meskipun keduanya memiliki nama *Youth*. | `03_ERD.dbml`, `04_DATABASE_SCHEMA.md` |
| **DEC-05** | **Venue & Multi-Jadwal Ibadah** | `worship_contents` memisahkan `venue_name` dan `address`, serta berelasi `1:N` ke `worship_categories` agar 1 kategori mendukung 1 atau lebih jadwal. | `03_ERD.dbml`, `04_DATABASE_SCHEMA.md` |
| **DEC-06** | **Narahubung Terpusat** | Narahubung dikelola pada `contact_persons` dan digunakan ulang di **Tentang**, **Bertumbuh Bersama**, dan **Acara** (`ON DELETE SET NULL`). | `03_ERD.dbml`, `04_DATABASE_SCHEMA.md` |
| **DEC-07** | **Profil Pendeta & Media Sosial** | Dikelola dinamis pada tabel terpisah `pastors` dan `social_links`. | `03_ERD.dbml`, `04_DATABASE_SCHEMA.md` |
| **DEC-08** | **Sermon & YouTube** | Tanpa kategori, terbaru di paling kiri (`sermon_date DESC, sermon_time DESC, id DESC`), waktu opsional (`sermon_time NULL`), validasi host YouTube ketat + ekstraksi `youtube_video_id` untuk embed aman `youtube-nocookie.com`. | `03_ERD.dbml`, `04_DATABASE_SCHEMA.md`, `05_API_CONTRACT.md` |
| **DEC-09** | **Acara** | Tanpa RSVP/tiket/pendaftaran; menyertakan narahubung, lokasi, alamat opsional, waktu mulai & selesai opsional, tautan eksternal; homepage memprioritaskan acara mendatang. | `03_ERD.dbml`, `04_DATABASE_SCHEMA.md`, `05_API_CONTRACT.md` |
| **DEC-10** | **Hubungi Kami & Email** | `sender_phone` **wajib**; simpan ke DB terlebih dahulu sebelum SMTP Gmail (`QUEUE_CONNECTION=sync`); `From:` = Gmail gereja, `Reply-To:` = email pengunjung; simpan status, waktu kirim, jumlah percobaan (`email_retry_count`), dan error tersanitasi; resend dilindungi rate limit + validasi status `failed`. | `02_ARCHITECTURE.md`, `04_DATABASE_SCHEMA.md`, `05_API_CONTRACT.md` |
| **DEC-11** | **Routing Monolitik Single-Origin** | Menggunakan `backend/routes/web.php` (Blade + HTML/CSS/JS, tanpa REST API terpisah), preload data modal 7 section saat `GET /`, middleware `web` + CSRF untuk form & admin. | `02_ARCHITECTURE.md`, `05_API_CONTRACT.md` |
| **DEC-12** | **Low-Resource VPS RAM 1 GB** | Nginx + PHP-FPM `ondemand` (`max_children` mulai 2), SQLite awal (`WAL` + `busy_timeout=5000` + `FK ON`), `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`, build frontend di lokal. | `02_ARCHITECTURE.md`, `07_LOW_RESOURCE_ARCHITECTURE.md` |
| **DEC-13** | **Anti-XSS Konten Tentang** | Konten teks & daftar terstruktur (`content_type = list` berbasis JSON array) dirender melalui Blade ter-escape `{{ }}` — **dilarang raw HTML** (`{!! !!}`). | `01_SRS.md`, `04_DATABASE_SCHEMA.md`, `06_AGENT_RULES.md` |
| **DEC-14** | **Struktur Repository** | Aplikasi Laravel berada di `/backend/`, dokumentasi tetap di `/docs/`, dan commit awal `86a8caf` dipertahankan dalam riwayat Git. | `README.md`, `02_ARCHITECTURE.md`, `07_LOW_RESOURCE_ARCHITECTURE.md` |

---

## 2. Asumsi Teknis Sementara

Asumsi berikut digunakan sebagai nilai awal yang aman dan dapat disesuaikan setelah verifikasi:

1. **Zona Waktu Aplikasi:** `Asia/Jakarta` (WIB) untuk seluruh penanggalan sermon dan acara AOCC Semarang.
2. **Batas Upload Gambar:** Maksimal `2 MB` per gambar dengan format `jpg`, `jpeg`, `png`, atau `webp` (menolak `.svg` & `.php`), disimpan di `backend/storage/app/public/`.
3. **Batas Preload Homepage:** Maksimal 12 sermon terbaru dan 12 acara terpublikasi dimuat pada render awal `GET /`.
4. **Rekomendasi Pilihan Keperluan Hubungi Kami (Awal):** Contoh awal yang disiapkan adalah `informasi_ibadah`, `bertumbuh_bersama`, `permohonan_doa`, `pelayanan_konseling`, `kerja_sama_acara`, dan `lainnya` *(bersifat rekomendasi sementara sampai dikonfirmasi Project Leader)*.
5. **Rekomendasi Fallback Acara Homepage:** Apabila tidak ada acara mendatang (`starts_at >= hari ini`), direkomendasikan menampilkan maksimal 3 acara terakhir dengan label *"Acara Sebelumnya"* agar section Acara tidak terlihat kosong/rusak *(menunggu konfirmasi Project Leader)*.
6. **Metode Pengiriman Email:** Menggunakan **Gmail SMTP dengan Google App Password** (akun Gmail resmi gereja dengan 2-Step Verification aktif).

---

## 3. Pertanyaan Terbuka yang Masih Membutuhkan Konfirmasi Project Leader

> **Status:** Karena masih terdapat pertanyaan terbuka di bawah ini, spesifikasi belum dinyatakan 100% final untuk seluruh detail bisnis dan belum dilakukan perubahan kode maupun database.

| No | Pertanyaan Terbuka | Mengapa Penting Sebelum Implementasi |
| :-: | :--- | :--- |
| **Q-01** | **Verifikasi Nama Legal Resmi Gereja:** Apakah nama resmi yang benar adalah **Alfa Omega Church Community** atau **Alfa Omega Community Church** (atau variasi lain)? | Untuk pengisian nilai awal `church_full_name` di `site_contents`, judul dokumen resmi, dan footer email notifikasi. |
| **Q-02** | **Daftar Pilihan "Keperluan" Formulir Hubungi Kami:** Opsi dropdown apa saja yang diinginkan gereja selain **"Lainnya"**? (Apakah rekomendasi awal di Bagian 2 #4 sudah cocok atau ingin diubah?) | Menentukan daftar nilai valid di `ContactPurpose` Enum dan aturan validasi `StoreContactMessageRequest`. |
| **Q-03** | **Perilaku Fallback Section Acara:** Jika sedang tidak ada acara mendatang, apakah homepage menampilkan **3 acara terakhir** (rekomendasi) atau menampilkan **pesan kosong** ("Belum ada acara terjadwal")? | Menentukan query pada `HomePageService` dan tampilan Blade Section 6. |
| **Q-04** | **Format Detail Sub-Konten Tentang:** Untuk *Prinsip Pelayanan*, *Information AOC/AOCC*, dan *Gerakan Gereja*, mana yang berupa **paragraf teks biasa** dan mana yang berupa **daftar poin terstruktur** (misal 6 poin prinsip pelayanan seperti BETHEL pada prototipe lama)? | Menentukan `content_type` (`longtext` vs `list`) pada seeder `site_contents` dan komponen form dashboard admin Figma. |
| **Q-05** | **Persetujuan Transisi Migration Lama (`86a8caf`):** Apakah disetujui untuk mengganti 9 migration prototipe lama di branch implementasi baru (`churches`, `about_contents`, `daily_verses`, `service_categories`, `services`, dll.) menjadi 11 tabel bersih v3.0? | Menentukan apakah implementasi migration bersifat bersih (clean schema) atau migrasi inkremental. |
| **Q-06** | **Kandidat Pembersihan AI Artifacts di Root:** Apakah folder `.claude/` (35 file), `boost.json`, dan `.mcp.json` ingin dipertahankan atau dihapus dari repository Git? | Menjaga kebersihan repository GitHub sebelum kolaborasi tim. |
| **Q-07** | **Hasil Audit Kapasitas VPS 1 GB & Lokasi Backup Off-Site:** Apa hasil perintah pemeriksaan read-only VPS (OS, versi PHP, swap, disk, Nginx/PHP-FPM) dan layanan penyimpanan off-site mana yang dipilih gereja untuk backup SQLite + gambar? | Dibutuhkan sebelum deployment produksi (tidak menghambat implementasi lokal). |

---

## 4. Ringkasan Evolusi Dokumentasi & Pelacakan Temuan Audit

### Evolusi Versi
- **v1.0:** Fondasi awal (6 section, MySQL, 7 tabel awal termasuk `site_settings`, REST API terpisah).
- **v2.0:** Optimasi VPS RAM 1 GB (SQLite, `file` session/cache, `sync` queue, 7 tabel dengan `site_contents`, panduan VPS `07_LOW_RESOURCE_ARCHITECTURE.md`).
- **v3.0 (Saat Ini):** Penyelarasan penuh terhadap audit `08_REQUIREMENTS_AUDIT.md` — 7 section (tambah *Bertumbuh Bersama*), 11 tabel domain bebas duplikasi, koreksi routing monolitik `routes/web.php` + preloading modal, verifikasi wiring `backend/config/*.php`, hardening Nginx & keamanan email/YouTube/upload, serta dokumen keputusan ini.

### Status Penyelesaian Temuan Audit (`08_REQUIREMENTS_AUDIT.md`)

| Kategori Temuan Audit | Status di v3.0 | Keterangan |
| :--- | :---: | :--- |
| `GAP-01` s.d. `GAP-09` (7 section, Tentang 8 elemen, venue/address, YouTube/sermon_time, narahubung acara, phone wajib + purpose, kontrak admin, pemisahan frontend/backend) | **Terselesaikan di Dokumentasi v3.0** | Siap diimplementasikan setelah Q-01 s.d. Q-05 dikonfirmasi. |
| `CONF-01` s.d. `CONF-06` (identitas terpusat, cabut aturan kaku 7 tabel, pemetaan config `.env`, koreksi routing `routes/web.php`, pagination konsisten, `_method=PUT`) | **Terselesaikan di Dokumentasi v3.0** | Wiring kode di `backend/config/*.php` akan dikerjakan pada tahap implementasi. |
| `ARCH-02`, `ARCH-03`, `ARCH-04`, `ARCH-05`, `ARCH-07` (Nginx `add_header` & `/storage/`, preloading modal, stateless load-more, email `Reply-To`) | **Terselesaikan di Dokumentasi v3.0** | Tercatat di `02`, `05`, dan `07`. |
| `ARCH-01` & `ARCH-06` (perubahan aktual di `backend/config/app.php`, `database.php`, `mail.php`, `queue.php`) | **Tertunda (Tahap Implementasi)** | Sengaja belum diubah karena tahap ini khusus revisi dokumentasi. |
| `CONF-07` (transisi file/migration commit `86a8caf`) | **Tertunda (Menunggu Q-05)** | Belum ada migration atau kode aplikasi yang diubah. |
| **Blocker Lokal (PHP 8.3+ & Composer belum di `PATH`)** | **Tertunda (Lingkungan Lokal)** | Harus diaktifkan di komputer lokal sebelum implementasi & PHPUnit dimulai. |
| **Audit Kapasitas VPS 1 GB aktual** | **Tertunda (Pra-Deployment / Q-07)** | Perintah read-only sudah disiapkan di `07_LOW_RESOURCE_ARCHITECTURE.md`. |
