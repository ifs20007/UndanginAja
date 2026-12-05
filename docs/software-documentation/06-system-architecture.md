# 06. System Architecture and Software Design

## 6.1 Pola Arsitektur Sistem
UndanginAja menerapkan **Monolithic Layered MVC Architecture** di atas ekosistem Laravel:
- **Client-Server Web Architecture:** Server-side rendering menggunakan Laravel Blade yang diperkaya interaktivitas ringan di sisi klien menggunakan Alpine.js (tanpa overhead SPA penuh).
- **Single-Database Logical Multi-Tenancy:** Seluruh tenant (pengguna B2C maupun B2B/WO) berbagi satu basis data MySQL dengan isolasi logis berbasis foreign key `user_id` yang ditegakkan di setiap controller dan policy.
- **Centralized Feature Entitlement Pattern:** Hak akses fitur dikendalikan secara terpusat melalui `Plan::FEATURE_MAP` dan helper pada model `User`.

## 6.2 Pembagian Tanggung Jawab Antarlapisan

| Lapisan (*Layer*) | Komponen Utama | Tanggung Jawab |
|---|---|---|
| **Presentation Layer** | Blade Views (`resources/views/`), Tailwind CSS, Alpine.js, Vite | Merender UI dasbor manajemen dan halaman undangan publik *mobile-first*, menangani interaksi lokal (audio, countdown, lightbox, clipboard, AJAX RSVP & AI draft). |
| **Routing & Middleware Layer** | `routes/web.php`, `routes/auth.php`, `bootstrap/app.php`, Middleware (`auth`, `verified`, `throttle`, CSRF) | Memetakan HTTP request ke controller, menegakkan autentikasi, pengecualian CSRF khusus webhook Midtrans, dan pembatasan laju (*rate limiting*). |
| **Application / Controller Layer** | `app/Http/Controllers/*`, `app/Http/Requests/*`, `app/Policies/*` | Menerima request, memvalidasi input, menegakkan otorisasi kepemilikan dan paket, mengoordinasikan model/service, serta mengembalikan View/JSON/StreamedResponse. |
| **Domain & Service Layer** | `app/Models/*`, `app/Enums/*`, *(Rencana: `app/Services/LoveStoryCopywritingService`, `MidtransService`, `WhatsAppBlastService`)* | Menyimpan aturan bisnis inti (`canCreateInvitation`, `hasFeature`, `getMaxGalleryPhotos`), state enum, dan orkestrasi layanan eksternal. |
| **Data Access & Storage Layer** | Eloquent ORM, MySQL/MariaDB, Local Public Storage (`storage/app/public` symlink ke `public/storage`) | Persistensi data relasional, transaksi atomik, *soft deletes*, dan penyimpanan berkas media galeri. |
| **External Integration Layer** | Midtrans Snap API & Webhook, Google Maps URL, Open Graph Protocol, *(Rencana: LLM API untuk `FR-025`, WhatsApp Gateway)* | Komunikasi HTTP keluar/masuk dengan layanan pihak ketiga. |

## 6.3 Aliran Request-Response Kunci
1. **Aliran Dasbor Terautentikasi:** `Browser` -> `Middleware (web, auth, verified)` -> `Controller + FormRequest + Policy` -> `Eloquent Model` -> `MySQL` -> `Blade View / Redirect Flash`.
2. **Aliran Undangan Publik & RSVP:** `Guest Browser (Mobile)` -> `GET /undangan/{slug}` -> `PublicInvitationController` (Eager load `template`, `galleries`, `wishes`) -> `Template Resolver Blade` -> `HTML + Alpine.js`. Saat submit RSVP: `fetch POST /undangan/{slug}/rsvp` -> Validasi + Insert `guests` -> `JSON Response`.
3. **Aliran Pembayaran Asinkron:** `Browser` -> `POST /transactions` -> `Midtrans Snap API` -> `Snap Popup` -> `Midtrans Server` -> `POST /payments/notification` (exempt CSRF) -> Verifikasi SDK -> Update `transactions` & `users`.
4. **Aliran AI Love Story Copywriting (Planned):** `Edit View (Alpine)` -> `POST /invitations/{id}/love-story/generate` -> Cek `hasFeature('love_story')` & kuota -> `LoveStoryCopywritingService` -> `External LLM API` -> Validasi JSON -> Kembalikan draf ke UI.

## 6.4 Referensi Diagram Arsitektur
- Konteks Sistem: [`diagrams/system-context.mmd`](diagrams/system-context.mmd)
- Arsitektur Lapisan Sistem: [`diagrams/system-architecture.mmd`](diagrams/system-architecture.mmd)
- Diagram Komponen: [`diagrams/component-diagram.mmd`](diagrams/component-diagram.mmd)
- Diagram Deployment: [`diagrams/deployment.mmd`](diagrams/deployment.mmd)
