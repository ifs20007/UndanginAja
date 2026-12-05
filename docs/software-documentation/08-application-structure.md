# 08. Application Structure and File Inventory

## 8.1 Struktur Direktori Aktual & Target Ekstensi
Struktur berikut direkonstruksi dari `README.md`, `ANALISIS_KOMPARASI_PAKET_FITUR.md`, dan `Dokumen_dan_Tutorial_SaaS_Digital_Invitation (1).txt`. Komponen bertanda `[PLANNED]` adalah direktori/file target untuk `FR-025` (AI Copywriting) dan `FR-026` (Flagship Elegant Template).

```text
UndanginAja/
├── app/
│   ├── Enums/
│   │   ├── GuestAttendance.php
│   │   ├── TemplateCategory.php
│   │   └── TransactionStatus.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/*                           # Laravel Breeze Auth Controllers
│   │   │   ├── DashboardController.php          # Statistik & analitik pengguna
│   │   │   ├── GuestController.php              # Manajemen buku tamu & CSV streaming
│   │   │   ├── InvitationController.php         # CRUD undangan & toggle publish
│   │   │   ├── InvitationGalleryController.php  # Upload & hapus galeri foto
│   │   │   ├── LoveStoryCopywritingController.php [PLANNED - FR-025]
│   │   │   ├── ProfileController.php            # Profil akun & kata sandi
│   │   │   ├── PublicInvitationController.php   # Halaman undangan publik & RSVP AJAX
│   │   │   ├── SubscriptionController.php       # Katalog paket & halaman checkout
│   │   │   ├── TemplateController.php           # Katalog tema, preview & one-click apply
│   │   │   └── TransactionController.php        # Midtrans Snap token & webhook
│   │   ├── Middleware/
│   │   │   └── CheckSubscription.php            # [NOT VERIFIED apakah aktif di bootstrap/app.php]
│   │   └── Requests/
│   │       ├── StoreInvitationRequest.php
│   │       ├── UpdateInvitationRequest.php
│   │       └── GenerateLoveStoryRequest.php     [PLANNED - FR-025]
│   ├── Models/
│   │   ├── User.php, Plan.php, Transaction.php, Template.php
│   │   ├── Invitation.php, Guest.php, InvitationGallery.php, VoiceComment.php
│   │   └── AiGenerationLog.php                  [PLANNED - FR-025]
│   ├── Policies/
│   │   └── InvitationPolicy.php                 # Otorisasi kepemilikan tenant
│   └── Services/
│       └── LoveStoryCopywritingService.php      [PLANNED - FR-025]
├── bootstrap/
│   └── app.php                                  # Konfigurasi middleware & CSRF exemption webhook
├── config/
│   ├── midtrans.php                             # Konfigurasi kunci & mode Midtrans
│   └── ai.php                                   [PLANNED - FR-025]
├── database/
│   ├── factories/                               # Factories untuk testing
│   ├── migrations/                              # Migrasi skema 8+ tabel
│   └── seeders/
│       ├── PlanSeeder.php, TemplateSeeder.php, UserSeeder.php
│       └── RealisticDemoInvitationSeeder.php    [PLANNED - FR-026]
├── resources/
│   ├── css/app.css                              # Tailwind directives & custom utilities
│   ├── js/app.js                                # Inisialisasi Alpine.js
│   └── views/
│       ├── layouts/ (app.blade.php, guest.blade.php, dashboard.blade.php)
│       ├── dashboard/index.blade.php
│       ├── invitations/ (index, create, edit, show)
│       ├── guests/index.blade.php
│       ├── templates/ (index, show)
│       ├── subscription/ (index, checkout)
│       ├── public/
│       │   ├── invitation.blade.php             # Renderer publik saat ini
│       │   └── templates/
│       │       └── ethereal-ivory-champagne.blade.php [PLANNED - FR-026]
│       └── welcome.blade.php                    # Landing page publik
├── routes/
│   ├── web.php, auth.php, console.php
└── tests/
    └── Feature/                                 # PHPUnit integration tests
```

## 8.2 File Inventory Cepat untuk AI Developer
| Komponen / Tugas | File Target Utama | Keterangan |
|---|---|---|
| Ubah hak akses fitur / paket | `app/Models/Plan.php`, `app/Models/User.php`, `database/seeders/PlanSeeder.php` | Gunakan `Plan::FEATURE_MAP` sebagai sumber tunggal. |
| Ubah alur pembayaran Midtrans | `app/Http/Controllers/TransactionController.php`, `config/midtrans.php`, `bootstrap/app.php` | Pastikan webhook tetap exempt CSRF & idempoten. |
| Ubah editor undangan & Love Story | `resources/views/invitations/edit.blade.php`, `app/Http/Controllers/InvitationController.php`, `app/Http/Requests/UpdateInvitationRequest.php` | Tempat integrasi tombol AI Copywriting (`FR-025`). |
| Ubah tampilan undangan publik | `resources/views/public/invitation.blade.php`, `app/Http/Controllers/PublicInvitationController.php` | Tambahkan template resolver untuk `FR-026` & kondisi `white_label`. |
| Ubah buku tamu & ekspor CSV | `app/Http/Controllers/GuestController.php`, `resources/views/guests/index.blade.php` | Pertahankan `StreamedResponse`. |
