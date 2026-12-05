# 11. API and System Integration Documentation

## 11.1 Inventaris Endpoint Web & JSON API

| Endpoint | Method | Controller / Handler | Auth & Middleware | Request Body / Params | Response & Status | Status |
|---|---|---|---|---|---|---|
| `/` | GET | Closure / Landing | `web` | - | HTML `200` | `IMPLEMENTED` |
| `/undangan/{slug}` | GET | `PublicInvitationController@show` | `web` | Query opsional `?to=` (`FR-026`) | HTML `200` / `404` | `IMPLEMENTED` |
| `/undangan/{slug}/rsvp` | POST | `PublicInvitationController@rsvp` | `web`, (`throttle:rsvp` disarankan) | JSON: `name`, `phone?`, `attendance`, `message?` | JSON `200` `{success, message, guest}` / `422` | `IMPLEMENTED` |
| `/templates/{template:slug}/preview` | GET | `TemplateController@preview` | `web` | - | HTML `200` | `IMPLEMENTED` |
| `/payments/notification` | POST | `TransactionController@notification` | `web` (Exempt CSRF) | Payload Webhook Midtrans JSON | JSON `200` `{message: OK}` / `404` / `500` | `IMPLEMENTED` |
| `/dashboard` | GET | `DashboardController@index` | `auth`, `verified` | - | HTML `200` | `IMPLEMENTED` |
| `/invitations` (Resource) | CRUD | `InvitationController` | `auth`, `verified` | Form fields + CSRF | Redirect / HTML | `IMPLEMENTED` |
| `/invitations/{id}/toggle-publish` | POST | `InvitationController@togglePublish` | `auth`, `verified` | CSRF | Redirect + flash | `IMPLEMENTED` |
| `/invitations/{id}/galleries` | POST | `InvitationGalleryController@store` | `auth`, `verified` | Multipart images (<=5MB) | Redirect / JSON | `IMPLEMENTED` |
| `/invitations/{id}/galleries/{gid}` | DELETE | `InvitationGalleryController@destroy` | `auth`, `verified` | CSRF | Redirect | `IMPLEMENTED` |
| `/invitations/{id}/guests` | GET | `GuestController@index` | `auth`, `verified` | `?search=`, `?attendance=` | HTML `200` | `IMPLEMENTED` |
| `/invitations/{id}/guests/export` | GET | `GuestController@export` | `auth`, `verified` | - | `text/csv` Streamed `200` | `IMPLEMENTED` |
| `/transactions` | POST | `TransactionController@store` | `auth`, `verified`, (`throttle:payment`) | JSON: `plan_id` | JSON `200` `{snap_token, order_id}` / `400` / `500` | `IMPLEMENTED` |
| `/invitations/{id}/love-story/generate` | POST | `LoveStoryCopywritingController@generate` | `auth`, `verified`, `throttle:ai-copywriting` | JSON: `tone`, `language`, `milestones[]` | JSON `200` `{stories: [...]}` / `403` / `422` / `429` / `503` | `PLANNED` (`FR-025`) |

## 11.2 Integrasi Eksternal

### 1. Midtrans Snap Payment Gateway (`IMPLEMENTED`)
- **Library:** `midtrans/midtrans-php`.
- **Konfigurasi:** `config/midtrans.php` membaca `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_IS_PRODUCTION`, `MIDTRANS_IS_SANITIZED`, `MIDTRANS_IS_3DS` dari `.env`. *(Tidak ada kredensial yang dicantumkan dalam dokumentasi ini).*
- **Alur Kegagalan:** Exception dicatat ke Laravel Log (`Log::error`), mengembalikan `HTTP 500` ke klien tanpa membocorkan stack trace. Webhook gagal/expired mengubah status transaksi ke `failed`.

### 2. Open Graph Protocol & WhatsApp Manual Share (`IMPLEMENTED`)
- Tag `<meta property="og:title|og:description|og:type|og:url|og:image">` pada halaman undangan publik menghasilkan rich preview otomatis saat tautan dikirim ke WhatsApp/Telegram/Media Sosial.
- Tombol share menggunakan skema `https://wa.me/?text={encoded_message}`.

### 3. External LLM Provider untuk AI Love Story Copywriting (`PLANNED — FR-025`)
- **Arsitektur Integrasi:** Abstraksi melalui `App\Services\LoveStoryCopywritingService` menggunakan Laravel `Http::timeout(15)->retry(1, 500)` agar vendor LLM (mis. Gemini API atau OpenAI API) dapat diganti hanya lewat `config/ai.php` & `.env` (`AI_PROVIDER`, `AI_API_KEY`, `AI_MODEL`).
- **Kontrak Output JSON:** Memaksa output terstruktur agar tidak terjadi kegagalan parsing di frontend.
- **Mekanisme Kegagalan:** Timeout > 15 detik atau HTTP 5xx dari provider mengembalikan pesan ramah ke frontend tanpa mengganggu proses simpan manual.

### 4. WhatsApp API Gateway (`PLANNED — FR-021`)
- Direncanakan menggunakan gateway Indonesia (Fonnte / Wablas) dengan antrean (*Laravel Queue*) agar pengiriman massal tidak memblokir request HTTP dan memotong `users.wa_blast_quota` secara atomik.
