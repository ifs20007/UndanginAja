# 21. Glossary

| Istilah | Definisi dalam Konteks UndanginAja |
|---|---|
| **Feature Gating / Paywall** | Mekanisme pembatasan akses fitur berdasarkan paket langganan aktif pengguna melalui `Plan::FEATURE_MAP` dan `User::hasFeature()`. |
| **Flagship Template (`FR-026`)** | Satu template desain unggulan (*Ethereal Ivory & Champagne*) berstandar produksi lengkap dengan data uji realistis untuk UAT end-to-end. |
| **Guest on Screen** | Modul layar resepsi hari-H yang menampilkan sapaan tamu secara real-time saat check-in QR Code (`PLANNED`). |
| **Idempotensi Webhook** | Sifat pemrosesan notifikasi Midtrans yang aman menerima kiriman ulang (*retry*) tanpa menggandakan perpanjangan langganan. |
| **Love Story Copywriting (`FR-025`)** | Fitur asisten berbasis AI untuk menyusun narasi perjalanan cinta pasangan sesuai pilihan gaya bahasa, khusus paket berbayar berfitur `love_story`. |
| **Midtrans Snap** | Antarmuka popup pembayaran Midtrans yang mendukung QRIS, Virtual Account, E-Wallet, dan Kartu Kredit. |
| **Multi-Tenant Isolation** | Pemisahan logis data antar pengguna dalam satu database berdasarkan `user_id` dan `InvitationPolicy`. |
| **Open Graph (OG)** | Metadata HTML yang mengontrol pratinjau tautan kaya saat undangan dibagikan melalui WhatsApp atau media sosial. |
| **RSVP** | *Répondez s'il vous plaît* — konfirmasi kehadiran tamu (Hadir, Tidak Hadir, Masih Ragu) beserta ucapan doa restu. |
| **Soft Deletes** | Penghapusan logis dengan mengisi kolom `deleted_at` sehingga data undangan dapat dipulihkan jika terhapus tidak sengaja. |
| **StreamedResponse** | Mekanisme Laravel/Symfony mengalirkan baris CSV langsung ke output HTTP tanpa memuat seluruh data tamu ke memori server. |
| **White Label** | Penghapusan merek/watermark UndanginAja pada undangan publik bagi pengguna paket Business/Agency. |
