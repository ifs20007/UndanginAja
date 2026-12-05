# 12. User Interface & User Experience Design (termasuk Spesifikasi Flagship Elegant Template)

## 12.1 Analisis Design System Aktual
Berdasarkan audit `README.md` dan `PRODUCT_MARKETING_CREATIVE_BRIEF.md`:
- **Palet Warna Dasbor & Landing Aktual:** Aksen utama Rose (`rose-500`/`rose-600`, `#f43f5e`) dan Pink (`pink-500`/`pink-600`, `#ec4899`), teks utama kontras tinggi `slate-900` (`#0f172a`), latar belakang bersih `slate-50` / *soft rose tint* (`#fffafb`) dengan *romantic radial dot pattern*, serta hijau `emerald-500` (`#10b981`) untuk indikator sukses/live. *(Catatan: cetak biru tutorial awal menggunakan `indigo-600` dan `Inter`, yang telah berevolusi ke `rose-pink` dan `Figtree` + `Playfair Display`).*
- **Tipografi Aktual:** `Figtree` untuk antarmuka dasbor; `Playfair Display`, `Cinzel`, `Great Vibes`, dan `Montserrat` untuk opsi judul undangan.
- **Pola Komponen UI:** Layout dasbor sidebar tetap `256px` di desktop dan slide-in drawer Alpine.js di mobile; kartu rounded `rounded-2xl` dengan `border-slate-200` dan `shadow-sm`; tombol primary membulat (`rounded-xl`); *empty state* terpandu; modal konfirmasi hapus bertema *destructive*; serta komponen alert dismissible.

## 12.2 Inventaris Layar Utama (Screen Specification)
| Page ID | Nama Halaman | Route | Role | File Implementasi |
|---|---|---|---|---|
| **SCR-001** | Landing Page | `/` | Public | `resources/views/welcome.blade.php` (*Modern Editorial Stationery*) |
| **SCR-002** | Auth Suite (Login, Register, Reset, Verify) | `/login`, `/register`, `/forgot-password`, dll. | Guest | `resources/views/layouts/guest.blade.php`, `resources/views/auth/*.blade.php` |
| **SCR-003** | Ringkasan Dashboard | `/dashboard` | Auth User | `resources/views/dashboard/index.blade.php` |
| **SCR-004** | Undangan Saya | `/invitations` | Auth User | `resources/views/invitations/index.blade.php` |
| **SCR-005** | Buat Undangan Baru | `/invitations/create` | Auth User | `resources/views/invitations/create.blade.php` |
| **SCR-006** | Editor 8 Tab (2 Kolom + AI Kisah Cinta) | `/invitations/{id}/edit` | Auth User | `resources/views/invitations/edit.blade.php` |
| **SCR-007** | Pratinjau Internal Live Frame | `/invitations/{id}` | Auth User | `resources/views/invitations/show.blade.php` |
| **SCR-008** | Tamu & RSVP | `/invitations/{id}/guests` | Auth User | `resources/views/guests/index.blade.php` |
| **SCR-009** | Katalog & Preview Tema | `/templates`, `/templates/{id}` | Auth / Public | `resources/views/templates/index.blade.php`, `show.blade.php` |
| **SCR-010** | Paket & Tagihan + Checkout | `/subscription`, `/subscription/checkout/{slug}` | Auth User | `resources/views/subscription/index.blade.php`, `checkout.blade.php` |
| **SCR-011** | Pengaturan Akun | `/profile` | Auth User | `resources/views/profile/edit.blade.php` (terintegrasi `layouts.dashboard`) |
| **SCR-012** | Undangan Publik Multi-Tema (6 Tema Katalog) | `/undangan/{slug}` | Public Guest | `resources/views/public/invitation.blade.php` + `App\Support\InvitationThemePreset` |
| **SCR-013** | **Flagship Elegant Template (`FR-026`)** | `/undangan/{slug}` | Public Guest | `resources/views/public/templates/ethereal-ivory-champagne.blade.php` (`IMPLEMENTED`) |

## 12.3 Spesifikasi Desain Flagship Realistic Elegant Template (`FR-026`)
Template **`Ethereal Ivory & Champagne`** dirancang untuk menggantikan kesan generik/template tutorial menjadi pengalaman undangan pernikahan *quiet luxury / editorial hospitality* yang layak diuji coba secara nyata.

### A. Design Tokens Template Elegan
| Token | Nilai Hex / Spesifikasi | Peran Visual |
|---|---|---|
| `--bg-ivory` | `#FAF7F2` | Latar utama bernuansa kertas katun (*fine cotton paper*). |
| `--surface-warm` | `#F3EDE2` | Kartu acara, amplop digital, dan kontainer kisah cinta. |
| `--ink-espresso` | `#2C2621` | Teks utama (lebih hangat dan mewah dibanding hitam pekat `#000`). |
| `--ink-muted` | `#6E6259` | Teks sekunder, label tanggal, dan keterangan waktu. |
| `--accent-champagne` | `#B89B6A` | Garis pemisah tipis (*hairline border*), monogram, ikon, dan aksen tombol. |
| `--accent-champagne-dark` | `#967B4E` | Hover state tombol primer. |
| `--status-sage` | `#5B7A68` | Badge status "Hadir" dan konfirmasi "Tersalin!". |
| **Display Serif** | `Cormorant Garamond` (500, 600, italic) | Nama mempelai, judul section, kutipan ayat. |
| **Body Sans** | `Plus Jakarta Sans` (400, 500, 600) | Keterbacaan optimal jadwal, alamat, form RSVP, dan doa tamu. |

### B. Alur Interaksi & Tata Letak Mobile-First (375px–430px Centered Editorial Frame di Desktop)
Di perangkat desktop, konten utama dirender dalam kolom editorial elegan (`max-w-[480px] mx-auto shadow-2xl` dengan latar samping *warm ivory* bertekstur halus) sehingga proporsi visual identik dan konsisten antara mobile dan desktop:
1. **Opening Cover Overlay (Locked Scroll sampai dibuka):** Menampilkan monogram `R & A`, foto *prewedding* dengan *vignette* lembut, sapaan personal *"Kepada Yth. Bapak/Ibu/Saudara/i [Nama dari ?to=]"*, dan tombol pill **"Buka Undangan"** yang membuka kunci scroll dengan animasi *fade-slide-up* halus serta langsung memulai audio latar.
2. **Hero & Countdown:** Nama mempelai dengan *tracking* tipografi lapang, tanggal acara, 4 kotak countdown berbingkai garis tipis `border-[#B89B6A]/30`, dan tautan *Add to Google Calendar*.
3. **Ayat Suci & Profil Mempelai:** Bingkai foto *arch* (`rounded-t-full`) untuk masing-masing mempelai, nama lengkap + gelar, silsilah orang tua, dan pemisah ampersand italic besar.
4. **Rangkaian Acara & Dresscode:** Kartu terpisah Akad Nikah dan Resepsi + tombol Google Maps + baris 4 lingkaran *color swatches* (*Ivory*, *Champagne*, *Warm Taupe*, *Olive Sage*).
5. **Love Story Timeline:** Garis vertikal *champagne* tipis di kiri dengan penanda tahun/bulan dan kartu narasi hasil uji copywriting (`FR-025`).
6. **Galeri Prewedding & Lightbox:** Grid 2 kolom asimetris (foto pertama *full-width* 16:10, diikuti grid 3:4) dengan modal lightbox layar penuh, navigasi panah kiri/kanan, dan tombol `Esc`.
7. **Amplop Digital & RSVP Asinkron:** Kartu rekening minimalis dengan tombol salin 1 klik; form RSVP bersih dengan pemilih kartu status (*Hadir / Tidak Hadir / Ragu*) dan *Live Wishes Feed* yang langsung menambahkan kartu ucapan baru di urutan teratas secara reaktif.

## 12.4 Temuan Inkonsistensi UI/UX Aktual & Rekomendasi Perbaikan
1. **Label Periode Harga (`welcome.blade.php` vs `TransactionController`):** Halaman muka menampilkan `/ event` sedangkan backend mengaktifkan langganan `30 hari`. Wajib diselaraskan sesuai keputusan model bisnis akhir.
2. **Footer Watermark Statis:** Belum memeriksa `hasFeature('white_label')` sehingga pengguna Business tetap melihat branding UndanginAja.
3. **Input Musik Berbasis URL MP3:** Kurang ramah bagi pengguna non-teknis; direkomendasikan menambah pustaka 10–15 lagu instrumental bebas royalti siap pilih (radio/dropdown) di samping input custom URL.
4. **Statistik Hardcoded di Landing Page:** Ganti klaim statis (*"10.000+ Undangan"*, *"puluhan tema"*) dengan data aktual atau fokus pada narasi kualitas fitur.
