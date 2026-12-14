# 4. Autentikasi & Autorisasi (Breeze)
- Breeze = **scaffolding** autentikasi (menulis controller, route, view ke proyek). Autentikasi = siapa kamu; **autorisasi** = boleh apa (Gate, Policy, Middleware).
- Instal: `composer require laravel/breeze --dev` → `php artisan breeze:install` (pilih Blade with Alpine) → `npm install && npm run dev` → `php artisan migrate`.
- Tambah kolom: `make:migration add_nim_role_to_users_table` (nim unique nullable + FK ke mahasiswa, role default 'mahasiswa').
- Login pakai NIM: ubah `login.blade.php`, `LoginRequest` (rules + authenticate), redirect per role di `AuthenticatedSessionController@store`.
- Middleware role:
```php
// php artisan make:middleware RoleMiddleware
public function handle(Request $request, Closure $next, ...$roles) {
    if ($request->user() && !in_array($request->user()->role, $roles)) abort(403, 'Akses ditolak.');
    return $next($request);
}
// bootstrap/app.php: $middleware->alias(['role' => \App\Http\Middleware\RoleMiddleware::class]);
Route::middleware(['auth','role:dosen'])->group(function () { ... });
Route::middleware(['auth','role:dosen,mahasiswa'])->group(...);   // beberapa role
```
- Sembunyikan menu per role di Blade: `@if(auth()->user()->role == 'dosen') ... @endif`. Sembunyi menu ≠ aman; tetap pasang middleware.
- Data user login: `auth()->user()`; query milik sendiri: `Registrasi::where('nim', auth()->user()->nim)`; simpan session: `session(['noReg' => $x])`.
- Seeder user: `Hash::make($nim)` untuk password.
