@extends('layouts.app')

@section('title', 'Peringatan Stok Menipis')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="bg-rose-100 text-rose-800 p-2.5 rounded-2xl border border-rose-200">
                <i data-lucide="alert-triangle" class="w-7 h-7 text-rose-600 animate-pulse"></i>
            </div>
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Peringatan Stok Menipis</h1>
                <p class="text-slate-500 font-medium mt-1">Daftar produk dengan persediaan di bawah ambang batas minimum. Segera lakukan restock!</p>
            </div>
        </div>
        <span class="bg-rose-100 border border-rose-200 text-rose-800 text-xs font-extrabold px-3 py-1.5 rounded-lg">
            Terdeteksi: {{ $lowStockProducts->total() }} Barang
        </span>
    </div>

    <!-- Alert List Table -->
    <div class="bg-white rounded-2xl border border-rose-100 shadow-sm p-6 bg-rose-50/5">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-rose-100 text-rose-500/70 font-bold uppercase text-[10px] tracking-wider">
                        <th class="pb-3">Barcode</th>
                        <th class="pb-3">Nama Produk</th>
                        <th class="pb-3">Kategori</th>
                        <th class="pb-3 text-rose-700">Stok Saat Ini</th>
                        <th class="pb-3">Batas Minimum</th>
                        <th class="pb-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-100/50 font-medium">
                    @forelse ($lowStockProducts as $prod)
                    <tr class="bg-rose-50/30 hover:bg-rose-100/40 text-slate-700 transition">
                        <!-- Barcode -->
                        <td class="py-4">
                            <span class="font-mono bg-rose-100 text-rose-900 border border-rose-200 text-xs px-2.5 py-1 rounded-md font-bold">
                                {{ $prod->barcode }}
                            </span>
                        </td>
                        <!-- Name -->
                        <td class="py-4">
                            <span class="font-extrabold text-slate-900">{{ $prod->name }}</span>
                            @if ($prod->bundleItems->isNotEmpty())
                            <span class="ml-2 px-1.5 py-0.5 text-[9px] bg-indigo-50 border border-indigo-100 rounded text-indigo-700 font-bold uppercase">Bundling</span>
                            @endif
                        </td>
                        <!-- Category -->
                        <td class="py-4 text-xs font-semibold text-slate-600">{{ $prod->category->name }}</td>
                        <!-- Stock Current -->
                        <td class="py-4 font-black text-rose-700">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-black text-rose-800 bg-rose-200/80 border border-rose-300 rounded-full">
                                {{ $prod->stock }} pcs
                            </span>
                        </td>
                        <!-- Threshold -->
                        <td class="py-4 text-xs text-slate-500 font-semibold">{{ $prod->min_stock_threshold }} pcs</td>
                        <!-- Action to quick edit/restock -->
                        <td class="py-4 text-right">
                            <a href="{{ route('admin.products.edit', $prod->id) }}" class="inline-flex items-center gap-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-sm transition">
                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                <span>Restok / Edit</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400 font-semibold">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i data-lucide="shield-check" class="w-10 h-10 text-emerald-500"></i>
                                <span class="text-slate-500">Hebat! Semua produk Anda memiliki stok yang aman.</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        <div class="mt-6">
            {{ $lowStockProducts->links() }}
        </div>
    </div>
</div>
@endsection
