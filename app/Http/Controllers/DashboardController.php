<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';

        if ($isAdmin) {
            $totalBarang = Barang::count();
            $totalPeminjaman = Peminjaman::count();
            $peminjamanAktif = Peminjaman::where('status', 'disetujui')->count();
            
            // Peminjaman Terlambat
            $peminjamanTerlambat = Peminjaman::where('status', 'disetujui')
                ->whereDate('tgl_kembali', '<', Carbon::now()->toDateString())
                ->count();

            // Barang Sering Dipinjam
            $topBarang = DetailPeminjaman::select('id_barang', DB::raw('SUM(jumlah) as total_dipinjam'))
                ->groupBy('id_barang')
                ->orderByDesc('total_dipinjam')
                ->limit(5)
                ->with('barang')
                ->get();

            // User Sering Pinjam
            $topUsers = Peminjaman::select('id_user', 'nama_peminjam', DB::raw('COUNT(*) as total_transaksi'))
                ->groupBy('id_user', 'nama_peminjam')
                ->orderByDesc('total_transaksi')
                ->limit(5)
                ->get();

            // Data untuk Chart Bulanan Peminjaman (6 bulan terakhir)
            $monthlyData = Peminjaman::select(
                DB::raw('strftime("%m-%Y", tgl_pinjam) as month_year'),
                DB::raw('COUNT(*) as total')
            )
            ->where('tgl_pinjam', '>=', Carbon::now()->subMonths(6))
            ->groupBy('month_year')
            ->orderBy('tgl_pinjam')
            ->get();

            $labels = [];
            $dataCount = [];
            foreach ($monthlyData as $data) {
                // SQLite returns MM-YYYY
                $labels[] = $data->month_year;
                $dataCount[] = $data->total;
            }

            // Menunggu Persetujuan
            $peminjamanMenunggu = Peminjaman::where('status', 'menunggu')->count();

            return view('dashboard', compact(
                'totalBarang', 'totalPeminjaman', 'peminjamanAktif', 
                'peminjamanTerlambat', 'topBarang', 'topUsers', 'labels', 'dataCount', 'peminjamanMenunggu'
            ));

        } else {
            // Data untuk User biasa
            $peminjamanAktif = Peminjaman::where('id_user', $user->id)->whereIn('status', ['menunggu', 'disetujui'])->count();
            $totalRiwayat = Peminjaman::where('id_user', $user->id)->count();
            $totalDenda = Peminjaman::where('id_user', $user->id)->sum('denda');
            
            $riwayatTerbaru = Peminjaman::where('id_user', $user->id)->latest()->limit(5)->get();

            return view('dashboard', compact('peminjamanAktif', 'totalRiwayat', 'totalDenda', 'riwayatTerbaru'));
        }
    }
}
