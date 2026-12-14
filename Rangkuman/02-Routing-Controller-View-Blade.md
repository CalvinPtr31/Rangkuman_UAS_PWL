# 2. Routing, Controller, View, Blade
## Routing (`routes/web.php`)
```php
use App\Http\Controllers\PageController;   // wajib import
Route::get('/form', [PageController::class, 'form']);   // tampilkan form
Route::post('/home', [PageController::class, 'home']);  // terima isi form
Route::get('/mk/{kode}', [PageController::class, 'show']); // parameter route
Route::resource('products', ProductController::class);  // 7 route CRUD
```
- Resource: index, create, store, show, edit, update, destroy. Cek: `php artisan route:list`.
- Form HTML: `method="post"` + `@csrf`. Update/delete: `@csrf @method('PUT')` / `@method('DELETE')` (HTML hanya GET/POST).
- Kirim data ke view: `return view('x', compact('data'))` atau `view('x', ['data' => $data])` atau `->with(...)`.
- Ambil input: `$request->input('nama')`, validasi: `$request->validate([...])`; error tampil via `$errors`, nilai lama `old('field')`.
## Blade
```blade
{{ $nama }}            {{-- di-escape (aman dari XSS) --}}
{!! $html !!}          {{-- tanpa escape, hati-hati --}}
@if() @elseif @else @endif
@foreach($xs as $x) ... @endforeach
@forelse($xs as $x) ... @empty ... @endforelse
```
- **Template inheritance**: layout `@yield('title')`, `@yield('content')`, `@include('partials.header')`; halaman anak `@extends('layouts.app')`, `@section('content') ... @endsection`.
- Bootstrap grid: 12 kolom (`container`, `row`, `col-md-4`). Partial = header/footer/sidebar terpisah.
