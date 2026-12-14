@extends('layouts.app')
@section('title', 'Jadwal')
@section('content')
<h1 class="h4">Jadwal Kuliah <small class="text-muted">(dimuat via fetch dari /api/jadwal)</small></h1>
<div id="status" class="text-muted">Memuat...</div>
<table class="table table-striped d-none" id="tbl">
    <thead><tr><th>Hari</th><th>Waktu</th><th>Matakuliah</th><th>Grup</th><th>Dosen</th><th>Ruang</th></tr></thead>
    <tbody></tbody>
</table>
<script>
// Frontend integration: browser memanggil API, lalu render ke DOM.
fetch('/api/jadwal', { headers: { Accept: 'application/json' } })
    .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
    .then(({ data }) => {
        const esc = s => String(s).replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';'); // cegah XSS
        document.querySelector('#tbl tbody').innerHTML = data.map(j =>
            `<tr><td>${esc(j.hari)}</td><td>${esc(j.waktu)}</td><td>${esc(j.matakuliah)}</td><td>${esc(j.grup)}</td><td>${esc(j.dosen)}</td><td>${esc(j.ruang)}</td></tr>`).join('');
        document.getElementById('tbl').classList.remove('d-none');
        document.getElementById('status').remove();
    })
    .catch(e => document.getElementById('status').textContent = 'Gagal memuat: ' + e.message);
</script>
@endsection
