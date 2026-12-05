# 09. Database Design and Data Architecture

Diagram ERD lengkap tersedia pada [`diagrams/erd.mmd`](diagrams/erd.mmd).

## 9.1 Ringkasan Tabel Aktual & Rencana
Sistem menggunakan 8 tabel relasional terdokumentasi (`users`, `plans`, `transactions`, `templates`, `invitations`, `guests`, `invitation_galleries`, `voice_comments`) serta 1 tabel rencana (`ai_generation_logs` untuk audit kuota & biaya `FR-025`).

## 9.2 Data Dictionary

### 1. Tabel `users`
| Field | Data Type | Key | Nullable | Default | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Auto | Primary key pengguna. |
| `name` | `VARCHAR(255)` | - | No | - | Nama lengkap pengguna. |
| `email` | `VARCHAR(255)` | UK | No | - | Alamat email unik untuk login. |
| `password` | `VARCHAR(255)` | - | No | - | Hash kata sandi (Bcrypt/Argon2). |
| `subscription_plan` | `VARCHAR(255)` | - | Yes | `NULL` | Slug paket aktif (`free`/`pro`/`business`). |
| `subscription_expires_at` | `DATETIME` | - | Yes | `NULL` | Batas masa berlaku langganan aktif. |
| `wa_blast_quota` | `INT` | - | No | `0` | Sisa kuota pesan WhatsApp Blast. |
| `email_verified_at` | `DATETIME` | - | Yes | `NULL` | Timestamp verifikasi email. |
| `remember_token` | `VARCHAR(100)` | - | Yes | `NULL` | Token sesi Remember Me. |
| `created_at` / `updated_at` | `TIMESTAMP` | - | Yes | `NULL` | Timestamps Eloquent. |

### 2. Tabel `plans`
| Field | Data Type | Key | Nullable | Default | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Auto | Primary key paket. |
| `name` | `VARCHAR(255)` | - | No | - | Nama tampilan paket (Free, Pro, Business). |
| `slug` | `VARCHAR(255)` | UK | No | - | Identifier unik paket (`free`, `pro`, `business`). |
| `price` | `INT` | - | No | `0` | Harga paket dalam Rupiah (IDR). |
| `features` | `JSON` | - | No | - | Daftar fitur tampil di kartu pricing & pencocokan teks. |
| `max_invitations` | `INT` | - | No | - | Kuota maksimal undangan (1, 5, 999). |
| `wa_blast_quota` | `INT` | - | No | `0` | Kuota WA Blast bawaan paket (0, 0, 500). |
| `is_popular` | `BOOLEAN` | - | No | `false` | Penanda badge "Paling Populer". |
| `created_at` / `updated_at` | `TIMESTAMP` | - | Yes | `NULL` | Timestamps Eloquent. |

### 3. Tabel `transactions`
| Field | Data Type | Key | Nullable | Default | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Auto | Primary key transaksi. |
| `user_id` | `BIGINT UNSIGNED` | FK | No | - | Referensi ke `users.id` (`cascadeOnDelete`). |
| `plan_id` | `BIGINT UNSIGNED` | FK | No | - | Referensi ke `plans.id` (`cascadeOnDelete`). |
| `order_id` | `VARCHAR(255)` | UK | No | - | ID pesanan unik Midtrans (`NIKAHYUK-{uid}-{ts}`). |
| `snap_token` | `VARCHAR(255)` | - | Yes | `NULL` | Token Midtrans Snap untuk popup frontend. |
| `amount` | `BIGINT` | - | No | - | Nominal transaksi (IDR). |
| `status` | `ENUM` | - | No | `pending` | Nilai: `pending`, `paid`, `failed`, `expired`. |
| `paid_at` | `DATETIME` | - | Yes | `NULL` | Waktu penyelesaian pembayaran dari webhook. |
| `created_at` / `updated_at` | `TIMESTAMP` | - | Yes | `NULL` | Timestamps Eloquent. |

### 4. Tabel `templates`
| Field | Data Type | Key | Nullable | Default | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Auto | Primary key template. |
| `name` | `VARCHAR(255)` | - | No | - | Nama tema (mis. *Elegant Rose*, *Ethereal Ivory & Champagne*). |
| `slug` | `VARCHAR(255)` | UK | No | - | Slug tema untuk routing preview & view resolver. |
| `thumbnail` | `VARCHAR(255)` | - | No | - | Path gambar pratinjau katalog. |
| `category` | `ENUM` | - | No | - | Nilai: `elegant`, `rustic`, `modern`, `minimalist`. |
| `is_premium` | `BOOLEAN` | - | No | `false` | Menentukan apakah tema terkunci untuk paket Free. |
| `preview_url` | `VARCHAR(255)` | - | Yes | `NULL` | URL pratinjau eksternal/kustom bila ada. |
| `created_at` / `updated_at` | `TIMESTAMP` | - | Yes | `NULL` | Timestamps Eloquent. |

### 5. Tabel `invitations`
| Field | Data Type | Key | Nullable | Default | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Auto | Primary key undangan. |
| `user_id` | `BIGINT UNSIGNED` | FK | No | - | Pemilik undangan (`users.id`, `cascadeOnDelete`). |
| `template_id` | `BIGINT UNSIGNED` | FK | Yes | `NULL` | Tema aktif (`templates.id`, `nullOnDelete`). |
| `slug` | `VARCHAR(255)` | UK | No | - | URL slug publik (`/undangan/{slug}`). |
| `groom_name` / `bride_name` | `VARCHAR(255)` | - | No | - | Nama mempelai pria & wanita. |
| `event_date` / `event_time` | `DATE` / `TIME` | - | No | - | Tanggal dan waktu utama acara. |
| `venue_name` / `venue_address` | `VARCHAR` / `TEXT` | - | No | - | Nama gedung dan alamat lengkap. |
| `google_maps_url` | `TEXT` | - | Yes | `NULL` | Tautan navigasi Google Maps. |
| `live_streaming_url` | `VARCHAR(255)` | - | Yes | `NULL` | URL YouTube/IG/TikTok Live. |
| `music_url` | `VARCHAR(255)` | - | Yes | `NULL` | URL file audio MP3 latar. |
| `dresscode` | `TEXT` | - | Yes | `NULL` | Informasi panduan busana tamu. |
| `custom_font` | `VARCHAR(255)` | - | Yes | `NULL` | Pilihan tipografi judul undangan. |
| `love_stories` | `JSON` | - | Yes | `NULL` | Array linimasa kisah cinta `[{date, title, story}]`. |
| `message` | `TEXT` | - | Yes | `NULL` | Pesan/doa pembuka pengantin (maks 1000 karakter). |
| `theme_config` | `JSON` | - | Yes | `NULL` | Detail orang tua, nama panggilan, jam Akad/Resepsi, amplop digital, color swatches. |
| `is_published` | `BOOLEAN` | - | No | `false` | Status publikasi (`true` = Live, `false` = Draft). |
| `deleted_at` | `DATETIME` | - | Yes | `NULL` | Kolom `SoftDeletes`. |
| `created_at` / `updated_at` | `TIMESTAMP` | - | Yes | `NULL` | Timestamps Eloquent. |

### 6. Tabel `guests`
| Field | Data Type | Key | Nullable | Default | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Auto | Primary key tamu RSVP. |
| `invitation_id` | `BIGINT UNSIGNED` | FK | No | - | Referensi ke `invitations.id` (`cascadeOnDelete`). |
| `name` | `VARCHAR(255)` | - | No | - | Nama lengkap tamu. |
| `phone` | `VARCHAR(255)` | - | Yes | `NULL` | Nomor WhatsApp tamu (opsional). |
| `attendance` | `ENUM` | - | No | `pending` | Nilai terdokumentasi: `confirmed`, `declined`, `pending`, `attending`, `not_attending`, `tentative` *(catatan: perlu audit normalisasi enum pada source code aktual)*. |
| `message` | `TEXT` | - | Yes | `NULL` | Ucapan selamat & doa restu. |
| `responded_at` | `DATETIME` | - | Yes | `NULL` | Waktu pengisian RSVP. |
| `created_at` / `updated_at` | `TIMESTAMP` | - | Yes | `NULL` | Timestamps Eloquent. |

### 7. Tabel `invitation_galleries`
| Field | Data Type | Key | Nullable | Default | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Auto | Primary key foto galeri. |
| `invitation_id` | `BIGINT UNSIGNED` | FK | No | - | Referensi ke `invitations.id` (`cascadeOnDelete`). |
| `image_path` | `VARCHAR(255)` | - | No | - | Path relatif berkas di `storage/app/public`. |
| `caption` | `VARCHAR(255)` | - | Yes | `NULL` | Keterangan foto (opsional). |
| `order` | `INT` | - | No | `0` | Urutan tampilan foto. |
| `created_at` / `updated_at` | `TIMESTAMP` | - | Yes | `NULL` | Timestamps Eloquent. |

### 8. Tabel `voice_comments` (`PARTIALLY IMPLEMENTED`)
| Field | Data Type | Key | Nullable | Default | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Auto | Primary key komentar suara. |
| `guest_id` | `BIGINT UNSIGNED` | FK | No | - | Referensi ke `guests.id`. |
| `invitation_id` | `BIGINT UNSIGNED` | FK | Yes | `NULL` | Referensi ke `invitations.id`. |
| `audio_path` | `VARCHAR(255)` | - | No | - | Path berkas audio rekaman. |
| `duration` / `file_size` | `INT` | - | Yes | `NULL` | Durasi (detik) & ukuran (bytes). |
| `mime_type` | `VARCHAR(255)` | - | Yes | `NULL` | Jenis MIME audio (mis. `audio/webm`). |
| `is_approved` | `BOOLEAN` | - | No | `true` | Moderasi tampilan ucapan suara. |

### 9. Tabel Rencana: `ai_generation_logs` (`PLANNED — FR-025`)
| Field | Data Type | Key | Nullable | Default | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK | No | Auto | Primary key log generasi AI. |
| `user_id` | `BIGINT UNSIGNED` | FK | No | - | Pengguna peminta (`users.id`, `cascadeOnDelete`). |
| `invitation_id` | `BIGINT UNSIGNED` | FK | No | - | Undangan terkait (`invitations.id`, `cascadeOnDelete`). |
| `feature_type` | `VARCHAR(50)` | - | No | `love_story` | Jenis copywriting (`love_story`, `opening_quote`). |
| `tone` | `VARCHAR(50)` | - | No | - | Gaya bahasa yang dipilih. |
| `tokens_used` | `INT` | - | Yes | `NULL` | Estimasi pemakaian token LLM untuk kontrol biaya. |
| `status` | `VARCHAR(20)` | - | No | `success` | `success` atau `failed`. |
| `created_at` / `updated_at` | `TIMESTAMP` | - | Yes | `NULL` | Digunakan untuk hitung kuota harian. |

## 9.3 Integritas Data, Transaksi & Normalisasi
- **Normalisasi:** Relasi inti berada pada *3rd Normal Form (3NF)*, dengan *controlled denormalization* menggunakan kolom JSON (`theme_config`, `love_stories`, `plans.features`) untuk fleksibilitas atribut acara tanpa memperbanyak tabel EAV.
- **Integritas Referensial:** Menggunakan `cascadeOnDelete()` untuk entitas anak (`guests`, `invitation_galleries`, `transactions`) dan `nullOnDelete()` untuk `invitations.template_id` agar penghapusan tema tidak menghapus undangan pengguna.
- **Pencegahan Duplikasi:** Constraint `UNIQUE` pada `users.email`, `plans.slug`, `templates.slug`, `transactions.order_id`, dan `invitations.slug`.
