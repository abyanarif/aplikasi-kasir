<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 — Terjadi Kesalahan Sistem | Toko ATK</title>

    <style>
        /* ─── Material 3 design tokens (mirrors layouts/app.blade.php palette) ─── */
        :root {
            --color-primary:            #312e81;
            --color-primary-container:  #e0e7ff;
            --color-on-primary:         #ffffff;
            --color-surface:            #f7f9fb;
            --color-surface-container:  #eceef0;
            --color-surface-lowest:     #ffffff;
            --color-outline:            #c8c5d0;
            --color-outline-variant:    #e0e3e5;
            --color-on-surface:         #191c1e;
            --color-on-surface-variant: #47464f;
            --color-error:              #ba1a1a;
            --color-error-bg:           #ffdad6;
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

        /* ── Top bar ── */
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
        .header-brand { font-weight: 800; font-size: 18px; letter-spacing: -.025em; }
        .header-sub   { font-size: 10px; color: #a5b4fc; font-weight: 600; text-transform: uppercase; letter-spacing: .1em; }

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
            max-width: 500px;
            width: 100%;
            padding: 40px 36px;
            text-align: center;
        }

        /* ── Error badge ── */
        .badge-500 {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px; height: 80px;
            background: var(--color-error-bg);
            border: 2px solid #fca5a5;
            border-radius: 20px;
            margin-bottom: 20px;
        }
        .badge-500 svg { width: 40px; height: 40px; stroke: var(--color-error); }

        .error-code {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--color-error);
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
            margin-bottom: 24px;
        }

        /* ── Log tip box ── */
        .log-tip {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 12px;
            color: #991b1b;
            text-align: left;
            margin-bottom: 24px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .log-tip svg { width: 16px; height: 16px; stroke: #dc2626; flex-shrink: 0; margin-top: 1px; }
        .log-tip strong { display: block; margin-bottom: 2px; font-size: 12px; }
        .log-path {
            font-family: 'Courier New', monospace;
            font-size: 11px;
            background: #fee2e2;
            border-radius: 4px;
            padding: 1px 5px;
        }

        .divider {
            border: none;
            border-top: 1px solid var(--color-outline-variant);
            margin: 0 0 24px;
        }

        /* ── Buttons ── */
        .btn-row { display: flex; gap: 12px; flex-wrap: wrap; }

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
        .btn-secondary:hover { background: #e2e8f0; color: #1e293b; }
        .btn-reload {
            background: #fef2f2;
            color: var(--color-error);
            border: 1px solid #fecaca;
        }
        .btn-reload:hover { background: #fee2e2; }

        .btn svg { width: 16px; height: 16px; }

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

            {{-- 500 icon badge --}}
            <div class="badge-500">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                </svg>
            </div>

            <div class="error-code">Error 500</div>
            <h1 class="error-title">Terjadi Kesalahan Sistem</h1>
            <p class="error-desc">
                Sistem kasir mengalami gangguan internal. Data transaksi Anda aman —
                semua operasi database menggunakan transaksi atomik sehingga tidak terjadi data korup.
            </p>

            {{-- Log path hint for admin/technician --}}
            <div class="log-tip">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M6.75 7.5 3 12l3.75 4.5M17.25 7.5 21 12l-3.75 4.5m-5.25-9 1.5 9"/>
                </svg>
                <div>
                    <strong>Teknisi: Periksa log error di:</strong>
                    <code class="log-path">storage/logs/laravel.log</code>
                    &nbsp;untuk melihat stack trace lengkap.
                    @if(isset($exception) && config('app.debug'))
                        <br><br><em>{{ $exception->getMessage() }}</em>
                    @endif
                </div>
            </div>

            <hr class="divider">

            <div class="btn-row">
                <button onclick="window.location.reload()" class="btn btn-reload">
                    {{-- refresh-cw icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
                    </svg>
                    Muat Ulang
                </button>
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
                          d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                </svg>
                Data transaksi aman — SQLite WAL mode aktif &amp; transaksi atomik terlindungi
            </div>

        </div>
    </main>

</body>
</html>
