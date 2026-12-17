@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Dashboard Admin</h1>
            <p class="text-slate-500 font-medium mt-1">Ringkasan performa penjualan dan profitabilitas toko ATK Anda.</p>
        </div>
        <div class="text-sm font-semibold text-slate-500 bg-white border border-slate-200 px-4 py-2 rounded-xl shadow-sm">
            Tanggal Hari Ini: {{ date('d M Y') }}
        </div>
    </div>

    <!-- Stock Warning Alert Banner (If low stock exists) -->
    @if ($lowStockCount > 0)
    <div class="bg-rose-50 border-l-4 border-rose-600 p-4 rounded-r-2xl shadow-sm flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="bg-rose-100 text-rose-800 p-2 rounded-xl">
                <i data-lucide="alert-triangle" class="w-6 h-6 animate-bounce"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-rose-900 text-sm">Peringatan Stok Menipis!</h4>
                <p class="text-rose-700 text-xs mt-0.5">Ada {{ $lowStockCount }} produk yang stoknya berada di bawah ambang batas minimum.</p>
            </div>
        </div>
        <a href="{{ route('admin.alerts') }}" class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-sm">
            Lihat Produk
        </a>
    </div>
    @endif

    <!-- Finance Profit Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Today's profit -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition duration-200 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Keuntungan Hari Ini</span>
                <span class="p-2 bg-indigo-50 text-indigo-700 rounded-xl">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                </span>
            </div>
            <div class="mt-4">
                <h2 class="text-2xl font-black text-slate-900">Rp {{ number_format($todayStats['net_profit'], 0, ',', '.') }}</h2>
                <div class="flex items-center gap-1.5 mt-2">
                    <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                        {{ $todayStats['transactions_count'] }} Transaksi Berhasil
                    </span>
                </div>
            </div>
            <div class="border-t border-slate-100 mt-4 pt-3 flex flex-wrap justify-between text-[11px] font-bold text-slate-500 gap-y-1">
                <span>Omset: Rp {{ number_format($todayStats['revenue'], 0, ',', '.') }}</span>
                <span>HPP: Rp {{ number_format($todayStats['cogs'], 0, ',', '.') }}</span>
                <span>Operasional: Rp {{ number_format($todayStats['operational_expenses'], 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- This Week's profit -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition duration-200 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Keuntungan Minggu Ini</span>
                <span class="p-2 bg-emerald-50 text-emerald-700 rounded-xl">
                    <i data-lucide="trending-up" class="w-5 h-5"></i>
                </span>
            </div>
            <div class="mt-4">
                <h2 class="text-2xl font-black text-slate-900">Rp {{ number_format($weekStats['net_profit'], 0, ',', '.') }}</h2>
                <div class="flex items-center gap-1.5 mt-2">
                    <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                        {{ $weekStats['transactions_count'] }} Transaksi Berhasil
                    </span>
                </div>
            </div>
            <div class="border-t border-slate-100 mt-4 pt-3 flex flex-wrap justify-between text-[11px] font-bold text-slate-500 gap-y-1">
                <span>Omset: Rp {{ number_format($weekStats['revenue'], 0, ',', '.') }}</span>
                <span>HPP: Rp {{ number_format($weekStats['cogs'], 0, ',', '.') }}</span>
                <span>Operasional: Rp {{ number_format($weekStats['operational_expenses'], 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- This Month's profit -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition duration-200 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Keuntungan Bulan Ini</span>
                <span class="p-2 bg-blue-50 text-blue-700 rounded-xl">
                    <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                </span>
            </div>
            <div class="mt-4">
                <h2 class="text-2xl font-black text-slate-900">Rp {{ number_format($monthStats['net_profit'], 0, ',', '.') }}</h2>
                <div class="flex items-center gap-1.5 mt-2">
                    <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                        {{ $monthStats['transactions_count'] }} Transaksi Berhasil
                    </span>
                </div>
            </div>
            <div class="border-t border-slate-100 mt-4 pt-3 flex flex-wrap justify-between text-[11px] font-bold text-slate-500 gap-y-1">
                <span>Omset: Rp {{ number_format($monthStats['revenue'], 0, ',', '.') }}</span>
                <span>HPP: Rp {{ number_format($monthStats['cogs'], 0, ',', '.') }}</span>
                <span>Operasional: Rp {{ number_format($monthStats['operational_expenses'], 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Quick Overview grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent transactions table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-slate-800 text-lg">5 Transaksi Terakhir</h3>
                <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">
                    Lihat Semua <span class="ml-0.5">&rarr;</span>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase text-[10px] tracking-wider">
                            <th class="pb-3">Invoice</th>
                            <th class="pb-3">Kasir</th>
                            <th class="pb-3">Tanggal</th>
                            <th class="pb-3">Total</th>
                            <th class="pb-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($recentTransactions as $tx)
                        <tr class="text-slate-700">
                            <td class="py-3 font-semibold text-slate-900">{{ $tx->invoice_number }}</td>
                            <td class="py-3">{{ $tx->user->name }}</td>
                            <td class="py-3 text-slate-500 text-xs">{{ $tx->created_at->format('d M Y H:i') }}</td>
                            <td class="py-3 font-semibold text-slate-900">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</td>
                            <td class="py-3">
                                @if ($tx->status === 'success')
                                <span class="px-2 py-0.5 text-[10px] rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100">Sukses</span>
                                @else
                                <span class="px-2 py-0.5 text-[10px] rounded-full bg-rose-50 text-rose-700 border border-rose-100">Refunded</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-slate-400">Belum ada transaksi hari ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inventory Stats -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
            <h3 class="font-bold text-slate-800 text-lg">Informasi Toko</h3>
            
            <div class="divide-y divide-slate-100">
                <div class="py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="p-2 bg-indigo-50 text-indigo-600 rounded-lg"><i data-lucide="box" class="w-4 h-4"></i></span>
                        <span class="text-sm font-medium text-slate-600">Total Produk Unik</span>
                    </div>
                    <span class="font-bold text-slate-800">{{ \App\Models\Product::count() }}</span>
                </div>

                <div class="py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="p-2 bg-indigo-50 text-indigo-600 rounded-lg"><i data-lucide="folder-open" class="w-4 h-4"></i></span>
                        <span class="text-sm font-medium text-slate-600">Total Kategori</span>
                    </div>
                    <span class="font-bold text-slate-800">{{ \App\Models\Category::count() }}</span>
                </div>

                <div class="py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="p-2 bg-indigo-50 text-indigo-600 rounded-lg"><i data-lucide="shopping-bag" class="w-4 h-4"></i></span>
                        <span class="text-sm font-medium text-slate-600">Total Produk Terjual (Sukses)</span>
                    </div>
                    <span class="font-bold text-slate-800">
                        {{ \App\Models\TransactionDetail::whereHas('transaction', function($q) { $q->where('status', 'success'); })->sum('quantity') }} pcs
                    </span>
                </div>

                <div class="py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="p-2 bg-indigo-50 text-indigo-600 rounded-lg"><i data-lucide="undo-2" class="w-4 h-4"></i></span>
                        <span class="text-sm font-medium text-slate-600">Total Refund Log</span>
                    </div>
                    <span class="font-bold text-slate-800">{{ \App\Models\RefundLog::count() }}</span>
                </div>
            </div>

            <div class="pt-2">
                <a href="{{ route('cashier.pos') }}" class="w-full inline-flex justify-center items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition duration-200 shadow-sm text-sm">
                    <i data-lucide="play" class="w-4 h-4"></i>
                    <span>Buka POS Kasir</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
