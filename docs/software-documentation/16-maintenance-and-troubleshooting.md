# 16. Maintenance and Troubleshooting

## 16.1 Kategori Pemeliharaan
- **Corrective Maintenance:** Penyelarasan label harga `/event` vs 30 hari di `welcome.blade.php`, pengaktifan kondisi `white_label` di footer undangan publik, dan normalisasi enum `guests.attendance`.
- **Adaptive Maintenance:** Pembaruan berkala Laravel, Midtrans PHP SDK, dan kompatibilitas API LLM (`FR-025`) / WhatsApp Gateway (`FR-021`).
- **Perfective Maintenance:** Pengembangan *AI Love Story Copywriting*, *Flagship Realistic Elegant Template*, pustaka musik bawaan, dan *Smart Section Builder*.
- **Preventive Maintenance:** Menjalankan `php artisan test`, `vendor/bin/pint --dirty`, rotasi log harian (`LOG_CHANNEL=daily`), serta pembersihan file media yatim (*orphan files*) dari undangan yang di-force-delete.

## 16.2 Panduan Troubleshooting Umum

| Gejala / Masalah | Kemungkinan Penyebab | Langkah Resolusi |
|---|---|---|
| Foto galeri mengembalikan `404` | Symlink `public/storage` belum dibuat atau rusak | Jalankan `php artisan storage:link` dan verifikasi target ke `storage/app/public`. |
| `Unable to locate file in Vite manifest` | Aset frontend belum dibuild / Vite dev tidak jalan | Jalankan `npm run dev` (lokal) atau `npm run build` (produksi). |
| Webhook Midtrans mendapat `419 Page Expired` | Endpoint tidak dikecualikan dari middleware CSRF | Verifikasi pengecualian `payments/notification` di `bootstrap/app.php`. |
| Audio latar tidak otomatis berputar di iOS/Chrome | Kebijakan autoplay browser memblokir audio tanpa gesture | Pastikan pemutaran dipicu langsung di dalam handler klik tombol **"Buka Undangan"** (`FR-026`) atau interaksi pertama. |
| Gagal membuat undangan baru | Kuota `max_invitations` paket aktif tercapai | Periksa `users.subscription_plan` & `subscription_expires_at`, atau upgrade paket di `/subscription`. |
| Endpoint AI Copywriting (`FR-025`) mengembalikan `403` | Paket user belum mencakup fitur `love_story` | Cek `Plan::FEATURE_MAP['love_story']` dan status aktif langganan user. |
| Permission Denied pada `storage/` (Linux) | Kepemilikan / izin folder kurang tepat | Jalankan `chmod -R 775 storage bootstrap/cache` dan sesuaikan `chown` ke user web server (`www-data`). |
