# 05 — Route, Form & Data Contract (Web & Admin Monolithic Architecture)
## Website Resmi & Dashboard Admin AOCC

**Versi Dokumen:** 3.0 (Koreksi Arsitektur Monolitik `routes/web.php` — Tanpa REST API Terpisah)  
**Tanggal:** 24 November 2026

> **Catatan Perubahan v2.0 → v3.0:** Nama file dipertahankan `05_API_CONTRACT.md` agar tidak mematahkan tautan dokumen, namun kontraknya telah dikoreksi dari REST API terpisah (`/api/v1/...`) menjadi **Kontrak Route Web Monolitik (`backend/routes/web.php`)** pada satu origin. Semua controller mendukung respons standar Blade/redirect sekaligus respons JSON apabila dipanggil via `fetch()` dengan header `Accept: application/json` dan `X-CSRF-TOKEN`.

---

## 1. Prinsip Routing, Middleware & Keamanan

1. **Single Origin (`backend/routes/web.php`):** Tidak menggunakan `routes/api.php`, tidak memerlukan Sanctum/JWT, dan tidak memerlukan CORS lintas domain.
2. **Preloading Modal di Halaman Utama:** `GET /` mengirimkan data 7 section (termasuk detail modal untuk 6 kategori Ibadah, 3 kelompok Bertumbuh Bersama, hingga 12 Sermon terbaru, dan hingga 12 Acara) dalam satu render awal. Klik modal & tombol **Jadwal Ibadah** adalah **interaksi frontend murni (0 request PHP-FPM tambahan)**.
3. **CSRF & Session Security:**
   - Seluruh form & mutasi (`POST`, `PUT`, `PATCH`, `DELETE`) berjalan di bawah middleware grup `web` dengan `VerifyCsrfToken` aktif.
   - Route opsional GET lanjutan publik (`/sermons`, `/events` dengan `?page=`) yang hanya membaca data JSON tidak membuat file session baru (`withoutMiddleware([StartSession::class])`) agar tidak memboroskan inode disk VPS 1 GB.
4. **Pagination Wajib:**
   - Publik (load-more opsional): default `per_page=12`, batas keras `1..24`.
   - Admin CRUD list: default `per_page=15`, batas keras `1..50`.
5. **Upload Gambar pada Update:** Form HTML & `fetch()` untuk aksi update dengan upload gambar menggunakan `POST` + `_method=PUT` (`multipart/form-data`).
6. **Output Escaping:** Semua konten teks dirender di Blade menggunakan `{{ ... }}` (ter-escape default). Dilarang menggunakan `{!! ... !!}` untuk konten input admin maupun pesan pengunjung.

---

## 2. Kontrak Route Website Publik

### 2.1 Halaman Utama One-Page (7 Section)
- **Route:** `GET /` (`home`)
- **Middleware:** `web` (diperlukan agar token CSRF tersedia bagi formulir Hubungi Kami di Section 7)
- **Data View (`HomePageService` — hanya `is_published = true` / `is_active = true`):**
  - `siteContents`: dikelompokkan per `section` (`identity`, `welcome`, `about`), termasuk daftar terstruktur (`list`) yang sudah di-decode aman sebagai array PHP.
  - `pastors`: daftar pendeta terpublikasi (`display_order ASC`).
  - `aboutContacts`: daftar `contact_persons` aktif dengan `show_in_about = true` (`display_order ASC`).
  - `socialLinks`: daftar `social_links` terpublikasi (`display_order ASC`).
  - `worshipCategories`: 6 kategori Ibadah (`display_order ASC`) dengan *eager loading* `publishedContents` (`display_order ASC`, memuat `venue_name`, `address`, `schedule_text`, `description`).
  - `growthGroups`: 3 kelompok Bertumbuh Bersama (`display_order ASC`) dengan *eager loading* `contactPerson`.
  - `sermons`: maksimal **12** sermon terpublikasi, urut default `sermon_date DESC, sermon_time DESC, id DESC` (terbaru paling kiri), menyertakan `youtube_video_id` untuk embed aman `https://www.youtube-nocookie.com/embed/{id}`.
  - `events`: maksimal **12** acara terpublikasi — prioritas acara mendatang (`starts_at >= startOfDay`, urut `starts_at ASC`) dengan *eager loading* `contactPerson`. Jika acara mendatang kosong, fallback opsional maksimal 3 acara terakhir (`starts_at DESC`, ditandai `is_past = true`) *(menunggu konfirmasi Project Leader)*.
  - `contactPurposes`: daftar opsi keperluan untuk dropdown formulir Hubungi Kami (termasuk `lainnya`).

### 2.2 Load-More Opsional Publik (Halaman 2+ Tanpa Session Baru)
Hanya dipanggil jika pengunjung meminta halaman berikutnya di luar 12 item awal:
- `GET /sermons?page=2&per_page=12` — Middleware: stateless read-only (`throttle:60,1`, tanpa `StartSession`). Mengembalikan JSON paginated (`data`, `meta`). Tanpa filter kategori.
- `GET /events?page=2&per_page=12&scope=upcoming` — Middleware: stateless read-only (`throttle:60,1`, tanpa `StartSession`). Mengembalikan JSON paginated (`data`, `meta`).

### 2.3 Kirim Pesan Hubungi Kami (Section 7)
- **Route:** `POST /contact-messages` (`public.contact-messages.store`)
- **Middleware:** `web`, `throttle:contact-form` (maks 5 pesan / 10 menit / IP)
- **Validasi (`StoreContactMessageRequest`):**
  - `sender_name`: `required|string|max:120` (sanitasi tanpa karakter newline `\r\n`)
  - `sender_phone`: `required|string|min:8|max:30` (wajib, format angka/`+`/spasi/`-`)
  - `sender_email`: `required|email:rfc|max:150`
  - `purpose`: `required|string|in:<daftar_keperluan_terkonfirmasi>,lainnya`
  - `purpose_other`: `required_if:purpose,lainnya|nullable|string|max:150`
  - `message`: `required|string|min:10|max:5000`
  - Anti-spam: honeypot `website` (`prohibited` / harus kosong) + timestamp pengisian minimum (>= 3 detik).
- **Alur Backend:** Simpan ke `contact_messages` terlebih dahulu → kirim email via Gmail SMTP (`From:` alamat gereja, `Reply-To:` `sender_email`, `timeout=10s`) dalam `try/catch` → catat `email_delivery_status`, `email_sent_at`, `email_retry_count`, dan `email_error` tersanitasi.
- **Response:**
  - HTML/Blade: `302 Redirect` ke `/#hubungi-kami` dengan flash message sukses.
  - JSON (`Accept: application/json`): `201 Created` `{ "message": "Terima kasih, pesan Anda telah kami terima.", "data": { "id": 15 } }`.
  - Error Validasi: `422 Unprocessable Content` / redirect with errors.
  - Rate Limit: `429 Too Many Requests`.

---

## 3. Kontrak Route Autentikasi Admin (`/admin`)

| Method | Route | Middleware | Validasi / Perilaku | Response |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/admin/login` | `web`, `guest` | Menampilkan halaman login custom Figma. | `200 OK` (Blade) |
| `POST` | `/admin/login` | `web`, `guest`, `throttle:admin-login` (5x/menit per `username\|ip`) | Validasi `username` (`required\|string\|max:50`) & `password` (`required\|string`). Cek `Auth::attempt(['username', 'password', 'is_active' => true])`. Regenerate session ID & update `last_login_at`. Log percobaan gagal tanpa mencatat password. | Sukses: `302` ke `/admin` (atau `200 JSON`). Gagal: `422` pesan generik (`Username atau password tidak valid.`). |
| `POST` | `/admin/logout` | `web`, `auth` | `Auth::logout()`, `$request->session()->invalidate()`, `$request->session()->regenerateToken()`. | `302` ke `/admin/login` (atau `200 JSON`). |

> Tidak ada route registrasi publik maupun lupa password.

---

## 4. Kontrak Route Dashboard Admin Terproteksi

Seluruh route di bawah ini **wajib** dilindungi middleware `web`, `auth`, dan `active_admin` (`EnsureAdminIsActive`). Jika belum login: redirect `302` ke `/admin/login` (atau `401 Unauthorized` untuk request JSON). Jika akun `is_active = false`: logout otomatis + `403 Forbidden`.

| Modul | Method & Route | Tujuan & Validasi Inti | Pagination / Catatan |
| :--- | :--- | :--- | :--- |
| **Dashboard** | `GET /admin` | Ringkasan count (Ibadah, Bertumbuh Bersama, Sermon, Acara, pesan `unread`, email `failed`). | — |
| **Konten Situs (`site_contents`)** | `GET /admin/site-contents`<br>`PUT /admin/site-contents/{section}` *(atau `POST` + `_method=PUT` untuk upload)* | Edit konten `identity`, `welcome`, `about` (termasuk input daftar terstruktur `list` sebagai array string/objek tervalidasi, tanpa raw HTML). | Kelompok per `section` |
| **Pendeta (`pastors`)** | `GET /admin/pastors`<br>`POST /admin/pastors`<br>`PUT /admin/pastors/{pastor}`<br>`PATCH /admin/pastors/reorder`<br>`DELETE /admin/pastors/{pastor}` | `name` (req, 120), `role_title` (req, 120), `bio` (nullable), `photo` (`nullable\|image\|mimes:jpg,jpeg,png,webp\|max:2048`), `display_order`, `is_published`. | Hapus foto lama saat ganti/hapus |
| **Narahubung (`contact_persons`)** | `GET /admin/contact-persons`<br>`POST /admin/contact-persons`<br>`PUT /admin/contact-persons/{contactPerson}`<br>`DELETE /admin/contact-persons/{contactPerson}` | `name` (req, 120), `role_label` (nullable, 120), `phone_number` (req, 30), `whatsapp_url` (`nullable\|url:http,https\|max:255`), `show_in_about` (bool), `display_order`, `is_active` (bool). | Relasi di `growth_groups` & `events` otomatis `SET NULL` bila dihapus |
| **Media Sosial (`social_links`)** | `GET /admin/social-links`<br>`POST /admin/social-links`<br>`PUT /admin/social-links/{socialLink}`<br>`PATCH /admin/social-links/reorder`<br>`DELETE /admin/social-links/{socialLink}` | `platform` (req, 50), `label` (req, 100), `url` (`required\|url:http,https\|max:2048`), `display_order`, `is_published`. | Urut `display_order ASC` |
| **Kategori Ibadah (`worship_categories`)** | `GET /admin/worship-categories`<br>`POST /admin/worship-categories`<br>`PUT /admin/worship-categories/{worshipCategory}`<br>`PATCH /admin/worship-categories/reorder`<br>`DELETE /admin/worship-categories/{worshipCategory}` | `name` (req, 100), `slug` (unique, auto dari name bila kosong), `short_description` (nullable, 255), `display_order`, `is_published`. | Konfirmasi hapus (cascade ke `worship_contents`) |
| **Jadwal/Konten Ibadah (`worship_contents`)** | `GET /admin/worship-contents`<br>`POST /admin/worship-contents`<br>`PUT /admin/worship-contents/{worshipContent}`<br>`DELETE /admin/worship-contents/{worshipContent}` | `worship_category_id` (`exists:worship_categories,id`), `title` (req, 160), `venue_name` (req, 160), `address` (req), `schedule_text` (req, 255), `description` (nullable), `image` (opsional <=2MB), `external_url` (`http/https`), `display_order`, `is_published`. | Filter `?worship_category_id=`; paginated `per_page <= 50` |
| **Bertumbuh Bersama (`growth_groups`)** | `GET /admin/growth-groups`<br>`POST /admin/growth-groups`<br>`PUT /admin/growth-groups/{growthGroup}`<br>`PATCH /admin/growth-groups/reorder`<br>`DELETE /admin/growth-groups/{growthGroup}` | `name` (req, 100), `slug` (unique), `short_description` (nullable, 255), `description` (req), `venue_name` (req, 160), `address` (req), `schedule_text` (req, 255), `contact_person_id` (`nullable\|exists:contact_persons,id`), `image` (opsional <=2MB), `display_order`, `is_published`. | Terpisah penuh dari Ibadah |
| **Sermon (`sermons`)** | `GET /admin/sermons`<br>`POST /admin/sermons`<br>`PUT /admin/sermons/{sermon}`<br>`DELETE /admin/sermons/{sermon}` | `title` (req, 200), `speaker_name` (req, 120), `sermon_date` (`required\|date`), `sermon_time` (`nullable\|date_format:H:i`), `youtube_url` (`required\|url:https,http` + validasi host YouTube ketat → ekstraksi `youtube_video_id`), `thumbnail` (opsional <=2MB), `summary` (req), `display_order` (`nullable\|integer`), `is_published`. | Paginated (`per_page <= 50`), filter `?status=&q=`, tanpa kategori |
| **Acara (`events`)** | `GET /admin/events`<br>`POST /admin/events`<br>`PUT /admin/events/{event}`<br>`DELETE /admin/events/{event}` | `title` (req, 200), `short_description` (req, 300), `description` (req), `venue_name` (req, 255), `address` (nullable), `starts_at` (`required\|date`), `ends_at` (`nullable\|date\|after_or_equal:starts_at`), `external_url` (`nullable\|url:http,https\|max:2048`), `external_link_label` (nullable, 100), `contact_person_id` (`nullable\|exists:contact_persons,id`), `thumbnail` (opsional <=2MB), `is_published`. | Paginated (`per_page <= 50`), filter `?status=&q=` |
| **Pesan Pengunjung (`contact_messages`)** | `GET /admin/contact-messages`<br>`GET /admin/contact-messages/{contactMessage}`<br>`PATCH /admin/contact-messages/{contactMessage}/status`<br>`POST /admin/contact-messages/{contactMessage}/resend-email`<br>`DELETE /admin/contact-messages/{contactMessage}` | Status hanya `unread\|read\|archived`.<br>**Resend Email:** Middleware tambahan `throttle:resend-contact-email` (maks 3x/menit), **wajib cek** `email_delivery_status === 'failed'` (tolak dengan `409 Conflict` / flash warning jika sudah `sent`), increment `email_retry_count`, simpan `email_error` tersanitasi. | Paginated (`per_page <= 50`), filter `?status=&email_status=&q=` |

---

## 5. Aturan Validasi Keamanan Kritis

- **Validasi Host YouTube (`YouTubeUrlService`):** Hanya mengizinkan host `youtube.com`, `www.youtube.com`, `m.youtube.com`, dan `youtu.be` (format `/watch?v=...`, `/live/...`, `/shorts/...`, atau `youtu.be/{id}`), lalu mengekstrak `youtube_video_id` yang cocok regex `/^[A-Za-z0-9_-]{11}$/`. Iframe di Blade hanya boleh menggunakan `https://www.youtube-nocookie.com/embed/{{ $sermon->youtube_video_id }}`.
- **Validasi Upload Gambar:** `nullable|image|mimes:jpg,jpeg,png,webp|max:2048`. File `.svg` dan `.php` ditolak keras. Nama file disimpan secara acak (UUID) di disk `public`, bukan nama asli dari pengguna, dan file lama otomatis dihapus saat diganti/dihapus.
- **Sanitasi Error Email:** Sebelum menyimpan `$exception->getMessage()` ke `contact_messages.email_error`, potong maksimal 500 karakter dan bersihkan potensi credential/header sensitif; stack trace lengkap hanya ditulis ke log server internal (`storage/logs`).
