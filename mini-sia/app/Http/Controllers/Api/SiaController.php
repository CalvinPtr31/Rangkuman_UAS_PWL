<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\JadwalResource;
use App\Models\Jadwal;
use App\Models\Krskhs;
use App\Models\Registrasi;

class SiaController extends Controller
{
    // GET /api/jadwal  -> eager loading (with) supaya tidak N+1
    public function jadwal()
    {
        return JadwalResource::collection(Jadwal::with(['matakuliah', 'dosen'])->get());
    }

    // GET /api/krs/{nim}
    public function krs(string $nim)
    {
        $reg = Registrasi::where('nim', $nim)->firstOrFail();
        $rows = Krskhs::with('jadwal.matakuliah')->where('noReg', $reg->noReg)->get()
            ->map(fn ($k) => [
                'matakuliah' => $k->jadwal->matakuliah->namaMk,
                'sks' => $k->jadwal->matakuliah->sks,
                'nilai' => $k->nilai,
            ]);

        return response()->json(['nim' => $nim, 'data' => $rows]);
    }
}
