# 03. Requirements Analysis and Specification (SRS)

Dokumen ini mendefinisikan kebutuhan stakeholder, kebutuhan fungsional (`FR`), kebutuhan nonfungsional (`NFR`), aturan bisnis (`BR`), serta tiga inisiatif kebutuhan strategis baru: **AI Love Story Copywriting Assistant**, **Arsitektur Paket & Fitur Berbasis Kualitas (Value-First)**, dan **Pembuatan 1 Flagship Realistic Elegant Template untuk Uji Coba Nyata**.

---

## 3.1 Stakeholder Analysis

| Stakeholder | Peran & Kepentingan | Tanggung Jawab Utama |
|---|---|---|
| **Product Owner / Founder** | Menentukan visi bisnis, kualitas fitur, strategi paket/harga, dan prioritas rilis. | Menyetujui spesifikasi fitur, validasi UAT, dan konfirmasi domain/harga produksi. |
| **Pengguna B2C (Calon Pengantin)** | Membuat undangan digital elegan dengan cepat, menyebarkan via WhatsApp, dan memantau RSVP. | Mengisi data acara akurat, mengelola publikasi, dan memverifikasi data tamu. |
| **Pengguna B2B (WO / Agensi / Fotografer)** | Mengelola banyak undangan klien dalam satu akun secara efisien dan profesional (*white-label*). | Mengelola kuota undangan klien, aset foto, dan ekspor data tamu untuk katering/panitia. |
| **Tamu Undangan (Public Guest)** | Memperoleh info acara jelas (jadwal, peta, *dresscode*), menikmati undangan, mengirim RSVP & doa. | Mengisi konfirmasi kehadiran secara jujur tanpa hambatan login. |
| **AI & Human Software Developers** | Mengembangkan, memelihara, menguji, dan menskalakan sistem tanpa regresi. | Mematuhi arsitektur, aturan keamanan, standar kode, dan memperbarui dokumentasi. |
| **Layanan Eksternal (Midtrans, LLM Provider, WA Gateway)** | Menyediakan infrastruktur pembayaran, generasi copywriting AI, dan distribusi pesan. | Menjaga ketersediaan API, keamanan webhook, dan SLA layanan. |

---

## 3.2 Functional Requirements (FR)

### A. Modul Autentikasi, Akun & Langganan
| ID | Nama Kebutuhan | Aktor | Ringkasan Input -> Proses -> Output | Aturan Bisnis & Validasi | Status | Referensi Artefak |
|---|---|---|---|---|---|---|
| **FR-001** | Registrasi, Login, Verifikasi Email & Reset Password | User | Input email, nama, password -> Laravel Breeze autentikasi & sesi -> Redirect ke `/dashboard`. | Password ter-hash (`hashed` cast), email unik, default paket `free`. | `IMPLEMENTED` | `routes/auth.php`, `Auth/*Controller` |
| **FR-002** | Manajemen Profil & Kata Sandi | User | Input update nama/email/password -> Validasi & simpan ke `users` -> Flash sukses. | Otorisasi user terautentikasi (`auth, verified`). | `IMPLEMENTED` | `ProfileController`, `/profile` |
| **FR-003** | Katalog Paket & Feature Gating | User | Akses `/subscription` -> Muat tabel `plans` + evaluasi `User::current_plan` & `User::hasFeature()` -> Tampilkan status paket & paywall fitur. | Evaluasi tersentralisasi di `Plan::FEATURE_MAP`. Jika langganan kedaluwarsa, fallback ke `free`. | `IMPLEMENTED` | `SubscriptionController`, `Plan.php`, `User.php` |
| **FR-004** | Checkout & Pembayaran Midtrans Snap | User | Pilih paket (`price > 0`) -> `POST /transactions` buat record `pending` (`order_id` unik) & ambil `snap_token` -> Buka Midtrans Snap Popup. | Paket gratis ditolak di checkout; rate limit disarankan (`throttle:payment`). | `IMPLEMENTED` | `TransactionController::store`, `subscription/checkout.blade.php` |
| **FR-005** | Otomasi Webhook Settlement Midtrans | Midtrans | `POST /payments/notification` (exempt CSRF) -> Verifikasi via `\Midtrans\Notification` -> Update `transactions.status` (`paid`/`failed`) & perpanjang `users.subscription_expires_at` (+30 hari). | Idempoten; hanya aktifkan pada `settlement` atau `capture` + `fraud_status == accept`. | `IMPLEMENTED` | `TransactionController::notification`, `bootstrap/app.php` |

### B. Modul Manajemen Undangan Digital (Control Suite)
| ID | Nama Kebutuhan | Aktor | Ringkasan Input -> Proses -> Output | Aturan Bisnis & Validasi | Status | Referensi Artefak |
|---|---|---|---|---|---|---|
| **FR-006** | CRUD Undangan & Generasi Slug Unik | User | Input data mempelai, acara, venue, maps, pesan, template -> Cek `canCreateInvitation()`, buat slug unik inkremental -> Simpan/ubah/soft-delete di `invitations`. | `groom_name`/`bride_name` max 100; `event_date` valid; `message` max 1000; isolasi kepemilikan (`user_id`). | `IMPLEMENTED` | `InvitationController`, `Store/UpdateInvitationRequest` |
| **FR-007** | Saklar Publikasi (Publish / Draft) | User | `POST /invitations/{id}/toggle-publish` -> Flip boolean `is_published` -> Tampilkan URL publik & tombol Salin/Buka. | Undangan draft mengembalikan `404` bagi publik, hanya dapat dipratinjau pemilik. | `IMPLEMENTED` | `InvitationController::togglePublish` |
| **FR-008** | Detail Keluarga, Multi-Sesi Akad/Resepsi & Dresscode | User | Input nama panggilan, urutan anak, nama orang tua, jam Akad & Resepsi, teks *dresscode* -> Simpan ke kolom `dresscode` & JSON `theme_config`. | Fitur `dresscode` di-gate pada tier Pro+. | `IMPLEMENTED` | `InvitationController`, `invitations/edit.blade.php` |
| **FR-009** | Manajemen Galeri Foto & Kuota Paket | User | Drag & drop / multi-upload foto -> Cek batas kuota `getMaxGalleryPhotos()` (3 / 6 / 50) & validasi MIME/ukuran (maks 5MB) -> Simpan ke `storage/app/public` & tabel `invitation_galleries`. | Hanya `jpeg, png, jpg, webp, gif`; jika kuota penuh tampilkan banner upgrade. | `IMPLEMENTED` | `InvitationGalleryController` |
| **FR-010** | Editor Perjalanan Cinta (*Love Story Timeline*) | User (Tier Love Story) | Tambah/ubah/hapus item array (`date/year`, `title`, `story`) via Alpine.js -> Simpan ke kolom JSON `love_stories`. | Di-gate oleh `User::hasFeature('love_story')`; non-eligible melihat paywall banner. | `IMPLEMENTED` | `invitations/edit.blade.php`, `Invitation.php` |
| **FR-011** | Kustomisasi Media (Musik MP3, Live Stream, Font) | User (Pro+) | Input `music_url` (URL MP3), `live_streaming_url`, pilihan `custom_font` (4 opsi) -> Simpan ke `invitations`. | Validasi URL; gated pada paket Pro+. | `IMPLEMENTED` | `InvitationController`, `Plan::FEATURE_MAP` |
| **FR-012** | Pengaturan Amplop Digital (Rekening/E-Wallet) | User (Pro+) | Input nama bank/e-wallet, nomor rekening, nama pemilik -> Simpan di `theme_config`. | Gated oleh `digital_envelope` di `Plan::FEATURE_MAP`. | `IMPLEMENTED` | `invitations/edit.blade.php` |
| **FR-013** | Katalog Template, Filter, Live Preview & One-Click Apply | User | Filter kategori (`elegant`, `rustic`, `modern`, `minimalist`), buka preview data dummy (`/templates/{slug}/preview`), terapkan ke undangan (`POST /templates/apply`). | Template `is_premium = true` terkunci untuk paket Free. | `IMPLEMENTED` | `TemplateController` |

### C. Modul Halaman Undangan Publik & Buku Tamu
| ID | Nama Kebutuhan | Aktor | Ringkasan Input -> Proses -> Output | Aturan Bisnis & Validasi | Status | Referensi Artefak |
|---|---|---|---|---|---|---|
| **FR-014** | Render Halaman Undangan Publik & Open Graph | Guest | `GET /undangan/{slug}` -> Cek `is_published = true` (atau owner) -> Render Hero, Countdown, Mempelai, Akad/Resepsi, Maps, Live Stream, Love Story, Galeri Lightbox, Amplop Digital, RSVP, Wishes, OG meta tags. | Jika tidak ditemukan/draft oleh non-owner -> `404`. | `IMPLEMENTED` | `PublicInvitationController::show`, `public/invitation.blade.php` |
| **FR-015** | Floating Audio Engine & Countdown Real-Time | Guest | Interaksi klik/gulir pertama -> Putar audio MP3 latar + toggle play/pause; Alpine.js hitung mundur Hari/Jam/Menit/Detik. | Mengatasi kebijakan *autoplay* browser modern; countdown berhenti di 0 tanpa error. | `IMPLEMENTED` | `public/invitation.blade.php` |
| **FR-016** | One-Click Copy Rekening & WhatsApp Share | Guest | Klik salin rekening -> Clipboard API + feedback hijau 2.5 detik; klik Share WA -> buka `wa.me/?text=...`. | Kompatibel mobile browser. | `IMPLEMENTED` | `public/invitation.blade.php` |
| **FR-017** | Form RSVP Asinkron & Live Wishes Feed | Guest | `POST /undangan/{slug}/rsvp` (nama, no WA opsional, status Hadir/Tidak/Ragu, ucapan) -> Simpan ke `guests` -> Respons JSON tanpa reload & tampil di daftar doa. | Validasi ketat + CSRF; disarankan rate limiting (`throttle:rsvp`). | `IMPLEMENTED` | `PublicInvitationController::rsvp`, `Guest.php` |
| **FR-018** | Manajemen Buku Tamu & Ekspor CSV Streaming | User | Akses `/invitations/{id}/guests` -> Cari nama, filter status, hapus tamu, ekspor CSV via `StreamedResponse`. | Isolasi kepemilikan; ekspor CSV di-gate pada paket Pro+. | `IMPLEMENTED` | `GuestController` |
| **FR-019** | Dashboard Analitik & Monitoring | User | Akses `/dashboard` -> Agregasi jumlah undangan Live/Draft, persentase RSVP, 5 respon terbaru, 3 undangan terbaru. | Menggunakan *eager loading* untuk mencegah N+1 query. | `IMPLEMENTED` | `DashboardController` |

### D. Modul Lanjutan (Parsial / Roadmap Eksisting)
| ID | Nama Kebutuhan | Aktor | Deskripsi | Status |
|---|---|---|---|---|
| **FR-020** | Voice Comment (Ucapan Suara Tamu) | Guest, User | Perekaman audio 15–30 detik via MediaRecorder API saat RSVP & pemutaran di wishes feed. Tabel `voice_comments` sudah ada, UI belum aktif. | `PARTIALLY IMPLEMENTED` |
| **FR-021** | Smart WhatsApp Blast & Personalisasi Nama Tamu (`?to=`) | User, Guest | Parameter `?to=Nama+Tamu` pada sampul undangan + pengiriman WA otomatis memakai `wa_blast_quota`. Kolom kuota sudah ada, integrasi gateway belum ada. | `PARTIALLY IMPLEMENTED` |
| **FR-022** | White Label Dinamis (Hapus Watermark) | User (Business/Agency) | Menyembunyikan kredit/branding UndanginAja pada footer undangan publik jika `hasFeature('white_label')` bernilai `true`. Saat ini footer masih statis. | `PARTIALLY IMPLEMENTED` |
| **FR-023** | Custom Domain Mapping | User (Pro+/Agency) | Menghubungkan domain/subdomain kustom pengguna ke undangan publik via DNS CNAME & middleware resolusi host. | `NOT IMPLEMENTED` |
| **FR-024** | Guest on Screen (QR Check-In Hari-H) & Wedding Planner Add-on | User, Panitia | Layar sapa proyektor real-time berbasis QR Code tamu + modul checklist & budget planner pernikahan. | `PLANNED` |

---

## 3.3 Kebutuhan Baru Strategis (Permintaan Pemilik Produk)

### E. FR-025 — AI Love Story Copywriting Assistant (`PLANNED` — Prioritas Tinggi)
- **ID & Nama:** `FR-025` — Asisten Copywriting Perjalanan Cinta Berbasis AI (*AI Love Story Copywriting Assistant*).
- **Tujuan & Konteks Bisnis:** Menghilangkan *writer's block* pasangan saat mengisi fitur *Love Story*, meningkatkan persepsi kualitas emosional undangan, sekaligus menjadi pendorong konversi (*upgrade trigger*) menuju paket berbayar yang membuka fitur Perjalanan Cinta.
- **Aktor:** Pengguna terautentikasi dengan paket aktif yang memiliki fitur `love_story` (dan sub-fitur `love_story_copywriting`).
- **Hak Akses & Paywall Ketat (`BR-015`):**
  - Sistem WAJIB memverifikasi `$user->hasFeature('love_story')` di backend (controller/middleware) dan frontend (Blade/Alpine).
  - Pengguna paket gratis atau paket tanpa akses `love_story` **tidak dapat** memanggil endpoint generasi AI (backend mengembalikan `HTTP 403 Forbidden`) dan hanya melihat pratinjau terkunci (*paywall card*) dengan CTA upgrade.
- **Spesifikasi Input:**
  - `tone` (enum wajib): `romantis_puitis` (Romantis & Puitis), `hangat_kasual` (Hangat & Kasual), `elegan_formal` (Elegan & Formal), `islami_religius` (Islami & Penuh Syukur).
  - `language` (opsional, default `id`): Bahasa Indonesia (`id`) atau Bahasa Inggris (`en`).
  - `couple_names` (otomatis terisi dari `groom_name` & `bride_name`).
  - `milestones` (array 1–5 momen): masing-masing berisi `date_label` (mis. *"Agustus 2021"*) dan `raw_notes` (poin singkat pengguna, mis. *"ketemu pertama kali di acara seminar kampus, awalnya cuma pinjam pulpen"* — maks 300 karakter per momen).
- **Proses:**
  1. Validasi hak akses paket, kepemilikan undangan, validasi input, dan *rate limit* / kuota generasi per undangan (mis. maks 10 kali generate per undangan per hari untuk menjaga biaya API).
  2. `LoveStoryCopywritingService` menyusun *structured system prompt* agar model LLM menghasilkan JSON terstruktur (`title`, `narrative` 40–90 kata per milestone, konsisten dengan `tone` yang dipilih, bebas kata klise berlebihan, dan aman dari *prompt injection*).
  3. Mengembalikan draf JSON ke Alpine.js editor pada `invitations/edit.blade.php` agar pengguna dapat **Pratinjau -> Edit Manual -> Terapkan ke Timeline** atau **Regenerate** per momen.
  4. Mencatat log penggunaan (token/status/timestamp, tanpa menyimpan data sensitif) pada tabel `ai_generation_logs` (direkomendasikan) untuk audit kuota dan biaya.
- **Output & Fallback:**
  - Output sukses (`HTTP 200`): Array objek `{ date, title, story }` siap dimasukkan ke state Alpine `stories[]`.
  - Kondisi kegagalan (`HTTP 429` jika melebihi kuota, `HTTP 503` jika provider LLM timeout > 15 detik dengan pesan ramah agar pengguna tetap dapat menulis manual tanpa kehilangan data form).

---

### F. Strategi Arsitektur Paket & Fitur Berbasis Kualitas (*Value-First Packaging*)
Menindaklanjuti arahan pemilik produk agar **tidak berpatok pada harga murah melainkan pada kelengkapan dan kualitas fitur terbaik** (mempelajari keunggulan Satu Momen, Wevitation, Katsudoto, 8Creative, dan Invi.id):

#### Analisis Kesenjangan Kualitas vs Harga
Paket saat ini (`Free Rp0`, `Pro Rp99rb/30hr`, `Business Rp249rb/30hr`) memiliki inkonsistensi label (`/event` vs `/bulan 30 hari`) dan belum memisahkan secara tegas kebutuhan **Pasangan Pengantin (B2C Single/Personal)** dengan **Wedding Organizer / Agensi (B2B Multi-Invitation)**. Pasangan yang ingin fitur emosional premium (*Love Story + AI Copywriting*) saat ini terpaksa membeli paket `Business Rp249rb` yang sebenarnya berorientasi agensi (999 undangan).

#### Rekomendasi Arsitektur Paket Berbasis Kualitas (*Value-First Model*)
| Dimensi | **Starter (Free Trial)** | **Signature (Personal Premium — B2C)** | **Couture (Exclusive B2C)** | **Studio / Agency (B2B Reseller)** |
|---|---|---|---|---|
| **Target Utama** | Uji coba produk (*zero-risk*) | Pasangan pengantin modern | Pasangan yang menginginkan pengalaman lengkap & interaktif hari-H | Wedding Organizer, Fotografer, Agensi |
| **Skema & Estimasi Harga Relevan** | Rp 0 (Draft/Preview + 1 Undangan Aktif Dasar) | **Rp 129.000 – Rp 149.000** *(Per Acara / Aktif 6–12 Bulan)* | **Rp 229.000 – Rp 279.000** *(Per Acara / Aktif Selamanya)* | **Rp 349.000 – Rp 499.000 / Bulan** *(atau Paket Kuota Kredit)* |
| **Kuota Undangan** | 1 Undangan | 1 Undangan (Masa aktif panjang) | 2 Undangan (mis. Ngunduh Mantu / 2 bahasa) | Unlimited (atau 25–100 aktif/bln) |
| **Desain & Template** | Template Dasar (termasuk 1 sampel terbatas) | Semua Template Premium (termasuk *Flagship Elegant*) + Custom Font | Semua Template + Kustomisasi Palet & Urutan Section | Semua Template + **White Label** + **Custom Domain** |
| **Personalisasi Tamu (`?to=`)** | Ya | Ya + Generator Link Massal | Ya + Generator Link Massal + Sesi & Kuota Pax | Ya + Bulk Import Tamu (CSV/Excel) |
| **Galeri & Media** | 3 Foto | 12 Foto + Pustaka Musik Kurasi & Custom Audio | 30 Foto + Video Prewedding/Live Stream + Audio | 50 Foto/undangan + Audio & Video |
| **Love Story & AI Copywriting (`FR-025`)** | Terkunci | **Aktif** (Love Story + AI Copywriting 10x generate) | **Aktif** (Love Story + AI Copywriting 30x generate + AI Ucapan Pengantar) | **Aktif** (AI Copywriting per undangan klien) |
| **Amplop Digital & Gift** | Tidak | Amplop Digital (Multi-Rekening/E-Wallet + One-Click Copy) | Amplop Digital + **Gift Registry / Wishlist Kado Fisik** | Lengkap untuk semua klien |
| **Buku Tamu & Hari-H** | RSVP Dasar | RSVP + Live Wishes + Analitik + Ekspor CSV | RSVP + **QR Code Check-In** + **Guest on Screen** + Voice Wishes | Lengkap + Laporan Klien CSV/PDF |
| **WhatsApp Automation** | Share Manual | Share Manual + Template Pesan Personal | Kuota WA Blast (mis. 150–250 pesan + Top-up) | Kuota WA Blast (500+ pesan + Top-up) |

> **Catatan Keputusan Bisnis:** Penentuan nominal harga akhir tetap berada di tangan Product Owner; namun **pemisahan hak akses fitur** di atas memastikan fitur *Love Story + AI Copywriting* dapat dinikmati oleh pengantin B2C (Signature/Couture) tanpa harus membeli paket agensi, sementara B2B membayar premi untuk *multi-invitation*, *white-label*, dan *custom domain*.

---

### G. FR-026 — Spesifikasi Kebutuhan 1 Template Desain Elegan Realistis untuk Uji Coba Nyata (`PLANNED` — Prioritas Tinggi)
- **ID & Nama:** `FR-026` — Implementasi 1 Flagship Template Desain Elegan (*"Ethereal Ivory & Champagne"*) + Seeder Undangan Uji Coba Realistis.
- **Tujuan:** Menyediakan satu template undangan berstandar produksi komersial yang **benar-benar elegan, realistis, dan utuh secara fungsional** sehingga pemilik produk, tim QA, dan calon pengguna dapat menguji seluruh alur end-to-end (dari Cover -> Audio -> Countdown -> Profil -> Akad/Resepsi -> Maps -> Dresscode -> Love Story hasil AI Copywriting -> Galeri Prewedding -> Live Stream -> Amplop Digital -> RSVP Asinkron -> Wishes Feed -> Share WA) menggunakan data pernikahan Indonesia yang realistis (bukan sekadar *Lorem Ipsum*).
- **Kriteria Desain & Arsitektur Teknis Template:**
  1. **Nama & Slug:** `Ethereal Ivory & Champagne` (`ethereal-ivory-champagne`), kategori `elegant`.
  2. **Rendering Dinamis per Template:** Mengubah `public/invitation.blade.php` agar mendukung sistem *template view resolver* (`resources/views/public/templates/{template->slug}.blade.php` dengan fallback ke `default.blade.php`), sehingga template elegan ini memiliki arsitektur terisolasi dan mudah dikembangkan menjadi banyak tema ke depannya.
  3. **Anatomi 12 Bagian Lengkap (End-to-End Realistis):**
     - **Section 0 — Interactive Opening Cover (Sampul Depan):** Layar penuh (*full-viewport*) menampilkan *"The Wedding of"*, monogram inisial mempelai (`R & A`), nama tamu personal dari query string `?to=Bapak/Ibu+Nama+Tamu` (default: *"Tamu Undangan"*), dan tombol **"Buka Undangan"** yang sekaligus memicu *autoplay* musik latar secara sah sesuai kebijakan browser.
     - **Section 1 — Editorial Hero & Countdown:** Foto utama *prewedding* dengan *soft ivory gradient overlay*, tipografi serif elegan (*Cormorant Garamond / Playfair Display*), tanggal acara, dan 4 kartu *Countdown Timer* presisi + tombol *"Simpan ke Google Calendar"*.
     - **Section 2 — Kutipan Suci / Opening Quote:** Ayat suci QS. Ar-Rum: 21 (Arab + terjemahan bahasa Indonesia) dengan ornamen garis tipis *champagne gold*.
     - **Section 3 — Profil Kedua Mempelai:** Foto portrait bingkai lengkung (*arch frame*), nama lengkap dengan gelar, nama panggilan, urutan putra/putri, nama ayah & ibu, serta tautan Instagram opsional.
     - **Section 4 — Rangkaian Acara (Akad Nikah & Resepsi):** Dua kartu terpisah yang jelas (hari, tanggal, rentang jam WIB, nama gedung, alamat lengkap) + tombol **"Buka Google Maps"**.
     - **Section 5 — Panduan Busana (*Dresscode Swatches*):** Menampilkan deskripsi busana dan 3–4 lingkaran sampel warna (*color swatches*, mis. Ivory, Champagne, Sage, Warm Taupe).
     - **Section 6 — Live Streaming Virtual:** Kartu elegan dengan indikator *Live* dan tombol langsung menuju YouTube/Instagram Live (hanya tampil jika `live_streaming_url` terisi).
     - **Section 7 — Linimasa Kisah Cinta (*Love Story Timeline*):** Menampilkan 3–4 babak perjalanan cinta yang ditulis dengan kualitas copywriting realistis (juga menjadi target uji `FR-025`), menggunakan garis vertikal *champagne* dan transisi halus.
     - **Section 8 — Galeri Foto Prewedding + Lightbox:** Grid masonry/asimetris elegan (6–9 foto realistis bebas hak cipta/aset uji lokal) dengan *fullscreen lightbox modal* dan navigasi *prev/next* + `Esc`.
     - **Section 9 — Tanda Kasih (Amplop Digital):** Kartu bergaya *minimalist luxury* menampilkan logo/nama bank (BCA & Mandiri/GoPay), nomor rekening, atas nama, dan tombol **"Salin Nomor Rekening"** dengan konfirmasi visual *"Tersalin!"*.
     - **Section 10 — Form RSVP Online & Buku Doa Restu:** Form asinkron (Nama, No. WA opsional, Pilihan Hadir/Tidak/Ragu, Ucapan Doa) yang langsung menambahkan ucapan baru ke *Live Wishes Feed* tanpa muat ulang halaman.
     - **Section 11 — Footer, Share WA & Conditional White-Label:** Ucapan terima kasih kedua mempelai, tombol Bagikan ke WhatsApp & Salin Link, serta kredit UndanginAja yang otomatis tersembunyi jika paket mendukung `white_label`.
  4. **Data Seeder Uji Coba Realistis (`RealisticDemoInvitationSeeder`):**
     - Mempelai: **Raka Pratama, S.T.** (Putra pertama dari Bapak Hendra Wijaya & Ibu Ratna Sari) & **Alya Kusuma Putri, S.Psi.** (Putri kedua dari Bapak Budi Santoso & Ibu Dewi Lestari).
     - Slug Uji: `/undangan/raka-dan-alya?to=Bapak+Dr.+Andi+Wijaya+%26+Keluarga`.
     - Acara: Akad Nikah (08.00–10.00 WIB) & Resepsi (11.00–14.00 WIB) di The Tribrata Darmawangsa, Jakarta Selatan, lengkap dengan link Google Maps valid, 4 babak Love Story realistis, 6 foto galeri uji, 2 rekening contoh, dan 8 sampel ucapan doa tamu.

---

## 3.4 Non-Functional Requirements (NFR)

| Kategori | Persyaratan Spesifik | Status Aktual |
|---|---|---|
| **Performance** | Halaman undangan publik terbuka `< 2.5 detik` (LCP) pada koneksi 4G mobile; eliminasi N+1 query via *eager loading*; ekspor CSV memakai `StreamedResponse`. | `IMPLEMENTED` (arsitektur mendukung; metrik LCP aktual `NOT VERIFIED`). |
| **Security** | Hashing password Bcrypt/Argon2, isolasi multi-tenant (`user_id`), proteksi CSRF (kecuali webhook Midtrans terverifikasi), proteksi XSS (`{{ }}`), validasi MIME upload maks 5MB, rate limiting endpoint publik & AI. | `PARTIALLY IMPLEMENTED` (rate limiting & verifikasi signature eksplisit perlu diverifikasi di source code). |
| **Reliability & Data Integrity** | Transaksi atomik pada webhook pembayaran, *Soft Deletes* pada `invitations`, *foreign key constraints* (`cascadeOnDelete` / `nullOnDelete`), idempotensi webhook. | `IMPLEMENTED` (terdokumentasi). |
| **Usability & Mobile-First** | Antarmuka berbahasa Indonesia yang jelas, responsif pada layar 360px–1440px, kontrol sentuh nyaman di ponsel (minimal 44x44px untuk tombol utama). | `IMPLEMENTED` (diperkuat di `FR-026`). |
| **Maintainability & Extensibility** | Pemisahan *Service Layer* untuk integrasi eksternal (Midtrans, AI Copywriting, WA Gateway), *template resolver* modular agar penambahan tema tidak mengubah logika controller. | `PARTIALLY IMPLEMENTED` (perlu ekstraksi Service Layer & Template Resolver). |
| **Availability & Compatibility** | Mendukung Chrome, Safari iOS, dan in-app browser WhatsApp/Instagram (kritis untuk penanganan audio & clipboard). | `NOT VERIFIED` secara lintas-perangkat. |

---

## 3.5 Business Rules (BR)

| Rule ID | Aturan Bisnis | Implementasi / Target |
|---|---|---|
| **BR-001** | Pengguna baru otomatis mendapatkan paket `free` dengan kuota 1 undangan dan 3 foto galeri. | `User.php`, `PlanSeeder.php` |
| **BR-002** | Pembuatan undangan baru ditolak jika `user->invitations()->count() >= current_plan->max_invitations`. | `User::canCreateInvitation()` |
| **BR-003** | Slug URL publik dibentuk otomatis dari nama mempelai; benturan diselesaikan dengan sufiks numerik (`-1`, `-2`, dst.). | `InvitationController::store` |
| **BR-004** | Undangan berstatus `draft` (`is_published = false`) tidak dapat diakses publik (`404`), hanya pemilik terautentikasi yang dapat melihat pratinjau. | `PublicInvitationController::show` |
| **BR-005** | Template `is_premium = true` hanya dapat diterapkan oleh pengguna dengan langganan berbayar aktif. | `InvitationController`, `TemplateController` |
| **BR-006** | Kuota foto galeri dibatasi berdasarkan tier aktif (aktual: Free 3, Pro 6, Business 50; maksimal 5MB/file). | `User::getMaxGalleryPhotos()`, `InvitationGalleryController` |
| **BR-007** | Langganan dinyatakan aktif hanya jika `subscription_expires_at` berada di masa depan; jika kedaluwarsa, hak akses kembali ke paket `free`. | `User::hasActiveSubscription()` |
| **BR-008** | Pembayaran Midtrans hanya mengaktifkan langganan pada status `settlement` atau `capture` dengan `fraud_status = accept`. | `TransactionController::notification` |
| **BR-009** | Aktivasi transaksi aktual memperpanjang masa aktif 30 hari (perlu diselaraskan jika skema B2C beralih ke *per-event*). | `TransactionController::handleSuccessPayment` |
| **BR-010** | Penghapusan undangan bersifat *soft delete* agar data tidak hilang permanen akibat kesalahan pengguna. | `Invitation` (`SoftDeletes`) |
| **BR-011** | Satu pengguna tidak pernah diizinkan membaca, mengubah, atau menghapus undangan/tamu/galeri milik pengguna lain (`403 Forbidden`). | `InvitationPolicy` & ownership check |
| **BR-012** | Fitur `love_story` hanya dapat diakses oleh paket yang menyertakan `love_story` di `Plan::FEATURE_MAP`. | `Plan::FEATURE_MAP`, `User::hasFeature()` |
| **BR-013** | Ekspor CSV buku tamu menggunakan *streaming response* dan hanya tersedia bagi paket yang memiliki fitur ekspor. | `GuestController::export` |
| **BR-014** | Apabila `white_label` aktif pada paket pemilik, watermark/branding platform pada footer undangan publik WAJIB disembunyikan. | `PLANNED` / perbaikan `public/invitation.blade.php` |
| **BR-015** | **AI Love Story Copywriting (`FR-025`)** hanya dapat diakses oleh paket berbayar yang membuka fitur `love_story` dan dibatasi kuota generasi harian untuk mencegah penyalahgunaan biaya API. | `PLANNED` (`LoveStoryCopywritingController`) |
| **BR-016** | Nama tamu pada sampul undangan diambil dari query parameter `?to=` yang disanitasi (XSS-safe), dengan fallback *"Tamu Undangan"* jika kosong. | `PLANNED` (`FR-026`) |
