# 20. AI Software Developer Handover Documentation

## 20.1 Project Knowledge Base (Ringkasan Cepat)
- **Identitas:** UndanginAja — Laravel SaaS Undangan Pernikahan Digital Multi-Tier (Midtrans Snap + Blade/Tailwind/Alpine + MySQL).
- **Titik Masuk Wajib:** Baca [`../../PROJECT_CONTEXT.md`](../../PROJECT_CONTEXT.md) dan [`../../AGENTS.md`](../../AGENTS.md) terlebih dahulu, lalu rujuk dokumen tematik di direktori ini.
- **3 Prioritas Pengembangan Aktif:**
  1. Stabilisasi inkonsistensi & keamanan (`TD-001` s.d. `TD-005`).
  2. Pembuatan **1 Flagship Realistic Elegant Template (`FR-026`)** + `RealisticDemoInvitationSeeder`.
  3. Implementasi **AI Love Story Copywriting Assistant (`FR-025`)** khusus paket berbayar yang membuka `love_story`.

## 20.2 AI Developer Working Guidelines
1. **Verifikasi Sebelum Modifikasi:** Karena dokumentasi ini disusun dari 5 artefak `.md`/`.txt`, jalankan pemeriksaan `ls`, baca `composer.json`, `routes/web.php`, `app/Models/Plan.php`, `app/Models/User.php`, dan migrasi terbaru sebelum menulis satu baris kode pun.
2. **Jaga Integritas Multi-Tenant & Feature Gating:** Setiap endpoint baru wajib memeriksa kepemilikan undangan (`InvitationPolicy`) dan hak akses fitur (`$user->hasFeature(...)`).
3. **Jaga Backward Compatibility JSON:** Saat memperkaya `theme_config` (mis. menambah `dresscode_swatches` untuk `FR-026`), selalu sediakan nilai default fallback (`data_get($invitation->theme_config, '...', $default)`).
4. **Testing & Formatting Wajib:** Setelah modifikasi, jalankan `vendor/bin/pint --dirty --format agent` dan `php artisan test`. Jangan mengklaim selesai bila test gagal atau belum dijalankan.

## 20.3 AI Developer Task Template (Standar Eksekusi Tugas Berikutnya)
```markdown
1. Task ID: [mis. RM-002 / RM-003]
2. Objective: [Tujuan teknis terukur]
3. Background: [Referensi FR/TD/ADR terkait]
4. Existing Implementation: [Hasil inspeksi file aktual sebelum diubah]
5. Required Changes: [Daftar perubahan spesifik]
6. Affected Modules: [Modul terdampak]
7. Affected Files: [Daftar path file yang dibuat/diubah]
8. Database Impact: [Migrasi baru / perubahan kolom / backward compatibility]
9. API Impact: [Endpoint baru/ubah, request/response contract]
10. UI/UX Impact: [Halaman Blade, komponen Alpine, responsivitas mobile]
11. Security Considerations: [Auth, Policy, Feature Gate, CSRF, Rate Limit, XSS]
12. Dependencies: [Package baru atau env var baru]
13. Implementation Plan: [Langkah bernomor]
14. Acceptance Criteria: [Kriteria lulus yang dapat diuji]
15. Testing Requirements: [Daftar PHPUnit Feature/Unit Test & UAT]
16. Documentation Updates: [File docs/ yang wajib diperbarui]
```

## 20.4 Known Issues, Limitations & Open Questions
- **Unverified Implementations:** Seluruh file PHP/Blade/SQL aktual pada workspace lokal belum diinspeksi langsung pada sesi ini (`NOT VERIFIED`); hasil `php artisan test` berstatus `NOT TESTED`.
- **Known Gaps:** `Voice Comment` (tanpa UI), `Auto Blast WA` (tanpa gateway), `White Label` (footer statis), `Custom Domain` (belum ada), `Guest on Screen` (belum ada).
- **Pending Business Decisions (Perlu Konfirmasi Product Owner):**
  1. Konfirmasi final skema harga & periode paket (apakah B2C menggunakan *per-event* 6–12 bulan / selamanya seperti rekomendasi Value-First, sementara B2B tetap langganan bulanan).
  2. Konfirmasi provider LLM pilihan untuk `FR-025` (Gemini API vs OpenAI) serta batas kuota generate harian per undangan.
  3. Konfirmasi domain produksi resmi untuk *end-card*, Open Graph, dan Midtrans Production Webhook.
  4. Konfirmasi apakah paket *Pro/Signature* akan langsung membuka fitur `love_story` + AI Copywriting atau tetap eksklusif di tier tertinggi.
