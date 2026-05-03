<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPeminjaman extends Model
{
    protected $table = 'detail_peminjaman';
    protected $fillable = ['id_peminjaman', 'id_barang', 'jumlah'];
    public $timestamps = false; // Karena tabel detail_peminjaman biasanya tidak ada timestamps

    public function peminjaman() {
    return $this->belongsTo(Peminjaman::class, 'id_peminjaman');
}

public function barang() {
    return $this->belongsTo(Barang::class, 'id_barang');
}

}
