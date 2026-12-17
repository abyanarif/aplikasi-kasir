@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Daftar Produk &amp; Bundling</h1>
            <p class="text-slate-500 font-medium mt-1">Kelola data barang stationery, harga, barcode, dan paket bundling.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-4 py-2.5 rounded-xl transition duration-200 shadow-sm text-sm flex items-center gap-1.5">
            <i data-lucide="plus-circle" class="w-4 h-4"></i>
            <span>Tambah Produk</span>
        </a>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase text-[10px] tracking-wider">
                        <th class="pb-3">Barcode</th>
                        <th class="pb-3">Nama Produk</th>
                        <th class="pb-3">Kategori</th>
                        <th class="pb-3">Harga Beli</th>
                        <th class="pb-3">Harga Jual</th>
                        <th class="pb-3">Stok</th>
                        <th class="pb-3">Min. Stok</th>
                        <th class="pb-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse ($products as $prod)
                    @php
                        $isLow = !$prod->is_service && ($prod->stock < $prod->min_stock_threshold);
                        $isBundle = $prod->bundleItems->isNotEmpty();
                    @endphp
                    <tr class="{{ $isLow ? 'bg-rose-50/50 hover:bg-rose-100/30' : 'hover:bg-slate-50/50' }} text-slate-700 transition">
                        <!-- Barcode -->
                        <td class="py-4">
                            @if ($prod->is_service)
                            <span class="text-xs text-slate-400 font-semibold italic">N/A (Jasa)</span>
                            @else
                            <span class="font-mono bg-slate-100 text-slate-800 border border-slate-200 text-xs px-2.5 py-1 rounded-md font-semibold">
                                {{ $prod->barcode }}
                            </span>
                            @endif
                        </td>
                        <!-- Name -->
                        <td class="py-4">
                            <div class="font-extrabold text-slate-900 leading-tight">
                                {{ $prod->name }}
                            </div>
                            <div class="flex flex-wrap gap-1 mt-1.5">
                                @if ($prod->is_service)
                                <span class="text-[9px] uppercase font-extrabold text-indigo-700 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded flex items-center gap-1"><i data-lucide="sparkles" class="w-2.5 h-2.5"></i> Jasa Copy Center</span>
                                @endif
                                @if ($prod->is_internal_supply)
                                <span class="text-[9px] uppercase font-extrabold text-amber-700 bg-amber-50 border border-amber-100 px-2 py-0.5 rounded flex items-center gap-1"><i data-lucide="box" class="w-2.5 h-2.5"></i> Bahan Baku</span>
                                @endif
                                @if ($isBundle)
                                <!-- Bundle composition info -->
                                <span class="text-[9px] text-indigo-700 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded inline-flex flex-wrap gap-x-1 items-center font-bold">
                                    <i data-lucide="package" class="w-2.5 h-2.5 text-indigo-600"></i>
                                    <span>Paket Bundling:</span>
                                    @foreach ($prod->bundleItems as $bi)
                                        <span class="font-semibold text-slate-600">{{ $bi->childProduct->name }} (x{{ $bi->quantity }}),</span>
                                    @endforeach
                                </span>
                                @endif
                            </div>
                        </td>
                        <!-- Category -->
                        <td class="py-4 text-xs font-semibold text-slate-600">{{ $prod->category->name }}</td>
                        <!-- Prices -->
                        <td class="py-4 text-slate-600">Rp {{ number_format($prod->buying_price, 0, ',', '.') }}</td>
                        <td class="py-4 font-bold text-slate-900">Rp {{ number_format($prod->selling_price, 0, ',', '.') }}</td>
                        <!-- Stock (Highlighted in red if below threshold) -->
                        <td class="py-4">
                            @if ($prod->is_service)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold text-indigo-700 bg-indigo-50 border border-indigo-100 rounded-full">
                                <span class="h-2 w-2 rounded-full bg-indigo-450 animate-pulse"></span>
                                Tanpa Stok
                            </span>
                            @elseif ($isLow)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-black text-rose-800 bg-rose-200 border border-rose-300 rounded-full animate-pulse">
                                <span class="h-2 w-2 rounded-full bg-rose-600"></span>
                                {{ $prod->stock }} pcs
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold text-slate-700 bg-slate-100 border border-slate-200 rounded-full">
                                <span class="h-2 w-2 rounded-full bg-slate-400"></span>
                                {{ $prod->stock }} pcs
                            </span>
                            @endif
                        </td>
                        <!-- Minimum stock -->
                        <td class="py-4 text-xs text-slate-500 font-semibold">
                            @if ($prod->is_service)
                            -
                            @else
                            {{ $prod->min_stock_threshold }} pcs
                            @endif
                        </td>
                        <!-- Actions -->
                        <td class="py-4 text-right space-x-2">
                            <a href="{{ route('admin.products.edit', $prod->id) }}" class="text-indigo-600 hover:text-indigo-800 text-xs font-bold transition">Edit</a>
                            
                            <form action="{{ route('admin.products.delete', $prod->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-bold transition">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center text-slate-400">Belum ada data produk. Silakan tambahkan produk baru.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        <div class="mt-6">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
