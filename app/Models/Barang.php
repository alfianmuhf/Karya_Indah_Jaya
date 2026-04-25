<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    
    protected $fillable = [
        'nama_barang',
        'harga_barang',
        'satuan',
        'gambar',
        'status_barang',
        'hapus_barang'
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_barang', 'id_barang');
    }
}
