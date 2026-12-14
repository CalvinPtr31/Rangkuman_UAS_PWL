# 3. Model, Migration, Seeder, Factory
- Buat sekaligus: `php artisan make:model Product -mcr` (model+migration+controller resource). Mulai dari **tabel induk**.
- Nama model singular (Product), tabel plural (products).
- Migration: `$table->id()`, `string('nama', 100)`, `integer`, `date`, `timestamps()`, `foreign('kodeMk')->references('kodeMk')->on('matakuliahs')->cascadeOnUpdate()->cascadeOnDelete()`.
- Perintah: `migrate`, `migrate:status`, `migrate:rollback`, `migrate:fresh`, `migrate:fresh --seed`, `make:migration add_x_to_t_table --table=t`.
- Model PK non-standar:
```php
protected $table = 'dosens';
protected $primaryKey = 'nik';
public $incrementing = false;      // PK bukan auto-increment
protected $keyType = 'string';
protected $fillable = ['nik','namaDosen'];   // kolom yg boleh mass-assign
public $timestamps = true;
```
- Relasi: `belongsTo(Matakuliah::class, 'kodeMk', 'kodeMk')` (FK, owner key), `hasMany(Jadwal::class, 'nik', 'nik')`.
- **Eager loading**: `Jadwal::with(['matakuliah','dosen'])->get()` → ambil relasi sekaligus (hindari N+1). Nested: `with('jadwal.matakuliah')`.
- Factory: `make:factory MahasiswaFactory --model=Mahasiswa`; `definition()` return array faker. Kolom `id()` jangan diisi; FK non-PK ambil nilai kolom (`->kodeMk`).
- Seeder: `make:seeder X`; `Mahasiswa::factory()->count(10)->create()`; jalankan `php artisan db:seed --class=X` atau daftarkan di `DatabaseSeeder` (`$this->call([...])`). Induk dulu, anak kemudian.
