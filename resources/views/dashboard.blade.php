@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .stat-card {
        border: none;
        border-radius: 15px;
        transition: transform 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .stat-card .card-body {
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
    }
    .stat-card .icon-bg {
        position: absolute;
        right: -10px;
        bottom: -20px;
        font-size: 5rem;
        opacity: 0.15;
    }
    .bg-gradient-primary { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); }
    .bg-gradient-success { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); }
    .bg-gradient-warning { background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); }
    .bg-gradient-danger { background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%); }
    .bg-gradient-info { background: linear-gradient(135deg, #36b9cc 0%, #258391 100%); }

    .custom-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.04);
    }
    .custom-card .card-header {
        background-color: transparent;
        border-bottom: 1px solid #f8f9fa;
        padding: 1.25rem 1.5rem;
        font-weight: 600;
        color: #4a5568;
    }
</style>

@if(Auth::user()->role === 'admin')
    <div class="row g-4 mb-4">
        <!-- Statistik Admin -->
        <div class="col-md-3">
            <div class="card stat-card bg-gradient-primary text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title fw-normal text-white-50 mb-1">Total Barang</h6>
                    <h2 class="mb-0 fw-bold">{{ $totalBarang }}</h2>
                    <i class="bi bi-box-seam icon-bg"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-gradient-success text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title fw-normal text-white-50 mb-1">Total Peminjaman</h6>
                    <h2 class="mb-0 fw-bold">{{ $totalPeminjaman }}</h2>
                    <i class="bi bi-cart-check icon-bg"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-gradient-warning text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title fw-normal text-white-50 mb-1">Sedang Dipinjam</h6>
                    <h2 class="mb-0 fw-bold">{{ $peminjamanAktif }}</h2>
                    <i class="bi bi-arrow-repeat icon-bg"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-gradient-danger text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title fw-normal text-white-50 mb-1">Terlambat</h6>
                    <h2 class="mb-0 fw-bold">{{ $peminjamanTerlambat }}</h2>
                    <i class="bi bi-exclamation-triangle icon-bg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Menunggu Persetujuan Widget -->
    @if(isset($peminjamanMenunggu) && $peminjamanMenunggu > 0)
    <div class="alert alert-warning d-flex align-items-center mb-4 shadow-sm" role="alert" style="border-radius: 12px; border-left: 5px solid #f6c23e;">
        <i class="bi bi-bell-fill fs-4 me-3 text-warning"></i>
        <div>
            <strong>Perhatian!</strong> Ada <b>{{ $peminjamanMenunggu }}</b> pengajuan peminjaman yang menunggu persetujuan Anda. 
            <a href="{{ route('peminjaman.index') }}" class="alert-link text-decoration-underline ms-2">Lihat sekarang &rarr;</a>
        </div>
    </div>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-md-8">
            <div class="card custom-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fs-6"><i class="bi bi-graph-up text-primary me-2"></i> Grafik Peminjaman (6 Bulan Terakhir)</h5>
                    <button onclick="window.print()" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer me-1"></i> Cetak Laporan</button>
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart" style="min-height: 250px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card custom-card mb-4">
                <div class="card-header">
                    <h5 class="mb-0 fs-6"><i class="bi bi-star text-warning me-2"></i> Top 5 Barang Dipinjam</h5>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($topBarang as $tb)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded p-2 me-3 text-primary">
                                    <i class="bi bi-box"></i>
                                </div>
                                <span class="fw-medium">{{ $tb->barang->nama }}</span>
                            </div>
                            <span class="badge bg-primary rounded-pill">{{ $tb->total_dipinjam }} x</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted text-center py-4">Belum ada data.</li>
                    @endforelse
                </ul>
            </div>
            
            <div class="card custom-card">
                <div class="card-header">
                    <h5 class="mb-0 fs-6"><i class="bi bi-trophy text-success me-2"></i> Top 5 Peminjam Aktif</h5>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($topUsers as $tu)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle p-2 me-3 text-success">
                                    <i class="bi bi-person"></i>
                                </div>
                                <span class="fw-medium">{{ $tu->nama_peminjam }}</span>
                            </div>
                            <span class="badge bg-success rounded-pill">{{ $tu->total_transaksi }}x transaksi</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted text-center py-4">Belum ada data.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('monthlyChart');
        if (ctx) {
            // Gradient for chart
            let gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(78, 115, 223, 0.5)');
            gradient.addColorStop(1, 'rgba(78, 115, 223, 0.05)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($labels) !!},
                    datasets: [{
                        label: 'Total Transaksi',
                        data: {!! json_encode($dataCount) !!},
                        borderColor: '#4e73df',
                        backgroundColor: gradient,
                        pointBackgroundColor: '#4e73df',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: '#4e73df',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#fff',
                            titleColor: '#5a5c69',
                            bodyColor: '#5a5c69',
                            borderColor: '#dddfeb',
                            borderWidth: 1,
                            padding: 10,
                            displayColors: false
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: { color: '#858796' }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgb(234, 236, 244)',
                                zeroLineColor: 'rgb(234, 236, 244)',
                                drawBorder: false,
                                borderDash: [2],
                                zeroLineBorderDash: [2]
                            },
                            ticks: {
                                stepSize: 1,
                                color: '#858796'
                            }
                        }
                    }
                }
            });
        }
    </script>
@else
    <!-- Tampilan Dashboard User -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card bg-gradient-primary text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title fw-normal text-white-50 mb-1">Peminjaman Aktif</h6>
                    <h2 class="mb-0 fw-bold">{{ $peminjamanAktif }}</h2>
                    <i class="bi bi-clock-history icon-bg"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-gradient-info text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title fw-normal text-white-50 mb-1">Total Riwayat Peminjaman</h6>
                    <h2 class="mb-0 fw-bold">{{ $totalRiwayat }}</h2>
                    <i class="bi bi-journal-text icon-bg"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-gradient-danger text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title fw-normal text-white-50 mb-1">Total Denda Saya</h6>
                    <h2 class="mb-0 fw-bold">Rp {{ number_format($totalDenda, 0, ',', '.') }}</h2>
                    <i class="bi bi-cash-coin icon-bg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card custom-card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fs-6"><i class="bi bi-list-task text-primary me-2"></i> Riwayat Peminjaman Terbaru</h5>
            <div>
                <a href="{{ route('peminjaman.create') }}" class="btn btn-sm btn-primary me-2"><i class="bi bi-plus-circle me-1"></i> Pinjam Barang</a>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatTerbaru as $p)
                        <tr>
                            <td class="ps-4 text-muted">{{ $p->tgl_pinjam->format('d M Y') }}</td>
                            <td>
                                @if($p->status == 'disetujui' && !$p->tgl_pengembalian)
                                    @php
                                        $jatuhTempo = \Carbon\Carbon::parse($p->tgl_kembali);
                                        $hariIni = \Carbon\Carbon::now();
                                        $diff = $hariIni->diffInDays($jatuhTempo, false);
                                    @endphp
                                    
                                    @if($diff < 0)
                                        <span class="text-danger fw-bold"><i class="bi bi-exclamation-circle"></i> Terlambat {{ abs($diff) }} hari</span>
                                    @elseif($diff == 0)
                                        <span class="text-warning fw-bold"><i class="bi bi-exclamation-triangle"></i> Hari ini!</span>
                                    @else
                                        <span class="text-primary">{{ $jatuhTempo->format('d M Y') }} ({{ $diff }} hari lagi)</span>
                                    @endif
                                @else
                                    <span class="text-muted">{{ $p->tgl_kembali ? $p->tgl_kembali->format('d M Y') : '-' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($p->status == 'menunggu')
                                    <span class="badge bg-secondary px-3 py-2 rounded-pill">Menunggu</span>
                                @elseif($p->status == 'disetujui')
                                    <span class="badge bg-primary px-3 py-2 rounded-pill">Sedang Dipinjam</span>
                                @elseif($p->status == 'ditolak')
                                    <span class="badge bg-danger px-3 py-2 rounded-pill">Ditolak</span>
                                @else
                                    <span class="badge bg-success px-3 py-2 rounded-pill">Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Belum ada riwayat transaksi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
