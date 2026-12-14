<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->string('kodeBuku', 6)->primary();
            $table->string('judul', 150);
            $table->string('penulis', 100);
            $table->unsignedBigInteger('idKategori');
            $table->integer('stok');
            $table->timestamps();

            $table->foreign('idKategori')->references('idKategori')->on('kategoris')
                ->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
