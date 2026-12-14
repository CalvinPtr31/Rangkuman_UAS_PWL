<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    protected $primaryKey = 'kodeMk';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['kodeMk', 'namaMk', 'sks'];
}
