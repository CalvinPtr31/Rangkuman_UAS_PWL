<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JadwalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'hari' => $this->hari,
            'waktu' => $this->waktu,
            'grup' => $this->grup,
            'ruang' => $this->ruang,
            'matakuliah' => $this->matakuliah->namaMk,
            'sks' => $this->matakuliah->sks,
            'dosen' => $this->dosen->namaDosen,
        ];
    }
}
