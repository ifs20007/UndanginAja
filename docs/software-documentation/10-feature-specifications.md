# 10. Feature and Module Specifications

## 10.1 Feature Inventory

| Feature ID | Module | Feature Name | Actor | Status | Implementation Reference |
|---|---|---|---|---|---|
| **F-001** | Auth & Profile | Registrasi, Login, Verifikasi Email & Profil | User | `IMPLEMENTED` | `routes/auth.php`, `ProfileController` |
| **F-002** | Dashboard | Dashboard Analitik & Monitoring RSVP | User | `IMPLEMENTED` | `DashboardController::index`, `dashboard/index.blade.php` |
| **F-003** | Invitation | CRUD Undangan & Auto Slug Unik | User | `IMPLEMENTED` | `InvitationController`, `Store/UpdateInvitationRequest` |
| **F-004** | Invitation | Saklar Publish / Draft & Quick Copy URL | User | `IMPLEMENTED` | `InvitationController::togglePublish` |
| **F-005** | Invitation | Pengaturan Keluarga, Multi-Sesi, Dresscode & Amplop Digital | User | `IMPLEMENTED` | `invitations/edit.blade.php` (`theme_config`) |
| **F-006** | Gallery | Drag & Drop Upload Galeri + Kuota Paket | User | `IMPLEMENTED` | `InvitationGalleryController` |
| **F-007** | Love Story | Editor Linimasa Kisah Cinta (Manual) | User (Tier Love Story) | `IMPLEMENTED` | `invitations/edit.blade.php` (Alpine `stories[]`) |
| **F-008** | Media | Kustom Musik MP3 URL, Live Stream & Custom Font | User (Pro+) | `IMPLEMENTED` | `InvitationController`, `public/invitation.blade.php` |
| **F-009** | Template | Katalog Template, Filter, Live Preview & Apply | User | `IMPLEMENTED` | `TemplateController` |
| **F-010** | Billing | Katalog Paket, Midtrans Snap Checkout & Webhook | User, Midtrans | `IMPLEMENTED` | `SubscriptionController`, `TransactionController` |
| **F-011** | Public | Halaman Undangan Publik, Countdown, Audio, Lightbox, OG | Guest | `IMPLEMENTED` | `PublicInvitationController::show` |
| **F-012** | Public | Form RSVP Asinkron, Wishes Feed, Copy Rekening & Share WA | Guest | `IMPLEMENTED` | `PublicInvitationController::rsvp` |
| **F-013** | Guest | Manajemen Buku Tamu (Cari, Filter, Hapus) & Ekspor CSV | User | `IMPLEMENTED` | `GuestController` |
| **F-014** | Love Story AI | **AI Love Story Copywriting Assistant (`FR-025`)** | User (Paid Love Story Tier) | `PLANNED` | `LoveStoryCopywritingController`, `LoveStoryCopywritingService` |
| **F-015** | Template Flagship | **Flagship Realistic Elegant Template (`FR-026`)** | User, Guest | `PLANNED` | `public/templates/ethereal-ivory-champagne.blade.php` |
| **F-016** | Enterprise | White Label Dinamis, Custom Domain, Voice Comment, WA Blast, Guest on Screen | User (Paid) | `PARTIALLY IMPLEMENTED` / `PLANNED` | `Plan::FEATURE_MAP`, `voice_comments`, `wa_blast_quota` |

---

## 10.2 Spesifikasi Detail Fitur Kunci & Fitur Baru

### F-003 & F-004 — Manajemen Siklus Hidup Undangan & Publish Controller
- **Purpose & Context:** Memberikan kontrol *no-code* penuh bagi mempelai/WO untuk membuat, memperbarui, menyimpan sementara sebagai *draft*, dan memublikasikan undangan ke tautan publik.
- **Navigation & Access:** `/invitations`, `/invitations/create`, `/invitations/{id}/edit`, `POST /invitations/{id}/toggle-publish`.
- **Processing Logic:** Memeriksa `User::canCreateInvitation()`; membuat slug dari `groom_name` + `bride_name` dengan loop resolusi benturan (`-1`, `-2`, ...); menyimpan `theme_config` & `love_stories` sebagai JSON; *soft delete* pada penghapusan.
- **Validation & Authorization:** `StoreInvitationRequest` / `UpdateInvitationRequest`, `InvitationPolicy`, serta verifikasi template premium terhadap status langganan.
- **Database Interaction:** `INSERT`/`UPDATE`/`SOFT DELETE` pada `invitations`.
- **Acceptance Criteria:** User Free gagal membuat undangan ke-2 dan diarahkan ke `/subscription`; undangan Draft menghasilkan `404` bagi tamu publik; undangan Live dapat diakses publik.

### F-010 — Billing Multi-Tier & Otomasi Midtrans Snap
- **Purpose & Context:** Monetisasi otomatis tanpa konfirmasi transfer manual.
- **Navigation & Access:** `GET /subscription`, `GET /subscription/checkout/{plan:slug}`, `POST /transactions`, `POST /payments/notification`.
- **Processing Logic:** Validasi `plan->price > 0` -> generate `order_id` unik -> insert `transactions` (`pending`) -> panggil `\Midtrans\Snap::getSnapToken()` -> buka popup -> terima webhook (exempt CSRF) -> verifikasi `\Midtrans\Notification` -> pada `settlement`/`capture (accept)`, update transaksi `paid` + perpanjang langganan user 30 hari.
- **Error Handling & Improvement:** Catat error ke `Log::error`; ubah prefix `NIKAHYUK-` menjadi `UNDANGINAJA-` untuk transaksi baru; tambahkan pengecekan idempotensi eksplisit (`if ($transaction->status === 'paid') return OK`).

### F-014 — AI Love Story Copywriting Assistant (`FR-025` — `PLANNED`)
- **Feature Identity:** `F-014` | Modul: Love Story AI | Aktor: Authenticated User (Paid Tier dengan fitur `love_story`) | Status: `PLANNED`.
- **Purpose & Business Context:** Membantu pasangan mengubah poin singkat perjalanan cinta menjadi narasi romantis berkualitas tinggi secara instan, meningkatkan konversi paket berbayar.
- **Navigation & Access:** Tombol **"✨ Bantu Tulis dengan AI"** di dalam section Love Story pada `/invitations/{id}/edit`, memanggil endpoint `POST /invitations/{invitation}/love-story/generate`.
- **User Interaction:** Modal/panel Alpine.js berisi pemilih gaya bahasa (*Romantis/Puitis*, *Hangat/Kasual*, *Elegan/Formal*, *Islami*), daftar input momen (Tanggal/Tahun + Poin Singkat), tombol **"Buat Draf Narasi"**, status loading, pratinjau hasil per babak dengan tombol **"Terapkan ke Timeline"** atau **"Buat Ulang"**.
- **Input Specification:**
  - `tone`: `required|in:romantis_puitis,hangat_kasual,elegan_formal,islami_religius`
  - `language`: `nullable|in:id,en` (default `id`)
  - `milestones`: `required|array|min:1|max:5`
  - `milestones.*.date`: `required|string|max:50`
  - `milestones.*.notes`: `required|string|min:10|max:300`
- **Processing Logic:**
  1. Verifikasi kepemilikan undangan (`InvitationPolicy::update`).
  2. Verifikasi paket: `if (! $request->user()->hasFeature('love_story')) abort(403)`.
  3. Verifikasi kuota harian pada `ai_generation_logs` (mis. maks 10/hari/undangan -> jika lewat, return `429`).
  4. Panggil `LoveStoryCopywritingService::generate(...)` ke LLM API dengan *JSON schema enforcement* dan timeout 15 detik.
  5. Simpan log pemakaian dan kembalikan array `{ date, title, story }` ke frontend.
- **Validation, Authorization & Error Handling:** FormRequest `GenerateLoveStoryRequest`; sanitasi teks agar tidak merusak prompt; jika LLM gagal/timeout kembalikan `503` dengan pesan *"Asisten AI sedang sibuk, silakan coba lagi atau tulis langsung secara manual."*
- **Acceptance Criteria:**
  1. Akun Free/non-LoveStory mendapat `403` baik di UI maupun akses HTTP langsung.
  2. Akun berbayar dengan fitur `love_story` menerima narasi JSON valid sesuai `tone` dan dapat menerapkannya ke form tanpa kehilangan input lain.
  3. Permintaan melebihi kuota harian ditolak dengan `429`.

### F-015 — Flagship Realistic Elegant Template (`FR-026` — `PLANNED`)
- **Feature Identity:** `F-015` | Modul: Public Template Engine | Aktor: User & Public Guest | Status: `PLANNED`.
- **Purpose & Business Context:** Menyediakan 1 tema desain elegan berkelas komersial (*Ethereal Ivory & Champagne*) lengkap dengan seeder pernikahan Indonesia realistis untuk uji coba fungsional dan visual end-to-end.
- **Navigation & Access:** `/undangan/raka-dan-alya?to=Nama+Tamu` dan `/templates/ethereal-ivory-champagne/preview`.
- **Technical Implementation:**
  - Tambah record `ethereal-ivory-champagne` di `TemplateSeeder`.
  - Buat resolver di `PublicInvitationController::show`: periksa `view()->exists("public.templates.{$slug}")`, fallback ke `public.invitation`.
  - Buat `resources/views/public/templates/ethereal-ivory-champagne.blade.php` mencakup 12 section lengkap (lihat spesifikasi visual detail pada [12-ui-ux-design.md](12-ui-ux-design.md)).
  - Buat `RealisticDemoInvitationSeeder` untuk mengisi data mempelai, 4 babak Love Story realistis, 6 foto galeri, 2 rekening contoh, dan 8 ucapan tamu.
- **Acceptance Criteria:** Seluruh 12 section tampil proporsional pada layar 375px (iPhone SE/mobile) dan 1440px (desktop), `?to=` menampilkan nama tamu dengan aman (escaped), klik "Buka Undangan" memutar audio, RSVP AJAX langsung menambah ucapan ke daftar tanpa reload, dan tidak ada aset gambar rusak (404).
