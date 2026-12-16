# Panduan Deploy ke Hostinger hPanel

## 1. Persiapan Database di hPanel
1. Login ke **Hostinger hPanel** → **Databases** → **Management**.
2. Buat database MySQL baru (contoh: `u123456789_absen`), username, dan password.
3. Jika sudah punya data lokal, ekspor database lokal `.sql` lalu impor melalui **phpMyAdmin** di hPanel.

## 2. Upload File Aplikasi
1. Kompres folder proyek (kecuali `.git` dan `node_modules`) menjadi `.zip`.
2. Buka **File Manager** di hPanel → masuk ke `public_html/` (atau subfolder domain Anda).
3. Upload dan **Extract** file `.zip`.
4. Pastikan struktur folder `public_html/` berisi `index.php`, `.htaccess`, `app/`, `bootstrap/`, `config/`, `database/`, `public/`, `resources/`, `routes/`, `storage/`, `vendor/`, `rekapAbsen/`, `images/`, `manifest.json`, `sw.js`, `offline.html`.
   - Jika hPanel Anda mengarahkan Document Root langsung ke `public_html/public`, file `public/.htaccess` sudah disiapkan otomatis.

## 3. Konfigurasi `.env`
1. Salin `.env.production.example` menjadi `.env` di root proyek.
2. Sesuaikan nilai berikut:
   - `APP_URL=https://domain-anda.com`
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` sesuai database hPanel.
   - `APP_ENV=production` dan `APP_DEBUG=false`.

## 4. Jalankan Perintah via SSH / Terminal hPanel
Masuk ke **Advanced** → **SSH Access** (atau Terminal di hPanel), lalu jalankan di folder proyek:

```bash
php artisan key:generate --force
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 5. Cek Permission Folder
Pastikan folder berikut memiliki izin tulis (`755` atau `775`):
- `storage/` (dan seluruh subfoldernya)
- `bootstrap/cache/`
- `public/uploads/`

## 6. Verifikasi Fitur Setelah Deploy
- Buka `https://domain-anda.com/` (Landing Page + PWA Install Prompt, wajib HTTPS untuk Service Worker).
- Uji login **Petugas Kelas** (`/loginKelas`), **Wali Kelas** (`/wali`), **Guru BK** (`/bk`), dan **Admin** (`/admin/login`).
- Uji **Rekap Absensi** (`/rekapAbsen`) untuk memastikan koneksi `rekapAbsen/konek.php` membaca `.env` dengan benar.
