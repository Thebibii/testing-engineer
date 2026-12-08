# Deploy Laravel + Vite ke InfinityFree

## Kenapa masih muncul `http://localhost:5173`

File `public/hot` adalah penanda bahwa Vite dev server sedang berjalan. Selama file itu ada,
Laravel `@vite(...)` **selalu** menghasilkan URL dev server, bukan asset hasil build:

```html
<script src="http://localhost:5173/@vite/client"></script>
<link rel="stylesheet" href="http://localhost:5173/resources/css/app.css">
```

File itu ikut ter-zip dari komputer lokal. InfinityFree tidak punya Node/Vite, jadi URL tersebut
tidak bisa diakses. **Hapus `public/hot` sebelum zip dan di server.** Setelah itu `@vite` otomatis
memakai `public/build/manifest.json`.

Cek cepat di server:

```text
htdocs/public/hot                  -> harus TIDAK ada
htdocs/public/build/manifest.json  -> harus ada
htdocs/public/build/assets/*       -> harus ada (JS/CSS hasil build)
```

## Prinsip Vite di shared hosting

- Vite hanya alat **build-time**. Server hanya menyajikan file statis dari `public/build`.
- Tidak perlu Node/npm di InfinityFree.
- Setiap kali Blade/CSS/JS berubah: `npm run build` lokal, lalu upload ulang `public/build`.
- Jangan pernah upload `node_modules`, `public/hot`, atau `.vite` dev cache.
- `vite.config.js` **tidak perlu diubah** selama aplikasi di root domain dan ada `.htaccess`
  yang mengarahkan request ke `public/`.

## Struktur di htdocs

```text
htdocs/
├── app/
├── bootstrap/
├── config/
├── database/
├── lang/
├── public/
│   ├── .htaccess
│   ├── index.php
│   └── build/            <- hasil npm run build
├── resources/
├── routes/
├── storage/
├── vendor/
├── .env
├── .htaccess             <- rewrite ke public/
├── artisan
├── composer.json
└── composer.lock
```

## Langkah deploy

### 1. Siapkan di lokal (Windows PowerShell)

```powershell
composer install --no-dev --optimize-autoloader
npm ci
npm run build

# WAJIB: buang penanda dev server
Remove-Item public/hot -Force -ErrorAction SilentlyContinue

# Bersihkan cache lokal agar tidak ikut ter-zip
php artisan optimize:clear
```

Catatan:

- `composer install --no-dev` menghapus Pest/Pail/Pint dari `vendor`. Untuk coding lagi,
  jalankan `composer install` setelah deploy.
- `optimize:clear` mengosongkan `bootstrap/cache` dan `storage/framework/views`. Jangan upload
  cache hasil `config:cache`/`route:cache` dari lokal.
- Verifikasi:

```powershell
Test-Path public/build/manifest.json          # True
(Get-ChildItem public/build/assets).Count     # sekitar 20+ file
```

### 2. Siapkan `.env` produksi

Edit `.env` **sebelum** zip (atau setelah ekstrak di server):

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com

APP_KEY=base64:...            # copy dari .env lokal, jangan generate ulang

DB_CONNECTION=mysql
DB_HOST=sqlXXX.infinityfree.com   # dari panel InfinityFree, BUKAN localhost
DB_PORT=3306
DB_DATABASE=if0_xxxxxxx_nama_db
DB_USERNAME=if0_xxxxxxx
DB_PASSWORD=password_db

CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
LOG_CHANNEL=daily
LOG_LEVEL=error
```

Penting: proyek ini sebelumnya memakai `CACHE_DRIVER=file`, padahal Laravel 12 membaca
`CACHE_STORE`. Tanpa `CACHE_STORE=file`, default-nya `database` dan aplikasi akan meminta tabel
`cache`. Sudah diperbaiki di `.env` dan `.env.example`.

### 3. Zip

```powershell
Compress-Archive -Force -DestinationPath ..\deploy-infinityfree.zip -Path @(
  'app','bootstrap','config','database','lang','public','resources','routes','storage','vendor',
  'artisan','composer.json','composer.lock','.env'
)
```

- `node_modules`, `tests`, `.git` tidak perlu.
- `.env` harus ikut; file titik sering tersembunyi di File Manager/FTP.
- Jika zip terlalu besar untuk File Manager, upload lewat FTP (FileZilla) atau upload bertahap.

### 4. Upload dan ekstrak

Upload zip ke `htdocs`, ekstrak di sana. Hasil akhirnya harus `htdocs/app`, `htdocs/public`, dst.
Jangan menaruh project di luar `htdocs` — InfinityFree tidak mengizinkannya.

### 5. Buat `htdocs/.htaccess`

File ini berada **di luar** `public`, isinya:

```apache
RewriteEngine On
RewriteCond %{REQUEST_URI} !^/public/
RewriteRule ^(.*)$ /public/$1 [L]
```

Fungsinya:

- `/` dan `/login` diarahkan internal ke `public/`.
- `/build/assets/app-xxx.css` diarahkan ke `public/build/assets/...`, jadi asset Vite tetap 200.
- `/.env`, `/storage/logs/laravel.log`, `/vendor/...` diarahkan ke `public/...` yang tidak ada,
  sehingga 404 — bukan bocor.

Jangan ubah `public/.htaccess` bawaan Laravel.

Jika memakai upload file ke disk `public` (proyek ini tidak), tambahkan **sebelum** catch-all:

```apache
RewriteRule ^storage/(.*)$ /storage/app/public/$1 [END]
```

Karena InfinityFree tidak mendukung symlink, `php artisan storage:link` tidak bisa dipakai.

### 6. Permission

Pastikan folder berikut bisa ditulis:

```text
storage/
storage/app/
storage/framework/
storage/framework/cache/
storage/framework/sessions/
storage/framework/views/
storage/logs/
bootstrap/cache/
```

Biasanya hasil ekstrak zip sudah benar. Jika 500, set folder ke `755` (atau `775`) dan file ke
`644` lewat File Manager.

### 7. Database

Tidak ada `php artisan` di server. Buat database di panel InfinityFree, lalu:

- ekspor database lokal dari phpMyAdmin, dan
- impor file `.sql` itu ke phpMyAdmin InfinityFree.

Jangan lupa `DB_HOST` memakai hostname dari panel, bukan `localhost`.

### 8. Verifikasi

1. Buka halaman, lalu **View Source**: tidak boleh ada `localhost:5173`.
   Yang benar: `/build/assets/app-xxxxxxxx.css` dan `/build/assets/app-xxxxxxxx.js`.
2. Buka langsung `https://domain-anda.com/build/assets/app-xxxxxxxx.css` → harus 200.
3. Cek `storage/logs/laravel.log` jika ada error 500.
4. Lakukan hard refresh (Ctrl+F5) untuk membuang cache browser.

## Troubleshooting

| Gejala | Penyebab | Perbaikan |
|---|---|---|
| HTML berisi `localhost:5173` | `public/hot` ter-upload | Hapus `htdocs/public/hot` |
| `Vite manifest not found at .../public/build/manifest.json` | `public/build` tidak ikut ter-upload | Upload seluruh `public/build` |
| CSS/JS 404 | Tidak ada rewrite root ke `public/` | Buat `htdocs/.htaccess` di atas |
| Halaman tanpa style | Hanya `manifest.json` yang di-upload, folder `assets` tertinggal | Upload `public/build/assets` juga |
| Class Tailwind baru tidak muncul | Build lama | `npm run build`, upload ulang `public/build` |
| 500 setelah login | `storage`/`bootstrap/cache` tidak writable, atau `APP_KEY` kosong | Set permission dan `APP_KEY` |
| File PHP "hilang" setelah upload | InfinityFree menolak file PHP > 1 MB secara diam-diam | `composer dump-autoload --no-dev --optimize=false` |
| Error koneksi DB | `DB_HOST` masih `127.0.0.1` | Pakai hostname dari panel InfinityFree |

## Batasan InfinityFree (free)

- Tidak ada SSH/terminal, jadi tidak ada `php artisan` di server.
- Tidak ada cron/scheduler, queue worker, WebSocket.
- Tidak ada symlink (`storage:link`).
- Outbound hanya port 80, 443, 587.
- Ada batas CPU, memori, dan jumlah file/inode; `vendor` ribuan file bisa mendekati batas.
- Email memakai SMTP eksternal; `mail()` tidak tersedia.

Untuk aplikasi ini, konfigurasi `sync` queue, session/cache file, dan tanpa upload public disk
sudah cocok dengan batasan tersebut.
