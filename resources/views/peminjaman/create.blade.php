@extends('layouts.app')

@section('title', 'Pinjam Barang')

@section('content')
<div class="card">
    <div class="card-header">
        Form Peminjaman Barang
    </div>
    <div class="card-body">
        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="barang_id" class="form-label">Barang yang Tersedia</label>
                <select name="barang_id" id="barang_id" class="form-select @error('barang_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach($barangs as $b)
                        <option value="{{ $b->id }}">{{ $b->nama }} (Stok: {{ $b->stok }})</option>
                    @endforeach
                </select>
                @error('barang_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="jumlah_item" class="form-label">Jumlah Pinjam</label>
                <input type="number" class="form-control @error('jumlah_item') is-invalid @enderror" id="jumlah_item" name="jumlah_item" value="{{ old('jumlah_item', 1) }}" min="1" required>
                @error('jumlah_item')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tgl_pinjam" class="form-label">Tanggal Mulai Pinjam</label>
                <input type="date" class="form-control @error('tgl_pinjam') is-invalid @enderror" id="tgl_pinjam" name="tgl_pinjam" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" required>
                @error('tgl_pinjam')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tgl_kembali" class="form-label">Rencana Tanggal Kembali</label>
                <input type="date" class="form-control @error('tgl_kembali') is-invalid @enderror" id="tgl_kembali" name="tgl_kembali" value="{{ old('tgl_kembali', date('Y-m-d', strtotime('+1 day'))) }}" required>
                @error('tgl_kembali')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="jenis_jaminan" class="form-label">Jenis Jaminan (KTP/KTM/SIM/dll)</label>
                <input type="text" class="form-control @error('jenis_jaminan') is-invalid @enderror" id="jenis_jaminan" name="jenis_jaminan" value="{{ old('jenis_jaminan') }}" required>
                @error('jenis_jaminan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Ajukan Peminjaman</button>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
