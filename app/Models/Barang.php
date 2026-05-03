<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $fillable = ['id_kategori', 'nama', 'foto', 'stok', 'status'];

    public function kategori() {
    return $this->belongsTo(Kategori::class, 'id_kategori');
}

public function detailPeminjaman() {
    return $this->hasMany(DetailPeminjaman::class, 'id_barang');
}

}
