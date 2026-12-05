# SKILL: Standar Desain UI/UX, Arsitektur Menu & Copywriting — UndanginAja

> **Tujuan Dokumen:** Berkas ini berfungsi sebagai **Design & UX Skill Rulebook** yang wajib dipatuhi oleh desainer, pengembang, maupun AI coding agent saat membangun, memodifikasi, atau mengevaluasi antarmuka aplikasi **UndanginAja** (Landing Page, Dashboard, Editor Undangan, maupun Halaman Undangan Publik).
> **Stack Target:** Laravel Blade, Tailwind CSS, Alpine.js.

---

## 1. Prinsip Mutlak: Anti-AI Slop

Seluruh antarmuka UndanginAja harus terasa seperti produk *editorial wedding tech* buatan studio desain — bukan hasil *generate* template SaaS generik. Aturan berikut bersifat **wajib**:

### Yang Dilarang Keras (Don'ts)
1. **Dilarang menggunakan gradien neon / ungu-pink generik** seperti `from-primary-600 to-purple-600`, efek cahaya (*glowing shadow*), atau latar bermotif titik-titik (*radial dot pattern*) yang berlebihan di seluruh halaman.
2. **Dilarang menggunakan kartu *feature grid* 3 kolom dengan ikon bulat warna-warni** (biru, hijau, kuning, ungu) sebagai pengganti demonstrasi fitur nyata.
3. **Dilarang mencantumkan angka statistik atau klaim fiktif** (*hardcoded*) seperti *"10.000+ Undangan Dibuat"*, *"50.000+ Tamu"*, atau *"puluhan tema"* apabila data tersebut belum terverifikasi di produksi.
4. **Dilarang menggunakan *buzzword* klise AI** seperti *"Revolusioner"*, *"Solusi All-in-One Terbaik"*, *"Tanpa Batas"*, *"Seamless"*, atau *"Tingkatkan Pengalaman Pernikahan Anda"*.
5. **Dilarang menempelkan emoji di setiap judul menu, tab, atau tombol aksi.** Gunakan ikon SVG garis (*stroke-width 1.5–1.75*) yang konsisten.
6. **Dilarang menumpuk seluruh input editor undangan dalam satu halaman panjang.** Pecah ke dalam tab terstruktur agar tidak membebani kognisi pengguna.
7. **Dilarang menampilkan fitur AI sebagai *chat bubble* atau ikon robot/kilau bintang biru-ungu generik.**

### Yang Wajib Diterapkan (Do's)
1. **Tunjukkan produk nyata (*Show, Don't Just Tell*):** Gunakan pratinjau antarmuka asli yang interaktif di halaman depan dan editor.
2. **Satu aksen utama yang tenang:** Gunakan satu warna aksi primer yang tegas agar hierarki tombol langsung terbaca.
3. **Kontras hangat & ruang bernapas (*whitespace*):** Utamakan keterbacaan teks, jarak antar-elemen yang lega, dan garis batas tipis (`1px`) alih-alih bayangan tebal (`shadow-xl`).
4. **Bahasa manusiawi & spesifik:** Setiap label, pesan kosong (*empty state*), dan notifikasi harus menjelaskan konteks nyata bagi calon pengantin atau vendor.

---

## 2. Design System: *Modern Editorial Stationery*

Menyatukan nuansa *calm workspace* di dasbor dengan estetika kertas undangan elegan di halaman depan dan publik.

### 2.1 Palet Warna (Color Tokens)

| Peran Warna | Nama Token | Kode Hex | Penggunaan Utama |
| :--- | :--- | :--- | :--- |
| **Canvas (Landing)** | Warm Alabaster | `#FAF8F5` | Latar belakang utama halaman depan (*landing page*). |
| **Canvas (Dashboard)** | Soft Stone | `#F7F6F3` | Latar belakang area kerja dasbor dan editor. |
| **Surface (Card/Modal)** | Pure White | `#FFFFFF` | Permukaan kartu, formulir, tabel, dan modal. |
| **Border / Divider** | Warm Sand | `#E7E2DA` | Garis tepi kartu (`1px solid`), pemisah tabel, dan input. |
| **Text Primary** | Espresso Ink | `#1F1B18` | Judul, teks utama, angka statistik, dan label penting. |
| **Text Secondary** | Warm Slate | `#6B635B` | Deskripsi, sub-judul, metadata waktu, dan teks pendukung. |
| **Primary Accent** | Dusty Rose | `#9F4A54` | Tombol aksi utama (*CTA*), tab aktif, dan fokus input. |
| **Primary Hover** | Deep Rose | `#853B44` | Kondisi *hover* untuk tombol primer. |
| **Secondary Accent** | Antique Bronze | `#8C6D46` | Aksen sekunder, penanda paket unggulan, atau dekorasi halus. |
| **Status: Live / Hadir** | Sage Green | `#3F6A58` | Badge *Tayang*, status RSVP *Hadir*, konfirmasi berhasil. |
| **Status: Draft / Ragu** | Amber Ochre | `#B4762C` | Badge *Draf*, status RSVP *Masih Ragu*, peringatan ringan. |
| **Status: Hapus / Tidak** | Muted Crimson | `#A63D40` | Aksi hapus, status RSVP *Tidak Hadir*, pesan galat validasi. |

### 2.2 Tipografi

* **Display / Editorial Heading:** `Cormorant Garamond` atau `Playfair Display` (weight `500`, `600`).
  * *Hanya digunakan untuk:* Headline utama (`H1`/`H2`) di Landing Page dan elemen nama mempelai/judul seksi pada halaman undangan publik.
* **UI / Workspace Font:** `Plus Jakarta Sans` (weight `400`, `500`, `600`, `700`).
  * *Digunakan untuk:* Seluruh navigasi, sidebar, tabel tamu, angka statistik, formulir editor, tombol, dan paragraf bacaan.

### 2.3 Radius, Elevasi & Spasi

* **Border Radius:**
  * Input, tombol, dan dropdown: `rounded-lg` (`8px`).
  * Kartu konten, panel editor, dan modal: `rounded-xl` (`12px`).
  * Badge status kecil: `rounded-md` (`6px`) atau `rounded-full` khusus indikator titik status.
* **Elevasi:** Utamakan batas tipis `border border-[#E7E2DA]` dengan `shadow-xs` atau tanpa bayangan. Gunakan `shadow-lg` hanya untuk modal dan *popover*.
* **Padding Kartu:** Minimal `p-5` atau `p-6` (`20px–24px`) dengan jarak antar-seksi `space-y-6` atau `space-y-8`.

---

## 3. Arsitektur Informasi & Standar Penamaan Menu

Penamaan menu menggunakan istilah yang akrab di ekosistem undangan digital Indonesia agar pengguna langsung memahami fungsi tanpa menerjemahkan istilah teknis SaaS.

### 3.1 Navigasi Utama Landing Page (Top Bar)
* **Beranda**
* **Katalog Tema** *(menggantikan istilah "Template")*
* **Fitur**
* **Harga Paket**
* **Contoh Undangan** *(tautan langsung ke undangan demo realistis, mis. `/undangan/raka-dan-alya`)*
* **Aksi Kanan:** `Masuk` (tombol teks/outline) & `Buat Undangan` (tombol primer)

### 3.2 Sidebar Dashboard Pengguna
| Rute / Modul | Nama Menu Wajib | Fungsi Utama |
| :--- | :--- | :--- |
| `/dashboard` | **Ringkasan** | Statistik undangan aktif, rekap kehadiran terbaru, dan *onboarding checklist*. |
| `/invitations` | **Undangan Saya** | Daftar proyek undangan, status (*Draf / Tayang*), pencarian, dan tombol buat baru. |
| `/templates` | **Katalog Tema** | Eksplorasi tema berdasarkan gaya (*Elegan, Rustic, Modern, Minimalis*) + pratinjau langsung. |
| `/subscription` | **Paket & Tagihan** | Info paket aktif, sisa kuota, riwayat transaksi Midtrans, dan halaman upgrade. |
| `/profile` | **Pengaturan Akun** | Pengelolaan profil, kata sandi, dan preferensi akun. |

### 3.3 Sub-Navigasi Editor Undangan (`/invitations/{id}/edit`)
Seluruh pengaturan undangan dikelompokkan ke dalam **8 tab ringkas**:
1. **Mempelai & Keluarga** — Nama lengkap, nama panggilan, urutan anak, dan nama kedua orang tua.
2. **Acara & Lokasi** — Jadwal Akad & Resepsi terpisah, alamat lengkap, tautan Google Maps, dan panduan busana (*dresscode*).
3. **Tema & Tampilan** — Pemilihan tema, jenis huruf (*typography*), dan pengaturan sampul pembuka.
4. **Galeri & Musik** — Unggah foto (*drag & drop* + indikator sisa kuota), pustaka musik latar siap pilih + input URL MP3, dan tautan *live streaming*.
5. **Kisah Cinta** — Linimasa perjalanan cinta (*Love Story Timeline*) + **Panel Bantu Rangkai Cerita (AI)**.
6. **Amplop Digital** — Daftar rekening bank dan *e-wallet* untuk tanda kasih.
7. **Tamu & RSVP** — Rekap kehadiran, ucapan doa, generator tautan personal nama tamu (`?to=Nama+Tamu`), dan ekspor CSV.
8. **Publikasi & Bagikan** — Saklar *Draf / Tayang*, pengaturan tautan (*slug*), salin tautan, dan kirim langsung ke WhatsApp.

---

## 4. Pola UX & Interaksi per Area

### 4.1 Landing Page
* **Hero Split-Screen:** Kiri berisi headline lugas + sub-headline + 2 tombol aksi (*"Buat Undangan Gratis"* & *"Lihat Contoh Undangan"*). Kanan menampilkan bingkai ponsel (*device frame*) berisi pratinjau hidup tema unggulan **`Ethereal Ivory & Champagne`** yang bisa digulir langsung.
* **Interactive Demo Bar:** Sediakan 1 input ringkas di dekat hero (*"Coba tulis nama pasanganmu"*) yang secara *real-time* (Alpine.js) mengubah nama mempelai pada pratinjau ponsel.
* **Tabel Harga Berbasis Kualitas (*Value-First*):** Pisahkan secara jelas paket untuk **Calon Pengantin (B2C)** dan **WO / Agensi (B2B)**. Pastikan periode masa aktif yang ditampilkan di UI 100% sinkron dengan logika backend.

### 4.2 Dashboard & Onboarding
* **Onboarding Checklist (Pengguna Baru):** Jika pengguna belum memiliki undangan, tampilkan panduan 3 langkah bernomor yang dapat diklik langsung:
  1. *Isi Data Mempelai & Acara*
  2. *Pilih Tema & Lengkapi Galeri*
  3. *Terbitkan & Bagikan ke WhatsApp*
* **Hierarki Statistik:** Tampilkan maksimal 4 kartu metrik utama yang paling relevan (*Undangan Tayang*, *Total RSVP*, *Konfirmasi Hadir*, *Sisa Kuota*).

### 4.3 Editor Undangan (*Calm Control Panel*)
* **Layout 2 Kolom di Desktop (`>= 1280px`):** Kolom kiri (`65%`) berisi tab pengaturan yang tenang; kolom kanan (`35%`, *sticky*) menampilkan pratinjau mobile ringkas, indikator status (*Draf / Tayang*), tombol **Terbitkan**, dan **Salin Tautan**.
* **Layout Mobile:** Tab dapat digulir horizontal (*horizontal scrollable tabs*) dengan tombol melayang **Pratinjau** yang membuka modal preview penuh.
* **Pemilih Musik Ramah Awam:** Sediakan daftar 8–10 musik instrumental bebas royalti yang dapat diputar pratinjaunya langsung di dalam form, di samping opsi lanjutan input URL MP3.

### 4.4 UX Fitur AI Copywriting Perjalanan Cinta
* **Penempatan:** Terintegrasi langsung di dalam tab **Kisah Cinta** sebagai panel **"Bantu Rangkai Cerita"** (bukan jendela *chat* terpisah).
* **Alur 3 Langkah:**
  1. Pilih 1 dari 4 gaya bahasa lewat tombol pilihan ringkas: **Puitis**, **Hangat**, **Formal**, atau **Islami**.
  2. Masukkan poin singkat momen (misal: *"2021 — Pertama kali bertemu di seminar kampus"*).
  3. Klik **"Rangkai Narasi"** → hasil muncul sebagai draf yang dapat disunting langsung sebelum menekan **"Pakai ke Undangan"**.
* **Tampilan Paywall (Paket Non-Eligible):** Tampilkan 1 contoh hasil nyata dalam kondisi terkunci (*locked preview*) dengan keterangan tenang mengenai paket yang membuka fitur *Kisah Cinta & Asisten Cerita*, tanpa pesan galat berwarna merah yang agresif.

### 4.5 Halaman Undangan Publik (Mobile-First)
* **Sampul Pembuka (*Opening Cover*):** Menampilkan sapaan personal dari parameter `?to=Nama+Tamu` (wajib di-escape dari XSS) dan tombol **"Buka Undangan"** yang sekaligus memicu *autoplay* musik latar secara patuh terhadap kebijakan peramban.
* **Umpan Balik Instan:** Tombol salin nomor rekening berubah teks menjadi *"Nomor Rekening Tersalin"* selama 2,5 detik; pengiriman RSVP berjalan asinkron tanpa *reload* halaman.

---

## 5. Panduan Copywriting & Microcopy

Gunakan Bahasa Indonesia yang hangat, lugas, dan sopan dengan sapaan **"kamu"** secara konsisten pada antarmuka B2C.

| Konteks UI | Hindari (AI-Slop / Teknis) | Gunakan (Standar UndanginAja) |
| :--- | :--- | :--- |
| **Headline Landing** | *"Platform SaaS Undangan Digital Revolusioner All-in-One untuk Momen Spesial Anda"* | **"Undangan pernikahan digital yang rapi, hangat, dan siap dibagikan dalam hitungan menit."** |
| **Sub-headline Landing** | *"Tingkatkan pengalaman pernikahan Anda dengan fitur canggih dan seamless."* | **"Atur detail akad, peta lokasi, amplop digital, hingga rekap kehadiran tamu di satu tempat. Coba buat undangan pertamamu gratis."** |
| **Empty State Undangan** | *"Data tidak ditemukan. Klik tombol di bawah untuk membuat record baru."* | **"Belum ada undangan yang dibuat. Mulai dari mengisi nama mempelai dan jadwal acara — kamu selalu bisa mengubahnya nanti."** |
| **Status Draf** | *"Status: Unpublished / Draft (404 Public)"* | **"Masih Draf — Hanya kamu yang bisa melihat halaman ini. Klik 'Terbitkan Undangan' saat sudah siap dibagikan."** |
| **Tombol Salin Rekening** | *"Copy to Clipboard"* | **"Salin Nomor Rekening"** → **"Nomor Rekening Tersalin"** |
| **Paywall Kisah Cinta** | *"Access Denied! Upgrade ke Business untuk unlock fitur premium!"* | **"Abadikan perjalanan cintamu di undangan. Tersedia di paket yang membuka fitur Kisah Cinta — lengkap dengan asisten perangkai cerita."** |
| **Konfirmasi Hapus** | *"Are you sure you want to delete this item?"* | **"Hapus undangan ini? Tautan publik tidak akan bisa dibuka lagi dan daftar RSVP di dalamnya ikut terarsipkan."** |
| **Sukses Kirim RSVP** | *"Submit berhasil! Data tersimpan ke database."* | **"Terima kasih, konfirmasi kehadiran dan doamu sudah kami terima."** |

---

## 6. Checklist Audit UI/UX Sebelum Selesai

Setiap kali AI coding agent atau pengembang menyelesaikan perubahan tampilan, wajib memverifikasi seluruh poin berikut:

- [ ] Tidak ada gradien neon/ungu-pink generik, *glowing button*, atau *feature grid* ikon warna-warni.
- [ ] Seluruh warna mengikuti token *Modern Editorial Stationery* (`#FAF8F5`, `#F7F6F3`, `#FFFFFF`, `#E7E2DA`, `#1F1B18`, `#9F4A54`).
- [ ] Tidak ada klaim statistik *hardcoded* atau jumlah tema yang tidak sesuai data aktual.
- [ ] Penamaan menu di Landing Page, Sidebar, dan Tab Editor 100% konsisten dengan Bagian 3.
- [ ] Seluruh *copywriting* bebas dari *buzzword* AI dan menggunakan sapaan yang konsisten.
- [ ] Tampilan responsif telah diperiksa pada viewport mobile (`375px`) dan desktop (`1280px+`).
- [ ] Fitur AI Copywriting dan halaman undangan publik mematuhi aturan *paywall* serta sanitasi XSS (`{{ }}`).