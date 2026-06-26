<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'nama_kk',
        'rw',
        'bulan',
        'tahun',
        'jumlah',
        'status',
    ];
}