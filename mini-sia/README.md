# Mini SIA (latihan UAS PWL)

Laravel 12 + SQLite. Mencakup: migration + FK, model relasi, seeder (Dataset_PWL), CRUD resource + validasi,
Blade inheritance, JSON API (`/api/jadwal`, `/api/krs/{nim}`), halaman `/jadwal` yang `fetch` ke API, Dockerfile, test.

## Jalankan
```
composer install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite        # Windows: New-Item database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve                     # http://127.0.0.1:8000
php artisan test
```
Ganti ke MySQL: ubah blok `DB_*` di `.env` (lihat `.env.production.example`), lalu `php artisan config:clear`.

## Peta latihan
| Materi | File |
|---|---|
| Migration, FK, urutan induk→anak | `database/migrations/2026_01_01_000001_create_sia_tables.php` |
| Model, PK non-standar, relasi | `app/Models/*` |
| Seeder | `database/seeders/SiaSeeder.php` |
| Resource controller, validasi | `app/Http/Controllers/MatakuliahController.php` |
| Blade extends/section/forelse/@csrf/@method | `resources/views/layouts`, `matakuliah/*` |
| API Resource, eager loading | `app/Http/Controllers/Api/SiaController.php`, `Resources/JadwalResource.php` |
| 13 Frontend integration | `resources/views/jadwal.blade.php` |
| 14 Deployment | `Dockerfile`, `.env.production.example` |

## Tantangan mandiri
1. Tambah CRUD `Dosen` (`make:model Dosen -mcr` sudah ada modelnya; buat controller+view+route).
2. Buat endpoint `GET /api/mahasiswa/{nim}/ipk` (bobot A=4, A-=3.7, B+=3.3, ...).
3. Tambah Breeze + `RoleMiddleware` (lihat `../Rangkuman/04-Autentikasi-Breeze.md`).
4. Tambah kolom pencarian di `/jadwal` (filter di JS) lalu pindahkan ke query string `?hari=Senin` di API.
