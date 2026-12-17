@extends('layouts.app')

@section('title', 'Buka Shift Kasir')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-3xl border border-slate-200 shadow-xl p-8 space-y-6">
        <!-- Icon & Header -->
        <div class="text-center space-y-2">
            <div class="inline-flex bg-indigo-50 text-indigo-600 p-4 rounded-2xl border border-indigo-100 shadow-inner">
                <i data-lucide="wallet-cards" class="w-10 h-10"></i>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Buka Shift Kasir</h1>
            <p class="text-slate-500 text-xs font-semibold">Silakan masukkan jumlah modal awal tunai dalam laci (cash float) untuk memulai pelayanan transaksi.</p>
        </div>

        <!-- Opening Shift Form -->
        <form action="{{ route('cashier.shift-open') }}" method="POST" class="space-y-5">
            @csrf
            
            <div class="space-y-1.5">
                <label for="opening_cash" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Modal Awal Tunai (Floating Cash)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 font-extrabold text-sm">Rp</span>
                    <input 
                        type="number" 
                        name="opening_cash" 
                        id="opening_cash" 
                        value="100000" 
                        required 
                        autofocus
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-10 pr-4 py-3.5 text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 outline-none text-base font-extrabold shadow-inner"
                        placeholder="Contoh: 100000">
                </div>
                <p class="text-[10px] text-slate-400 font-semibold">Uang tunai fisik pecahan kecil yang disiapkan di dalam laci uang (drawer) sebagai kembalian awal.</p>
            </div>

            <button type="submit" 
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-6 rounded-2xl shadow-md hover:shadow-indigo-600/10 transform hover:-translate-y-0.5 active:translate-y-0 transition duration-200 text-sm tracking-wide flex items-center justify-center gap-2">
                <i data-lucide="play-circle" class="w-4 h-4"></i>
                Buka Shift & Masuk POS
            </button>
        </form>

        <div class="border-t border-slate-100 pt-4 text-center">
            <span class="text-[10px] text-slate-400 font-semibold">Nama Kasir: <span class="text-slate-700 font-extrabold">{{ Auth::user()->name }}</span></span>
        </div>
    </div>
</div>
@endsection
