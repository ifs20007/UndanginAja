# 05. Use Case Specification

Diagram relasi aktor dan use case tersedia pada [`diagrams/use-case.mmd`](diagrams/use-case.mmd).

## 5.1 Ringkasan Daftar Use Case
- `UC-001`: Registrasi & Autentikasi Pengguna
- `UC-002`: Membuat, Mengedit & Memublikasikan Undangan Digital
- `UC-003`: Mengelola Galeri Foto & Media Latar Undangan
- `UC-004`: Menyusun Perjalanan Cinta (*Love Story*) & Menggunakan AI Copywriting (`FR-025`)
- `UC-005`: Memilih & Menerapkan Template Undangan (termasuk Flagship Elegant Template `FR-026`)
- `UC-006`: Melakukan Upgrade Paket Langganan via Midtrans Snap
- `UC-007`: Mengakses Undangan Publik & Mengirim Konfirmasi RSVP
- `UC-008`: Mengelola Buku Tamu, Memantau Analitik & Ekspor CSV

---

## 5.2 Spesifikasi Detail Use Case Utama

### UC-002 — Membuat, Mengedit & Memublikasikan Undangan Digital
- **Aktor:** Authenticated User (Free / Pro / Business).
- **Tujuan:** Membuat undangan pernikahan digital lengkap dan menerbitkannya menjadi tautan publik.
- **Preconditions:** Pengguna telah login; untuk pembuatan baru, `canCreateInvitation()` bernilai `true`.
- **Trigger:** Pengguna mengklik "Buat Undangan Baru" atau membuka editor `/invitations/{id}/edit`.
- **Main Flow:**
  1. Pengguna mengisi nama mempelai, detail keluarga, tanggal & sesi Akad/Resepsi, venue, Google Maps, pesan, dan memilih template.
  2. Sistem memvalidasi input melalui `StoreInvitationRequest`/`UpdateInvitationRequest`.
  3. Sistem menghasilkan `slug` unik (dengan resolusi benturan numerik otomatis) dan menyimpan undangan sebagai *Draft* (`is_published = false`).
  4. Pengguna memeriksa pratinjau internal lalu menekan tombol **"Publish Sekarang"** (`POST /invitations/{id}/toggle-publish`).
  5. Sistem mengubah `is_published = true` dan menampilkan URL publik beserta tombol Salin Link.
- **Alternative Flow:** Jika kuota undangan habis, sistem mengalihkan ke halaman `/subscription` dengan pesan peringatan.
- **Exception Flow:** Validasi gagal -> sistem mengembalikan ke form dengan pesan error per field dan nilai `old()`.
- **Postconditions:** Data undangan tersimpan di tabel `invitations` dan dapat diakses tamu pada `/undangan/{slug}`.

### UC-004 — Menyusun Love Story & AI Copywriting Assistant (`PLANNED` untuk AI)
- **Aktor:** Authenticated User dengan paket yang membuka fitur `love_story`.
- **Tujuan:** Menghasilkan narasi perjalanan cinta yang romantis, runtut, dan siap tampil di undangan.
- **Preconditions:** Pengguna memiliki `User::hasFeature('love_story') === true` dan berada di halaman edit undangan.
- **Trigger:** Pengguna mengklik tombol **"Bantu Tulis dengan AI"** pada bagian *Love Story Builder*.
- **Main Flow:**
  1. Pengguna memilih gaya bahasa (*Romantis/Puitis*, *Hangat/Kasual*, *Elegan/Formal*, atau *Islami*).
  2. Pengguna memasukkan poin singkat per momen (tahun/tanggal & kejadian kunci).
  3. Frontend mengirim permintaan AJAX ke `POST /invitations/{id}/love-story/generate`.
  4. Backend memverifikasi hak akses paket, kepemilikan undangan, dan kuota harian, lalu memanggil `LoveStoryCopywritingService`.
  5. Sistem mengembalikan draf judul dan narasi per momen.
  6. Pengguna meninjau, menyunting bila perlu, lalu menekan **"Terapkan ke Timeline"** dan menyimpan undangan.
- **Alternative Flow:** Pengguna mengklik "Generate Ulang" pada momen tertentu untuk variasi narasi lain.
- **Exception Flow:** (a) Paket tidak mendukung -> `403 Forbidden` + tampilkan modal upgrade. (b) Kuota harian habis -> `429 Too Many Requests`. (c) Provider AI timeout -> `503` dengan opsi tetap menulis manual.
- **Postconditions:** Array JSON `love_stories` terisi narasi berkualitas dan tampil di halaman undangan publik.

### UC-006 — Upgrade Paket Langganan via Midtrans Snap
- **Aktor:** Authenticated User, Midtrans Payment Gateway.
- **Tujuan:** Meningkatkan paket langganan untuk membuka kuota dan fitur premium secara otomatis.
- **Preconditions:** Pengguna telah login dan memilih paket dengan `price > 0`.
- **Trigger:** Pengguna mengklik "Pilih Paket" di `/subscription` lalu "Bayar Sekarang" di `/subscription/checkout/{plan:slug}`.
- **Main Flow:**
  1. Frontend memanggil `POST /transactions` dengan `plan_id`.
  2. Backend membuat record `transactions` berstatus `pending` dengan `order_id` unik dan meminta `snap_token` dari Midtrans API.
  3. Frontend menampilkan Midtrans Snap Popup; pengguna menyelesaikan pembayaran (QRIS/VA/E-Wallet/Kartu).
  4. Midtrans mengirim HTTP POST webhook ke `/payments/notification`.
  5. Backend memverifikasi notifikasi; pada status `settlement`/`capture (accept)`, backend memperbarui `transactions.status = paid`, `paid_at = now()`, serta memperbarui `users.subscription_plan` dan `subscription_expires_at = now()->addDays(30)`.
- **Exception Flow:** Pembayaran kedaluwarsa/dibatalkan (`expire`/`cancel`/`deny`) -> status transaksi diperbarui menjadi `failed`; hak akses user tidak berubah.
- **Postconditions:** Akun pengguna otomatis naik tier dan fitur premium langsung terbuka.

### UC-007 — Mengakses Undangan Publik & Mengirim RSVP
- **Aktor:** Public Guest.
- **Tujuan:** Melihat detail pernikahan, mendapatkan rute lokasi, mengirim tanda kasih, dan mengonfirmasi kehadiran.
- **Preconditions:** Undangan memiliki `is_published = true`.
- **Trigger:** Tamu membuka tautan `/undangan/{slug}` (opsional dengan `?to=Nama+Tamu`).
- **Main Flow:**
  1. Sistem menampilkan sampul pembuka (pada template elegan) atau hero undangan beserta Open Graph preview.
  2. Tamu menekan "Buka Undangan" -> musik latar mulai mengalun, *countdown timer* berjalan.
  3. Tamu menelusuri profil mempelai, jadwal Akad & Resepsi, Google Maps, *Love Story*, galeri *lightbox*, dan menyalin rekening amplop digital.
  4. Tamu mengisi form RSVP (Nama, No. WA opsional, status Hadir/Tidak/Ragu, Ucapan) dan menekan Kirim.
  5. Sistem menyimpan ke tabel `guests` via AJAX (`POST /undangan/{slug}/rsvp`) dan menampilkan kartu konfirmasi sukses serta memperbarui daftar doa restu.
- **Exception Flow:** Undangan masih draft atau slug salah -> `404 Not Found`. Rate limit terlampaui -> `429 Too Many Requests`.
- **Postconditions:** Data kehadiran & ucapan tersimpan dan langsung terhitung pada dasbor pemilik undangan.
