<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kurir extends Model
{
    protected $table = 'kurir';

    protected $fillable = [
        'nama_kurir',
        'email',
        'telepon',
        'nomor_identitas',
        'jenis_kendaraan',
        'nomor_kendaraan',
        'status',
        'alamat',
    ];
}