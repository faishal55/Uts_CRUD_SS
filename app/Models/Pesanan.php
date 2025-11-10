<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected $fillable = [
        'barang_id',
        'nama_barang',
        'jumlah',
        'keterangan_pesanan',
        'alamat_pengiriman',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
