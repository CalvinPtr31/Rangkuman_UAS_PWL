# Cheatsheet & Jebakan
```
composer create-project laravel/laravel:^10.0 app     # atau ^11/^12 sesuai soal
php artisan make:model X -mcr | make:seeder | make:factory X --model=X | make:middleware | make:resource
php artisan migrate | migrate:fresh --seed | route:list | config:clear | optimize:clear | db:seed --class=X
php artisan serve | test
composer require barryvdh/laravel-dompdf              # PDF: Pdf::loadView('v',$data)->stream()
```
Urutan CRUD: DB+.env → model -mcr (induk dulu) → isi migration → migrate → $fillable → Route::resource → controller → layout → view → serve.

Jebakan:
- Lupa `@csrf` → 419. Lupa `@method('PUT')` → 405.
- Lupa import controller di web.php → "Class not found".
- Tabel anak dimigrate sebelum induk → FK error.
- PK string tapi lupa `$incrementing=false`/`$keyType='string'`.
- Kolom tidak ada di `$fillable` → tidak tersimpan (MassAssignmentException/diam).
- `.env` berubah tapi tidak terbaca → `config:clear`.
- `fetch` tidak error pada 404/500 → cek `r.ok`.
- Produksi: `APP_DEBUG=false`, `migrate --force`, root = `public/`.
