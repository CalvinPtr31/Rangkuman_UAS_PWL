<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mini SIA')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">Mini SIA</span>
    <div>
        <a class="text-white me-3" href="{{ route('matakuliah.index') }}">Matakuliah</a>
        <a class="text-white" href="{{ route('jadwal') }}">Jadwal (API)</a>
    </div>
</nav>
<main class="container my-4">
    @if (session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
    @yield('content')
</main>
</body>
</html>
