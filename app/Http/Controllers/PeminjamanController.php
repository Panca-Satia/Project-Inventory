<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $peminjamans = Peminjaman::with('user')->latest()->get();
        } else {
            $peminjamans = Peminjaman::where('id_user', Auth::id())->latest()->get();
        }
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $barangs = Barang::where('status', 'tersedia')->where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'jumlah_item' => 'required|integer|min:1',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
            'jenis_jaminan' => 'required|string|max:255',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        
        if ($barang->stok < $request->jumlah_item) {
            return back()->with('error', 'Stok barang tidak mencukupi.');
        }

        $peminjaman = Peminjaman::create([
            'id_user' => Auth::id(),
            'nama_peminjam' => Auth::user()->username,
            'jumlah_item' => $request->jumlah_item,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'jenis_jaminan' => $request->jenis_jaminan,
            'status' => 'menunggu',
        ]);

        $peminjaman->detailPeminjaman()->create([
            'id_barang' => $barang->id,
            'jumlah' => $request->jumlah_item,
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Pengajuan peminjaman berhasil dikirim, menunggu persetujuan admin.');
    }

    public function terima($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status !== 'menunggu') return back();

        // Kurangi stok saat disetujui
        foreach ($peminjaman->detailPeminjaman as $detail) {
            $barang = $detail->barang;
            if ($barang->stok < $detail->jumlah) {
                return back()->with('error', 'Stok barang sudah tidak mencukupi untuk disetujui.');
            }
            $barang->stok -= $detail->jumlah;
            if ($barang->stok == 0) $barang->status = 'dipinjam';
            $barang->save();
        }

        $peminjaman->update(['status' => 'disetujui']);
        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function tolak(Request $request, $id)
    {
        $request->validate(['catatan_admin' => 'required|string']);
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status !== 'menunggu') return back();

        $peminjaman->update([
            'status' => 'ditolak',
            'catatan_admin' => $request->catatan_admin
        ]);
        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function kembalikan(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status !== 'disetujui') {
            return back()->with('error', 'Status peminjaman tidak valid untuk dikembalikan.');
        }

        $peminjaman->status = 'dikembalikan';
        $peminjaman->denda = $request->denda ?? 0;
        if ($request->filled('catatan_admin')) {
            $peminjaman->catatan_admin = $request->catatan_admin;
        }
        $peminjaman->save();

        foreach ($peminjaman->detailPeminjaman as $detail) {
            $barang = $detail->barang;
            $barang->stok += $detail->jumlah;
            $barang->status = 'tersedia';
            $barang->save();
        }

        return redirect()->route('peminjaman.index')->with('success', 'Barang berhasil dikembalikan.');
    }
}
