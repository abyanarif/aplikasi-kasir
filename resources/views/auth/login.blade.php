<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Toko ATK Cashier</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-tr from-slate-900 via-indigo-950 to-slate-900 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-8 shadow-2xl space-y-8">
        <!-- Logo & Header -->
        <div class="text-center space-y-2">
            <div class="inline-flex bg-indigo-500/20 text-indigo-300 p-4 rounded-2xl border border-indigo-400/20 shadow-inner">
                <i data-lucide="shopping-cart" class="w-10 h-10"></i>
            </div>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Toko ATK POS</h1>
            <p class="text-indigo-200 text-sm font-medium">Sistem Kasir &amp; Inventaris Toko Alat Tulis</p>
        </div>

        <!-- Alert messages -->
        @if (session('success'))
        <div class="p-4 bg-emerald-500/20 border border-emerald-500/30 rounded-2xl text-emerald-200 text-xs font-semibold flex items-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400 flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if ($errors->any())
        <div class="p-4 bg-rose-500/20 border border-rose-500/30 rounded-2xl text-rose-200 text-xs font-semibold flex flex-col gap-1">
            @foreach ($errors->all() as $error)
            <div class="flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-400 flex-shrink-0"></i>
                <span>{{ $error }}</span>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Login Form -->
        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf
            
            <div class="space-y-1">
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-indigo-200">Alamat Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-indigo-300">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </div>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                        class="w-full bg-slate-900/50 border border-white/10 rounded-2xl pl-10 pr-4 py-3.5 text-white placeholder-indigo-300/50 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 outline-none text-sm"
                        placeholder="contoh: kasir@toko.com">
                </div>
            </div>

            <div class="space-y-1">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-indigo-200">Kata Sandi</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-indigo-300">
                        <i data-lucide="key-round" class="w-4 h-4"></i>
                    </div>
                    <input type="password" name="password" id="password" required
                        class="w-full bg-slate-900/50 border border-white/10 rounded-2xl pl-10 pr-4 py-3.5 text-white placeholder-indigo-300/50 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 outline-none text-sm"
                        placeholder="••••••••">
                </div>
            </div>

            <div class="flex items-center justify-between text-xs text-indigo-200 font-semibold pt-1">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="rounded border-white/20 bg-slate-900 text-indigo-600 focus:ring-0 focus:ring-offset-0">
                    <span>Ingat Saya</span>
                </label>
            </div>

            <button type="submit" 
                class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 px-6 rounded-2xl shadow-lg hover:shadow-indigo-500/20 transform hover:-translate-y-0.5 active:translate-y-0 transition duration-200 text-sm tracking-wide">
                Masuk ke Aplikasi
            </button>
        </form>

        <div class="border-t border-white/10 pt-4 text-center">
            <p class="text-[11px] text-indigo-300 font-medium">Demo Akun: <br>Admin: <span class="text-white">admin@toko.com</span> | Kasir: <span class="text-white">cashier@toko.com</span><br>Sandi: <span class="text-white">admin123</span> / <span class="text-white">cashier123</span></p>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
