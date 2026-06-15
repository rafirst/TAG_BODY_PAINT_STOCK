<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register — TAG BODY PAINT STOCK</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --black:      #0a0a0a;
            --black-2:    #111111;
            --black-3:    #1a1a1a;
            --black-4:    #222222;
            --panel:      #161616;
            --border:     #2a2a2a;
            --border-2:   #333333;
            --red:        #EB0A1E;
            --red-dark:   #c00818;
            --red-glow:   rgba(235,10,30,0.18);
            --silver:     #C0C0C0;
            --silver-2:   #8a8a8a;
            --silver-3:   #505050;
            --white:      #F5F5F5;
            --white-dim:  #aaaaaa;
            --font-display: 'Rajdhani', sans-serif;
            --font-body:    'DM Sans', sans-serif;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font-body);
            background-color: var(--black);
            color: var(--white);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                repeating-linear-gradient(
                    45deg,
                    transparent,
                    transparent 2px,
                    rgba(255,255,255,0.012) 2px,
                    rgba(255,255,255,0.012) 4px
                );
            pointer-events: none;
            z-index: 0;
        }

        .register-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 400px;
        }

        .register-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .register-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--red), #ff4d5e, var(--red));
        }

        .register-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .brand-logo::before {
            content: 'T';
            font-family: var(--font-display);
            font-size: 28px;
            font-weight: 700;
            color: var(--red);
            z-index: 2;
        }

        .brand-logo-ring {
            position: absolute;
            inset: 0;
            border: 2px solid var(--red);
            border-radius: 50%;
            opacity: 0.6;
        }

        .brand-logo-ring:nth-child(2) {
            width: 60%;
            height: 100%;
            left: 20%;
        }

        .register-title {
            font-family: var(--font-display);
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 0.25rem;
        }

        .register-title span { color: var(--red); }

        .register-subtitle {
            font-size: 12px;
            color: var(--silver-2);
            letter-spacing: 1px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            margin-bottom: 1.25rem;
        }

        .form-label {
            font-family: var(--font-display);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--silver-2);
        }

        .form-control {
            background: var(--black-3);
            border: 1px solid var(--border-2);
            border-radius: 4px;
            padding: 0.7rem 0.9rem;
            color: var(--white);
            font-family: var(--font-body);
            font-size: 13px;
            transition: all 0.2s;
            width: 100%;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--red);
            background: var(--black-4);
            box-shadow: 0 0 0 3px var(--red-glow);
        }

        .form-control::placeholder { color: var(--silver-3); }

        .form-error {
            font-size: 11px;
            color: #ff6b6b;
            margin-top: 0.25rem;
        }

        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.7rem 1rem;
            border: 1px solid transparent;
            border-radius: 4px;
            font-family: var(--font-display);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
            width: 100%;
        }

        .btn-primary {
            background: var(--red);
            color: var(--white);
            border-color: var(--red);
        }

        .btn-primary:hover {
            background: var(--red-dark);
            border-color: var(--red-dark);
            box-shadow: 0 0 16px var(--red-glow);
        }

        .btn-primary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .register-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 12px;
            color: var(--silver-2);
        }

        .register-footer a {
            color: var(--red);
            text-decoration: none;
            font-weight: 600;
        }

        .register-footer a:hover { text-decoration: underline; }

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.85rem 1rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
            font-size: 12px;
            border: 1px solid;
        }

        .alert-danger {
            background: var(--red-glow);
            border-color: rgba(235,10,30,0.4);
            color: #ff7b84;
        }

        .alert-warning {
            background: rgba(255,193,7,0.18);
            border-color: rgba(255,193,7,0.4);
            color: #ffc107;
        }

        .alert i { flex-shrink: 0; margin-top: 2px; }

        .auth-block {
            padding: 1rem;
            background: var(--black-3);
            border: 1px solid var(--border-2);
            border-radius: 4px;
            text-align: center;
            font-size: 12px;
            color: var(--silver-2);
        }

        .auth-block a {
            color: var(--red);
            text-decoration: none;
            font-weight: 600;
        }

        .auth-block a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="register-wrapper">
    <div class="register-card">
        <div class="register-header">
            <div class="brand-logo">
                <div class="brand-logo-ring"></div>
                <div class="brand-logo-ring"></div>
            </div>
            <div class="register-title">TAG BODY PAINT <span>STOCK</span></div>
            <div class="register-subtitle">Bengkel Management</div>
        </div>

        {{-- Error Messages --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- Check if user can register --}}
        @if (auth()->check() && !auth()->user()->is_admin)
            <div class="alert alert-warning">
                <i class="bi bi-info-circle-fill"></i>
                <span>Hanya admin yang dapat membuat akun pengguna baru</span>
            </div>
            <div class="auth-block">
                <p>Anda tidak memiliki izin untuk membuat akun. Silakan hubungi <strong>admin bengkel</strong> Anda.</p>
                <p style="margin-top: 0.5rem;">
                    <a href="{{ route('login') }}">Kembali ke Login</a>
                </p>
            </div>
        @elseif (!auth()->check() || auth()->user()->is_admin)
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                        value="{{ old('name') }}" placeholder="Nama Lengkap" required autofocus>
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                        value="{{ old('username') }}" placeholder="username" required>
                    @error('username')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                        value="{{ old('email') }}" placeholder="email@example.com" required>
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                        placeholder="••••••••" required>
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" 
                        placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-person-plus"></i> Buat Akun
                </button>
            </form>

            <div class="register-footer">
                Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
            </div>
        @else
            <div class="auth-block">
                <p>Akses ditolak. Silakan login kembali.</p>
                <p style="margin-top: 0.5rem;">
                    <a href="{{ route('login') }}">Kembali ke Login</a>
                </p>
            </div>
        @endif
    </div>
</div>

</body>
</html>
