<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataKendaraan extends Model
{
    protected $table = 'datakendaraan';

    protected $fillable = [
        'no_kendaraan',
        'jenis_kendaraan',
        'nama_pemilik',
    ];
}
