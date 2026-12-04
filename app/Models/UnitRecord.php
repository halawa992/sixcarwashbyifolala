<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'jenis_kendaraan',
        'plat_nomor',
        'nama_penyuci_1',
        'nama_penyuci_2',
        'harga',
        'keterangan',
    ];
}