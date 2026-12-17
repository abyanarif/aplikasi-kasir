<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "error-container": "#ffdad6",
                        "secondary-container": "#82f5c1",
                        "primary-container": "#1e1b4b",
                        "secondary-fixed-dim": "#68dba9",
                        "inverse-surface": "#2d3133",
                        "primary-fixed": "#e3dfff",
                        "on-primary-container": "#8683ba",
                        "secondary": "#006c4a",
                        "surface-tint": "#5b598c",
                        "on-primary-fixed-variant": "#444173",
                        "surface-bright": "#f7f9fb",
                        "surface": "#f7f9fb",
                        "outline": "#787680",
                        "outline-variant": "#c8c5d0",
                        "tertiary-container": "#4c0010",
                        "on-primary": "#ffffff",
                        "primary": "#070235",
                        "on-secondary-fixed": "#002114",
                        "surface-container-high": "#e6e8ea",
                        "on-primary-fixed": "#181445",
                        "on-surface": "#191c1e",
                        "on-tertiary-fixed-variant": "#920028",
                        "surface-container-highest": "#e0e3e5",
                        "on-background": "#191c1e",
                        "error": "#ba1a1a",
                        "tertiary-fixed-dim": "#ffb3b6",
                        "on-secondary-fixed-variant": "#005137",
                        "tertiary": "#210004",
                        "on-tertiary-container": "#ff395b",
                        "surface-container-lowest": "#ffffff",
                        "on-error": "#ffffff",
                        "secondary-fixed": "#85f8c4",
                        "on-tertiary": "#ffffff",
                        "on-surface-variant": "#47464f",
                        "on-secondary-container": "#00714e",
                        "on-secondary": "#ffffff",
                        "background": "#f7f9fb",
                        "surface-container-low": "#f2f4f6",
                        "primary-fixed-dim": "#c4c1fb",
                        "inverse-primary": "#c4c1fb",
                        "surface-dim": "#d8dadc",
                        "on-error-container": "#93000a",
                        "inverse-on-surface": "#eff1f3",
                        "surface-variant": "#e0e3e5",
                        "surface-container": "#eceef0",
                        "tertiary-fixed": "#ffdada",
                        "on-tertiary-fixed": "#40000c"
                    },
                    spacing: {
                        "unit": "4px",
                        "gutter": "12px",
                        "xs": "4px",
                        "sm": "8px",
                        "md": "12px",
                        "lg": "16px",
                        "xl": "24px",
                        "margin-desktop": "24px",
                        "margin-mobile": "16px"
                    }
                }
            }
        }
    </script>

    <title>ATK Cashier — @yield('title', 'Toko Alat Tulis')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <!-- Tailwind & JS Assets via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine JS CDN for reactive state -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* ─── Base typography ─────────────────────────────────────────── */
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }

        /* ─── Sidebar nav active left-bar accent ─────────────────────── */
        .nav-active-bar {
            position: relative;
        }
        .nav-active-bar::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 55%;
            width: 3px;
            background: linear-gradient(to bottom, #818cf8, #4f46e5);
            border-radius: 0 4px 4px 0;
        }

        /* ─── Custom thin scrollbar ───────────────────────────────────── */
        .scrollbar-thin::-webkit-scrollbar { width: 4px; height: 4px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: transparent; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* ─── Alert entrance animation ────────────────────────────────── */
        @keyframes alertSlideIn {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .alert-animate { animation: alertSlideIn 0.3s ease forwards; }

        /* ─── Header gradient ─────────────────────────────────────────── */
        .header-bg {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #3730a3 100%);
        }

        /* ─── Global print / thermal receipt rules ────────────────────── */
        /* Removes browser-injected URL/date headers and footers           */
        /* that appear on thermal receipt paper when window.print() fires  */
        @media print {
            @page {
                margin: 0;          /* Zero browser margins → no page headers/footers */
                size: auto;         /* Let the thermal printer driver control paper size */
            }

            /* Hide navigation chrome entirely on print */
            header,
            aside,
            nav,
            .print\:hidden {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-background text-on-background antialiased min-h-screen flex flex-col">

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- TOP NAVIGATION BAR                                            -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <header class="header-bg text-white shadow-xl sticky top-0 z-40 print:hidden border-b border-indigo-800/50">
        <div class="max-w-screen-2xl mx-auto px-lg sm:px-xl lg:px-xl">
            <div class="flex items-center justify-between h-16">

                <!-- Brand / Logo -->
                <div class="flex items-center gap-md">
                    <div class="bg-white/10 backdrop-blur-sm border border-white/20 text-white p-sm rounded-xl shadow-lg flex items-center justify-center">
                        <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="font-extrabold text-lg tracking-tight text-white block leading-tight">Toko ATK</span>
                        <span class="text-[10px] text-indigo-300 block font-semibold tracking-widest uppercase leading-tight">Point of Sale System</span>
                    </div>
                </div>

                <!-- Right: User info pill + Logout -->
                <div class="flex items-center gap-md">

                    <!-- User info (desktop) -->
                    <div class="hidden md:flex items-center gap-md bg-white/10 backdrop-blur-sm border border-white/15 px-md py-sm rounded-xl">
                        <div class="h-7 w-7 rounded-full bg-gradient-to-br from-indigo-400 to-indigo-600 text-white flex items-center justify-center font-extrabold text-xs ring-1 ring-white/30">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white leading-tight">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] text-indigo-300 font-semibold capitalize leading-tight">
                                {{ Auth::user()->role === 'admin' ? 'Administrator' : 'Kasir' }}
                            </p>
                        </div>
                    </div>

                    <div class="h-7 w-px bg-white/20"></div>

                    <!-- Logout -->
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="group text-indigo-200 hover:text-white transition-all duration-200 flex items-center gap-sm text-xs font-semibold hover:bg-white/10 px-md py-sm rounded-xl border border-transparent hover:border-white/15">
                            <i data-lucide="log-out" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform duration-200"></i>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- MAIN BODY: SIDEBAR + CONTENT                                  -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <div class="flex flex-1 max-w-screen-2xl mx-auto w-full px-lg sm:px-xl lg:px-xl py-xl gap-xl print:p-0">

        <!-- ─────────────────────────────────────────── SIDEBAR ──────── -->
        <aside class="w-60 flex-shrink-0 print:hidden hidden lg:block">
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant p-lg shadow-md space-y-md sticky top-[84px]">

                <!-- User Profile Card -->
                <div class="flex items-center gap-md bg-gradient-to-br from-indigo-50 to-slate-50 p-md rounded-xl border border-indigo-100/70 shadow-inner">
                    <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-indigo-700 text-white flex items-center justify-center font-extrabold text-base shadow-md ring-2 ring-indigo-200/80 flex-shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-slate-800 text-sm leading-tight truncate">{{ Auth::user()->name }}</p>
                        <span class="mt-0.5 inline-block px-2 py-0.5 text-[9px] uppercase font-extrabold tracking-wider rounded-md
                            {{ Auth::user()->role === 'admin'
                                ? 'bg-violet-100 text-violet-700 border border-violet-200'
                                : 'bg-indigo-100 text-indigo-700 border border-indigo-200' }}">
                            {{ Auth::user()->role === 'admin' ? 'Administrator' : 'Kasir' }}
                        </span>
                    </div>
                </div>

                <!-- Divider -->
                <div class="h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent"></div>

                <!-- Navigation links -->
                <nav class="space-y-0.5">
                    @if(auth()->user()->role === 'cashier')
                    <p class="text-[9px] font-extrabold text-slate-400 uppercase tracking-[0.15em] px-3 pb-1">Checkout &amp; Logs</p>

                    <a href="{{ route('cashier.pos') }}"
                        class="nav-active-bar flex items-center gap-md px-md py-sm rounded-xl text-sm font-semibold transition-all duration-200
                            {{ request()->routeIs('cashier.pos')
                                ? 'bg-indigo-600 text-white shadow-md'
                                : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i data-lucide="monitor-play" class="w-4 h-4 flex-shrink-0"></i>
                        <span>POS Checkout</span>
                    </a>

                    <a href="{{ route('transactions.index') }}"
                        class="flex items-center gap-md px-md py-sm rounded-xl text-sm font-semibold transition-all duration-200
                            {{ request()->routeIs('transactions.index')
                                ? 'bg-indigo-600 text-white shadow-md'
                                : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i data-lucide="receipt" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Riwayat Transaksi</span>
                    </a>
                    @endif

                    @if(auth()->user()->role === 'admin')
                    <p class="text-[9px] font-extrabold text-slate-400 uppercase tracking-[0.15em] px-3 pb-1">Manajemen Admin</p>

                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-md px-md py-sm rounded-xl text-sm font-semibold transition-all duration-200
                            {{ request()->routeIs('admin.dashboard')
                                ? 'bg-indigo-600 text-white shadow-md'
                                : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.categories') }}"
                        class="flex items-center gap-md px-md py-sm rounded-xl text-sm font-semibold transition-all duration-200
                            {{ request()->routeIs('admin.categories')
                                ? 'bg-indigo-600 text-white shadow-md'
                                : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i data-lucide="folder-tree" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Kategori</span>
                    </a>

                    <a href="{{ route('admin.products') }}"
                        class="flex items-center gap-md px-md py-sm rounded-xl text-sm font-semibold transition-all duration-200
                            {{ request()->routeIs('admin.products*')
                                ? 'bg-indigo-600 text-white shadow-md'
                                : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i data-lucide="box" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Produk &amp; Bundling</span>
                    </a>

                    <!-- Low Stock Alert — dynamic badge counter -->
                    @php
                        $lowStockCount = \App\Models\Product::whereColumn('stock', '<', 'min_stock_threshold')->count();
                    @endphp
                    <a href="{{ route('admin.alerts') }}"
                        class="flex items-center justify-between px-md py-sm rounded-xl text-sm font-semibold transition-all duration-200
                            {{ request()->routeIs('admin.alerts')
                                ? 'bg-rose-600 text-white shadow-md'
                                : 'text-slate-600 hover:bg-rose-50 hover:text-rose-600' }}">
                        <div class="flex items-center gap-md">
                            <i data-lucide="alert-triangle"
                                class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('admin.alerts') ? '' : 'text-rose-500 animate-pulse' }}"></i>
                            <span>Stok Menipis</span>
                        </div>
                        @if ($lowStockCount > 0)
                        <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-[10px] font-extrabold leading-none rounded-full
                            {{ request()->routeIs('admin.alerts') ? 'bg-white text-rose-600' : 'bg-rose-500 text-white' }}">
                            {{ $lowStockCount }}
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('admin.internal-supply.index') }}"
                        class="flex items-center gap-md px-md py-sm rounded-xl text-sm font-semibold transition-all duration-200
                            {{ request()->routeIs('admin.internal-supply.index')
                                ? 'bg-indigo-600 text-white shadow-md'
                                : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i data-lucide="clipboard-list" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Log Bahan Baku</span>
                    </a>

                    <a href="{{ route('admin.reports') }}"
                        class="flex items-center gap-md px-md py-sm rounded-xl text-sm font-semibold transition-all duration-200
                            {{ request()->routeIs('admin.reports')
                                ? 'bg-indigo-600 text-white shadow-md'
                                : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i data-lucide="line-chart" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Laporan Keuangan</span>
                    </a>

                    <a href="{{ route('admin.cashiers.index') }}"
                        class="flex items-center gap-md px-md py-sm rounded-xl text-sm font-semibold transition-all duration-200
                            {{ request()->routeIs('admin.cashiers.index')
                                ? 'bg-indigo-600 text-white shadow-md'
                                : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i data-lucide="users" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Manajemen Kasir</span>
                    </a>
                    @endif
                </nav>
            </div>
        </aside>

        <!-- ─────────────────────────────────────── MAIN CONTENT ──────── -->
        <main class="flex-1 min-w-0 print:p-0">

            <!-- Session Success Alert -->
            @if(session('success'))
            <div class="alert-animate mb-5 p-lg bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-500 rounded-r-2xl shadow-sm text-emerald-800 flex items-center justify-between print:hidden">
                <div class="flex items-center gap-md">
                    <div class="p-sm bg-emerald-100 rounded-lg flex-shrink-0">
                        <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                    </div>
                    <span class="font-semibold text-sm">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()"
                    class="text-emerald-400 hover:text-emerald-600 transition p-sm hover:bg-emerald-100 rounded-lg flex-shrink-0">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            @endif

            <!-- Session Error Alert -->
            @if(session('error'))
            <div class="alert-animate mb-5 p-lg bg-rose-50 border border-rose-200 border-l-4 border-l-rose-500 rounded-r-2xl shadow-sm text-rose-800 flex items-center justify-between print:hidden">
                <div class="flex items-center gap-md">
                    <div class="p-sm bg-rose-100 rounded-lg flex-shrink-0">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i>
                    </div>
                    <span class="font-semibold text-sm">{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()"
                    class="text-rose-400 hover:text-rose-600 transition p-sm hover:bg-rose-100 rounded-lg flex-shrink-0">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- MOBILE BOTTOM NAVIGATION                                       -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <nav class="bg-surface-container-lowest border-t border-slate-200 sticky bottom-0 z-40 lg:hidden py-sm px-lg flex justify-around print:hidden shadow-lg">
        @if(auth()->user()->role === 'cashier')
        <a href="{{ route('cashier.pos') }}"
            class="flex flex-col items-center gap-xs px-md py-sm rounded-xl transition-all duration-200 text-xs font-bold
                {{ request()->routeIs('cashier.pos') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-500 hover:text-indigo-600' }}">
            <i data-lucide="monitor-play" class="w-5 h-5"></i>
            <span>POS</span>
        </a>
        <a href="{{ route('transactions.index') }}"
            class="flex flex-col items-center gap-xs px-md py-sm rounded-xl transition-all duration-200 text-xs font-bold
                {{ request()->routeIs('transactions.index') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-500 hover:text-indigo-600' }}">
            <i data-lucide="receipt" class="w-5 h-5"></i>
            <span>Transaksi</span>
        </a>
        @endif

        @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}"
            class="flex flex-col items-center gap-xs px-md py-sm rounded-xl transition-all duration-200 text-xs font-bold
                {{ request()->routeIs('admin.dashboard') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-500 hover:text-indigo-600' }}">
            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
            <span>Dash</span>
        </a>
        <a href="{{ route('admin.products') }}"
            class="flex flex-col items-center gap-xs px-md py-sm rounded-xl transition-all duration-200 text-xs font-bold
                {{ request()->routeIs('admin.products*') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-500 hover:text-indigo-600' }}">
            <i data-lucide="box" class="w-5 h-5"></i>
            <span>Produk</span>
        </a>
        <a href="{{ route('admin.alerts') }}"
            class="relative flex flex-col items-center gap-xs px-md py-sm rounded-xl transition-all duration-200 text-xs font-bold
                {{ request()->routeIs('admin.alerts') ? 'text-rose-600 bg-rose-50' : 'text-slate-500 hover:text-rose-600' }}">
            <i data-lucide="alert-triangle" class="w-5 h-5"></i>
            <span>Alert</span>
            @if ($lowStockCount > 0)
            <span class="absolute top-1 right-1 h-2 w-2 rounded-full bg-rose-500 ring-2 ring-white animate-ping"></span>
            @endif
        </a>
        @endif
    </nav>

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- SCRIPTS — Lucide + Security Lockdown                          -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <script>
        lucide.createIcons();

        // Frontend Security Lockdown
        // Disable right-click context menu
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });

        // Disable F12 and common developer tools shortcuts
        document.addEventListener('keydown', function(e) {
            // F12
            if (e.key === 'F12' || e.keyCode === 123) {
                e.preventDefault();
            }
            // Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+Shift+C
            if (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J' || e.key === 'C' || e.keyCode === 73 || e.keyCode === 74 || e.keyCode === 67)) {
                e.preventDefault();
            }
            // Ctrl+U (View Source)
            if (e.ctrlKey && (e.key === 'u' || e.key === 'U' || e.keyCode === 85)) {
                e.preventDefault();
            }
            // Ctrl+S (Save Page)
            if (e.ctrlKey && (e.key === 's' || e.key === 'S' || e.keyCode === 83)) {
                e.preventDefault();
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
