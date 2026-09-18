<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Sistem Booking Aula</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e1b4b 0%, #4f46e5 60%, #818cf8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            padding: 2rem 0;
        }

        .auth-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.25);
            width: 100%;
            max-width: 440px;
            padding: 2.5rem;
        }

        .auth-logo {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #4f46e5, #818cf8);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
        }

        .form-control {
            border-radius: 10px;
            padding: .65rem 1rem;
            border-color: #e2e8f0;
            font-size: .925rem;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,.15);
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            background: #f8fafc;
            border-color: #e2e8f0;
            color: #94a3b8;
        }

        .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border: none;
            border-radius: 10px;
            padding: .7rem;
            font-weight: 600;
            letter-spacing: .02em;
            transition: opacity .2s;
        }

        .btn-primary:hover { opacity: .9; }
    </style>
</head>
<body>

<div class="auth-card">
    {{-- Logo --}}
    <div class="auth-logo">
        <i class="bi bi-building text-white fs-4"></i>
    </div>

    <h5 class="text-center fw-bold mb-1" style="color:#1e1b4b">Buat Akun Baru</h5>
    <p class="text-center text-muted mb-4" style="font-size:.875rem">Daftar untuk mulai booking ruangan</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Nama --}}
        <div class="mb-3">
            <label class="form-label fw-medium text-dark" style="font-size:.875rem">Nama Lengkap</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Nama lengkap Anda"
                       value="{{ old('name') }}" required autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label class="form-label fw-medium text-dark" style="font-size:.875rem">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="nama@email.com"
                       value="{{ old('email') }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label class="form-label fw-medium text-dark" style="font-size:.875rem">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" id="pass1"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Minimal 8 karakter" required>
                <button type="button" class="btn btn-outline-secondary"
                        style="border-radius:0 10px 10px 0; border-color:#e2e8f0"
                        onclick="togglePass('pass1','eye1')">
                    <i class="bi bi-eye" id="eye1"></i>
                </button>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Konfirmasi Password --}}
        <div class="mb-4">
            <label class="form-label fw-medium text-dark" style="font-size:.875rem">Konfirmasi Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" name="password_confirmation" id="pass2"
                       class="form-control @error('password_confirmation') is-invalid @enderror"
                       placeholder="Ulangi password" required>
                <button type="button" class="btn btn-outline-secondary"
                        style="border-radius:0 10px 10px 0; border-color:#e2e8f0"
                        onclick="togglePass('pass2','eye2')">
                    <i class="bi bi-eye" id="eye2"></i>
                </button>
                @error('password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
        </button>
    </form>

    <p class="text-center mt-3 mb-0" style="font-size:.875rem; color:#64748b">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color:#4f46e5">
            Masuk di sini
        </a>
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePass(fieldId, iconId) {
        const field = document.getElementById(fieldId);
        const icon  = document.getElementById(iconId);
        if (field.type === 'password') {
            field.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            field.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }
</script>
</body>
</html>