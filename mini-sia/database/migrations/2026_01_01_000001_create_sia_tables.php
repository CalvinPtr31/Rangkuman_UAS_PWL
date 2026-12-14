<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Urutan: tabel induk dulu, baru tabel anak (FK).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dosens', function (Blueprint $t) {
            $t->string('nik', 7)->primary();
            $t->string('namaDosen');
            $t->timestamps();
        });
        Schema::create('mahasiswas', function (Blueprint $t) {
            $t->string('nim', 8)->primary();
            $t->string('nama');
            $t->string('kota');
            $t->timestamps();
        });
        Schema::create('matakuliahs', function (Blueprint $t) {
            $t->string('kodeMk', 5)->primary();
            $t->string('namaMk');
            $t->unsignedTinyInteger('sks');
            $t->timestamps();
        });
        Schema::create('jadwals', function (Blueprint $t) {
            $t->id(); // auto-increment: jangan diisi di seeder/factory
            $t->string('hari');
            $t->string('waktu');
            $t->string('kodeMk', 5);
            $t->char('grup', 1);
            $t->string('nik', 7);
            $t->string('ruang');
            $t->timestamps();
            $t->foreign('kodeMk')->references('kodeMk')->on('matakuliahs')->cascadeOnUpdate()->cascadeOnDelete();
            $t->foreign('nik')->references('nik')->on('dosens')->cascadeOnUpdate()->cascadeOnDelete();
        });
        Schema::create('registrasis', function (Blueprint $t) {
            $t->id('noReg');
            $t->date('tanggal');
            $t->string('nim', 8);
            $t->timestamps();
            $t->foreign('nim')->references('nim')->on('mahasiswas')->cascadeOnUpdate()->cascadeOnDelete();
        });
        Schema::create('krskhs', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('noReg');
            $t->unsignedBigInteger('jadwalId');
            $t->string('nilai', 2)->nullable();
            $t->timestamps();
            $t->foreign('noReg')->references('noReg')->on('registrasis')->cascadeOnDelete();
            $t->foreign('jadwalId')->references('id')->on('jadwals')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        foreach (['krskhs', 'registrasis', 'jadwals', 'matakuliahs', 'mahasiswas', 'dosens'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
