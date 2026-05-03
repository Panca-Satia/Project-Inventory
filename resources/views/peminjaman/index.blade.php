@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Riwayat Peminjaman</h5>
        @if(Auth::user()->role === 'user')
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">Pinjam Barang</a>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        @if(Auth::user()->role === 'admin')
                        <th>Peminjam</th>
                        @endif
                        <th>Tanggal Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Jaminan</th>
                        <th>Denda</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $index => $p)
                    @php
                        $rowClass = '';
                        if ($p->status === 'disetujui') {
                            $dueDate = \Carbon\Carbon::parse($p->tgl_kembali);
                            $now = \Carbon\Carbon::now();
                            if ($now->greaterThan($dueDate)) {
                                $rowClass = 'table-danger'; // Terlambat
                            } else {
                                $rowClass = 'table-warning'; // Sedang dipinjam
                            }
                        } elseif ($p->status === 'dikembalikan') {
                            $rowClass = 'table-success';
                        }
                    @endphp
                    <tr class="{{ $rowClass }}">
                        <td>{{ $index + 1 }}</td>
                        @if(Auth::user()->role === 'admin')
                        <td>{{ $p->user->username ?? $p->nama_peminjam }}</td>
                        @endif
                        <td>{{ $p->tgl_pinjam->format('d M Y') }}</td>
                        <td>{{ $p->tgl_kembali ? $p->tgl_kembali->format('d M Y') : '-' }}</td>
                        <td>{{ $p->jenis_jaminan }}</td>
                        <td>Rp {{ number_format($p->denda, 0, ',', '.') }}</td>
                        <td>
                            @if($p->status == 'menunggu')
                                <span class="badge bg-secondary">Menunggu</span>
                            @elseif($p->status == 'disetujui')
                                <span class="badge bg-primary">Sedang Dipinjam</span>
                            @elseif($p->status == 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                                <small class="d-block mt-1 text-muted">{{ $p->catatan_admin }}</small>
                            @else
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                        <td>
                            @if(Auth::user()->role === 'admin')
                                @if($p->status === 'menunggu')
                                    <form action="{{ route('peminjaman.terima', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-success">Setujui</button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#tolakModal{{ $p->id }}">Tolak</button>

                                    <!-- Modal Tolak -->
                                    <div class="modal fade" id="tolakModal{{ $p->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('peminjaman.tolak', $p->id) }}" method="POST" class="modal-content">
                                                @csrf
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Alasan Penolakan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <textarea name="catatan_admin" class="form-control" required placeholder="Tulis alasan penolakan..."></textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-danger">Tolak Peminjaman</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @elseif($p->status === 'disetujui')
                                    <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#kembaliModal{{ $p->id }}">Kembalikan</button>

                                    <!-- Modal Kembali -->
                                    <div class="modal fade" id="kembaliModal{{ $p->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST" class="modal-content">
                                                @csrf
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Pengembalian Barang</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label>Denda (Keterlambatan / Kerusakan)</label>
                                                        <input type="number" name="denda" class="form-control" value="0" min="0">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Catatan Admin (Opsional)</label>
                                                        <textarea name="catatan_admin" class="form-control"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Selesaikan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada riwayat peminjaman.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
