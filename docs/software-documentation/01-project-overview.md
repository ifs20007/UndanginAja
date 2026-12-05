# 01. Project Overview and Business Background

## 1.1 Identitas & Kategori Perangkat Lunak
- **Nama Aplikasi:** **UndanginAja** (sebelumnya diinisiasi dari proyek tutorial *NikahYuk*; sisa penamaan `NIKAHYUK-*` masih ditemukan pada format `order_id` transaksi Midtrans).
- **Jenis & Kategori:** Aplikasi web *Software-as-a-Service (SaaS)* multi-tenant berbasis langganan (*tiered subscription*) untuk pembuatan, kustomisasi tanpa koding (*no-code*), distribusi, dan analitik undangan pernikahan digital interaktif.
- **Lingkungan Operasional:** Berbasis peramban web (*browser-based*), tanpa perlu instalasi aplikasi seluler. Dasbor manajemen mendukung desktop & mobile, sedangkan halaman undangan publik (`/undangan/{slug}`) dirancang *mobile-first* untuk rasio layar 9:16 dan 18:9 karena distribusi utamanya melalui WhatsApp.

## 1.2 Latar Belakang & Identifikasi Permasalahan
Penyelenggaraan acara pernikahan di Indonesia menghadapi sejumlah hambatan operasional pada metode undangan konvensional maupun platform undangan digital generasi awal:
1. **Biaya & Rigiditas Undangan Cetak:** Biaya produksi fisik tinggi, memakan waktu distribusi berhari-hari, tidak ramah lingkungan, dan mustahil direvisi tanpa cetak ulang apabila terjadi perubahan jadwal atau lokasi.
2. **Ketidakpastian Estimasi Tamu (RSVP):** Pasangan kesulitan memprediksi jumlah tamu hadir secara akurat, yang berdampak langsung pada pemborosan anggaran katering, kursi, dan suvenir.
3. **Fragmentasi Informasi Acara:** Tamu sering kesulitan mencari lokasi gedung, membedakan jam Akad Nikah dan Resepsi, mengetahui aturan busana (*dresscode*), atau menanyakan nomor rekening tanda kasih secara sopan.
4. **Keterbatasan Model *Pay-Per-Event* bagi Vendor/WO:** Wedding Organizer (WO), fotografer *prewedding*, dan agensi kreatif yang menangani banyak klien per bulan terbebani oleh model biaya satuan per acara serta tidak memiliki satu dasbor terpusat.
5. **Hambatan Penulisan Konten Emosional (*Writer's Block*):** Banyak pasangan ingin menampilkan fitur *Love Story* (perjalanan cinta) di undangan mereka, tetapi kesulitan merangkai cerita menjadi narasi yang romantis, runtut, dan layak baca.

## 1.3 Kondisi Sebelum Aplikasi Dikembangkan
Sebelum UndanginAja digunakan, proses penyebaran undangan dilakukan secara manual melalui pencetakan kartu fisik atau pengiriman gambar statis via WhatsApp, disertai pendataan kehadiran menggunakan Google Forms terpisah atau pencatatan manual di spreadsheet. Hal ini menyebabkan pengalaman tamu tidak kohesif dan data kehadiran tidak tersinkronisasi secara otomatis.

## 1.4 Solusi yang Ditawarkan & Proporsi Nilai
UndanginAja menyediakan ekosistem terpadu yang mencakup:
- **No-Code Invitation Control Suite:** Pengaturan lengkap data mempelai, silsilah orang tua, sesi Akad & Resepsi, Google Maps, *dresscode*, *live streaming*, musik latar, amplop digital, galeri foto, dan *Love Story Timeline*.
- **Interaktivitas Halaman Publik:** *Countdown timer real-time*, pemutar audio melayang (*floating audio*), *lightbox* galeri layar penuh, salin rekening sekali klik, form RSVP asinkron tanpa *reload*, dan *live wishes feed*.
- **Otomasi Monetisasi & Analitik:** Pembayaran otomatis via Midtrans Snap (QRIS, VA Bank, E-Wallet, Kartu Kredit) yang mengaktifkan hak akses berbasis `Plan::FEATURE_MAP`, serta dasbor statistik kehadiran dan ekspor CSV berkinerja tinggi (`StreamedResponse`).
- **Arah Evolusi Bernilai Tinggi (Planned):** Penambahan **AI Love Story Copywriting Assistant** khusus paket berbayar, re-arsitektur paket berbasis kualitas fitur, dan pembuatan **1 Flagship Realistic Elegant Template** untuk validasi uji coba nyata.

## 1.5 Target Pengguna & Stakeholder
- **Primary Users (B2C):** Pasangan calon pengantin muda (usia 22–35 tahun) yang menginginkan undangan modern, hemat, dan mudah dikelola mandiri.
- **Secondary Users (B2B):** Wedding Organizer (WO), Event Planner, studio fotografi, dan reseller jasa undangan digital.
- **End-Users (Tamu Undangan):** Penerima tautan undangan publik yang mengakses informasi acara, melakukan RSVP, dan mengirim doa restu tanpa perlu membuat akun.
- **Stakeholder Internal:** Product Owner/Founder, Tim Pengembang (Manusia & AI Software Developer), serta penyedia layanan eksternal (Midtrans, penyedia hosting, dan calon penyedia LLM API/WhatsApp Gateway).

## 1.6 Ruang Lingkup & Batasan Sistem
| Aspek | Dalam Ruang Lingkup (*In-Scope*) | Di Luar Ruang Lingkup / Batasan Saat Ini (*Out-of-Scope / Limitations*) |
|---|---|---|
| **Undangan** | Pembuatan, edit, *soft delete*, *publish/draft*, *slug* unik otomatis, 6 tema bawaan + 1 tema elegan unggulan (planned). | Drag-and-drop visual page builder bebas penuh (dicatat sebagai evolusi lanjutan). |
| **Tamu & RSVP** | RSVP teks asinkron, filter/cari tamu, statistik dasbor, ekspor CSV streaming. | Perekaman *Voice Comment* di frontend dan *QR Check-in / Guest on Screen* masih berstatus `PARTIALLY IMPLEMENTED` / `PLANNED`. |
| **Distribusi** | Tautan publik dengan Open Graph preview + tombol *Share WhatsApp* manual (`wa.me`). | Pengiriman massal otomatis (*WhatsApp Auto Blast API*) belum terintegrasi (`PARTIALLY IMPLEMENTED`). |
| **Pembayaran** | Checkout Midtrans Snap & aktivasi webhook otomatis (periode 30 hari). | Sistem *recurring auto-debit* otomatis bulanan dan manajemen *refund* otomatis belum tersedia. |
| **Kustomisasi Lanjutan** | URL MP3 musik latar, *custom font* (4 pilihan), *Love Story* manual, rencana AI Copywriting. | Unggah file MP3 langsung dari perangkat lokal, *Custom Domain* aktif, dan *White Label* dinamis di footer belum aktif penuh. |

## 1.7 Hubungan dengan Proses Bisnis & Posisi Kompetitif
Berdasarkan analisis komparasi terhadap 8Creative Event Digital, Satu Momen, Wevitation, Katsudoto, dan Invi.id/Datengdong, keunggulan strategis UndanginAja terletak pada **arsitektur SaaS multi-undangan** yang melayani pasar B2C dan B2B sekaligus. Untuk memenangkan persaingan tanpa terjebak perang harga murah, fokus pengembangan diarahkan pada **kualitas fitur, kelengkapan pengalaman hari-H, estetika desain unggulan, dan nilai tambah berbasis AI**.
