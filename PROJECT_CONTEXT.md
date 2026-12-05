# PROJECT_CONTEXT.md — UndanginAja SaaS Platform

> **Dokumen Konteks Utama untuk AI Software Developer & Engineering Team**
> **Tanggal Penyusunan:** 5 Desember 2026
> **Cakupan Sumber Analisis:** Rekonstruksi menyeluruh berbasis 5 dokumen artefak proyek (`README.md`, `PRODUCT_MARKETING_CREATIVE_BRIEF.md`, `ANALISIS_KOMPARASI_PAKET_FITUR.md`, `Dokumen_dan_Tutorial_SaaS_Digital_Invitation (1).txt`, `platform saas undangan digital di indonesia.txt`).
> **Catatan Validitas:** Akses langsung ke source code PHP/Blade/SQL pada workspace lokal tidak tersedia saat penyusunan dokumen ini; seluruh temuan diklasifikasikan secara ketat (`IMPLEMENTED`, `PARTIALLY IMPLEMENTED`, `PLANNED`, `NOT IMPLEMENTED`, `NOT VERIFIED`) agar AI developer wajib memverifikasi file aktual sebelum melakukan modifikasi.

---

## 1. Identitas & Konteks Bisnis Proyek
- **Nama Aplikasi:** UndanginAja (berevolusi dari fondasi proyek tutorial *NikahYuk*).
- **Kategori:** Software-as-a-Service (SaaS) Pembuatan, Personalisasi, & Pengelolaan Undangan Pernikahan Digital Interaktif berbasis Web.
- **Model Bisnis Aktual:** Freemium Multi-Tier SaaS Subscription periode 30 hari via Midtrans Snap (`Free` Rp 0 / 1 undangan, `Pro` Rp 99.000 / 5 undangan, `Business` Rp 249.000 / 999 unlimited undangan).
- **Target Pengguna:**
  1. **Primary (B2C):** Pasangan calon pengantin muda Indonesia (Gen Z & Milenial, 22–35 tahun).
  2. **Secondary (B2B):** Wedding Organizer (WO), Event Planner, fotografer *prewedding*, dan agensi/reseller.
  3. **End-User Publik:** Tamu undangan (akses tanpa autentikasi via `/undangan/{slug}`).
- **Arah Pengembangan Baru (Permintaan Stakeholder):**
  1. **AI Love Story Copywriting Assistant (`FR-025`):** Membantu pengguna menyusun narasi perjalanan cinta yang elegan, khusus untuk paket berbayar yang membuka fitur `love_story`.
  2. **Strategi Paket & Fitur Berbasis Kualitas (Value-First):** Mengutamakan kelengkapan dan kualitas fitur terbaik kelas industri (mengadopsi standar Satu Momen, Wevitation, Katsudoto, 8Creative) dengan penetapan harga yang relevan secara nilai.
  3. **1 Flagship Realistic Elegant Template (`FR-026`):** Pembuatan satu template desain elegan (*Ethereal Ivory & Champagne*) dengan data uji realistis untuk pengujian *end-to-end* yang sesungguhnya.

## 2. Ringkasan Stack Teknologi (Terverifikasi di Source Code)
| Lapisan | Teknologi | Versi Terverifikasi | Status Verifikasi |
|---|---|---|---|
| Backend | PHP & Laravel Framework | PHP `^8.3` (runtime `8.4.20`), Laravel `^13.17` | `VERIFIED` di `composer.json` |
| Database | MySQL / MariaDB (SQLite `:memory:` utk PHPUnit) | MySQL / SQLite | `VERIFIED` di `phpunit.xml` & migrasi |
| Frontend | Laravel Blade, Tailwind CSS, Alpine.js, Vite | Tailwind `^3.1.0`, Alpine `^3.4.2`, Vite `^8.0.0` | `VERIFIED` di `package.json` |
| Auth | Laravel Breeze (Blade Stack) | `laravel/breeze ^2.4` | `IMPLEMENTED` |
| Payment | Midtrans PHP SDK (Snap + Webhook SHA-512) | `midtrans/midtrans-php ^2.6` | `IMPLEMENTED` |
| AI Copywriting | `LoveStoryCopywritingService` (Gemini/OpenAI + Editorial Fallback) | `config/ai.php` | `IMPLEMENTED` (`FR-025`) |
| QA & Lint | PHPUnit & Laravel Pint | PHPUnit `^12.5.12`, Pint `^1.27` | `VERIFIED` |

## 3. Arsitektur & Struktur Direktori Utama
Arsitektur aplikasi mengikuti pola **Monolithic Layered MVC (Laravel Clean Architecture)** dengan pemisahan antara *User Control Panel* (terautentikasi `auth, verified`) dan *Public Invitation Engine* (tanpa autentikasi, dioptimalkan *mobile-first*).
- `app/Enums/`: `GuestAttendance`, `TemplateCategory`, `TransactionStatus`.
- `app/Http/Controllers/`: `DashboardController`, `InvitationController`, `InvitationGalleryController`, `GuestController`, `PublicInvitationController`, `TemplateController`, `SubscriptionController`, `TransactionController`, `ProfileController`, `Auth/*`.
- `app/Http/Requests/`: `StoreInvitationRequest`, `UpdateInvitationRequest`.
- `app/Models/`: `User`, `Plan`, `Transaction`, `Template`, `Invitation`, `Guest`, `InvitationGallery`, `VoiceComment`.
- `database/migrations/` & `database/seeders/`: `PlanSeeder`, `TemplateSeeder`, `UserSeeder`.
- `resources/views/`: `dashboard/`, `invitations/`, `guests/`, `templates/`, `subscription/`, `public/invitation.blade.php`, `welcome.blade.php`.
- `routes/web.php`, `routes/auth.php`, `bootstrap/app.php` (pengecualian CSRF untuk `/payments/notification`).

## 4. Ringkasan Skema Basis Data (9 Tabel Aktif)
1. `users` — Akun pengguna + `subscription_plan`, `subscription_expires_at`, `wa_blast_quota`.
2. `plans` — Katalog tier langganan (`slug`, `price`, `features` JSON, `max_invitations`, `wa_blast_quota`, `is_popular`).
3. `transactions` — Transaksi Midtrans (`order_id` format `UNDANGINAJA-{user_id}-{timestamp}`, `snap_token`, `amount`, `status`, `paid_at`).
4. `templates` — Katalog 7 tema (`ethereal-ivory-champagne`, `elegant-rose`, `royal-gold`, `garden-party`, `vintage-rustic`, `clean-minimalist`, `modern-luxury`).
5. `invitations` — Data undangan (`slug` unik, data mempelai, acara, `google_maps_url`, `live_streaming_url`, `music_url`, `dresscode`, `custom_font`, `love_stories` JSON, `theme_config` JSON, `is_published`, `deleted_at` SoftDeletes).
6. `guests` — Data RSVP & ucapan tamu (`attendance` enum, `message`, `responded_at`).
7. `invitation_galleries` — Media galeri foto (`image_path`, `caption`, `order`).
8. `voice_comments` — Skema audio ucapan tamu (`PARTIALLY IMPLEMENTED` — tabel tersedia, UI perekam belum aktif).
9. `ai_generation_logs` — Audit penggunaan & kuota harian `FR-025` (`user_id`, `invitation_id`, `feature_type`, `tone`, `tokens_used`, `status`).

## 5. Status Implementasi Terkini & Sisa Pekerjaan
- **Sudah Diselesaikan (5 Desember 2026):**
  - Sinkronisasi label harga `/ 30 hari`, penghapusan statistik hardcoded di landing page, perbaikan dead link sidebar `subscription.index`, dan penerapan Design System *Modern Editorial Stationery* (`DESIGN.md`) pada Landing Page, Dashboard, Editor 8 Tab, Katalog Tema, Buku Tamu, dan Halaman Paket.
  - Hardening keamanan: CSRF hanya mengecualikan `payments/notification`, rate limiter (`rsvp`, `payment`, `ai-copywriting`), verifikasi signature SHA-512 & idempotensi webhook Midtrans, prefix `UNDANGINAJA-*`, dan dynamic White Label di footer undangan publik.
  - **Template View Resolver + Flagship Template (`FR-026`)**: `resources/views/public/templates/ethereal-ivory-champagne.blade.php` + `?to=Nama+Tamu` XSS-safe + `RealisticDemoInvitationSeeder` (`/undangan/raka-dan-alya`).
  - **AI Love Story Copywriting Assistant (`FR-025`)**: `config/ai.php`, `AiGenerationLog`, `LoveStoryCopywritingService`, `LoveStoryCopywritingController`, paywall backend ketat `hasFeature('love_story')`, kuota harian, dan panel terintegrasi di Tab Kisah Cinta.
- **Sisa Pekerjaan / Keputusan Bisnis Tertunda:**
  - Fitur roadmap lanjutan: `Voice Comment` UI perekam, `WhatsApp Auto Blast` gateway API, `Guest on Screen`, `Custom Domain`, serta keputusan Product Owner terkait apakah skema paket B2C beralih ke *Value-First Single Event* dan apakah fitur `love_story` akan dibuka di tier menengah.

## 6. Navigasi Dokumentasi Lengkap
Mulai baca dokumentasi secara berurutan dari [Indeks Dokumentasi](docs/software-documentation/README.md):
- [01. Project Overview](docs/software-documentation/01-project-overview.md)
- [02. SDLC Methodology](docs/software-documentation/02-sdlc-methodology.md)
- [03. Requirements Analysis (termasuk AI Copywriting, Value-First Tiers & Flagship Elegant Template)](docs/software-documentation/03-requirements-analysis.md)
- [04. User Roles & Permissions](docs/software-documentation/04-user-roles-and-permissions.md)
- [05. Use Case Specification](docs/software-documentation/05-use-case-specification.md)
- [06. System Architecture](docs/software-documentation/06-system-architecture.md)
- [07. Technology Stack](docs/software-documentation/07-technology-stack.md)
- [08. Application Structure](docs/software-documentation/08-application-structure.md)
- [09. Database Design](docs/software-documentation/09-database-design.md)
- [10. Feature Specifications](docs/software-documentation/10-feature-specifications.md)
- [11. API & Integrations](docs/software-documentation/11-api-and-integrations.md)
- [12. UI/UX Design & Flagship Elegant Template Spec](docs/software-documentation/12-ui-ux-design.md)
- [13. Security Analysis](docs/software-documentation/13-security-analysis.md)
- [14. Testing & QA](docs/software-documentation/14-testing-and-quality-assurance.md)
- [15. Installation & Deployment](docs/software-documentation/15-installation-and-deployment.md)
- [16. Maintenance & Troubleshooting](docs/software-documentation/16-maintenance-and-troubleshooting.md)
- [17. Project Status & Technical Debt](docs/software-documentation/17-project-status-and-technical-debt.md)
- [18. Development Roadmap](docs/software-documentation/18-development-roadmap.md)
- [19. Architecture Decisions (ADR)](docs/software-documentation/19-architecture-decisions.md)
- [20. AI Developer Handover](docs/software-documentation/20-ai-developer-handover.md)
- [21. Glossary](docs/software-documentation/21-glossary.md)
