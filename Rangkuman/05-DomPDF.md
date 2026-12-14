# 5. Cetak PDF (barryvdh/laravel-dompdf)
- DomPDF = library PHP ubah **HTML+CSS → PDF**. Paket Laravel: `barryvdh/laravel-dompdf` (facade `Pdf`).
- Instal: `composer require barryvdh/laravel-dompdf`. Auto-discovery, tidak perlu daftar provider. Opsional: `php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"` → `config/dompdf.php`.
- Alur: route → controller ambil data → view Blade khusus PDF → `Pdf::loadView()` → `stream()`/`download()`.

```php
use Barryvdh\DomPDF\Facade\Pdf;

public function cetak() {
    $data = Mahasiswa::all();
    $pdf = Pdf::loadView('mahasiswa.pdf', compact('data'))
              ->setPaper('a4', 'portrait');     // 'landscape' untuk melebar
    return $pdf->stream('mahasiswa.pdf');        // tampil di browser
    // return $pdf->download('mahasiswa.pdf');   // langsung unduh
}
// web.php (taruh SEBELUM Route::resource agar tidak ditangkap {id}):
Route::get('/mahasiswa/cetak', [MahasiswaController::class, 'cetak'])->name('mahasiswa.cetak');
```
- Cetak satu data: `Pdf::loadView('krs.pdf', ['mhs' => $mhs, 'krs' => $krs])`.
- Tombol di view: `<a href="{{ route('mahasiswa.cetak') }}" target="_blank">Cetak PDF</a>`.
- Simpan ke disk: `Storage::put('laporan/x.pdf', $pdf->output());`.

View PDF (`resources/views/mahasiswa/pdf.blade.php`): HTML penuh, **bukan** `@extends` layout app.
```blade
<!DOCTYPE html>
<html><head>
<style>
  body { font-family: sans-serif; font-size: 12px; }
  table { width: 100%; border-collapse: collapse; }
  th, td { border: 1px solid #000; padding: 4px; }
  .page-break { page-break-after: always; }
</style></head>
<body>
  <h3 style="text-align:center">Daftar Mahasiswa</h3>
  <table>
    <tr><th>No</th><th>NIM</th><th>Nama</th></tr>
    @foreach($data as $i => $m)
      <tr><td>{{ $i+1 }}</td><td>{{ $m->nim }}</td><td>{{ $m->nama }}</td></tr>
    @endforeach
  </table>
</body></html>
```
- Gambar/logo: pakai `public_path('logo.png')` (path file), bukan `asset()`; atau base64. Gambar remote butuh `enable_remote=true`.
- Dukungan CSS terbatas (CSS 2.1 + sedikit CSS3): **tanpa Flexbox/Grid**, tanpa Tailwind/Vite/@vite. Pakai `<table>`, inline/`<style>` di view, `float`.
- Font default DejaVu Sans (support Unicode); pakai `sans-serif`/`DejaVu Sans` agar karakter tidak jadi `?`.
- Ganti page: `page-break-after: always`.
- Opsi: `Pdf::loadView(...)->setOption(['isRemoteEnabled' => true])`, `->setPaper('a4','landscape')`.

Jebakan:
- Route `/cetak` setelah `resource` → dianggap `{id}` → 404/error.
- Pakai `@extends('layouts.app')`/`@vite` di view PDF → CSS rusak/error.
- `asset('img/x.png')` → gambar tidak muncul; pakai `public_path()`.
- Layout flex/grid berantakan → ganti tabel.
- Lupa `use Barryvdh\DomPDF\Facade\Pdf;` → "Class Pdf not found".
- Data besar → memori habis; paginasi/`chunk` atau naikkan `memory_limit`.
- Output ada spasi/echo sebelum `stream()` → PDF korup.
