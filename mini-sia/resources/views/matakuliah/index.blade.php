@extends('layouts.app')
@section('title', 'Matakuliah')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4">Daftar Matakuliah</h1>
    <a href="{{ route('matakuliah.create') }}" class="btn btn-primary">Tambah</a>
</div>
<table class="table table-striped">
    <tr><th>Kode</th><th>Nama</th><th>SKS</th><th></th></tr>
    @forelse ($items as $m)
        <tr>
            <td>{{ $m->kodeMk }}</td><td>{{ $m->namaMk }}</td><td>{{ $m->sks }}</td>
            <td class="d-flex gap-2">
                <a href="{{ route('matakuliah.edit', $m) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('matakuliah.destroy', $m) }}" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4">Data kosong</td></tr>
    @endforelse
</table>
@endsection
