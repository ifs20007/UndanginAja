# 14. Software Testing and Quality Assurance Documentation

> **Transparansi Status Pengujian:** Seluruh skenario pengujian di bawah ini berstatus **`NOT TESTED`** dalam sesi penyusunan dokumentasi ini karena eksekusi `php artisan test` terhadap repositori aktual tidak dijalankan di lingkungan ini. Dokumentasi `README.md` mencatat adanya PHPUnit Feature Tests pada `tests/Feature/` (termasuk `InvitationGalleryAndLoveStoryTest` dan `Auth`).

## 14.1 Strategi Pengujian Berlapis
1. **Unit Testing:** Menguji metode domain pada `User` (`hasActiveSubscription`, `canCreateInvitation`, `hasFeature`, `getMaxGalleryPhotos`), `Plan::hasFeature`, serta parsing output JSON pada `LoveStoryCopywritingService` (dengan *HTTP Fake/Mock*).
2. **Feature / Integration Testing (PHPUnit):** Menguji siklus HTTP lengkap (CRUD, otorisasi lintas-tenant `403`, kuota galeri, simulasi webhook Midtrans, RSVP JSON, ekspor CSV, dan paywall `FR-025`).
3. **Security Testing:** Uji bypass fitur berbayar via POST langsung, uji akses draft oleh tamu publik (`404`), uji XSS pada `?to=` dan pesan RSVP, serta uji rate limiting (`429`).
4. **UI/UX & Cross-Device UAT (`FR-026`):** Uji nyata menggunakan undangan demo realistis `/undangan/raka-dan-alya?to=Bapak+Andi` pada Chrome Android, Safari iOS, dan in-app browser WhatsApp.

## 14.2 Master Test Cases

| Test ID | Module | Scenario | Preconditions | Steps | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|---|---|
| **TC-001** | Auth | Registrasi akun baru mendapat tier Free | User belum terdaftar | POST `/register` dengan data valid | Akun dibuat, redirect `/dashboard`, `current_plan->slug === 'free'`, kuota 1 undangan | - | `NOT TESTED` |
| **TC-002** | Invitation | Batas kuota undangan paket Free | User Free sudah punya 1 undangan | GET `/invitations/create` & POST `/invitations` | Ditolak, redirect dengan pesan upgrade ke `/subscription` | - | `NOT TESTED` |
| **TC-003** | Security | Isolasi Multi-Tenant (IDOR Prevention) | User A & User B terdaftar; Undangan milik User A | User B akses `GET/PUT/DELETE /invitations/{idA}` & `/invitations/{idA}/guests` | Mengembalikan `HTTP 403 Forbidden` | - | `NOT TESTED` |
| **TC-004** | Invitation | Proteksi Undangan Draft | Undangan `is_published = false` | Tamu anonim akses `GET /undangan/{slug}` | Mengembalikan `HTTP 404 Not Found` | - | `NOT TESTED` |
| **TC-005** | Gallery | Penegakan kuota foto galeri (3/6/50) & batas 5MB | User Free sudah punya 3 foto | POST foto ke-4 ke `/invitations/{id}/galleries` | Ditolak dengan pesan kuota penuh | - | `NOT TESTED` |
| **TC-006** | Billing | Webhook Midtrans Settlement mengaktifkan paket | Transaksi `pending` ada di DB | Simulasi POST `/payments/notification` (`settlement`) | Status menjadi `paid`, `paid_at` terisi, `users.subscription_plan` terupdate + 30 hari | - | `NOT TESTED` |
| **TC-007** | Public RSVP | Submit RSVP asinkron & tampil di Wishes Feed | Undangan `is_published = true` | POST JSON `/undangan/{slug}/rsvp` dengan data valid | `HTTP 200` `{success: true}`, record tersimpan di `guests`, ucapan tampil | - | `NOT TESTED` |
| **TC-008** | Guest | Ekspor CSV Streaming | Undangan memiliki >= 5 data tamu | User Pro akses `GET /invitations/{id}/guests/export` | Unduhan `text/csv` valid dengan 5 baris + header | - | `NOT TESTED` |
| **TC-009** | **AI Copywriting (`FR-025`)** | Paywall blokir pengguna tanpa fitur `love_story` | User paket Free / tanpa `love_story` | POST `/invitations/{id}/love-story/generate` | Mengembalikan `HTTP 403 Forbidden` | - | `NOT TESTED` |
| **TC-010** | **AI Copywriting (`FR-025`)** | Generasi narasi sukses & penegakan kuota harian | User paket berbayar `love_story` aktif (LLM di-mock) | Kirim 3 milestone + tone `romantis_puitis`; ulangi hingga melewati batas harian | Request valid -> `HTTP 200` JSON 3 cerita; request melebihi kuota -> `HTTP 429` | - | `NOT TESTED` |
| **TC-011** | **Flagship Template (`FR-026`)** | Render lengkap & personalisasi `?to=` aman dari XSS | Seeder `RealisticDemoInvitationSeeder` dijalankan | Buka `/undangan/raka-dan-alya?to=<script>alert(1)</script>` | Script ter-escape sebagai teks biasa; 12 section tampil utuh; klik "Buka Undangan" memutar audio | - | `NOT TESTED` |
