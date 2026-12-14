# 1. Environment & Arsitektur
- Laravel: framework PHP open source (MIT) berpola **MVC**. Model = data/DB, View = tampilan, Controller = logika penghubung.
- **Composer** = package manager PHP (`composer.json`, folder `vendor/`). **NPM** = package manager JS (Node = runtime JS di luar browser).
- Kebutuhan: PHP (≥ 8.2 untuk Laravel 12), Composer, MySQL (XAMPP/Laragon), Node.js (untuk Vite/Breeze), editor.
- Instal: `composer create-project laravel/laravel:^10.0 nama-app` (versi ikut soal), lalu `php artisan serve`.
- Fitur: routing & reverse routing, Eloquent ORM, migration, Blade, middleware, artisan CLI, queue, testing.
- Struktur penting: `app/Models`, `app/Http/Controllers`, `routes/web.php`, `resources/views`, `database/migrations|seeders|factories`, `.env`, `public/` (document root).
- `.env` untuk konfigurasi lingkungan. Ubah tidak terbaca → `php artisan config:clear`.
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_db
DB_USERNAME=root
DB_PASSWORD=
```
- Buat database kosong dulu (phpMyAdmin / `create database nama_db;`).
