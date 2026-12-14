<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id('idPinjam');
            $table->string('nim', 8);
            $table->string('kodeBuku', 6);
            $table->date('tglPinjam');
            $table->date('tglKembali')->nullable();
            $table->timestamps();

            $table->foreign('nim')->references('nim')->on('anggotas')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('kodeBuku')->references('kodeBuku')->on('bukus')
                ->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
