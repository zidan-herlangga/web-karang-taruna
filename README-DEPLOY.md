# Panduan Deploy Produksi — Website UKKT 001

Panduan membawa proyek dari mode development (Windows/XAMPP) ke server hosting.

---

## 1. Persiapan di Komputer Lokal

```bash
# Instal dependensi & build aset CSS/JS versi produksi
composer install
npm install
npm run build
```

Hasil `npm run build` ada di folder `public/build/` — **folder ini wajib ikut di-upload**.

## 2. Siapkan `.env` Produksi

Salin `.env`, ubah nilai-nilai berikut:

```env
APP_ENV=production          # jangan "local"
APP_DEBUG=false             # WAJIB false — debug page bisa bocorkan isi .env
APP_URL=https://domainanda.org

LOG_CHANNEL=daily           # log per-hari, lebih aman dilihat di hosting
SESSION_SECURE_COOKIE=true  # cookie hanya lewat HTTPS
```

> `APP_KEY` yang sudah ada boleh dipakai. Jangan ganti di tengah pemakaian — data terenkripsi (termasuk honeypot) jadi tidak terbaca.

## 3. Upload ke Hosting

### Shared hosting (cPanel)

1. Upload seluruh isi proyek ke luar folder `public_html`
   (misal: `/home/user/web-kartar`), atau upload ke subfolder dan arahkan.
2. Arahkan **Document Root** domain/subdomain ke `.../web-kartar/public`
   — bukan folder proyek! Ini kunci utama agar `.env`, `database.sqlite`,
   dan `vendor/` tidak bisa diakses browser.
3. Pastikan folder `public/storage` ikut ter-upload (folder nyata, bukan symlink).
   Aplikasi ini menulis upload langsung ke `public/storage/` (mis. `public/storage/members/`)
   sehingga **tidak butuh** `php artisan storage:link` dan tidak bermasalah di host tanpa SSH
   seperti InfinityFree. Jika sebelumnya sudah ada file di `storage/app/public/`,
   pindahkan isinya ke `public/storage/` (sekali saja, via FTP/File Manager).
4. Pastikan folder berikut writable oleh PHP:
   - `public/storage` (tempat file upload — dibuat otomatis, tapi pastikan bisa ditulis)
   - `storage/` (dan isinya)
   - `bootstrap/cache/`
   - `database/` (karena SQLite ditulis di sini)

### VPS (Nginx/Apache)

- Root server block: `root /var/www/web-kartar/public;`
- PHP-FPM ≥ 8.2 dengan ekstensi: `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `gd`.
- Blokir file sensitif (jika document root salah arah, minimal ini menyelamatkan):

```nginx
location ~ /\.(?!well-known) { deny all; }
location ~* \.(env|sqlite|sh|log)$ { deny all; }
```

```apache
<FilesMatch "\.(env|sqlite|log|sh)$">
  Require all denied
</FilesMatch>
```

## 4. Aktifkan HTTPS

Wajib untuk keamanan sesi login admin:

- Shared hosting: aktifkan SSL gratis (AutoSSL/Let's Encrypt) di cPanel.
- VPS: `certbot --nginx`.

Setelah aktif, pastikan `APP_URL` memakai `https://`.

## 5. Optimasi Server (sekali setelah upload)

```bash
php artisan config:cache     # cache konfigurasi
php artisan route:cache      # cache rute
php artisan view:cache       # pra-kompilasi blade
php artisan event:cache
```

> Setiap kali `.env` diubah → jalankan ulang `php artisan config:cache`.

## 6. Checklist Keamanan Sebelum Live

- [ ] `APP_DEBUG=false` — halaman error tidak menampilkan stack trace
- [ ] Document root mengarah ke `public/`
- [ ] Akses `https://domain/.env` dan `https://domain/database/database.sqlite` = 403/404
- [ ] HTTPS aktif dan dipaksa redirect dari http
- [ ] Ganti password semua akun admin dari default (`password`) via menu Akun Saya
- [ ] Nonaktif/hapus akun demo yang tidak terpakai (menu Kelola Akun)
- [ ] Permission folder: `storage`, `bootstrap/cache`, `database` hanya writable oleh user web
- [ ] Header keamanan aktif (sudah otomatis via middleware) — cek di https://securityheaders.com

Fitur keamanan bawaan aplikasi ini:

| Ancaman | Perlindungan |
|---|---|
| SQL Injection | Eloquent ORM (prepared statement), tanpa raw query |
| XSS | Escape otomatis Blade + sanitasi rich-text artikel/surat saat disimpan |
| Spam bot form | Honeypot field + time-trap 3 detik |
| Brute force login | Throttle 6 percobaan/menit |
| CSRF | Token `@csrf` di semua form |
| Klik-jacking | Header `X-Frame-Options: SAMEORIGIN` |

## 7. Backup Rutin

Database memakai SQLite — backup semudah menyalin satu file:

```bash
cp database/database.sqlite backup/db-$(date +%F).sqlite
```

- Jadwalkan mingguan (cron: `0 2 * * 0 ...`).
- Sertakan juga folder `storage/app/public/` (foto galeri, kop surat).
- Simpan salinan di luar server (Google Drive/cloud lain).

## 8. Pembaruan Berkala

```bash
composer install --no-dev        # setelah pull/upload kode baru
npm run build
php artisan migrate --force      # terapkan migrasi baru (aman)
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

Cek kerentanan paket secara berkala:

```bash
composer audit
npm audit
```

Saat maintenance besar, aktifkan halaman maintenance:

```bash
php artisan down --secret="rahasia-kita"   # akses via /rahasia-kita untuk tetap masuk
php artisan up                              # setelah selesai
```

---

**Mode development** tetap seperti biasa: `php artisan serve` + `npm run dev`.
