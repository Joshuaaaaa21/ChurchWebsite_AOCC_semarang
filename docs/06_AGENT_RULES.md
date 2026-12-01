# 06 — Agent & Engineering Rules
## Aturan Pengembangan Proyek Website AOCC

**Versi Dokumen:** 3.0 (Audit-Aligned, Monolithic Single-Origin, VPS RAM 1 GB)  
**Tanggal:** 24 November 2026

Pedoman wajib bagi setiap developer dan AI coding agent yang berkontribusi pada repository ini.

---

## 1. Prinsip Utama & Batasan Stack (Non-Negotiable)

1. **Kesederhanaan & Efisiensi VPS RAM 1 GB:** Seluruh aplikasi berjalan dalam **1 aplikasi Laravel 13 monolitik** di `/backend/` (PHP 8.3+) dengan **1 origin/domain**, tanpa REST API terpisah kecuali ada kebutuhan klien eksternal yang disetujui.
2. **Database & Driver Ringan:** `DB_CONNECTION=sqlite` (WAL, `DB_FOREIGN_KEYS=true`, `busy_timeout=5000`, di luar `backend/public/` & di luar Git), `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`. Migrasi & query wajib kompatibel SQLite dan MySQL/MariaDB.
3. **Frontend & Dashboard:** Blade + HTML, CSS, JavaScript (build asset di lokal). **DILARANG** menambah React, Vue, Svelte, Livewire, Inertia, Filament, Nova, atau panel admin generator lainnya tanpa persetujuan eksplisit Project Leader.
4. **Service yang DILARANG di VPS 1 GB (Tahap Awal):** Redis, Memcached, Elasticsearch, MongoDB, Docker di VPS produksi 1 GB, Laravel Octane, queue worker permanen (`queue:work` / Horizon), Node.js dev server di VPS, server database terpisah selama memakai SQLite, mail server mandiri, atau microservice.
5. **Disiplin Identitas & Konfigurasi:**
   - Gunakan `AOCC` sebagai nama singkat; **jangan menanam nama lengkap gereja secara hardcoded di banyak file** (kelola terpusat lewat `site_contents`).
   - Setiap variabel di `backend/.env.example` **wajib** benar-benar dibaca oleh `backend/config/*.php` (dilarang membuat variabel `.env` yang tidak punya efek).

---

## 2. Batasan Domain & Database

1. **Prinsip Jumlah Tabel:** Jangan menambah tabel demi gaya dan jangan memangkas tabel sampai menciptakan duplikasi data. Setiap tabel harus memiliki kebutuhan bisnis tervalidasi (saat ini 11 tabel domain di [04_DATABASE_SCHEMA.md](04_DATABASE_SCHEMA.md)).
2. **Aturan Domain Inti:**
   - **7 Section Website:** Welcome Home, Tentang, Ibadah, Bertumbuh Bersama, Sermon, Acara, Hubungi Kami.
   - **3 Admin Setara:** Tanpa registrasi publik, tanpa tabel `roles`/`permissions`, tanpa lupa password tahap awal.
   - **Ibadah vs Bertumbuh Bersama:** `worship_categories` (6 kategori) dan `growth_groups` (3 kelompok) **wajib terpisah** walaupun keduanya memiliki nama *Youth*.
   - **Ibadah:** Pisahkan `venue_name` dan `address`, dukung 1 atau lebih jadwal per kategori.
   - **Narahubung Terpusat:** Kelola di `contact_persons` untuk dipakai ulang oleh Tentang, Bertumbuh Bersama, dan Acara.
   - **Sermon:** Tanpa kategori, urutan default terbaru paling kiri (`sermon_date DESC, sermon_time DESC, id DESC`), validasi host YouTube & ekstraksi `youtube_video_id`.
   - **Acara:** Tanpa RSVP, tiket, atau pendaftaran acara.
   - **Hubungi Kami:** `sender_phone` wajib; simpan pesan ke DB lebih dahulu sebelum kirim email SMTP.
3. **Anti-N+1, Preloading & Pagination:** Preload data modal 7 section di `GET /` (jangan buat request PHP baru pada tiap klik modal), gunakan *eager loading*, dan terapkan pagination pada daftar panjang (`per_page <= 50`).
4. **Dilarang BLOB & Raw HTML:** Gambar disimpan di `backend/storage/app/public/`, bukan BLOB; konten daftar Tentang disimpan sebagai JSON array teks terstruktur, bukan HTML mentah.

---

## 3. Aturan Keamanan Wajib

1. **Zero Secrets & Zero DB in Git:** `.env`, kredensial Gmail, password admin, dan `*.sqlite*` tidak boleh masuk Git.
2. **Provisioning Admin:** Hanya via Artisan command interaktif (`php artisan aocc:provision-admins`) dengan Bcrypt minimal 12 rounds.
3. **Proteksi Route & CSRF:** Seluruh mutasi session (termasuk `POST /contact-messages` dan `/admin/*`) wajib berada di middleware `web` dengan CSRF aktif; seluruh route admin (kecuali login) wajib melewati `auth` + `active_admin`.
4. **XSS & SQL Injection:** Selalu gunakan output Blade ter-escape (`{{ }}`), hindari `{!! !!}`, dan gunakan Eloquent/Query Builder berparameter.
5. **Validasi YouTube & Upload:** Hanya izinkan host YouTube resmi + `youtube-nocookie.com/embed/{id}`; upload gambar hanya `jpg,jpeg,png,webp` maks 2 MB (tolak `.svg`/`.php`), simpan nama acak, hapus file lama saat diganti/dihapus, dan blokir eksekusi PHP di `/storage/` pada Nginx.
6. **Keamanan Email:** Gunakan alamat SMTP gereja pada `From:` dan email pengunjung pada `Reply-To:`; sanitasi `email_error` sebelum disimpan; lindungi endpoint kirim ulang dengan rate limit dan pengecekan status `failed`.
7. **Keamanan Operasi Destruktif:** Dilarang menghapus riwayat Git, force push, menghapus migration lama tanpa persetujuan, menjalankan `migrate:fresh` pada data aktual, atau menimpa database produksi tanpa backup dan persetujuan.

---

## 4. Standar Kode, Testing & Dokumentasi

1. **Separation of Concerns:** Controller tipis, validasi di `FormRequest`, logika bisnis di `Service`, status tetap di PHP `Enum` (`TitleCase`).
2. **PHP 8.3+ & Pint:** Tipe eksplisit untuk parameter & return type, kurung kurawal `{}` wajib pada semua control structures, dan jalankan `vendor/bin/pint --dirty --format agent` setelah mengubah file PHP.
3. **Feature Tests (PHPUnit):** Setiap fitur autentikasi, proteksi CRUD, validasi YouTube/upload, form Hubungi Kami + simulasi gagal SMTP, dan pagination wajib memiliki Feature Test.
4. **Sinkronisasi Dokumentasi:** Setiap perubahan keputusan, skema, atau route wajib memperbarui dokumen terkait di `docs/` dan mencatat keputusan/asumsi baru di [09_DECISIONS_AND_ASSUMPTIONS.md](09_DECISIONS_AND_ASSUMPTIONS.md).
