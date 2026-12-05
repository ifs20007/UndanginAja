# 19. Architecture Decision Records (ADR)

## ADR-001 — Mempertahankan Monolithic Laravel Blade + Alpine.js untuk Halaman Undangan Publik
- **Status:** Accepted.
- **Konteks:** Mayoritas tamu undangan membuka tautan melalui in-app browser WhatsApp di perangkat seluler dengan kondisi jaringan bervariasi.
- **Keputusan:** Mempertahankan server-side rendering Blade + Alpine.js (~15KB gzipped) + Tailwind CSS, tidak bermigrasi ke SPA berat (React/Next.js).
- **Konsekuensi:** Waktu muat awal (LCP) jauh lebih cepat dan Open Graph meta tags langsung terbaca crawler WhatsApp tanpa perlu konfigurasi SSR terpisah.

## ADR-002 — Feature Gating Tersentralisasi melalui `Plan::FEATURE_MAP`
- **Status:** Accepted.
- **Konteks:** Penambahan fitur berbayar seperti *Love Story*, *AI Copywriting (`FR-025`)*, dan *White Label* rentan menimbulkan logika `if/else` nama paket yang tersebar.
- **Keputusan:** Seluruh pemeriksaan hak akses wajib menggunakan `$user->hasFeature('<canonical_key>')` yang membaca `Plan::FEATURE_MAP`.
- **Konsekuensi:** Restrukturisasi paket (mis. membuka `love_story` & `love_story_copywriting` di paket *Signature B2C*) cukup dilakukan di satu tempat tanpa mengubah banyak controller.

## ADR-003 — Isolasi View Template Publik melalui Template View Resolver (`FR-026`)
- **Status:** Proposed (Siap Diimplementasikan).
- **Konteks:** Saat ini seluruh undangan publik dirender oleh satu file `resources/views/public/invitation.blade.php`.
- **Keputusan:** Memperkenalkan pemetaan `resources/views/public/templates/{slug}.blade.php` dengan fallback ke `public.invitation` dan partial komponen bersama (RSVP form, lightbox, audio player).
- **Konsekuensi:** Memungkinkan pembangunan template elegan berkelas editorial (*Ethereal Ivory & Champagne*) tanpa merusak tema lama atau membuat kode CSS saling bertabrakan.

## ADR-004 — Abstraksi LLM Provider via `LoveStoryCopywritingService` & Audit Kuota (`FR-025`)
- **Status:** Proposed (Siap Diimplementasikan).
- **Konteks:** Integrasi AI menimbulkan risiko biaya API tak terkendali, *vendor lock-in*, dan kegagalan respons eksternal.
- **Keputusan:** Membungkus panggilan LLM di `App\Services\LoveStoryCopywritingService` dengan *JSON schema output*, batas kuota harian pada `ai_generation_logs`, rate limiting, dan *graceful degradation* (fallback edit manual).
- **Konsekuensi:** Biaya operasional terprediksi dan vendor model AI dapat diganti lewat `.env` tanpa menyentuh controller/UI.
