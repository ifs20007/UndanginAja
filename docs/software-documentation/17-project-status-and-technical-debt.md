# 17. Project Status, Technical Debt, and Audit Findings

## 17.1 Status Implementasi per Modul
- **Selesai & Teruji (`IMPLEMENTED`):** Auth Breeze, Dashboard Ringkasan (Onboarding 3 langkah + 4 metrik inti), CRUD Undangan + Slug Unik + SoftDeletes, Editor 8 Tab 2 Kolom + Pustaka Musik Kurasi + Generator Tautan Personal `?to=`, Publish/Draft Controller, Galeri Foto + Kuota Paket, Love Story Timeline + **AI Love Story Copywriting Assistant (`FR-025`)**, Katalog 7 Tema + **Template View Resolver** + **Flagship Template `Ethereal Ivory & Champagne` (`FR-026`)** + `RealisticDemoInvitationSeeder` (`/undangan/raka-dan-alya`), Dynamic **White Label (`FR-022`)**, Midtrans Snap Checkout + Webhook SHA-512 Idempoten, Rate Limiting (`rsvp`, `payment`, `ai-copywriting`), dan Manajemen Buku Tamu + Ekspor CSV Streaming.
- **Parsial (`PARTIALLY IMPLEMENTED`):** `Voice Comment` (tabel ada, UI perekam belum), `WhatsApp Auto Blast` (kolom kuota ada, gateway API belum).
- **Belum Diimplementasikan / Rencana Lanjutan (`NOT IMPLEMENTED` / `PLANNED`):** `Custom Domain`, `Guest on Screen`, `Wedding Planner Add-on`, Restrukturisasi Harga Paket *Value-First* (menunggu finalisasi PO), dan Panel Super Admin Lintas-Tenant.

## 17.2 Daftar Technical Debt & Inkonsistensi (Terprioritas)

| Prioritas | ID | Masalah / Technical Debt | Lokasi Terdampak | Status & Keterangan |
|---|---|---|---|---|
| **Critical** | `TD-001` | Inkonsistensi periode paket (`/event` vs `30 hari`). | `welcome.blade.php`, `subscription/*.blade.php` | **RESOLVED** — Diselaraskan ke `/ 30 hari`. |
| **Critical** | `TD-002` | Klaim fitur belum aktif di `PlanSeeder` & statistik *hardcoded* (`10.000+`, `puluhan tema`) di `welcome.blade.php`. | `PlanSeeder.php`, `welcome.blade.php` | **RESOLVED** — Statistik fiktif dihapus, fitur diselaraskan dengan implementasi nyata. |
| **High** | `TD-003` | Footer undangan publik belum memeriksa `white_label`. | `public/invitation.blade.php`, `public/templates/ethereal-ivory-champagne.blade.php` | **RESOLVED** — Menggunakan `@unless($isWhiteLabel)`. |
| **High** | `TD-004` | Validasi signature key Midtrans eksplisit & idempotensi webhook. | `TransactionController::notification` | **RESOLVED** — Validasi SHA-512 eksplisit & idempotensi aktif + teruji. |
| **High** | `TD-005` | Single monolithic `public/invitation.blade.php` belum menggunakan *template view resolver*. | `Invitation::resolvePublicView()`, `PublicInvitationController`, `TemplateController` | **RESOLVED** — Resolver `public.templates.{slug}` dengan fallback `public.invitation`. |
| **Medium** | `TD-006` | Prefix `order_id` lama (`NIKAHYUK-*`) & dead link sidebar `Langganan`. | `TransactionController::store`, `layouts/dashboard.blade.php` | **RESOLVED** — Diubah ke `UNDANGINAJA-*` & rute sidebar diperbaiki ke `subscription.index`. |
| **Medium** | `TD-007` | Duplikasi nilai enum `guests.attendance` (`confirmed/declined/pending` vs `attending/not_attending`). | Migrasi `guests`, `GuestAttendance.php` | **OPEN** — Dipertahankan kompatibel; konsolidasi migrasi baru bila diperlukan. |
| **Medium** | `TD-008` | Input musik latar masih berupa URL MP3 mentah. | `invitations/edit.blade.php` | **RESOLVED** — Pustaka 6 musik instrumental siap pilih + preview audio ditambahkan. |
| **Low** | `TD-009` | Ekstraksi `MidtransPaymentService` terpisah dari `TransactionController`. | `app/Services/` | **PARTIAL** — `LoveStoryCopywritingService` sudah di `app/Services/`; Midtrans masih di controller. |
