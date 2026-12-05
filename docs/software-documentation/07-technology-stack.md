# 07. Technology Stack and Development Environment

> **Catatan Verifikasi:** Versi di bawah ini diambil dari dokumentasi `README.md` dan `Dokumen_dan_Tutorial_SaaS_Digital_Invitation (1).txt`. AI Developer wajib memverifikasi versi eksak pada `composer.json`, `composer.lock`, `package.json`, dan `package-lock.json` di repositori aktual (`NOT VERIFIED` langsung pada sesi ini).

## 7.1 Frontend Technology
| Komponen | Teknologi | Versi Terdokumentasi | Fungsi & Lokasi Konfigurasi |
|---|---|---|---|
| Templating Engine | Laravel Blade | Bawaan Laravel | Server-side rendering modular (`resources/views/`). |
| CSS Framework | Tailwind CSS | `^3.1` / `^4.0` | Utility-first styling responsif (`tailwind.config.js`, `resources/css/app.css`). |
| Reactive JS | Alpine.js | `^3.4` | Interaktivitas ringan (~15KB gzipped) untuk countdown, audio player, modal lightbox, Love Story builder, clipboard, dan AJAX RSVP (`resources/js/app.js`). |
| Asset Bundler | Vite | `^8.0` | HMR lokal dan kompilasi aset produksi (`vite.config.js`). |
| Typography | Google Fonts | Webfont | `Figtree` (UI), `Playfair Display`, `Cinzel`, `Great Vibes`, `Montserrat`, *(Rekomendasi `FR-026`: `Cormorant Garamond` + `Plus Jakarta Sans`)*. |

## 7.2 Backend Technology
| Komponen | Teknologi | Versi Terdokumentasi | Fungsi & Lokasi Konfigurasi |
|---|---|---|---|
| Bahasa Pemrograman | PHP | `>= 8.3` (Rekomendasi `8.4+`) | Runtime backend utama; wajib ekstensi `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `gd`, `bcmath`, `xml`. |
| Framework Backend | Laravel | `12.x` / `13.x` | Pondasi MVC, ORM, routing, migrasi, validasi, dan keamanan. |
| Starter Kit Auth | Laravel Breeze | Blade Stack | Scaffolding login, register, reset password, verifikasi email. |
| Package Manager | Composer | `>= 2.2` (Rekomendasi `2.7+`) | Manajemen dependensi PHP (`composer.json`). |
| HTTP Streaming | Symfony StreamedResponse | Bawaan Laravel | Ekspor CSV buku tamu hemat memori (`GuestController::export`). |

## 7.3 Database Technology
| Komponen | Teknologi | Versi Terdokumentasi | Fungsi |
|---|---|---|---|
| RDBMS Utama | MySQL / MariaDB | MySQL `8.0+` / MariaDB `10.4+` | Penyimpanan relasional produksi & pengembangan. |
| RDBMS Alternatif Dev | SQLite | Bawaan PHP | Pengujian cepat lokal (`database/database.sqlite`). |
| ORM | Eloquent ORM | Bawaan Laravel | Pemetaan tabel, relasi, casts (JSON/Enum/Date), dan `SoftDeletes`. |

## 7.4 External Technology & Services
| Layanan | Pustaka / Protokol | Status | Fungsi |
|---|---|---|---|
| Midtrans Snap | `midtrans/midtrans-php` `^2.6` | `IMPLEMENTED` | Payment gateway (QRIS, VA, E-Wallet, Kartu Kredit) & webhook settlement (`config/midtrans.php`). |
| Google Maps | Deep Link URL | `IMPLEMENTED` | Navigasi rute menuju lokasi acara. |
| WhatsApp Share | `wa.me/?text=` URL Scheme | `IMPLEMENTED` | Berbagi tautan undangan manual. |
| Open Graph Protocol | Meta Tags HTML | `IMPLEMENTED` | Rich link preview di WhatsApp/Media Sosial. |
| **LLM API (Gemini / OpenAI)** | Laravel HTTP Client (`Http::`) | `PLANNED` (`FR-025`) | Mesin AI Love Story Copywriting (kunci API disimpan di `.env`). |
| **WhatsApp Gateway (Fonnte/Wablas)** | REST API | `PLANNED` (`FR-021`) | Pengiriman undangan massal otomatis memakai `wa_blast_quota`. |

## 7.5 Development & Quality Tools
- **Local Environment:** Laragon / Herd / PHP Artisan Serve + Node.js 18+/20+ LTS.
- **AI-Assisted Dev Tooling:** Laravel Boost (MCP server, terkonfirmasi digunakan saat fase inisiasi tutorial).
- **Testing:** PHPUnit `^12.5` (`php artisan test`).
- **Code Style:** Laravel Pint `^1.27` (`vendor/bin/pint`).
- **Tunneling Webhook Lokal:** Ngrok (`ngrok http 8000`).
