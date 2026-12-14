# Setup awal - UAS Latihan PWL (Perpustakaan Mini)

Kerangka Laravel 12 kosong. Kerjakan sesuai `../Soal-UAS-Latihan.pdf`, ikuti `../Guide-Pengerjaan.pdf`.

```
composer install                                  # jika folder vendor belum ada
cp .env.example .env && php artisan key:generate  # jika .env belum ada
php artisan serve
```
Database: bawaan SQLite (`database/database.sqlite`, siap pakai). Untuk soal "db_[NIM]" pakai MySQL:
buat database `db_[nim]` di phpMyAdmin, ubah blok `DB_*` di `.env`, lalu `php artisan config:clear`.

Sudah ada: `routes/api.php` aktif (`install:api`), session/cache = file, tanpa model User/auth.
Belum ada (kamu kerjakan): migration, model, factory, seeder, controller, view, API, Dockerfile.
