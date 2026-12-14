@extends('layouts.app')
@section('title', 'Form Matakuliah')
@section('content')
@php $edit = $item->exists; @endphp
<h1 class="h4">{{ $edit ? 'Edit' : 'Tambah' }} Matakuliah</h1>
@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
<form method="POST" action="{{ $edit ? route('matakuliah.update', $item) : route('matakuliah.store') }}">
    @csrf
    @if ($edit) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Kode MK</label>
        <input name="kodeMk" class="form-control" value="{{ old('kodeMk', $item->kodeMk) }}" {{ $edit ? 'readonly' : '' }}></div>
    <div class="mb-3"><label class="form-label">Nama MK</label>
        <input name="namaMk" class="form-control" value="{{ old('namaMk', $item->namaMk) }}"></div>
    <div class="mb-3"><label class="form-label">SKS</label>
        <input name="sks" type="number" class="form-control" value="{{ old('sks', $item->sks) }}"></div>
    <button class="btn btn-success">Simpan</button>
</form>
@endsection
