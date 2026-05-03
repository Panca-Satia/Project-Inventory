<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Peminjaman Barang</title>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            color: #2d3436;
        }
        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: #f8fafc;
            box-shadow: 4px 0 10px rgba(0,0,0,0.05);
            z-index: 1000;
        }
        .sidebar .brand {
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #fff;
        }
        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            border-radius: 8px;
            margin: 4px 15px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .sidebar a i {
            font-size: 1.2rem;
            width: 30px;
        }
        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
            transform: translateX(4px);
        }
        .sidebar a.active {
            background: linear-gradient(90deg, #3b82f6 0%, #2563eb 100%);
            color: #fff;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
        }
        .sidebar a.text-danger:hover {
            background-color: rgba(239, 68, 68, 0.1);
            color: #ef4444 !important;
        }
        .main-content {
            padding: 30px;
            background-color: #f4f7f6;
            min-height: 100vh;
        }
        .top-header {
            background: #fff;
            padding: 15px 30px;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.02);
            margin-bottom: 30px;
        }
        .top-header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }
        .user-greeting {
            background: #f8fafc;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 500;
            color: #3b82f6;
            border: 1px solid #e2e8f0;
        }
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1; 
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8; 
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 d-none d-md-flex flex-column sidebar px-0 position-fixed">
            <div class="p-4 text-center border-bottom border-secondary brand">
                <i class="bi bi-box-seam-fill me-2 text-primary"></i> <span class="text-white">Peminjaman</span>
            </div>
            <div class="pt-4 flex-grow-1">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
                @if(Auth::user()->role === 'admin')
                <a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Kategori
                </a>
                <a href="{{ route('barang.index') }}" class="{{ request()->routeIs('barang.*') ? 'active' : '' }}">
                    <i class="bi bi-box"></i> Master Barang
                </a>
                @endif
                <a href="{{ route('peminjaman.index') }}" class="{{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                    <i class="bi bi-cart-check"></i> Peminjaman
                </a>
            </div>
            <div class="mt-auto pb-4">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                <a href="#" onclick="document.getElementById('logout-form').submit(); return false;" class="text-danger mt-2 border-top border-secondary pt-3 rounded-0 mx-0 px-4">
                    <i class="bi bi-box-arrow-left"></i> Keluar
                </a>
            </div>
        </nav>

        <!-- Main Content (Offset by 2 columns for fixed sidebar) -->
        <main class="col-md-10 ms-sm-auto px-md-4 main-content offset-md-2">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center top-header">
                <h1>@yield('title')</h1>
                <div class="d-flex align-items-center gap-3">
                    <div class="user-greeting">
                        <i class="bi bi-person-circle me-2"></i>Halo, {{ Auth::user()->username }}!
                    </div>
                </div>
            </div>

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000
            });
        @endif
    });
</script>
@stack('scripts')
</body>
</html>
