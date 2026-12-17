<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan | Toko ATK</title>

    <style>
        /* ─── Material 3 design tokens (mirrors layouts/app.blade.php palette) ─── */
        :root {
            --color-primary:            #312e81;    /* indigo-900 */
            --color-primary-container:  #e0e7ff;    /* indigo-100 */
            --color-on-primary:         #ffffff;
            --color-surface:            #f7f9fb;
            --color-surface-container:  #eceef0;
            --color-surface-lowest:     #ffffff;
            --color-outline:            #c8c5d0;
            --color-outline-variant:    #e0e3e5;
            --color-on-surface:         #191c1e;
            --color-on-surface-variant: #47464f;
            --color-tertiary-container: #4c0010;    /* rose (error) */
            --color-error:              #ba1a1a;
            --color-amber:              #b45309;
            --color-amber-bg:           #fef3c7;
            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font-sans);
            background-color: var(--color-surface);
            color: var(--color-on-surface);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Top bar (matches header-bg gradient) ── */
        .header {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #3730a3 100%);
            color: #fff;
            padding: 0 24px;
            height: 64px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,.25);
            flex-shrink: 0;
        }
        .header-icon {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 12px;
            width: 36px; height: 36px;
            display: flex; align-items: center; justify-content: center;
        }
        .header-brand  { font-weight: 800; font-size: 18px; letter-spacing: -.025em; }
        .header-sub    { font-size: 10px; color: #a5b4fc; font-weight: 600; text-transform: uppercase; letter-spacing: .1em; }

        /* ── Centered error card ── */
        .page {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }

        .card {
            background: var(--color-surface-lowest);
            border: 1px solid var(--color-outline-variant);
            border-radius: 24px;
            box-shadow: 0 8px 40px rgba(49,46,129,.10), 0 2px 8px rgba(0,0,0,.06);
            max-width: 480px;
            width: 100%;
            padding: 40px 36px;
            text-align: center;
        }

        /* ── Large 404 badge ── */
        .badge-404 {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px; height: 80px;
            background: var(--color-amber-bg);
            border: 2px solid #fcd34d;
            border-radius: 20px;
            margin-bottom: 20px;
        }
        .badge-404 svg { width: 40px; height: 40px; stroke: var(--color-amber); }

        .error-code {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--color-amber);
            margin-bottom: 8px;
        }

        .error-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--color-on-surface);
            margin-bottom: 10px;
            line-height: 1.25;
        }

        .error-desc {
            font-size: 14px;
            color: var(--color-on-surface-variant);
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .divider {
            border: none;
            border-top: 1px solid var(--color-outline-variant);
            margin: 0 0 28px;
        }

        /* ── Buttons ── */
        .btn-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: all .18s ease;
            border: none;
            cursor: pointer;
            white-space: nowrap;
            min-width: 140px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #3730a3);
            color: #fff;
            box-shadow: 0 4px 14px rgba(79,70,229,.35);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #4338ca, #312e81);
            box-shadow: 0 6px 20px rgba(79,70,229,.45);
            transform: translateY(-1px);
        }
        .btn-secondary {
            background: var(--color-surface-container);
            color: #334155;
            border: 1px solid var(--color-outline-variant);
        }
        .btn-secondary:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        .btn svg { width: 16px; height: 16px; }

        /* ── Info chip at bottom ── */
        .info-chip {
            margin-top: 24px;
            font-size: 11px;
            color: var(--color-on-surface-variant);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        .info-chip svg { width: 13px; height: 13px; stroke: #94a3b8; }
    </style>
</head>
<body>

    {{-- ── Header bar ── --}}
    <header class="header">
        <div class="header-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/>
                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
            </svg>
        </div>
        <div>
            <div class="header-brand">Toko ATK</div>
            <div class="header-sub">Point of Sale System</div>
        </div>
    </header>

    {{-- ── Error card ── --}}
    <main class="page">
        <div class="card">

            {{-- 404 icon badge --}}
            <div class="badge-404">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z"/>
                </svg>
            </div>

            <div class="error-code">Error 404</div>
            <h1 class="error-title">Halaman Tidak Ditemukan</h1>
            <p class="error-desc">
                Alamat halaman yang Anda akses tidak tersedia, sudah dipindahkan,
                atau memang tidak pernah ada. Silakan kembali ke halaman utama kasir.
            </p>

            <hr class="divider">

            <div class="btn-row">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : '/' }}"
                   onclick="history.back(); return false;"
                   class="btn btn-secondary">
                    {{-- arrow-left icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
                    </svg>
                    Kembali
                </a>
                <a href="{{ url('/') }}" class="btn btn-primary">
                    {{-- monitor-play icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25A2.25 2.25 0 0 1 5.25 3h13.5A2.25 2.25 0 0 1 21 5.25Z"/>
                    </svg>
                    Ke Halaman Utama
                </a>
            </div>

            <div class="info-chip">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                </svg>
                Sistem Kasir Offline — mode produksi lokal aktif
            </div>

        </div>
    </main>

</body>
</html>
