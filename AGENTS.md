# AGENTS.md — Pedoman Operasional AI Coding Agent (UndanginAja)

Dokumen ini adalah aturan wajib (*non-negotiable operating instructions*) bagi setiap AI Coding Agent (Claude Code, Cursor, Codex, Antigravity, Gemini CLI, dll.) yang bekerja pada repositori **UndanginAja**.

---

## 1. Protokol Sebelum Menulis Kode (Mandatory Pre-Flight)
1. **Baca Konteks Terlebih Dahulu:** Wajib membaca `PROJECT_CONTEXT.md` dan bab terkait di `docs/software-documentation/` sebelum menyentuh file apa pun.
2. **Verifikasi Source Code Aktual:** Dokumentasi ini direkonstruksi dari artefak `.md`/`.txt`. **Jangan pernah berasumsi** nama kolom, signature method, atau versi package tanpa mengecek file aktual (`composer.json`, `package.json`, `database/migrations/*`, `routes/web.php`, `app/Models/*`).
3. **Cek Feature Gating Tersentralisasi:** Seluruh pemeriksaan hak akses fitur paket WAJIB melalui `Plan::FEATURE_MAP` dan `User::hasFeature(string $feature)` — jangan melakukan *hardcode* pengecekan `if ($user->subscription_plan === 'business')` secara tersebar di controller atau view.

## 2. Perintah Operasional Proyek
```bash
# Menjalankan server development (PHP + Vite HMR)
composer run dev
# atau terpisah:
php artisan serve
npm run dev

# Build aset produksi
npm run build

# Migrasi & seeding lokal
php artisan migrate --seed
php artisan storage:link

# Menjalankan seluruh test suite
php artisan test

# Formatting kode wajib sebelum commit (PSR-12 / Laravel standard)
vendor/bin/pint --dirty --format agent
```

## 3. Standar Pemrograman & Konvensi Arsitektur
- **Backend:** PHP 8.3/8.4 typed properties, return types eksplisit, Eloquent ORM (hindari raw SQL), validasi menggunakan Form Request (`app/Http/Requests/*`), dan pisahkan logika kompleks (seperti AI Copywriting service atau Payment service) ke dalam `app/Services/`.
- **Frontend:** Blade templates + Tailwind CSS + Alpine.js. Hindari menambah framework SPA berat (React/Vue) pada halaman undangan publik demi menjaga *Core Web Vitals* di perangkat seluler.
- **Multi-Tenant Isolation:** Setiap endpoint resource milik pengguna (`Invitation`, `Guest`, `InvitationGallery`) WAJIB memverifikasi kepemilikan (`$invitation->user_id === auth()->id()` atau melalui `InvitationPolicy`).
- **Eager Loading:** Gunakan `with([...])` pada query controller untuk mencegah *N+1 query problem*.

## 4. Aturan Database & Migrasi
- Jangan pernah mengedit file migrasi lama yang sudah berjalan di produksi. Selalu buat migrasi baru (`php artisan make:migration ...`).
- Pertahankan `SoftDeletes` pada `invitations` dan integritas referensial (`cascadeOnDelete` untuk `guests`/`invitation_galleries`, `nullOnDelete` untuk `template_id`).
- Setiap perubahan skema JSON (`theme_config`, `love_stories`) wajib menjaga *backward compatibility* terhadap data undangan yang sudah tersimpan.

## 5. Aturan Keamanan Wajib
- **Dilarang keras** menanamkan API Key, Midtrans Server Key, LLM API Key, atau kredensial ke dalam source code atau commit Git. Gunakan `.env` dan `config/*.php`.
- Pertahankan pengecualian CSRF **hanya** pada `POST /payments/notification` di `bootstrap/app.php`, dan selalu verifikasi payload webhook melalui Midtrans SDK (`\Midtrans\Notification` / signature key verification).
- Terapkan rate limiting (`throttle`) pada endpoint publik (`POST /undangan/{slug}/rsvp`), pembayaran (`POST /transactions`), dan endpoint AI Copywriting (`POST /invitations/{invitation}/love-story/generate`) agar tidak disalahgunakan.
- Escape seluruh output teks pengguna/tamu dengan `{{ }}` (jangan gunakan `{!! !!}` pada input tidak tepercaya).

## 6. Aturan Pengujian & Manajemen Perubahan
- Setiap penambahan fitur baru (termasuk **AI Love Story Copywriting** dan **Flagship Elegant Template**) WAJIB disertai PHPUnit Feature Test di `tests/Feature/`.
- Jangan pernah mengklaim pengujian lulus tanpa benar-benar mengeksekusi `php artisan test` dan memverifikasi hasilnya.
- Setiap perubahan arsitektur, route, tabel, atau fitur wajib diikuti pembaruan pada dokumen terkait di `docs/software-documentation/` dan `PROJECT_CONTEXT.md`.

## 7. Referensi Cepat
- Arsitektur & Struktur: [06-system-architecture.md](docs/software-documentation/06-system-architecture.md), [08-application-structure.md](docs/software-documentation/08-application-structure.md)
- Kebutuhan Baru (AI Copywriting, Value Tiers, Elegant Template): [03-requirements-analysis.md](docs/software-documentation/03-requirements-analysis.md), [12-ui-ux-design.md](docs/software-documentation/12-ui-ux-design.md)
- Panduan Handover & Task Template: [20-ai-developer-handover.md](docs/software-documentation/20-ai-developer-handover.md)

<!-- antislop:start -->
## antislop
For UI, copy, people, mobile layout, code comments, or a pixel clone from a reference, read these installed skill files directly (use these paths even if a same-named global skill exists):
- Core filter, UI, copy, or code comments: `antislop`: `.agents/skills/antislop/SKILL.md`
- UI / visual: `antislop-ui`: `.agents/skills/antislop-ui/SKILL.md`
- Copy & text: `antislop-copywriting`: `.agents/skills/antislop-copywriting/SKILL.md`
- People: `antislop-human`: `.agents/skills/antislop-human/SKILL.md`
- Mobile / responsive: `antislop-layoutmobile`: `.agents/skills/antislop-layoutmobile/SKILL.md`
- Code comments: `antislop-code`: `.agents/skills/antislop-code/SKILL.md`
- Pixel clone or measured design spec: `antislop-pixel`: `.agents/skills/antislop-pixel/SKILL.md`
Before starting UI, web, copy, or code comment work, follow the core's "Two Usage Modes" section in strict order: explicit session instruction first, then global preference, then ask. A session instruction always wins. For a resolved mode, say `antislop active: <mode> (session override).` or `antislop active: <mode> (global preference).` once before presenting findings or making edits, using the actual mode and source. Acknowledging the user's request without naming the source does not replace this notice. For a task with no UI, copy, interface, or comment surface, do not load or apply antislop and do not ask the mode question.
Only an explicit choice of antislop during or after selects a session mode. A request to review, audit, or avoid file edits does not select a mode; read the global preference in that case. Another skill's mode does not select antislop's mode.
If the mode is unresolved, ask during/after and end the response; wait for the answer before any UI review, planning, or concept. For read-only tasks, put the active-mode notice only at the start of the final answer, never in progress messages. For editing tasks, announce before the first edit and omit it from the final answer.
To update antislop later: `npx antislop-ai --update`, or run `npx antislop-ai` and pick Overwrite them.
<!-- antislop:end -->
