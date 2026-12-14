# 14. Application Deployment
Memindahkan aplikasi dari laptop ke server yang bisa diakses publik.

## Checklist pra-deploy
1. Kode di Git (`.env`, `vendor/`, `node_modules/` di `.gitignore`).
2. Test lulus: `php artisan test`.
3. `npm run build` (aset Vite).
4. Siapkan `.env` produksi (contoh: `mini-sia/.env.production.example`).

## `.env` produksi (paling sering keluar di ujian)
- `APP_ENV=production`, **`APP_DEBUG=false`** (debug true membocorkan stack trace, path, kredensial).
- `APP_KEY` wajib ada: `php artisan key:generate --show`. Jangan ganti setelah ada data terenkripsi/sesi.
- DB: host/user/password produksi, user DB hak terbatas (bukan root).
- `APP_URL` sesuai domain. `.env` tidak boleh ikut commit & tidak boleh bisa diakses web.

## Langkah di server (VPS Linux / shared hosting)
```
git clone <repo> && cd app
composer install --no-dev --optimize-autoloader
cp .env.production.example .env && php artisan key:generate
php artisan migrate --force          # --force wajib di produksi (tanpa prompt)
php artisan storage:link             # jika ada upload
php artisan config:cache && php artisan route:cache && php artisan view:cache
chown -R www-data:www-data storage bootstrap/cache && chmod -R 775 storage bootstrap/cache
```
- **Document root = `public/`**, bukan root proyek (supaya `.env`, `app/` tidak terakses). Shared hosting: isi `public/` ke `public_html`, sisanya satu tingkat di atas, ubah path di `index.php`.
- Setelah ubah `.env`/config di produksi: `php artisan config:clear` lalu cache ulang. `config:cache` membuat `env()` di luar file config mengembalikan null → pakai `config()`.
- Update versi: `git pull` → `composer install --no-dev` → `migrate --force` → cache ulang. (`php artisan down` / `up` untuk maintenance.)

## Web server (Nginx + PHP-FPM)
```nginx
server {
  listen 80; server_name sia.example.com;
  root /var/www/app/public; index index.php;
  location / { try_files $uri $uri/ /index.php?$query_string; }
  location ~ \.php$ { include fastcgi_params; fastcgi_pass unix:/run/php/php8.2-fpm.sock;
                      fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name; }
  location ~ /\.(?!well-known) { deny all; }
}
```
HTTPS: Let's Encrypt (`certbot --nginx`). Apache: aktifkan `mod_rewrite`, `AllowOverride All` (pakai `.htaccess` di `public/`).

## Docker
`mini-sia/Dockerfile` (multi-stage: composer install → image php:8.2-cli).
```
docker build -t mini-sia .
docker run -p 8000:8000 --env-file .env mini-sia
```
- Image tidak membawa `.env` (lihat `.dockerignore`); suntik lewat `--env-file`/secret. Data DB di container terpisah (volume), jangan di dalam image.

## Hal lain
- Queue worker (`queue:work` + Supervisor), scheduler (cron `* * * * * php artisan schedule:run`), log (`storage/logs`, `LOG_LEVEL=error`).
- CI/CD: GitHub Actions → test → deploy via SSH. Backup DB rutin.
- Platform: shared hosting (murah, terbatas), VPS (bebas, kelola sendiri), PaaS (Railway/Render/Fly: push repo, set env), Laravel Forge.
- Error umum: 500 (cek `storage/logs/laravel.log`, izin folder `storage`), "No application encryption key" (APP_KEY kosong), 404 semua route selain `/` (rewrite/document root salah), "Vite manifest not found" (lupa build), halaman lama tampil (cache belum dibersihkan: `optimize:clear`).
