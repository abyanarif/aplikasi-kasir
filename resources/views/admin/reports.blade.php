@extends('layouts.app')

@section('title', 'Laporan Keuntungan')

@section('content')
<div class="space-y-xl">

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- PAGE HEADER                                                     --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="flex items-start justify-between gap-lg">
        <div>
            <div class="flex items-center gap-sm mb-xs">
                <div class="p-sm bg-indigo-100 rounded-lg">
                    <i data-lucide="line-chart" class="w-4 h-4 text-indigo-600"></i>
                </div>
                <span class="text-[10px] font-extrabold text-indigo-600 uppercase tracking-widest">Financial Reports</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Laporan Pendapatan &amp; Keuntungan</h1>
            <p class="text-sm text-slate-500 font-medium mt-1">Hitung pendapatan kotor, HPP (COGS), dan keuntungan bersih secara akurat.</p>
        </div>
        {{-- Period badge --}}
        <div class="hidden sm:flex items-center gap-sm bg-slate-100 border border-slate-200 px-md py-sm rounded-xl flex-shrink-0 mt-1">
            <i data-lucide="calendar-range" class="w-3.5 h-3.5 text-slate-500"></i>
            <span class="text-xs font-bold text-slate-600 whitespace-nowrap">
                {{ \Carbon\Carbon::parse($startDateInput)->format('d M Y') }} –
                {{ \Carbon\Carbon::parse($endDateInput)->format('d M Y') }}
            </span>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- FILTER FORM                                                     --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-slate-200 shadow-md p-lg">
        <div class="flex items-center gap-sm mb-lg">
            <i data-lucide="filter" class="w-4 h-4 text-slate-500"></i>
            <h2 class="text-sm font-extrabold text-slate-700 uppercase tracking-wider">Filter Rentang Tanggal</h2>
        </div>
        <form action="{{ route('admin.reports') }}" method="GET">
            <div class="flex flex-col md:flex-row items-end gap-lg">
                {{-- Start date --}}
                <div class="flex-1 space-y-md w-full">
                    <label for="start_date" class="block text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Tanggal Mulai</label>
                    <input type="date" name="start_date" id="start_date"
                        value="{{ $startDateInput }}" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-lg py-md text-slate-800 text-sm font-semibold outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all duration-200">
                </div>

                {{-- End date --}}
                <div class="flex-1 space-y-md w-full">
                    <label for="end_date" class="block text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Tanggal Selesai</label>
                    <input type="date" name="end_date" id="end_date"
                        value="{{ $endDateInput }}" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-lg py-md text-slate-800 text-sm font-semibold outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all duration-200">
                </div>

                {{-- Action buttons --}}
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-md w-full md:w-auto">
                    {{-- Apply filter --}}
                    <button type="submit"
                        class="h-11 px-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl flex items-center justify-center gap-sm transition-all duration-200 shadow-md hover:shadow-lg whitespace-nowrap">
                        <i data-lucide="filter" class="w-4 h-4"></i>
                        <span>Terapkan Filter</span>
                    </button>

                    {{-- Export Excel — inline style for 32-bit monitor colour fallback --}}
                    <a href="{{ route('admin.export-financials', request()->all()) }}"
                        class="h-11 px-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl flex items-center justify-center gap-sm transition-all duration-200 shadow-md hover:shadow-lg whitespace-nowrap"
                        style="color: #ffffff; background-color: #059669;">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4 text-white"></i>
                        <span>Unduh Excel</span>
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- KPI SUMMARY CARDS                                              --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-lg">

        {{-- Revenue card --}}
        <div class="bg-surface-container-lowest rounded-2xl border border-slate-200 shadow-md overflow-hidden flex flex-col">
            <div class="h-1 bg-gradient-to-r from-indigo-500 to-indigo-400"></div>
            <div class="p-lg flex flex-col justify-between flex-1">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Total Revenue</span>
                    <div class="p-sm bg-indigo-50 text-indigo-700 rounded-xl ring-1 ring-indigo-100">
                        <i data-lucide="wallet" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <h2 class="text-xl font-black text-slate-900 whitespace-nowrap">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</h2>
                    <p class="text-[10px] text-slate-500 mt-1 font-medium">Berdasarkan transaksi berstatus sukses.</p>
                </div>
            </div>
        </div>

        {{-- COGS card --}}
        <div class="bg-surface-container-lowest rounded-2xl border border-slate-200 shadow-md overflow-hidden flex flex-col">
            <div class="h-1 bg-gradient-to-r from-amber-500 to-amber-400"></div>
            <div class="p-lg flex flex-col justify-between flex-1">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Total COGS (HPP)</span>
                    <div class="p-sm bg-amber-50 text-amber-700 rounded-xl ring-1 ring-amber-100">
                        <i data-lucide="receipt" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <h2 class="text-xl font-black text-slate-900 whitespace-nowrap">Rp {{ number_format($stats['cogs'], 0, ',', '.') }}</h2>
                    <p class="text-[10px] text-slate-500 mt-1 font-medium">Biaya modal awal barang yang terjual.</p>
                </div>
            </div>
        </div>

        {{-- Operational expenses card --}}
        <div class="bg-surface-container-lowest rounded-2xl border border-slate-200 shadow-md overflow-hidden flex flex-col">
            <div class="h-1 bg-gradient-to-r from-rose-500 to-rose-400"></div>
            <div class="p-lg flex flex-col justify-between flex-1">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Biaya Operasional</span>
                    <div class="p-sm bg-rose-50 text-rose-700 rounded-xl ring-1 ring-rose-100">
                        <i data-lucide="scissors" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <h2 class="text-xl font-black text-slate-900 whitespace-nowrap">Rp {{ number_format($stats['operational_expenses'], 0, ',', '.') }}</h2>
                    <p class="text-[10px] text-slate-500 mt-1 font-medium">Biaya bahan baku operasional copy center.</p>
                </div>
            </div>
        </div>

        {{-- Net Profit card — elevated hero card --}}
        <div class="rounded-2xl border border-emerald-200/80 shadow-md overflow-hidden flex flex-col"
            style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 60%, #d1fae5 100%);">
            <div class="h-1 bg-gradient-to-r from-emerald-600 to-teal-500"></div>
            <div class="p-lg flex flex-col justify-between flex-1">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold text-emerald-700 uppercase tracking-widest">Net Profit (Bersih)</span>
                    <div class="p-sm bg-emerald-100 text-emerald-700 rounded-xl ring-1 ring-emerald-200">
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <h2 class="text-xl font-black text-emerald-900 whitespace-nowrap">Rp {{ number_format($stats['net_profit'], 0, ',', '.') }}</h2>
                    <p class="text-[10px] text-emerald-600 mt-1 font-medium">Omset − HPP − Biaya Operasional.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- REFUND ADJUSTMENT NOTICE                                       --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    @if ($stats['refunded_count'] > 0)
    <div class="bg-amber-50 border border-amber-200 border-l-4 border-l-amber-500 p-lg rounded-r-2xl shadow-sm text-slate-700 text-xs">
        <div class="flex items-center gap-sm font-bold text-amber-900 text-sm mb-1">
            <i data-lucide="info" class="w-4 h-4 text-amber-600"></i>
            <span>Penyesuaian Finansial Refund Aktif</span>
        </div>
        <p>Terdapat <strong>{{ $stats['refunded_count'] }} transaksi yang dibatalkan/refund</strong> dengan total nilai
            <strong class="whitespace-nowrap">Rp {{ number_format($stats['refunded_amount'], 0, ',', '.') }}</strong>
            selama periode ini. Transaksi refund telah dipotong secara otomatis dari total Revenue dan Net Profit di atas.
        </p>
    </div>
    @endif

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- TRANSACTION TABLE                                              --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-slate-200 shadow-md overflow-hidden">
        <div class="px-xl py-lg border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-extrabold text-slate-800 text-base">Daftar Transaksi Periode</h3>
            <span class="text-xs font-bold text-slate-400 bg-slate-100 px-md py-sm rounded-lg">
                {{ $transactions->count() }} transaksi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-slate-400 font-extrabold uppercase text-[10px] tracking-wider">
                        <th class="px-xl py-md whitespace-nowrap">Invoice</th>
                        <th class="px-xl py-md whitespace-nowrap">Kasir</th>
                        <th class="px-xl py-md whitespace-nowrap">Tanggal / Waktu</th>
                        <th class="px-xl py-md whitespace-nowrap">Total Belanja</th>
                        <th class="px-xl py-md whitespace-nowrap">HPP (COGS)</th>
                        <th class="px-xl py-md whitespace-nowrap">Estimasi Keuntungan</th>
                        <th class="px-xl py-md whitespace-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse ($transactions as $tx)
                    @php
                        // Calculate COGS and profit for this individual transaction
                        $txCogs = 0;
                        if ($tx->status === 'success') {
                            foreach ($tx->details as $d) {
                                $txCogs += $d->quantity * ($d->product->buying_price ?? 0);
                            }
                        }
                        $txProfit = $tx->status === 'success' ? ($tx->total_amount - $txCogs) : 0;
                    @endphp
                    <tr class="text-slate-700 hover:bg-slate-50/80 transition-colors duration-150">
                        <td class="px-xl py-md font-bold text-slate-950 whitespace-nowrap">{{ $tx->invoice_number }}</td>
                        <td class="px-xl py-md text-slate-600 whitespace-nowrap">{{ $tx->user->name }}</td>
                        <td class="px-xl py-md text-slate-500 text-xs whitespace-nowrap">{{ $tx->created_at->format('d M Y H:i:s') }}</td>
                        <td class="px-xl py-md font-semibold whitespace-nowrap">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</td>
                        <td class="px-xl py-md text-slate-500 whitespace-nowrap">Rp {{ number_format($txCogs, 0, ',', '.') }}</td>
                        <td class="px-xl py-md font-bold whitespace-nowrap">
                            @if ($tx->status === 'success')
                            <span class="text-emerald-700">Rp {{ number_format($txProfit, 0, ',', '.') }}</span>
                            @else
                            <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-xl py-md whitespace-nowrap">
                            @if ($tx->status === 'success')
                            <span class="inline-flex items-center gap-xs px-md py-sm rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-extrabold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span>
                                Sukses
                            </span>
                            @else
                            <span class="inline-flex items-center gap-xs px-md py-sm rounded-full bg-rose-50 text-rose-700 border border-rose-200 font-extrabold">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 inline-block"></span>
                                Refunded
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-xl py-xl text-center">
                            <div class="flex flex-col items-center gap-sm text-slate-400">
                                <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center">
                                    <i data-lucide="file-search" class="w-6 h-6 text-slate-300"></i>
                                </div>
                                <p class="text-sm font-semibold">Tidak ada transaksi pada periode tanggal ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
