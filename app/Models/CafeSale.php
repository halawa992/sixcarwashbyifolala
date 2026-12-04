<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CafeSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'nama_menu',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'keterangan',
    ];
}