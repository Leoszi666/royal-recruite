# Deployment — Hostinger Premium

Panduan men-deploy Royal Recruite ke shared hosting Hostinger (paket Premium:
LiteSpeed, PHP 8.3–8.5, SSH aktif, MySQL + SQLite tersedia).

---

## 0. Hasil audit kompatibilitas

| Aspek | Status | Catatan |
| --- | --- | --- |
| PHP | ✅ | `composer.json` butuh `^8.3` — pilih PHP **8.3 / 8.4 / 8.5** di hPanel |
| Laravel 13 | ✅ | Tanpa ekstensi eksotis; ekstensi standar hPanel (pdo_mysql/pdo_sqlite, mbstring, fileinfo, ctype, openssl) cukup |
| Database | ✅ | Migrasi 100% portabel SQLite ↔ MySQL (tanpa SQL spesifik-vendor) |
| Queue | ✅ | **Tidak ada job yang di-dispatch** — tidak butuh worker/cron. `QUEUE_CONNECTION=database` aman |
| Mail | ✅ | Aplikasi tidak mengirim email — tidak perlu konfigurasi SMTP |
| Session/cache | ✅ | Driver `database` — ikut berpindah ke MySQL/SQLite tanpa setup ekstra |
| Upload file | ✅ | `Storage::disk('public')` (avatar, ttd, bukti bayar, STNK) — butuh symlink `public/storage` (langkah 6) |
| Aset frontend | ⚠️ | `public/build` tidak di-commit — **build di lokal lalu upload** (langkah 7) |
| Font & ikon | ✅ | Google Fonts + Material Symbols via CDN — tidak perlu file lokal |
| HTTPS | ✅ | `AppServiceProvider` memaksa `https` saat `APP_ENV=production` |
| Root `.htaccess` | ✅ | Sudah disediakan di root repo — untuk docroot `public_html` (lihat langkah 3) |

Kesimpulan: **tidak ada code change yang menghalangi deployment** — yang perlu disiapkan hanya konfigurasi server.

---

## 1. Siapkan database di hPanel

Pilih salah satu:

**Opsi A — MySQL (disarankan untuk demo di Hostinger):**
1. hPanel → **Databases → MySQL Databases** → buat database & user baru.
2. Catat: `DB_HOST=localhost` (atau host yang tampil), `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

**Opsi B — SQLite (paling sederhana):**
- Tidak perlu setup apa pun; file dibuat otomatis di `database/database.sqlite`.

## 2. Upload kode

Via SSH (Premium mendukung) atau File Manager:

```sh
# via git (disarankan)
git clone https://github.com/Leoszi666/royal-recruite.git ~/royal-recruite
cd ~/royal-recruite
```

Atau upload ZIP proyek (tanpa `node_modules`, `vendor`) lalu ekstrak di home directory —
**di luar** `public_html` bila memungkinkan.

## 3. Arahkan docroot

- **Subdomain/domain tambahan:** hPanel → Domains → ubah *document root* langsung ke
  `~/royal-recruite/public`. Selesai — lewati langkah ini.
- **Domain utama (`public_html`):** isi `public_html` dengan isi folder `public` (`.htaccess`,
  `index.php`, aset) dan sesuaikan 2 baris di `index.php` agar menunjuk path absolut aplikasi:

```php
require __DIR__.'/../royal-recruite/vendor/autoload.php';   // sesuaikan path
$app = require_once __DIR__.'/../royal-recruite/bootstrap/app.php';
```

Alternatif tanpa menyentuh `index.php`: copy root `.htaccess` (sudah ada di repo) —
semua request diteruskan ke `public/` dan file sensitif (`.env`, `composer.*`) diblokir.

## 4. Konfigurasi `.env`

```sh
cp .env.example .env
php artisan key:generate
```

Nilai yang wajib diubah untuk produksi:

```env
APP_ENV=production
APP_DEBUG=false          # jangan pernah true di hosting
APP_URL=https://domain-anda.com
LOG_LEVEL=warning

# Opsi A (MySQL Hostinger):
DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=u123456_royal
DB_USERNAME=u123456_rider
DB_PASSWORD=****************

# Opsi B (SQLite): biarkan DB_CONNECTION=sqlite
```

## 5. Install dependencies

```sh
composer install --no-dev --optimize-autoloader
```

## 6. Struktur storage & permission

```sh
php artisan storage:link          # symlink public/storage → storage/app/public
chmod -R 775 storage bootstrap/cache
```

> Bila symlink gagal (sebagian shared host membatasinya), salin manual:
> `cp -R storage/app/public/* public/storage/` setelah membuat folder `public/storage`.

## 7. Aset frontend

`public/build` tidak ada di git. **Build di komputer lokal** lalu upload hasilnya:

```sh
npm ci && npm run build           # di lokal
# upload folder public/build ke server (SFTP / File Manager)
```

## 8. Migrasi + data demo

```sh
php artisan migrate --force --seed
php artisan optimize              # cache config + route + view
```

Seeder mengisi semua yang dibutuhkan demo:
- 6 chapter (Bandung, Jakarta, Yogyakarta, Surabaya, Bali, Makassar)
- Akun **admin** `admin@royalrecruite.id` / `password` — **ganti passwordnya sebelum demo!**
- ±24 rider contoh lengkap dengan kartu, hierarki ketua/wakil per chapter
- Rider demo **Candra Dwiputra** (`candra@royalrecruite.id` / `password`) — state
  "menunggu verifikasi pembayaran" untuk mendemokan panel approval admin
- Agenda rides, pengumuman, dan 4 diskusi forum dengan vote

## 9. Cek kesehatan

| Cek | Cara |
| --- | --- |
| Aplikasi hidup | buka `https://domain-anda.com/up` (endpoint health bawaan) |
| Halaman utama | `/` — landing + peta chapter |
| Login admin | `/login` → panel `/admin/approvals` |
| Upload berfungsi | unggah avatar di Kelola Kartu — file masuk `storage/app/public/avatars` |
| Error log | hPanel → Files → `storage/logs/laravel.log` |

## 10. Update berikutnya

```sh
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear && php artisan optimize
```

---

## Pitfall Hostinger

- **`public/storage` 404** → symlink gagal; pakai opsi salin manual di langkah 6.
- **Blank page / 500 setelah deploy** → biasanya `APP_DEBUG=true` menyembunyikan error;
  sementara set true untuk diagnosis lalu kembalikan `false`.
- **Upload dibatasi** → default PHP shared hosting `upload_max_filesize=2M`–`8M`;
  bukti bayar/avatar berukuran kecil — aman. Bisa dinaikkan via hPanel → PHP Config.
- **Jangan jalankan `npm` di server** — node tidak tersedia default; build lokal sudah cukup.
- **Jangan commit `.env`** produksi (sudah dicegah `.gitignore`).
