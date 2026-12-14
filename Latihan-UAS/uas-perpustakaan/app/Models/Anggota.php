<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $primaryKey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['nim', 'nama', 'kota'];

    public function peminjamans() {
        return $this->hasMany(Peminjaman::class, 'nim', 'nim');
    }
}
