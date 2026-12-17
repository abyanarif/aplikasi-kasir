@extends('layouts.app')

@section('title', 'Log Bahan Baku Internal')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Log Bahan Baku Internal</h1>
        <p class="text-slate-500 font-medium mt-1">Catat pengambilan kertas ream, botol tinta, dan perlengkapan operasional mesin fotokopi / printer.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Panel: Log Form -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 lg:col-span-1 h-fit">
            <h3 class="font-bold text-slate-800 text-lg mb-4 flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-5 h-5 text-indigo-600"></i>
                <span>Catat Pengambilan</span>
            </h3>

            <form action="{{ route('admin.internal-supply.log') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Product selection -->
                <div class="space-y-1">
                    <label for="product_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500 font-semibold">Bahan Baku (Produk)</label>
                    <select name="product_id" id="product_id" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 text-sm font-semibold outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200">
                        <option value="">Pilih Bahan Baku</option>
                        @foreach ($products as $prod)
                        <option value="{{ $prod->id }}" {{ old('product_id') == $prod->id ? 'selected' : '' }}>
                            {{ $prod->name }} (Tersedia: {{ $prod->stock }} pcs)
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Quantity -->
                <div class="space-y-1">
                    <label for="quantity" class="block text-xs font-bold uppercase tracking-wider text-slate-500 font-semibold">Jumlah (Qty)</label>
                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" required min="1"
                        placeholder="Jumlah barang yang diambil..."
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 text-sm font-bold outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200">
                </div>

                <!-- Notes -->
                <div class="space-y-1">
                    <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-slate-500 font-semibold">Catatan / Keperluan</label>
                    <textarea name="notes" id="notes" rows="3" placeholder="Contoh: Digunakan untuk mesin print fotokopi kasir utama..."
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 text-sm font-semibold outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200">{{ old('notes') }}</textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 px-6 rounded-xl transition duration-200 shadow-md text-sm flex items-center justify-center gap-2">
                    <i data-lucide="check-square" class="w-4 h-4"></i>
                    <span>Simpan Penggunaan</span>
                </button>
            </form>
        </div>

        <!-- Right Panel: Log History Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 lg:col-span-2">
            <h3 class="font-bold text-slate-800 text-lg mb-4 flex items-center gap-2">
                <i data-lucide="history" class="w-5 h-5 text-slate-500"></i>
                <span>Riwayat Penggunaan</span>
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase text-[10px] tracking-wider">
                            <th class="pb-3">Tanggal &amp; Waktu</th>
                            <th class="pb-3">Bahan Baku</th>
                            <th class="pb-3 text-center">Jumlah</th>
                            <th class="pb-3">Oleh</th>
                            <th class="pb-3">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($logs as $log)
                        <tr class="text-slate-700 hover:bg-slate-50/50 transition">
                            <td class="py-3.5 text-xs text-slate-500 font-semibold">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                            <td class="py-3.5 font-bold text-slate-900">{{ $log->product->name }}</td>
                            <td class="py-3.5 text-center">
                                <span class="bg-rose-50 text-rose-700 border border-rose-100 px-2 py-0.5 rounded-md text-xs font-black">
                                    -{{ $log->quantity }} pcs
                                </span>
                            </td>
                            <td class="py-3.5 text-slate-600 text-xs">{{ $log->user->name }}</td>
                            <td class="py-3.5 text-slate-500 text-xs font-semibold max-w-xs truncate" title="{{ $log->notes }}">
                                {{ $log->notes ?: '-' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Belum ada riwayat pencatatan bahan baku internal.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
