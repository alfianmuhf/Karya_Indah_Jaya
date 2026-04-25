<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    
    protected $fillable = [
        'id_barang',
        'nama_pembeli',
        'telephone',
        'alamat',
        'jumlah_pesanan',
        'total_pembayaran',
        'tanggal_pesanan',
        'status_pembayaran',
        'hutang'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
