@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="space-y-6" x-data="productForm()">
    <!-- Header -->
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.products') }}" class="text-slate-400 hover:text-slate-600 transition">
            <i data-lucide="arrow-left" class="w-6 h-6"></i>
        </a>
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Edit Produk</h1>
            <p class="text-slate-500 font-medium mt-1">Perbarui data produk '{{ $product->name }}' atau ubah rincian paket bundling.</p>
        </div>
    </div>

    <!-- Form Container -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 max-w-3xl">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Category -->
                <div class="space-y-1">
                    <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Kategori</label>
                    <select name="category_id" id="category_id" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 outline-none text-sm font-medium">
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Product Name -->
                <div class="space-y-1">
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Nama Produk</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required placeholder="Contoh: Pulpen Kenko Gel Pen"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 outline-none text-sm font-medium">
                </div>

                <!-- Barcode -->
                <div class="space-y-1">
                    <label for="barcode" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Barcode / Kode Produk</label>
                    <input type="text" name="barcode" id="barcode" value="{{ old('barcode', $product->barcode) }}" 
                        x-bind:required="!isService"
                        x-bind:disabled="isService"
                        x-bind:placeholder="isService ? 'Tidak dibutuhkan untuk Jasa' : 'Masukkan barcode unik'"
                        :class="isService ? 'opacity-60 cursor-not-allowed bg-slate-100' : ''"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 outline-none text-sm font-semibold">
                </div>

                <!-- Min Stock Threshold -->
                <div class="space-y-1" x-show="!isService">
                    <label for="min_stock_threshold" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Ambang Batas Stok Minim</label>
                    <input type="number" name="min_stock_threshold" id="min_stock_threshold" value="{{ old('min_stock_threshold', $product->min_stock_threshold) }}" x-bind:required="!isService" min="0"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 outline-none text-sm font-semibold">
                </div>

                <!-- Buying Price -->
                <div class="space-y-1">
                    <label for="buying_price" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Harga Beli (Modal)</label>
                    <input type="number" step="0.01" name="buying_price" id="buying_price" value="{{ old('buying_price', $product->buying_price) }}" required placeholder="Rp"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 outline-none text-sm font-semibold">
                </div>

                <!-- Selling Price -->
                <div class="space-y-1">
                    <label for="selling_price" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Harga Jual</label>
                    <input type="number" step="0.01" name="selling_price" id="selling_price" value="{{ old('selling_price', $product->selling_price) }}" required placeholder="Rp"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 outline-none text-sm font-semibold">
                </div>

                <!-- Stock -->
                <div class="space-y-1" x-show="!isService">
                    <label for="stock" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Stok Saat Ini</label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" x-bind:required="!isService" min="0"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 outline-none text-sm font-semibold">
                </div>
            </div>

            <!-- Product Type Flags (Service or Internal Supply) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t border-slate-100 pt-6">
                <label class="flex items-center gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200 cursor-pointer select-none">
                    <input type="checkbox" name="is_service" value="1" x-model="isService"
                        class="h-5 w-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                    <div>
                        <span class="block text-sm font-bold text-slate-800">Apakah ini Jasa (Service)?</span>
                        <span class="block text-xs text-slate-500 mt-0.5">Tandai jika ini merupakan jasa Copy Center (Print, Fotokopi) tanpa barcode & stok fisik.</span>
                    </div>
                </label>
                
                <label class="flex items-center gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200 cursor-pointer select-none">
                    <input type="checkbox" name="is_internal_supply" value="1" x-model="isInternalSupply"
                        class="h-5 w-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                    <div>
                        <span class="block text-sm font-bold text-slate-800">Bahan Baku Internal (Internal Supply)?</span>
                        <span class="block text-xs text-slate-500 mt-0.5">Tandai jika produk ini adalah bahan operasional mesin fotokopi (e.g. kertas ream, tinta).</span>
                    </div>
                </label>
            </div>

            <!-- Bundle/Pack Toggle Option B -->
            <div class="border-t border-slate-100 pt-6" x-show="!isService">
                <label class="flex items-center gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200 cursor-pointer select-none">
                    <input type="checkbox" name="is_bundle" value="1" x-model="isBundle"
                        class="h-5 w-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                    <div>
                        <span class="block text-sm font-bold text-slate-800">Apakah ini Produk Bundling / Paket?</span>
                        <span class="block text-xs text-slate-500 mt-0.5">Tandai ini jika produk ini merupakan paket/kumpulan dari beberapa produk satuan lainnya.</span>
                    </div>
                </label>
            </div>

            <!-- Bundle child items section -->
            <div class="space-y-4 border border-indigo-100 bg-indigo-50/10 p-5 rounded-2xl" x-show="isBundle && !isService" x-cloak>
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-indigo-900 text-sm">Penyusunan Anggota Paket / Bundle</h3>
                    <button type="button" @click="addBundleItem()" class="text-xs bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-3 py-1.5 rounded-lg shadow transition">
                        + Tambah Produk Satuan
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, index) in bundleItems" :key="index">
                        <div class="flex items-center gap-3 bg-white p-3 rounded-xl border border-slate-200">
                            <!-- Dropdown Select Product -->
                            <div class="flex-1">
                                <select :name="'bundle_items['+index+'][child_id]'" x-bind:required="isBundle && !isService" x-model="item.child_id"
                                    class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-800 text-xs font-semibold focus:border-indigo-500 outline-none">
                                    <option value="">-- Pilih Produk Satuan --</option>
                                    @foreach ($allProducts as $ap)
                                    <option value="{{ $ap->id }}">{{ $ap->name }} (Barcode: {{ $ap->barcode }}, Stok: {{ $ap->stock }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Quantity Input -->
                            <div class="w-24">
                                <input type="number" :name="'bundle_items['+index+'][quantity]'" x-bind:required="isBundle && !isService" min="1" x-model="item.quantity" placeholder="Qty"
                                    class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-800 text-xs font-semibold text-center focus:border-indigo-500 outline-none">
                            </div>

                            <!-- Remove Button -->
                            <button type="button" @click="removeBundleItem(index)" class="text-rose-600 hover:text-rose-800 p-1">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex gap-3 border-t border-slate-100 pt-6">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 px-6 rounded-xl transition text-sm shadow-md">
                    Perbarui Produk
                </button>
                <a href="{{ route('admin.products') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-3.5 px-6 rounded-xl transition text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function productForm() {
        return {
            isBundle: {{ $product->bundleItems->isNotEmpty() ? 'true' : 'false' }},
            isService: {{ $product->is_service ? 'true' : 'false' }},
            isInternalSupply: {{ $product->is_internal_supply ? 'true' : 'false' }},
            bundleItems: [],
            init() {
                // Prepopulate current bundle items
                @if ($product->bundleItems->isNotEmpty())
                    this.bundleItems = @json($product->bundleItems->map(fn($item) => ['child_id' => $item->child_product_id, 'quantity' => $item->quantity]));
                @else
                    this.addBundleItem();
                @endif
            },
            addBundleItem() {
                this.bundleItems.push({ child_id: '', quantity: 1 });
                this.$nextTick(() => lucide.createIcons());
            },
            removeBundleItem(index) {
                this.bundleItems.splice(index, 1);
            }
        };
    }
</script>
@endsection
