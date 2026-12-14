<?php

namespace Tests\Feature;

use App\Models\Matakuliah;
use Database\Seeders\SiaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiaTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_matakuliah_dan_validasi(): void
    {
        $this->post('/matakuliah', ['kodeMk' => 'MK9', 'namaMk' => 'X', 'sks' => 3])->assertSessionHasErrors('kodeMk');
        $this->post('/matakuliah', ['kodeMk' => 'MK009', 'namaMk' => 'Jaringan', 'sks' => 3])->assertRedirect('/matakuliah');
        $this->assertDatabaseHas('matakuliahs', ['kodeMk' => 'MK009']);
        $this->delete('/matakuliah/MK009');
        $this->assertSame(0, Matakuliah::count());
    }

    public function test_api_jadwal_dan_krs(): void
    {
        $this->seed(SiaSeeder::class);
        $this->getJson('/api/jadwal')->assertOk()->assertJsonCount(4, 'data')->assertJsonPath('data.0.dosen', 'Andi Saputra');
        $this->getJson('/api/krs/72240001')->assertOk()->assertJsonCount(3, 'data');
        $this->getJson('/api/krs/00000000')->assertNotFound();
    }
}
