# 04. User Roles and Permissions

## 4.1 Identifikasi Role Aktual
Berdasarkan seluruh artefak proyek, sistem **tidak menggunakan tabel `roles` terpisah (RBAC multi-admin)**, melainkan membedakan aktor berdasarkan **status autentikasi** dan **tingkat paket langganan (`users.subscription_plan`)**:

1. **Public Guest (Tamu Undangan / Anonymous Visitor):**
   - Tidak memerlukan login.
   - Tujuan: Melihat halaman landing, mencoba preview template publik, membuka tautan undangan live (`/undangan/{slug}`), mengisi RSVP & ucapan doa, menyalin rekening, dan membagikan tautan.
2. **Authenticated User — Tier Free:**
   - Akun terdaftar default (`subscription_plan = null` atau `free`).
   - Hak akses: Membuat maksimal 1 undangan, 3 foto galeri, template gratis, publish/draft, RSVP dasar, manajemen buku tamu dasar.
3. **Authenticated User — Tier Pro (atau Signature/Couture pada skema baru):**
   - Akun dengan langganan aktif `pro`.
   - Hak akses: Hingga 5 undangan, 6 foto galeri, semua template, amplop digital, musik latar, *live streaming*, *dresscode*, *custom font*, ekspor CSV, dan dasbor analitik.
4. **Authenticated User — Tier Business (termasuk akun demo `admin@undanginaja.com`):**
   - Akun dengan langganan aktif `business` (catatan: akun `admin@undanginaja.com` di `UserSeeder` bertindak sebagai akun demo tier Business dengan masa aktif 10 tahun, **bukan** panel Super Admin manajemen seluruh tenant—panel admin back-office lintas-tenant belum ditemukan implementasinya dan berstatus `NOT IMPLEMENTED`).
   - Hak akses: Seluruh fitur Pro + kuota 999 undangan, 50 foto galeri, *Love Story Timeline* (+ rencana **AI Love Story Copywriting**), serta hak fitur lanjutan (*White Label*, *Voice Comment*, *WA Blast 500*, *Guest on Screen* — sebagian masih `PARTIALLY IMPLEMENTED`/`PLANNED`).

## 4.2 Role-Permission Matrix

| Modul / Fitur | Public Guest | Free User | Pro User | Business User | Keterangan Teknis |
|---|:---:|:---:|:---:|:---:|---|
| Akses Landing Page & Preview Template Publik | R | R | R | R | `GET /`, `/templates/{slug}/preview` |
| Buka Undangan Publik (`is_published = true`) | R | R | R | R | `GET /undangan/{slug}` |
| Submit RSVP & Ucapan Doa | C | C | C | C | `POST /undangan/{slug}/rsvp` |
| Dashboard Analitik & Statistik | - | R (Dasar) | R (Penuh) | R (Penuh) | `DashboardController::index` |
| CRUD Undangan Milik Sendiri | - | CRUD (Maks 1) | CRUD (Maks 5) | CRUD (Maks 999) | Dibatasi `canCreateInvitation()` & `user_id` |
| Toggle Publish / Draft | - | U | U | U | `InvitationController::togglePublish` |
| Template Gratis / Premium | - | Gratis saja | Semua | Semua | Cek `Template::is_premium` |
| Upload & Hapus Galeri Foto | - | CD (Maks 3) | CD (Maks 6) | CD (Maks 50) | `User::getMaxGalleryPhotos()` |
| Amplop Digital, Musik, Live Stream, Dresscode, Font | - | - | CRU | CRU | `Plan::FEATURE_MAP` |
| Manajemen Buku Tamu (Cari, Filter, Hapus) | - | RD | RD | RD | `GuestController` |
| Ekspor Buku Tamu ke CSV | - | - | R (Export) | R (Export) | `GuestController::export` |
| Love Story Timeline Builder | - | - | - *(Rekomendasi: Buka di Signature+)* | CRU | `Plan::FEATURE_MAP['love_story']` |
| **AI Love Story Copywriting (`FR-025`)** | - | - | - *(Rekomendasi: Buka di Signature+)* | C (`PLANNED`) | Wajib cek `hasFeature('love_story')` |
| White Label (Hapus Watermark) | - | - | - | R (`PARTIAL`) | Perlu kondisi Blade di footer publik |
| Checkout & Upgrade Paket (Midtrans) | - | C | C | C | `TransactionController::store` |
| Manajemen Profil & Akun Sendiri | - | RUD | RUD | RUD | `ProfileController` |

*Legenda: C = Create, R = Read, U = Update, D = Delete, `-` = Tidak Diizinkan.*

## 4.3 Implementasi Autentikasi & Otorisasi
- **Autentikasi:** Menggunakan Laravel Breeze (session-based cookie authentication) dengan middleware `auth` dan `verified` untuk seluruh rute dasbor.
- **Otorisasi Kepemilikan Data (Multi-Tenant Isolation):** Diterapkan melalui `InvitationPolicy` (`view`, `create`, `update`, `delete`) dan pengecekan eksplisit `$invitation->user_id !== auth()->id()` yang mengembalikan `HTTP 403`.
- **Otorisasi Berbasis Fitur (Feature Gating):** Terpusat pada `Plan::FEATURE_MAP` dan `User::hasFeature(string $feature)`. Di frontend Blade, tombol/bagian terkunci menampilkan *paywall banner* atau ikon gembok; di backend controller, validasi ulang wajib dilakukan agar tidak dapat dibypass melalui HTTP request langsung.
