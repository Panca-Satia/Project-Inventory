<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Peminjaman Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Inter', sans-serif;
            padding: 20px 0;
        }
        .login-card {
            max-width: 450px;
            margin: auto;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            background: white;
            border: none;
            overflow: hidden;
        }
        .login-card .card-header {
            background-color: transparent;
            border-bottom: none;
            padding: 40px 30px 10px;
            text-align: center;
        }
        .login-card .card-header h3 {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        .login-card .card-header p {
            color: #6c757d;
            font-size: 0.95rem;
        }
        .login-card .card-body {
            padding: 30px 40px 40px;
        }
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #ced4da;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
            border-color: #86b7fe;
        }
        .input-group-text {
            border-radius: 0 8px 8px 0;
            cursor: pointer;
            background-color: white;
            border-left: none;
        }
        .input-group .form-control {
            border-right: none;
        }
        .btn-primary {
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            background: linear-gradient(to right, #0d6efd, #0b5ed7);
            border: none;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
        }
        .icon-box {
            width: 60px;
            height: 60px;
            background: #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: #0d6efd;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card login-card">
        <div class="card-header">
            <div class="icon-box">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <h3>Daftar Akun</h3>
            <p>Buat akun Peminjaman Barang</p>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="username" class="form-label text-muted fw-semibold small">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0 bg-light" id="username" name="username" value="{{ old('username') }}" placeholder="Pilih username" required autofocus>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="password" class="form-label text-muted fw-semibold small">Password</label>
                    <div class="input-group" id="show_hide_password">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control border-start-0 border-end-0 ps-0 bg-light" id="password" name="password" placeholder="Minimal 6 karakter" required>
                        <span class="input-group-text bg-light border-start-0" id="togglePassword"><i class="bi bi-eye-slash" aria-hidden="true"></i></span>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label text-muted fw-semibold small">Konfirmasi Password</label>
                    <div class="input-group" id="show_hide_password_confirm">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" class="form-control border-start-0 border-end-0 ps-0 bg-light" id="password_confirmation" name="password_confirmation" placeholder="Ketik ulang password" required>
                        <span class="input-group-text bg-light border-start-0" id="togglePasswordConfirm"><i class="bi bi-eye-slash" aria-hidden="true"></i></span>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 mb-4 shadow-sm">Daftar Sekarang</button>
                <div class="text-center text-muted small">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-primary">Login di sini</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle Password
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');
        const toggleIcon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function (e) {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            if (type === 'password') {
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        });

        // Toggle Password Confirmation
        const togglePasswordConfirm = document.querySelector('#togglePasswordConfirm');
        const passwordConfirmInput = document.querySelector('#password_confirmation');
        const toggleIconConfirm = togglePasswordConfirm.querySelector('i');

        togglePasswordConfirm.addEventListener('click', function (e) {
            const type = passwordConfirmInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordConfirmInput.setAttribute('type', type);
            if (type === 'password') {
                toggleIconConfirm.classList.remove('bi-eye');
                toggleIconConfirm.classList.add('bi-eye-slash');
            } else {
                toggleIconConfirm.classList.remove('bi-eye-slash');
                toggleIconConfirm.classList.add('bi-eye');
            }
        });
    });
</script>
</body>
</html>
