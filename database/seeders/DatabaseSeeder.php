<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Users
        $admin = User::create([
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $user = User::create([
            'username' => 'user',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // 2. Create Kategori
        $kategoriElektronik = \App\Models\Kategori::create([
            'nama_kategori' => 'Elektronik',
            'deskripsi' => 'Barang elektronik seperti laptop, proyektor, dll.'
        ]);
        
        $kategoriAlatTulis = \App\Models\Kategori::create([
            'nama_kategori' => 'Alat Tulis Kantor',
            'deskripsi' => 'ATK seperti spidol, kertas, dll.'
        ]);

        // 3. Create Barang
        $laptop = \App\Models\Barang::create([
            'id_kategori' => $kategoriElektronik->id,
            'nama' => 'Laptop Asus ROG',
            'stok' => 5,
            'status' => 'tersedia',
        ]);

        $proyektor = \App\Models\Barang::create([
            'id_kategori' => $kategoriElektronik->id,
            'nama' => 'Proyektor Epson',
            'stok' => 2,
            'status' => 'tersedia',
        ]);

        // 4. Create Peminjaman
        $peminjaman1 = \App\Models\Peminjaman::create([
            'id_user' => $user->id,
            'nama_peminjam' => 'Budi',
            'jumlah_item' => 1,
            'tgl_pinjam' => now()->subDays(2)->format('Y-m-d'),
            'tgl_kembali' => now()->addDays(3)->format('Y-m-d'),
            'jenis_jaminan' => 'KTP',
            'status' => 'disetujui'
        ]);

        \App\Models\DetailPeminjaman::create([
            'id_peminjaman' => $peminjaman1->id,
            'id_barang' => $laptop->id,
            'jumlah' => 1,
            'status' => 'dipinjam'
        ]);

        $peminjaman2 = \App\Models\Peminjaman::create([
            'id_user' => $user->id,
            'nama_peminjam' => 'Andi',
            'jumlah_item' => 1,
            'tgl_pinjam' => now()->format('Y-m-d'),
            'tgl_kembali' => now()->addDays(5)->format('Y-m-d'),
            'jenis_jaminan' => 'KTM',
            'status' => 'menunggu'
        ]);

        \App\Models\DetailPeminjaman::create([
            'id_peminjaman' => $peminjaman2->id,
            'id_barang' => $proyektor->id,
            'jumlah' => 1,
            'status' => 'menunggu'
        ]);
    }
}
