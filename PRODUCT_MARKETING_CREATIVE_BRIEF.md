# PRODUCT MARKETING & PROMOTIONAL CREATIVE BRIEF

> **Catatan Metodologi & Transparansi Data**
> Dokumen ini disusun berdasarkan audit langsung terhadap struktur proyek, kode sumber, skema basis data, halaman antarmuka, dan dokumentasi pada workspace **UndanginAja**. Di dalam dokumen ini dibedakan secara tegas antara:
> - **[Fakta Produk]**: Fitur, alur, harga, atau tampilan yang benar-benar terimplementasi dan berfungsi di dalam aplikasi saat ini.
> - **[Interpretasi & Analisis]**: Penilaian nilai produk, pengalaman pengguna (UX), dan pemetaan kebutuhan pasar berdasarkan fakta produk.
> - **[Rekomendasi Pemasaran]**: Strategi positioning, target audiens, sudut pandang promosi, dan arahan kreatif untuk produksi video motion graphics 30–60 detik.
> - **[Perlu Konfirmasi / Belum Aktif]**: Klaim statis, inkonsistensi teks, atau fitur yang baru tercatat di daftar paket/roadmap namun belum aktif sepenuhnya di antarmuka.

---

## A. Product Identity & Overview

### 1. Nama & Identitas Aplikasi `[Fakta Produk]`
- **Nama Aplikasi**: **UndanginAja**
- **Kategori Produk**: Platform *Software-as-a-Service (SaaS)* berbasis web untuk pembuatan, pengelolaan, personalisasi, dan penyebaran undangan pernikahan digital interaktif.
- **Identitas Visual Saat Ini**:
  - **Palet Warna Utama**: Kombinasi warna romantis dan bersih — *Rose* (`rose-500`/`rose-600`) dan *Pink* (`pink-500`/`pink-600`) sebagai aksen utama, dipadukan dengan teks kontras *Slate Gelap* (`slate-900`) dan latar putih bersih / *soft rose tint* (`#fffafb`) bermotif titik halus (*romantic radial pattern*).
  - **Tipografi**: Perpaduan serif elegan (*Playfair Display*, plus opsi *Cinzel*, *Great Vibes*, dan *Montserrat* pada undangan) dengan sans-serif modern yang mudah dibaca (*Figtree*).
  - **Ikonografi**: Ikon amplop terbuka di dalam kotak membulat bergradien mawar-pink.

### 2. Tujuan Utama Aplikasi `[Fakta Produk]`
Mempermudah pasangan calon pengantin maupun pengelola acara (seperti *Wedding Organizer* atau agensi kreatif) untuk membuat undangan pernikahan digital yang elegan tanpa keahlian koding, menyebarkannya melalui satu tautan unik (terutama via WhatsApp), serta mengelola konfirmasi kehadiran (RSVP) dan doa restu tamu secara *real-time* dari satu dasbor terpusat.

### 3. Permasalahan yang Ingin Diselesaikan `[Fakta Produk & Interpretasi]`
- **Biaya dan kerumitan undangan cetak**: Undangan fisik membutuhkan biaya cetak tinggi, waktu produksi lama, distribusi manual yang melelahkan, serta sulit direvisi jika ada perubahan jadwal atau lokasi.
- **Ketidakpastian jumlah tamu hadir**: Sulit memprediksi jumlah tamu yang benar-benar akan datang untuk kebutuhan katering, tempat duduk, dan suvenir.
- **Informasi acara yang tercecer**: Tamu sering kesulitan menemukan lokasi gedung, lupa jadwal akad vs. resepsi, bingung soal *dresscode*, atau menanyakan nomor rekening untuk mengirim tanda kasih.
- **Kebutuhan pengelolaan banyak klien (B2B)**: Penyedia jasa pernikahan sering membutuhkan satu platform yang bisa membuat banyak undangan sekaligus tanpa harus membayar satuan per acara.

### 4. Model Bisnis & Struktur Paket `[Fakta Produk]`
UndanginAja menggunakan model **Freemium Multi-Tier** dengan pembayaran otomatis via **Midtrans Snap** (mendukung QRIS, GoPay, OVO, ShopeePay, Virtual Account Bank, dan Kartu Kredit):
- **Paket Free (Rp 0)**: 1 undangan aktif, 3 foto galeri, template gratis (3 pilihan), countdown timer, RSVP standar, dan tombol bagikan WhatsApp.
- **Paket Pro (Rp 99.000 / 30 hari aktif di sistem)** *(ditandai "Paling Populer")*: 5 undangan aktif, 6 foto galeri, seluruh template (gratis + premium), amplop digital, musik latar MP3, tautan live streaming, petunjuk busana (*dresscode*), pilihan font kustom, ekspor buku tamu CSV, dan dasbor statistik.
- **Paket Business (Rp 249.000 / 30 hari aktif di sistem)**: Kuota hingga 999 (*unlimited*) undangan aktif, hingga 50 foto galeri, fitur *Love Story Timeline* (linimasa kisah cinta), plus beberapa fitur lanjutan yang sebagian masih dalam tahap pengembangan/roadmap (lihat Bagian N).

### 5. Platform & Lingkungan Penggunaan `[Fakta Produk]`
- **Berbasis Web (*Browser-Based*)**: Tidak memerlukan instalasi aplikasi di ponsel maupun komputer.
- **Responsif & *Mobile-First***: Antarmuka pengelola (dasbor) nyaman diakses dari laptop maupun ponsel, sedangkan halaman undangan publik dirancang optimal untuk layar ponsel vertikal karena mayoritas tamu membukanya langsung dari tautan WhatsApp.
- **Ringan & Cepat**: Dibangun dengan rendering sisi server dan interaksi antarmuka yang ringan sehingga undangan dapat terbuka cepat tanpa membebani perangkat tamu.

---

## B. Product Functionality & Feature Analysis

Berikut pemetaan fitur yang **benar-benar berfungsi dan terimplementasi** di dalam aplikasi saat ini `[Fakta Produk]`:

### 1. Fitur Utama (Core Features)
1. **Pembuatan & Editor Undangan Tanpa Koding (*No-Code Customizer*)**
   - Pengguna mengisi formulir terstruktur untuk nama lengkap & nama panggilan mempelai, urutan putra/putri dan nama orang tua, tanggal acara, pemisahan jam **Akad Nikah** dan **Resepsi**, nama tempat & alamat lengkap, tautan Google Maps, serta pesan/doa pembuka (dengan penghitung karakter hingga 1.000 karakter).
   - URL publik dibuat otomatis dan unik (contoh: `/undangan/ahmad-dan-siti`), dengan penanganan otomatis jika ada nama pasangan yang sama.
2. **Saklar Publikasi (Draft vs. Publish)**
   - Pemilik dapat menyimpan undangan sebagai *Draft* (terkunci dari publik, hanya bisa dilihat pemilik) lalu menyalakannya menjadi *Live/Published* kapan saja dengan satu klik, lengkap dengan tombol **Salin Link** dan **Buka Tab Baru**.
3. **Katalog Tema Template & Pratinjau Langsung (*Live Preview*)**
   - Tersedia **6 tema bawaan** dalam **4 kategori gaya**: *Elegant* (Elegant Rose, Royal Gold), *Rustic* (Garden Party, Vintage Rustic), *Minimalist* (Clean Minimalist), dan *Modern* (Modern Luxury) — terdiri dari 3 tema gratis dan 3 tema premium.
   - Pengguna dapat melihat pratinjau interaktif penuh sebelum menerapkan tema, dan mengganti tema dengan satu klik tanpa menghapus data teks yang sudah diisi.
4. **Halaman Undangan Publik Interaktif**
   - Menampilkan bagian pembuka (*Hero*) romantis, **Countdown Timer *real-time*** (Hari, Jam, Menit, Detik), kutipan doa suci (QS. Ar-Rum: 21), profil kedua mempelai beserta orang tua, kartu jadwal Akad & Resepsi, tombol navigasi **Buka Google Maps**, hingga bagian berbagi ke WhatsApp.
5. **Sistem RSVP Online & Buku Doa Restu (*Live Wishes Feed*)**
   - Tamu dapat mengisi nama, nomor WhatsApp (opsional), memilih status kehadiran (**Hadir**, **Tidak Hadir**, atau **Masih Ragu**), serta menulis ucapan doa restu secara langsung tanpa memuat ulang halaman (*no page reload*).
   - Doa restu tamu langsung tampil rapi secara kronologis pada halaman undangan dengan penanda waktu relatif (misalnya *"2 jam yang lalu"*).
6. **Manajemen Buku Tamu & Ekspor CSV**
   - Halaman khusus per undangan untuk mencari nama tamu, memfilter status kehadiran (*Semua / Hadir / Tidak Hadir / Ragu*), melihat ringkasan angka kehadiran, menghapus data tamu jika diperlukan, dan mengunduh seluruh rekap tamu ke file **CSV** yang siap dibuka di Excel atau Google Sheets.
7. **Dasbor Analitik & Monitoring Terpusat**
   - Menampilkan ringkasan total undangan (*Live* vs. *Draft*), total tamu yang merespons, persentase kehadiran (*Hadir / Tidak Hadir / Ragu*), daftar 5 konfirmasi RSVP terbaru, serta 3 undangan terakhir.

### 2. Fitur Pendukung & Nilai Tambah (Supporting Features)
1. **Galeri Foto *Drag & Drop* + *Lightbox* Layar Penuh**: Unggah banyak foto sekaligus (maks. 5MB/foto, sesuai kuota paket: 3 / 6 / 50 foto) dan tampilan layar penuh yang nyaman bagi tamu.
2. **Pemutar Musik Latar Melayang (*Floating Audio Player*)**: Memutar audio MP3 latar secara otomatis setelah interaksi pertama tamu, dilengkapi animasi ikon berputar dan tombol *play/pause* melayang di pojok kanan bawah.
3. **Amplop Digital (*Digital Gift*) dengan *One-Click Copy***: Menampilkan informasi rekening bank atau *e-wallet* (BCA, Mandiri, BRI, BNI, BSI, GoPay, OVO, DANA, dll.) beserta tombol salin nomor rekening sekali klik dengan konfirmasi visual instan.
4. **Petunjuk Busana (*Dresscode*) & Tautan *Live Streaming***: Menginformasikan tema pakaian tamu dan menyediakan tombol akses langsung menuju siaran langsung (YouTube Live / Instagram Live / TikTok Live) bagi tamu yang berhalangan hadir fisik.
5. **Linimasa Kisah Cinta (*Love Story Timeline*)** *(Paket Business)*: Editor dinamis untuk menyusun cerita perjalanan cinta pasangan secara kronologis (tanggal/tahun, judul momen, dan cerita singkat) yang tampil elegan di halaman undangan.
6. **Kustomisasi Tipografi (*Custom Font*)**: Pilihan 4 gaya huruf untuk judul undangan (*Playfair Display*, *Cinzel*, *Great Vibes*, *Montserrat*).
7. **Pratinjau Tautan Kaya (*Open Graph Preview*)**: Saat tautan dibagikan ke WhatsApp atau media sosial, judul dan ringkasan acara otomatis tampil rapi.
8. **Pembayaran Upgrade Otomatis (Midtrans Snap)**: Aktivasi paket Pro/Business secara otomatis melalui berbagai metode pembayaran lokal Indonesia.

### 3. Alur Penggunaan dari Perspektif Pengguna `[Fakta Produk]`
- **Sisi Pembuat Undangan (Mempelai / WO)**:
  1. Daftar akun gratis (`/register`) dan masuk ke dasbor.
  2. Jelajahi katalog tema dan coba *Live Preview* untuk memilih gaya undangan.
  3. Buat undangan baru: isi data mempelai, keluarga, jadwal akad & resepsi, lokasi Google Maps, foto galeri, musik, amplop digital, hingga *Love Story*.
  4. (Opsional) Upgrade paket ke Pro atau Business secara instan via Midtrans jika membutuhkan kuota atau fitur tambahan.
  5. Klik **"Publish Sekarang"** untuk mengaktifkan tautan publik, lalu salin link atau bagikan langsung ke WhatsApp.
  6. Pantau grafik kehadiran di Dasbor, kelola daftar tamu, dan unduh rekap CSV untuk persiapan hari-H.
- **Sisi Tamu Undangan**:
  1. Menerima link di WhatsApp (dengan pratinjau judul pernikahan yang rapi) dan membukanya di ponsel.
  2. Menikmati tampilan romantis, alunan musik latar, dan hitung mundur hari acara.
  3. Membaca detail mempelai, jadwal akad/resepsi, *dresscode*, kisah cinta, dan melihat galeri foto layar penuh.
  4. Menekan tombol **Buka Google Maps** untuk arah lokasi, atau **Salin Nomor Rekening** untuk mengirim tanda kasih.
  5. Mengisi form **RSVP** (Hadir/Tidak/Ragu) dan menulis doa restu dalam hitungan detik tanpa perlu login.

### 4. Penilaian Kemudahan Penggunaan & Pengalaman Pengguna (UX) `[Interpretasi & Analisis]`
- **Kelebihan UX**:
  - Kurva belajar sangat rendah: seluruh pengaturan berbentuk formulir berbahasa Indonesia yang jelas, tidak memerlukan keahlian desain grafis maupun teknis.
  - Umpan balik visual jelas: indikator status *Live/Draft*, konfirmasi tombol *"Tersalin!"*, sisa kuota foto *real-time*, dan submit RSVP tanpa *reload*.
  - Fokus pada kebiasaan pengguna Indonesia: integrasi langsung ke WhatsApp, Google Maps, pemisahan Akad & Resepsi, amplop digital bank/e-wallet lokal, dan pembayaran QRIS/VA.
- **Area Catatan UX**:
  - Unggahan musik latar saat ini menggunakan input URL MP3 (bukan unggah file audio langsung), sehingga pengguna non-teknis mungkin perlu panduan atau tautan audio bawaan.

---

## C. Product Value & User Benefits

### 1. Pemetaan Nilai Fitur (Feature → Function → Benefit → Problem Solved → User Value) `[Analisis]`

| Feature (Fitur) | Function (Cara Kerja) | Benefit (Manfaat Pengguna) | Problem Solved (Masalah Teratasi) | User Value (Mengapa Dibutuhkan) |
| :--- | :--- | :--- | :--- | :--- |
| **Editor No-Code & Saklar Publish/Draft** | Formulir terstruktur + kontrol tayang 1 klik dengan link unik otomatis. | Undangan selesai dalam hitungan menit dan bisa direvisi kapan saja sebelum/sesudah tayang. | Biaya cetak ulang saat salah ketik/ganti jadwal & proses desain yang rumit. | Memberikan rasa kendali penuh, hemat waktu, dan bebas stres saat persiapan acara. |
| **RSVP Online Real-Time & Ekspor CSV** | Tamu memilih status kehadiran & menulis doa tanpa reload; data masuk ke dasbor & bisa diunduh ke Excel/CSV. | Estimasi jumlah tamu akurat untuk katering, kursi, dan suvenir; semua doa restu terdokumentasi rapi. | Kebingungan menghitung tamu yang benar-benar hadir dan risiko pemborosan katering. | Menghemat biaya operasional resepsi dan membuat koordinasi panitia/WO jauh lebih rapi. |
| **Integrasi WhatsApp & Google Maps** | Tombol bagikan langsung ke WhatsApp (dengan Open Graph preview) dan tombol rute Google Maps di undangan. | Distribusi ke ratusan tamu jauh lebih cepat dan tamu tidak tersesat menuju lokasi. | Ongkos & waktu antar undangan fisik, serta tamu yang terus bertanya arah lokasi. | Praktis bagi pengantin dan nyaman bagi tamu dari luar kota sekalipun. |
| **Amplop Digital (One-Click Copy)** | Menampilkan info rekening bank/e-wallet dengan tombol salin 1 klik. | Memudahkan tamu yang berhalangan hadir atau ingin memberi tanda kasih secara non-tunai. | Rasa sungkan tamu saat menanyakan nomor rekening atau lupa membawa uang tunai. | Solusi sopan, modern, dan meminimalkan kesalahan ketik nomor rekening. |
| **Galeri Lightbox, Musik Latar & Love Story** | Galeri foto layar penuh, audio MP3 melayang otomatis, serta linimasa kisah cinta. | Undangan terasa personal, hangat, dan berkesan emosional — bukan sekadar teks pengumuman. | Undangan digital yang terasa kaku, membosankan, atau kurang merepresentasikan karakter pasangan. | Meningkatkan kebanggaan pengantin saat membagikan momen sakral mereka. |
| **Live Streaming Link & Info Dresscode** | Menyediakan tombol siaran langsung dan penanda busana di halaman acara. | Keluarga jauh tetap bisa menyaksikan akad/resepsi secara virtual; tamu tampil serasi sesuai tema. | Kerabat luar kota/negeri tidak bisa ikut merasakan momen sakral; tamu bingung memilih pakaian. | Membuat acara lebih inklusif dan serasi secara visual. |
| **Model Multi-Undangan (Pro 5 / Business Unlimited)** | Satu akun berlangganan dapat membuat banyak undangan sekaligus dengan pembayaran instan Midtrans. | Biaya per undangan menjadi sangat ekonomis bagi WO, fotografer, atau agensi. | Biaya satuan per acara yang menggerus margin keuntungan penyedia jasa pernikahan. | Membuka peluang pendapatan tambahan (*reselling* / layanan bundel) dengan modal terjangkau. |

### 2. Manfaat Paling Kuat & Fitur Paling Layak Ditonjolkan `[Rekomendasi Pemasaran]`
- **Manfaat Paling Kuat**: **Praktis dari awal hingga hari-H** — bikin undangan elegan sendiri dalam hitungan menit, sebarkan instan lewat WhatsApp, dan pantau konfirmasi tamu *real-time* tanpa cetak kertas.
- **Fitur Paling Layak Ditonjolkan di Video Promosi**:
  1. Tampilan undangan elegan di layar ponsel (Countdown Timer + Musik Latar + Galeri Foto).
  2. Sebar instan lewat 1 link WhatsApp + tombol Google Maps.
  3. RSVP *real-time* + Ucapan Doa Restu + Rekap Dasbor & Ekspor CSV.
  4. Amplop Digital sekali klik salin rekening.
  5. Mulai dari **Gratis** (atau upgrade terjangkau dengan multi-undangan).

### 3. Alasan Rasional & Emosional Menggunakan UndanginAja `[Analisis]`
- **Alasan Rasional**:
  - Bisa dicoba **Rp 0 (Gratis)** tanpa risiko di awal.
  - Menghemat anggaran cetak dan waktu distribusi fisik.
  - Data kehadiran tamu terukur dan bisa diekspor ke CSV untuk hitungan katering.
  - Mudah diperbarui kapan saja jika ada perubahan waktu/lokasi tanpa biaya cetak ulang.
  - Mendukung multi-undangan (hingga *unlimited*) untuk kebutuhan bisnis/WO.
- **Alasan Emosional**:
  - Momen pernikahan terasa lebih elegan, modern, dan personal berkat foto, musik romantis, serta kisah cinta.
  - Doa restu dari keluarga dan sahabat tersimpan rapi sebagai kenangan digital.
  - Mengurangi stres persiapan pernikahan karena urusan undangan dan pendataan tamu menjadi jauh lebih tenang dan terkendali.

---

## D. Unique Selling Proposition (USP)

> **Rumusan USP Utama (B2C — Calon Pengantin):**
> *"Platform undangan pernikahan digital elegan berbahasa Indonesia yang bisa dibuat sendiri tanpa koding mulai dari gratis, lengkap dengan sebar WhatsApp, Google Maps, Amplop Digital, dan rekap RSVP otomatis ke Excel/CSV."*

> **Rumusan USP Sekunder (B2B — WO & Agensi):**
> *"Satu dasbor SaaS multi-undangan hingga kuota tanpa batas untuk membuat, mengelola, dan memantau RSVP banyak acara klien sekaligus dengan pembayaran instan lokal."*

**Keunggulan Pembeda yang Terbukti di Proyek `[Fakta Produk]`:**
1. **Akses Masuk Tanpa Hambatan (*Zero-Risk Freemium*)**: Paket Free benar-benar fungsional untuk membuat 1 undangan aktif lengkap dengan RSVP dan countdown.
2. **Skalabilitas Multi-Undangan (B2C + B2B dalam Satu Platform)**: Tidak hanya melayani satu pasangan, tetapi juga siap dipakai berulang oleh WO/vendor lewat paket Pro (5 undangan) dan Business (999/unlimited undangan).
3. **Ekosistem Lokal Indonesia yang Matang**: Pemisahan sesi Akad & Resepsi, kutipan doa, amplop digital bank/e-wallet lokal, integrasi WhatsApp, serta pembayaran Midtrans (QRIS/VA/E-Wallet).
4. **Pengelolaan Tamu End-to-End**: Tidak berhenti di tampilan undangan, melainkan terhubung ke dasbor statistik kehadiran dan ekspor CSV siap pakai untuk operasional acara.

---

## E. Primary, Secondary & Potential Target Audience

Segmentasi berikut diturunkan langsung dari fungsi aktual aplikasi dan struktur paketnya `[Analisis & Rekomendasi]`:

### 1. Primary Target Audience: Calon Pengantin Muda (Gen Z & Milenial, Usia 22–35 Tahun)
- **Profil & Aktivitas**: Pasangan yang sedang mempersiapkan pernikahan dalam 1–6 bulan ke depan, aktif menggunakan smartphone dan WhatsApp, terbiasa mengelola persiapan secara mandiri (*DIY wedding*) atau semi-mandiri.
- **Permasalahan Utama**: Anggaran pernikahan ketat, waktu persiapan padat di sela pekerjaan, tamu tersebar di berbagai kota, serta pusing memperkirakan jumlah porsi katering.
- **Alasan Membutuhkan Aplikasi**: Ingin undangan yang tetap terlihat mewah dan personal tanpa mahal, cepat dibagikan via WhatsApp, dan langsung merekap siapa saja yang hadir.
- **Fitur Paling Relevan**: Paket Free/Pro, Template Elegant/Modern/Minimalist, Countdown Timer, Google Maps, Musik Latar, Amplop Digital, RSVP Real-Time, dan Ekspor CSV.
- **Potensi Ketertarikan**: **Sangat Tinggi** — seluruh alur, copywriting, dan fitur inti aplikasi memang dirancang langsung untuk kebutuhan segmen ini.

### 2. Secondary Target Audience: Wedding Organizer (WO), Event Planner & Vendor Fotografi/Prewedding
- **Profil & Aktivitas**: Pengelola acara pernikahan, studio foto *prewedding*, atau kreator jasa digital yang menangani beberapa klien setiap bulan.
- **Permasalahan Utama**: Klien sering meminta bonus atau tambahan layanan undangan digital, tetapi membayar platform satuan per acara memotong margin dan merepotkan pengelolaan data banyak klien.
- **Alasan Membutuhkan Aplikasi**: Paket Pro (5 undangan) dan Business (*unlimited* undangan + hingga 50 foto galeri + Love Story) memungkinkan mereka membuatkan undangan untuk banyak klien dari satu dasbor terpusat.
- **Fitur Paling Relevan**: Multi-undangan, Manajemen Draft/Publish, Galeri hingga 50 foto (cocok untuk hasil *prewedding*), Love Story Timeline, Dasbor Analitik, dan Ekspor CSV untuk diserahkan ke tim katering klien.
- **Potensi Ketertarikan**: **Tinggi** — terutama jika penawaran menekankan efisiensi biaya per klien dan kemudahan pengelolaan dalam satu akun *(catatan: perlu melengkapi fitur White Label di kode sebelum menonjolkan klaim "tanpa watermark" ke segmen ini)*.

### 3. Potential Audience: Panitia Keluarga / Sahabat Pengantin & Reseller Jasa Undangan Pemula
- **Profil & Aktivitas**: Anggota keluarga atau sahabat yang ditugaskan membantu teknis undangan pengantin, serta *freelancer* atau mahasiswa yang ingin membuka jasa pembuatan undangan digital tanpa bisa koding.
- **Permasalahan Utama**: Tidak memiliki keahlian desain/web, butuh alat yang cepat dipelajari agar bisa langsung membantu atau menghasilkan karya rapi dalam waktu singkat.
- **Alasan Membutuhkan Aplikasi**: Editor *no-code* berbahasa Indonesia, *Live Preview* template, dan kemudahan berbagi tautan membuat siapa pun bisa menyusun undangan profesional tanpa kurva belajar teknis.
- **Fitur Paling Relevan**: Formulir terpandu, *Live Preview* template, tombol salin link cepat, dan manajemen buku tamu.
- **Potensi Ketertarikan**: **Menengah–Tinggi** — sangat mudah terkonversi melalui ajakan *"Coba Gratis Tanpa Koding"*.

---

## F. User Problems & Product Solutions

| Masalah Nyata Calon Pengguna | Solusi Aktual di UndanginAja `[Fakta Produk]` | Dampak yang Dirasakan |
| :--- | :--- | :--- |
| Cetak undangan mahal, lama, dan rawan salah ketik. | Pembuatan undangan digital instan tanpa koding, bisa diedit kapan saja, mulai dari paket Gratis. | Hemat biaya & waktu; revisi jadwal/lokasi bisa langsung diperbarui. |
| Repot membagikan undangan satu per satu ke kerabat jauh. | Satu tautan unik dengan tombol bagikan WhatsApp dan pratinjau tautan otomatis (*Open Graph*). | Undangan tersebar ke ratusan tamu dalam hitungan menit. |
| Tamu bingung mencari lokasi gedung & jadwal acara. | Kartu terpisah Akad & Resepsi, info *Dresscode*, serta tombol navigasi langsung ke Google Maps. | Tamu datang tepat waktu tanpa tersesat. |
| Susah menghitung kepastian tamu hadir untuk katering. | Form RSVP *real-time* (Hadir/Tidak/Ragu) terhubung ke Dasbor Statistik dan Ekspor CSV. | Perencanaan katering & suvenir jauh lebih akurat. |
| Tamu luar kota tidak bisa hadir fisik atau bingung kirim hadiah. | Tautan *Live Streaming* virtual & fitur Amplop Digital dengan tombol salin nomor rekening sekali klik. | Tamu tetap bisa ikut merayakan dan mengirim tanda kasih dengan praktis. |
| Undangan digital terasa kaku dan kurang berkesan. | Pilihan tema elegan, musik latar otomatis, galeri foto *lightbox*, *countdown timer*, dan *Love Story*. | Pengalaman membuka undangan terasa hangat, romantis, dan berkelas. |

---

## G. Marketing Positioning

### 1. Pernyataan Positioning `[Rekomendasi Pemasaran]`
> **Untuk** pasangan calon pengantin modern di Indonesia (dan pengelola acara pernikahan) **yang** ingin membagikan momen bahagia secara elegan tanpa ribet cetak kertas dan pusing mendata tamu, **UndanginAja** adalah **platform undangan pernikahan digital serba-bisa berbasis web** **yang** menggabungkan kemudahan pembuatan tanpa koding, pengalaman undangan interaktif di ponsel, dan rekap RSVP otomatis — dengan akses mulai dari gratis.

### 2. Pesan Utama (Core Message)
**"Buat undangan pernikahan digital elegan dalam hitungan menit, sebarkan lewat satu link WhatsApp, dan pantau kehadiran tamu secara real-time — mulai dari gratis."**

### 3. Pembuka Masalah & Manfaat yang Harus Menonjol
- **Pembuka Masalah**: Ribetnya urusan undangan di tengah persiapan nikah (biaya cetak, kirim ke tamu jauh, hingga bingung menghitung siapa yang benar-benar datang).
- **Manfaat Utama**: Cepat dibuat sendiri, tampilan premium di ponsel tamu, dan seluruh data kehadiran + ucapan tersusun otomatis.

### 4. Hal yang Membuat Aplikasi Layak Dicoba
- **Tanpa risiko (*Low Friction*)**: Bisa daftar dan langsung membuat 1 undangan aktif secara **Gratis**.
- **Langsung terlihat hasilnya**: Fitur *Live Preview* tema dan tombol *Publish* sekali klik memberi kepuasan instan.
- **Semua dalam satu tempat**: Tidak perlu gabung-gabung Google Form, link Maps terpisah, dan chat manual untuk kirim nomor rekening.

### 5. Karakter Komunikasi & Gaya Bahasa Promosi
- **Karakter Merek (*Brand Voice*)**: Hangat, modern, suportif, praktis, dan elegan (tidak kaku seperti perangkat lunak korporat, namun tetap rapi dan terpercaya).
- **Gaya Bahasa**: Bahasa Indonesia sehari-hari yang sopan, ringkas, dan dekat dengan pasangan muda (menggunakan sapaan *"kamu"* atau *"Anda"* secara konsisten sesuai kanal — untuk media sosial/video pendek, sapaan **"kamu"** terasa lebih akrab dan relevan bagi Gen Z & Milenial).

---

## H. Recommended Marketing Angles (4 Alternatif Pendekatan)

Berikut **4 alternatif marketing angles** yang seluruhnya berbasis pada kemampuan aktual UndanginAja:

### Angle 1: Problem–Solution (*"Persiapan Nikah Sudah Ribet, Urusan Undangan Jangan Ikut Bikin Pusing"*)
- **Fokus**: Mengangkat keresahan nyata calon pengantin — biaya cetak membengkak, revisi jadwal bikin panik, dan pusing menghitung porsi katering karena tamu tidak konfirmasi.
- **Resolusi**: Memperkenalkan UndanginAja sebagai satu solusi ringkas: bikin sendiri tanpa koding, sebar 1 link WhatsApp, dan pantau RSVP otomatis.
- **Cocok untuk**: Iklan media sosial (*Reels / TikTok / YouTube Shorts*) guna menarik perhatian calon pengantin yang sedang di fase awal persiapan.

### Angle 2: Benefit-Driven (*"Satu Link Elegan, Semua Beres dari Akad sampai Resepsi"*)
- **Fokus**: Menekankan ketenangan pikiran dan kepraktisan yang diterima pasangan maupun tamu — mulai dari musik romantis, arah Google Maps, amplop digital sekali salin, hingga rekap tamu siap ekspor ke Excel/CSV.
- **Resolusi**: Menunjukkan bahwa elegan tidak harus mahal atau rumit, bahkan bisa dimulai dari Rp 0.
- **Cocok untuk**: Video edukasi ringan dan kampanye *awareness* yang menonjolkan gaya hidup modern dan ramah lingkungan.

### Angle 3: Feature Showcase (*"Lihat Apa yang Terjadi Saat Tamu Membuka Undanganmu"*)
- **Fokus**: Demonstrasi visual *step-by-step* dari sudut pandang layar ponsel tamu — amplop terbuka, hitung mundur berjalan, musik mengalun, galeri foto muncul, klik Google Maps, salin rekening amplop digital, lalu isi RSVP yang langsung masuk ke dasbor pengantin.
- **Resolusi**: Membuktikan kualitas estetika dan interaktivitas aplikasi secara langsung (*show, don't just tell*).
- **Cocok untuk**: Video *product demo* di landing page, iklan *retargeting*, dan konten perbandingan kualitas visual.

### Angle 4: Opportunity / B2B Angle (*"Satu Dasbor untuk Kelola Banyak Undangan Klien"*)
- **Fokus**: Menargetkan *Wedding Organizer*, fotografer *prewedding*, dan penyedia jasa acara yang ingin menawarkan layanan undangan digital tanpa biaya satuan per proyek.
- **Resolusi**: Menyoroti paket multi-undangan (Pro 5 undangan / Business hingga *unlimited*), galeri foto besar, manajemen *Draft/Publish*, dan ekspor data tamu CSV.
- **Cocok untuk**: Promosi khusus komunitas vendor pernikahan, LinkedIn, atau iklan bertarget B2B.

---

## I. Recommended Promotional Concept (Untuk Video Pertama)

Untuk video promosi pertama (berdurasi 30–60 detik), pendekatan paling efektif adalah **kombinasi Problem–Solution (pembuka singkat) + Visual Feature Showcase (inti) + Zero-Risk CTA (penutup)**.

1. **Konsep Promosi Paling Potensial**: **"Dari Ribet ke Elegan dalam Satu Link"** — memperlihatkan kontras cepat antara kerepotan undangan konvensional dengan alur mulus membuat, membagikan, dan memantau undangan digital di UndanginAja.
2. **Target Audience Video Pertama**: **Primary Target Audience** — Calon pengantin muda (Gen Z & Milenial, 22–35 tahun) yang sedang mempersiapkan pernikahan. *(Alasan: pasar terbesar, kebutuhan paling emosional sekaligus mendesak, dan langsung cocok dengan paket Gratis maupun Pro).*
3. **Pesan Utama Video**: Bikin undangan pernikahan digital yang elegan, interaktif, dan praktis kini bisa dilakukan sendiri tanpa ribet — lengkap dengan RSVP otomatis dan bisa dicoba gratis di UndanginAja.
4. **Rekomendasi Hook / Kalimat Pembuka (Pilih salah satu saat pengembangan naskah)**:
   - *Opsi A (Problem-relatable)*: *"Lagi siapin nikah, tapi masih pusing soal cetak undangan dan hitung jumlah tamu?"*
   - *Opsi B (Benefit-curiosity)*: *"Bayangin: satu link undangan yang sudah ada musik, peta lokasi, amplop digital, sekaligus rekap tamu otomatis."*
   - *Opsi C (Direct & hemat)*: *"Kenapa masih ribet cetak undangan kalau yang elegan bisa dibuat sendiri mulai dari gratis?"*
5. **Permasalahan yang Diangkat**: Biaya & waktu cetak undangan fisik, sulitnya menyebar ke tamu jauh, serta ketidakpastian jumlah tamu yang hadir.
6. **Solusi yang Ditawarkan**: UndanginAja — buat undangan digital sendiri lewat formulir praktis, pilih tema elegan, langsung *publish* dan bagikan via WhatsApp.
7. **Fitur yang Diperlihatkan (Dipilih yang Paling Visual & Terbukti Aktif)**:
   - Pemilihan tema elegan (Elegant / Rustic / Modern / Minimalist).
   - Tampilan undangan di ponsel: *Countdown Timer*, ikon *Floating Music*, dan Galeri Foto.
   - Tombol **Buka Google Maps** & **Salin Nomor Rekening (Amplop Digital)**.
   - Tamu mengisi **RSVP + Doa Restu** → angka kehadiran langsung bertambah di **Dasbor Statistik** & tombol **Ekspor CSV**.
8. **Manfaat yang Ditekankan**: Praktis tanpa koding, hemat biaya & waktu, tampilan mewah di ponsel tamu, dan data kehadiran rapi untuk persiapan hari-H.
9. **Call to Action (CTA)**: Ajak audiens langsung mencoba tanpa beban biaya (lihat detail di Bagian L).
10. **Gaya Visual & Pendekatan Storytelling**: *Clean romantic modern motion graphics* dengan transisi halus antar *mockup* layar ponsel (sudut pandang tamu) dan kartu dasbor ringkas (sudut pandang pengantin).

---

## J. Recommended Key Messages & Communication Style

### Pilar Pesan Utama (Key Message Pillars)
1. **Elegan & Personal**: Pilihan tema modern-romantis lengkap dengan foto galeri, musik latar, *countdown*, dan kisah cinta.
2. **Praktis Tanpa Koding**: Cukup isi data di dasbor, klik *Publish*, lalu bagikan lewat satu tautan WhatsApp.
3. **Tamu Nyaman, Acara Terkendali**: Tamu mudah cek lokasi Google Maps, kirim tanda kasih via Amplop Digital, dan konfirmasi kehadiran yang otomatis terekap ke dasbor serta file CSV.
4. **Mulai Tanpa Risiko**: Tersedia paket **Gratis** untuk langsung mencoba membuat undangan pertama.

### Panduan Gaya Komunikasi
- **Nada Bicara**: Hangat, optimis, ringkas, dan solutif.
- **Yang Harus Dilakukan (Do's)**:
  - Gunakan kalimat pendek dan mudah dicerna saat dibaca sebagai teks layar (*on-screen text*) maupun *voice-over*.
  - Fokus pada hasil yang dirasakan pengguna (*"tahu pasti jumlah tamu hadir"* alih-alih istilah teknis seperti *"AJAX asynchronous RSVP endpoint"*).
  - Jaga konsistensi warna dan nuansa elegan romantis khas UndanginAja.
- **Yang Harus Dihindari (Don'ts)**:
  - Jangan menggunakan jargon pemrograman (Laravel, SaaS architecture, database, webhook, Alpine.js, dll.).
  - Jangan mencantumkan angka pengguna/testimoni yang belum terverifikasi (lihat Bagian N).
  - Jangan menjanjikan fitur yang belum aktif di aplikasi saat ini.

---

## K. Visual Elements Worth Highlighting

Elemen visual berikut bersumber langsung dari antarmuka aktual UndanginAja dan sangat efektif diterjemahkan ke dalam *motion graphics*:

1. **Identitas Merek & Palet Warna Asli**:
   - Gradien **Rose–Pink** (`#f43f5e` ke `#ec4899`), latar putih lembut bermotif titik halus (*romantic radial dots*), serta kontras teks gelap (`#0f172a`) dan aksen hijau zamrud (`#10b981`) untuk indikator status sukses/aktif.
2. **Kartu Hero Undangan Digital**:
   - Lencana *"THE WEDDING OF"*, tipografi serif elegan nama mempelai, dan **4 kotak Countdown Timer** (*Hari, Jam, Menit, Detik*) yang bergerak mundur secara dinamis.
3. **Ikon Musik Melayang (*Floating Audio Disc*)**:
   - Tombol bulat kecil di sudut kanan bawah yang berputar perlahan dengan titik indikator hijau berdenyut — simbol visual instan bahwa undangan hidup dan interaktif.
4. **Grid Galeri Foto & Efek *Lightbox***:
   - Foto *prewedding* yang membesar lembut menjadi tampilan layar penuh.
5. **Interaksi Kartu Praktis**:
   - Animasi klik tombol **"Buka Google Maps"** dan tombol **"Salin Nomor Rekening"** yang berubah menjadi hijau **"Tersalin!"**.
6. **Alur RSVP → Dasbor**:
   - Visual kartu pilihan **Hadir / Tidak Hadir / Ragu**, munculnya notifikasi centang hijau terima kasih, lalu transisi cepat ke kartu ucapan doa restu dan grafik persentase kehadiran + ikon unduh **CSV** di dasbor pemilik.
7. **Saklar Status *Draft → Live***:
   - Animasi tombol **"Publish Sekarang"** berubah menjadi status hijau aktif beserta tautan siap salin ke WhatsApp.

---

## L. Recommended Call to Action (CTA)

Karena aplikasi memiliki paket **Free (Rp 0)** yang fungsional, CTA terbaik adalah CTA berhambatan rendah (*low-friction CTA*) yang mendorong percobaan langsung:

- **CTA Utama (Direkomendasikan untuk Video Pertama)**:
  - *"Buat Undangan Digitalmu Sekarang — Mulai Gratis di UndanginAja!"*
- **Alternatif CTA Pendek (Untuk Layar Akhir / End-Card)**:
  - *"Coba Gratis Sekarang di UndanginAja"*
  - *"Daftar Gratis & Buat Undanganmu Hari Ini"*
- **Elemen Pendukung di End-Card**:
  - Logo + nama merek **UndanginAja**.
  - Alamat website resmi *(perlu konfirmasi domain produksi akhir dari pemilik proyek)*.
  - Penanda ringkas: *"Gratis untuk Mulai • Siap Dibagikan via WhatsApp"*.

---

## M. Creative Direction for 30–60 Second Motion Graphics

Arahan ini dirancang sebagai panduan bagi Gemini AI untuk tahap penulisan naskah dan penyusunan storyboard (bukan storyboard final):

### 1. Spesifikasi Format & Ritme
- **Durasi Ideal**: **45 detik** (berada di titik optimal rentang 30–60 detik: cukup untuk membangun empati, memamerkan 4–5 fitur unggulan secara visual, dan menutup dengan CTA kuat tanpa membuat penonton bosan).
- **Rasio Layar**: Siapkan komposisi yang fleksibel untuk **9:16 (Vertikal)** bagi Reels/TikTok/Shorts, atau **16:9 (Horizontal)** untuk landing page/YouTube.
- **Tempo (*Pacing*)**:
  - **0–5 detik (Hook & Masalah)**: Cepat, dinamis, langsung menyentuh keresahan persiapan undangan.
  - **5–15 detik (Solusi & Kemudahan Pembuatan)**: Transisi mulus ke identitas UndanginAja; tunjukkan kemudahan pilih tema & klik *Publish*.
  - **15–35 detik (Showcase Interaktif di Ponsel & Dasbor)**: Tempo sedang-ritmis, memamerkan *Countdown*, musik, Google Maps, Amplop Digital, dan RSVP masuk ke Dasbor + ekspor CSV.
  - **35–45 detik (Ringkasan Nilai & CTA)**: Tenang, meyakinkan, fokus pada logo **UndanginAja** dan ajakan mulai gratis.

### 2. Arahan Gaya Visual (*Visual Direction*)
- **Estetika**: *Modern Clean UI Motion Graphics* berpadu nuansa *Soft Romantic*.
- **Latar & Pencahayaan**: Latar terang bersih (putih hangat / *blush pink* sangat lembut) agar elemen UI, tipografi serif, dan aksen *rose-pink* terlihat mewah dan mudah dibaca di layar ponsel.
- **Gaya Animasi**: *Smooth easing*, *micro-interactions* realistis (klik tombol, kartu meluncur masuk, angka *countdown* berputar, efek *ripple* saat tombol salin rekening ditekan), hindari transisi terlalu ramai atau kartun berlebihan yang mengurangi kesan elegan acara pernikahan.

### 3. Arahan Audio (*Audio & Sound Design*)
- **Musik Latar**: Instrumental akustik/piano modern yang hangat dan *uplifting* — dimulai sedikit ritmis saat bagian masalah, lalu mengalir lembut dan elegan saat menampilkan undangan.
- **Voice-Over (VO)**: Suara ramah, jernih, natural (usia 25–30an), artikulasi santai namun percaya diri dalam bahasa Indonesia modern.
- **Efek Suara (*SFX*)**: Halus dan fungsional — bunyi *click* lembut, *whoosh* transisi ringan, dan *chime* positif saat status berubah menjadi *"Tersalin!"* atau *"Hadir"*.

---

## N. Important Information, Limitations & Unverified Claims

Bagian ini **wajib diperhatikan** oleh tim kreatif maupun AI pembuat naskah agar materi promosi tetap jujur, akurat, dan tidak menimbulkan ekspektasi keliru:

### 1. Klaim & Statistik di Landing Page yang Belum Terverifikasi `[Perlu Konfirmasi]`
Di halaman muka aplikasi (`resources/views/welcome.blade.php`), saat ini terdapat teks statis (*hardcoded*) berupa:
- *"10.000+ Undangan Dibuat"*, *"50.000+ Tamu Terkonfirmasi"*, *"99.9% Uptime Server Cepat"*, dan *"4.9 / 5 Kepuasan Pengantin"*.
- Teks *"puluhan tema pilihan"* — padahal dalam *seeder* proyek saat ini baru tersedia **6 tema bawaan** (3 gratis, 3 premium) dalam 4 kategori.
- **Arahan**: **JANGAN** gunakan angka-angka statistik maupun klaim *"puluhan tema"* tersebut di dalam video promosi sebelum pemilik bisnis mengonfirmasi data aktual produksi dan jumlah tema final.

### 2. Fitur pada Daftar Paket yang Masih Berstatus Roadmap / Belum Aktif Penuh `[Perlu Konfirmasi]`
Berdasarkan pemeriksaan kode sumber, fitur-fitur berikut tercantum di deskripsi paket (`PlanSeeder.php`) atau baru memiliki tabel database dasar, **namun belum terimplementasi penuh di antarmuka/controller**:
- **Voice Comment (RSVP Audio)**: Tabel database sudah ada, tetapi perekam suara di halaman undangan belum aktif.
- **Auto Blast WhatsApp (500 Kuota)**: Kolom kuota sudah ada, tetapi integrasi pengiriman otomatis WhatsApp API belum terimplementasi (yang aktif saat ini adalah tombol **Bagikan ke WhatsApp manual**).
- **Guest on Screen (Layar Check-In Hari-H)**: Masih tercatat sebagai roadmap di dokumentasi.
- **Custom Domain**: Tercantum di paket Pro, belum ada formulir pengaturan domain kustom di editor undangan.
- **White Label (Tanpa Watermark)**: Tercantum di paket Business, namun footer halaman undangan publik saat ini masih menampilkan kredit *"UndanginAja"* secara statis untuk semua paket.
- **Arahan**: **JANGAN** mempromosikan kelima fitur di atas dalam video promosi tahap pertama sebelum pengembang memastikan implementasinya sudah selesai dan siap pakai.

### 3. Inkonsistensi Copywriting Harga & Identitas Internal `[Perlu Konfirmasi]`
- **Periode Paket**: Pada logika transaksi (`TransactionController.php`), aktivasi paket Pro (Rp 99.000) dan Business (Rp 249.000) berlaku selama **30 hari**, namun pada halaman depan (`welcome.blade.php`) label harga masih tertulis **`/ event`**. Perlu konfirmasi dari pemilik produk apakah penawaran resmi untuk promosi menggunakan skema **`/ bulan (30 hari)`** atau **`/ event`**.
- **Domain Resmi & Harga Final**: Domain publik resmi aplikasi (misalnya `undanginaja.com` atau domain lain), akun media sosial resmi, serta kepastian harga rilis perlu dikonfirmasi sebelum dimasukkan ke *end-card* video.
- **Batasan Input Musik**: Fitur musik latar saat ini meminta **URL file MP3** (bukan unggah file MP3 langsung dari perangkat), sehingga sebaiknya dipromosikan sebagai *"Dukungan Musik Latar"* tanpa mengklaim *"unggah file lagu langsung dari galeri HP"*.
