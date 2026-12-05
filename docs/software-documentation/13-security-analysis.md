# 13. Security Analysis

## 13.1 Matriks Evaluasi Keamanan Aktual

| Aspek Keamanan | Implementasi Terdokumentasi | Status | Risiko & Rekomendasi |
|---|---|---|---|
| **Authentication** | Laravel Breeze session auth + email verification (`auth, verified`). | `IMPLEMENTED` | Pastikan `SESSION_SECURE_COOKIE=true` dan `SESSION_HTTP_ONLY=true` di produksi. |
| **Authorization & Multi-Tenancy** | `InvitationPolicy` & pengecekan `$invitation->user_id !== auth()->id()` -> `403`. | `IMPLEMENTED` | Verifikasi seluruh controller anak (`InvitationGalleryController`, `GuestController`, dan calon `LoveStoryCopywritingController`) menerapkan pengecekan kepemilikan serupa. |
| **Feature Gating (Paywall)** | `User::hasFeature()` + `Plan::FEATURE_MAP`. | `IMPLEMENTED` | Pastikan validasi paket **selalu** dilakukan di backend controller (bukan hanya menyembunyikan elemen di Blade) agar tidak dapat dibypass via cURL/DevTools. |
| **Password Hashing** | Eloquent `password => 'hashed'` cast (Bcrypt/Argon2). | `IMPLEMENTED` | Memenuhi standar OWASP. |
| **CSRF Protection** | Token `@csrf` & header `X-CSRF-TOKEN` pada AJAX; pengecualian khusus `/payments/notification` di `bootstrap/app.php`. | `IMPLEMENTED` | **Kritis:** Jangan menambahkan endpoint lain ke daftar pengecualian CSRF. |
| **Midtrans Webhook Integrity** | Verifikasi melalui `\Midtrans\Notification`. | `IMPLEMENTED` | Tambahkan validasi eksplisit `signature_key = hash('sha512', order_id . status_code . gross_amount . server_key)` dan cek idempotensi status transaksi. |
| **SQL Injection Prevention** | Eloquent ORM & parameterized query builder. | `IMPLEMENTED` | Dilarang menggunakan `DB::raw()` dengan interpolasi variabel user. |
| **XSS Prevention** | Auto-escaping Blade `{{ }}`. | `IMPLEMENTED` | Pastikan parameter query `?to=` pada `FR-026` dan hasil teks AI `FR-025` selalu dirender via `{{ }}` (bukan `{!! !!}`). |
| **File Upload Security** | Validasi MIME `jpeg, png, jpg, webp, gif` & maks 5MB pada galeri. | `IMPLEMENTED` | Gunakan `image` + `mimes` rule, simpan dengan nama acak ter-hash (jangan pakai nama file asli user), dan nonaktifkan eksekusi PHP di folder `public/storage`. |
| **Rate Limiting** | Direkomendasikan di tutorial (`throttle:rsvp` 5/mnt, `throttle:payment` 3/mnt), belum terverifikasi aktif di repo aktual. | `NOT VERIFIED` | **Prioritas Tinggi:** Wajib aktifkan rate limiter untuk `/undangan/{slug}/rsvp`, `/transactions`, dan `/invitations/{id}/love-story/generate`. |
| **AI Prompt Injection & Cost Abuse (`FR-025`)** | Belum diimplementasikan. | `PLANNED` | Pisahkan instruksi sistem dari input user, batasi panjang `raw_notes` (<=300 karakter), terapkan kuota harian di `ai_generation_logs`, dan simpan API key hanya di `.env`. |
| **Secret Management** | Kredensial Midtrans & DB di `.env` (di-ignore Git). | `IMPLEMENTED` | Audit `.gitignore` dan pastikan tidak ada kredensial produksi yang pernah ter-commit. |
