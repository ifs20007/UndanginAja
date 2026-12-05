# 15. Installation, Deployment, and Maintenance Setup

## 15.1 Prasyarat Sistem
| Komponen | Minimum | Rekomendasi |
|---|---|---|
| PHP | `>= 8.3` | `8.4+` (Ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `gd`, `bcmath`, `xml`, `tokenizer`) |
| Composer | `>= 2.2` | `2.7+` |
| Node.js & NPM | Node `>= 18.x`, NPM `>= 9.x` | Node `20+` LTS |
| Database | MySQL `8.0+` / MariaDB `10.4+` | MySQL `8.4+` (atau SQLite untuk dev cepat) |
| Web Server Lokal | PHP CLI / Laragon / Herd | Laragon (Windows) |

## 15.2 Langkah Instalasi Lokal
```bash
# 1. Clone repositori & masuk direktori
git clone <URL_REPOSITORI_UNDANGINAJA>
cd UndanginAja

# 2. Instal dependensi PHP & Frontend
composer install
npm install

# 3. Salin & sesuaikan berkas environment
cp .env.example .env

# 4. Generate application key & storage symlink
php artisan key:generate
php artisan storage:link

# 5. Migrasi skema & seed data awal (PlanSeeder, TemplateSeeder, UserSeeder)
php artisan migrate --seed

# 6. Jalankan server lokal (PHP + Vite HMR bersamaan)
composer run dev
```
> **Catatan Akun Demo:** `UserSeeder` menyediakan 3 akun demo lokal (tier Free, Pro, Business). Lihat `database/seeders/UserSeeder.php` untuk detail kredensial lokal dan **jangan pernah** menjalankan `UserSeeder` dengan sandi default pada server produksi.

## 15.3 Konfigurasi Environment Wajib (`.env`)
```ini
APP_NAME="UndanginAja"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=undanginaja
DB_USERNAME=root
DB_PASSWORD=

# Midtrans (Sandbox utk dev, Production utk live)
MIDTRANS_SERVER_KEY=""
MIDTRANS_CLIENT_KEY=""
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true

# AI Copywriting Service [PLANNED - FR-025]
AI_PROVIDER="gemini"
AI_API_KEY=""
AI_MODEL="gemini-2.5-flash"
AI_DAILY_LIMIT_PER_INVITATION=10
```

## 15.4 Pengujian Webhook Midtrans Lokal (Ngrok)
1. Jalankan `ngrok http 8000`.
2. Daftarkan URL `https://<subdomain-ngrok>/payments/notification` pada **Midtrans Sandbox Dashboard -> Settings -> Configuration -> Payment Notification URL**.
3. Pastikan `/payments/notification` tetap dikecualikan dari CSRF di `bootstrap/app.php`.

## 15.5 Checklist Deployment Produksi
```bash
composer install --optimize-autoloader --no-dev
npm run build
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
- Set `APP_ENV=production`, `APP_DEBUG=false`, `MIDTRANS_IS_PRODUCTION=true`, dan aktifkan HTTPS/SSL (TLS 1.2+).
- Pastikan izin direktori `chmod -R 775 storage bootstrap/cache` (Linux).
- Konfigurasikan cron backup harian MySQL (`mysqldump`) dan backup direktori `storage/app/public`.
