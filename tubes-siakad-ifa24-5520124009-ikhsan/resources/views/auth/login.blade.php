<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2744 0%, #1e3a5f 50%, #2e5a8e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .login-card {
            background: white;
            border-radius: 16px;
            padding: 40px 36px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .logo-area {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #1e3a5f, #2e5a8e);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }

        .logo-icon i {
            font-size: 30px;
            color: white;
        }

        .logo-area h4 {
            color: #1e3a5f;
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 4px;
        }

        .logo-area p {
            color: #888;
            font-size: 0.85rem;
        }

        .form-label {
            font-weight: 600;
            color: #444;
            font-size: 0.875rem;
            margin-bottom: 6px;
        }

        .input-group-text {
            background: #f8f9fa;
            border-right: none;
            color: #888;
        }

        .form-control {
            border-left: none;
            padding: 10px 14px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #2e5a8e;
        }

        .input-group:focus-within .input-group-text {
            border-color: #2e5a8e;
        }

        .btn-login {
            background: linear-gradient(135deg, #1e3a5f, #2e5a8e);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            margin-top: 8px;
            transition: opacity 0.2s;
        }

        .btn-login:hover {
            opacity: 0.9;
            color: white;
        }

        .form-check-label {
            color: #666;
            font-size: 0.875rem;
        }

        .alert-danger {
            border-radius: 10px;
            font-size: 0.875rem;
            padding: 10px 14px;
        }

        .footer-text {
            text-align: center;
            margin-top: 24px;
            color: rgba(255,255,255,0.6);
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">

        <!-- Logo -->
        <div class="logo-area">
            <div class="logo-icon">
                <i class="fas fa-university"></i>
            </div>
            <h4>SIAKAD</h4>
            <p>Sistem Informasi Akademik</p>
        </div>

        <!-- Error -->
        @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i>
            Email atau password salah. Silakan coba lagi.
        </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <input type="email" name="email" class="form-control"
                           placeholder="Masukkan email"
                           value="{{ old('email') }}" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" name="password" id="password"
                           class="form-control" placeholder="Masukkan password" required>
                    <span class="input-group-text" style="border-left:none; cursor:pointer;"
                          onclick="togglePassword()">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </span>
                </div>
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt me-2"></i>Masuk
            </button>
        </form>

    </div>

    <p class="footer-text">
        &copy; {{ date('Y') }} SIAKAD &mdash; Tugas Besar Web II IF53413
    </p>
</div>

<script>
    function togglePassword() {
        const pwd = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            pwd.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>

</body>
</html>