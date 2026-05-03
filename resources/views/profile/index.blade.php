@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Informasi Profil</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label text-muted">Username</label>
                    <p class="fs-5 fw-bold">{{ $user->username }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Role Akses</label>
                    <p><span class="badge bg-{{ $user->role === 'admin' ? 'primary' : 'success' }}">{{ ucfirst($user->role) }}</span></p>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Bergabung Sejak</label>
                    <p>{{ $user->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Ubah Password</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Password Saat Ini</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Password Baru</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                        <small class="text-muted">Minimal 6 karakter.</small>
                    </div>
                    <div class="mb-3">
                        <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Ubah Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
