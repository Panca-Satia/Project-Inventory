<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $fillable = ['id_user', 'nama_peminjam', 'jumlah_item', 'tgl_pinjam', 'tgl_kembali', 'jenis_jaminan', 'status', 'catatan_admin', 'denda'];

    protected $casts = [
        'tgl_pinjam' => 'date',
        'tgl_kembali' => 'date',
    ];

   public function user() {
    return $this->belongsTo(User::class, 'id_user');
}

public function detail() {
    return $this->hasMany(DetailPeminjaman::class, 'id_peminjaman');
}

public function detailPeminjaman() {
    return $this->hasMany(DetailPeminjaman::class, 'id_peminjaman');
}

}
