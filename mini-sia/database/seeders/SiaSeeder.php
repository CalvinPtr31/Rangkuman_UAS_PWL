<?php

namespace Database\Seeders;

use App\Models\{Dosen, Jadwal, Krskhs, Mahasiswa, Matakuliah, Registrasi};
use Illuminate\Database\Seeder;

// Data dari Dataset_PWL.pdf (versi ringkas). Induk dulu, anak kemudian.
class SiaSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Andi Saputra', 'Budi Santoso', 'Citra Lestari', 'Dewi Anggraini'] as $i => $n) {
            Dosen::create(['nik' => (string) (1000001 + $i), 'namaDosen' => $n]);
        }
        foreach ([['72240001', 'Adi Nugroho', 'Yogyakarta'], ['72240002', 'Bima Pratama', 'Solo'], ['72240003', 'Cahyo Saputra', 'Semarang']] as [$nim, $nama, $kota]) {
            Mahasiswa::create(compact('nim', 'nama', 'kota'));
        }
        foreach ([['MK001', 'Pemrograman Web', 3], ['MK002', 'Basis Data', 3], ['MK003', 'Algoritma', 3]] as [$k, $n, $s]) {
            Matakuliah::create(['kodeMk' => $k, 'namaMk' => $n, 'sks' => $s]);
        }
        $jadwal = [
            ['Senin', '07:30-10:00', 'MK001', 'A', '1000001', 'R101'],
            ['Selasa', '07:30-10:00', 'MK002', 'A', '1000003', 'R103'],
            ['Rabu', '07:30-10:00', 'MK003', 'A', '1000002', 'R105'],
            ['Kamis', '07:30-10:00', 'MK001', 'B', '1000004', 'R108'],
        ];
        foreach ($jadwal as [$hari, $waktu, $kodeMk, $grup, $nik, $ruang]) {
            Jadwal::create(compact('hari', 'waktu', 'kodeMk', 'grup', 'nik', 'ruang'));
        }
        foreach (['72240001', '72240002', '72240003'] as $nim) {
            Registrasi::create(['tanggal' => '2026-01-10', 'nim' => $nim]);
        }
        foreach ([[1, 1, 'A'], [1, 2, 'B+'], [1, 3, 'A-'], [2, 1, 'B'], [2, 4, 'C+'], [3, 2, 'A']] as [$noReg, $jadwalId, $nilai]) {
            Krskhs::create(compact('noReg', 'jadwalId', 'nilai'));
        }
    }
}
