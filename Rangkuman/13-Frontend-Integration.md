# 13. Frontend Integration
Menghubungkan backend Laravel dengan UI yang memuat data lewat HTTP (JSON), bukan hanya Blade server-render.

## Dua pendekatan
| | Blade (server-side) | API + JS (client-side) |
|---|---|---|
| Render | server menghasilkan HTML | browser render dari JSON |
| Cocok | CRUD biasa, SEO | halaman dinamis, SPA, mobile app |
| Kode | `return view(...)` | `return response()->json(...)` / API Resource |

## Sisi backend (API)
- `routes/api.php` otomatis berprefiks `/api`, tanpa session/CSRF. Aktifkan di Laravel 11+: `php artisan install:api`.
- Return JSON: array/model otomatis jadi JSON. Rapikan bentuk dengan **API Resource**: `make:resource JadwalResource`, lalu `JadwalResource::collection($q)` (dibungkus kunci `data`).
- Pakai `with()` (eager loading) agar tidak N+1. `firstOrFail()` → otomatis 404 JSON.
- Status code: 200 OK, 201 Created, 204 No Content, 401 belum login, 403 dilarang, 404, 422 validasi gagal (Laravel kirim `errors` JSON jika request `Accept: application/json`), 500.
- Validasi di API tetap `$request->validate()`.

## Sisi frontend
```js
const r = await fetch('/api/jadwal', { headers: { Accept: 'application/json' } });
if (!r.ok) throw new Error('HTTP ' + r.status);   // fetch TIDAK melempar error utk 4xx/5xx
const { data } = await r.json();
```
- Kirim data (POST dari JS ke route **web**) butuh CSRF: `<meta name="csrf-token" content="{{ csrf_token() }}">` lalu header `X-CSRF-TOKEN`. Route `api` tidak butuh CSRF tapi butuh token (Sanctum) bila diproteksi.
```js
fetch('/matakuliah', { method:'POST',
  headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content},
  body: JSON.stringify({kodeMk:'MK009', namaMk:'Jaringan', sks:3}) });
```
- **XSS**: jangan `innerHTML` dengan data mentah; escape dulu atau pakai `textContent` (lihat `jadwal.blade.php`). Blade `{{ }}` sudah escape, `{!! !!}` tidak.
- Axios (sudah ada di Breeze): `axios.get('/api/jadwal').then(r => r.data)`; otomatis kirim CSRF cookie.

## Vite (aset frontend)
- `vite.config.js` memakai `laravel-vite-plugin`; entry `resources/css/app.css`, `resources/js/app.js`.
- Di Blade: `@vite(['resources/css/app.css','resources/js/app.js'])`.
- Dev: `npm run dev` (hot reload). Produksi: `npm run build` → hasil di `public/build` (wajib dijalankan sebelum deploy, kalau tidak halaman error "Vite manifest not found").
- Alternatif ringan: CDN (Bootstrap/Alpine) seperti di mini-sia.

## CORS
Hanya perlu bila frontend beda origin (mis. React di :5173, API di :8000). Atur `config/cors.php` (`paths`, `allowed_origins`). Satu domain (Blade + fetch) tidak perlu CORS.

## Autentikasi API
- Web (Breeze): session cookie. SPA same-domain: Sanctum SPA (cookie). Mobile/pihak ketiga: Sanctum **token** (`HasApiTokens`, `$user->createToken('x')->plainTextToken`, header `Authorization: Bearer ...`, route `middleware('auth:sanctum')`).

## Latihan di mini-sia
`/jadwal` mem-fetch `/api/jadwal`; coba `/api/krs/72240001`. Test: `tests/Feature/SiaTest.php`.
