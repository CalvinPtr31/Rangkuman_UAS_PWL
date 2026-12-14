<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Registrasi extends Model
{
    protected $primaryKey = 'noReg';
    protected $fillable = ['tanggal', 'nim'];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function krskhs(): HasMany
    {
        return $this->hasMany(Krskhs::class, 'noReg', 'noReg');
    }
}
