<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $primaryKey = 'idKategori';
    protected $fillable = ['namaKategori'];
    public function bukus() {
        return $this->hasMany(Buku::class, 'idKategori', 'idKategori');
    }
}
