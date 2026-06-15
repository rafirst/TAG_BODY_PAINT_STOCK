@props([
    'title' => 'Authentication',
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — TAG BODY PAINT STOCK</title>

    {{-- Google Fonts: Rajdhani (display otomotif) + DM Sans (body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ════════════════════════════════════════════════
           CSS VARIABLES — TOYOTA PALETTE
        ════════════════════════════════════════════════ */
        :root {
            --black:      #0a0a0a;
            --black-2:    #111111;
            --black-3:    #1a1a1a;
            --black-4:    #222222;
            --panel:      #161616;
            --border:     #2a2a2a;
            --border-2:   #333333;

            --red:        #EB0A1E;   /* Toyota Red */
            --red-dark:   #c00818;
            --red-glow:   rgba(235,10,30,0.18);

            --silver:     #C0C0C0;
            --silver-2:   #8a8a8a;
            --silver-3:   #505050;

            --white:      #F5F5F5;
            --white-dim:  #aaaaaa;

            --font-display: 'Rajdhani', sans-serif;
            --font-body:    'DM Sans', sans-serif;

            --radius:     4px;
            --radius-lg:  8px;
            --transition: 0.2s cubic-bezier(0.4,0,0.2,1);
        }

        /* ════════════════════════════════════════════════
           RESET & BASE
        ════════════════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font-body);
            background-color: var(--black);
            color: var(--white);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            line-height: 1.6;
            padding: 2rem;
        }

        /* Diagonal carbon-fiber texture overlay */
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

        /* ════════════════════════════════════════════════
           AUTH CONTAINER
        ════════════════════════════════════════════════ */
        .auth-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 3rem 2rem;
        }

        .auth-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-bottom: 2rem;
            text-decoration: none;
        }

        .auth-logo {
            width: 40px;
            height: 40px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-logo::before {
            content: 'T';
            font-family: var(--font-display);
            font-size: 24px;
            font-weight: 700;
            color: var(--red);
            position: relative;
            z-index: 2;
        }

        .auth-logo-ring {
            position: absolute;
            inset: 0;
            border: 2px solid var(--red);
            border-radius: 50%;
            opacity: 0.6;
        }

        .auth-logo-ring:nth-child(2) {
            width: 60%;
            height: 100%;
            left: 20%;
            border-radius: 50%;
        }

        .auth-brand-name {
            font-family: var(--font-display);
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 2px;
            color: var(--white);
            text-transform: uppercase;
        }

        .auth-brand-name span {
            color: var(--red);
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="auth-container">
        <a href="{{ route('home') }}" class="auth-header">
            <div class="auth-logo">
                <div class="auth-logo-ring"></div>
                <div class="auth-logo-ring" style="animation-delay: 0.3s;"></div>
            </div>
            <div>
                <div class="auth-brand-name">Stock<span>Pit</span></div>
            </div>
        </a>

        {{ $slot }}
    </div>
</body>
</html>
