@extends('layouts.app')

@section('title', 'POS Checkout')

@section('content')
{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- POS CHECKOUT — Premium 2-Panel Workspace                          --}}
{{-- Alpine.js state: posApp() | All bindings preserved               --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start print:hidden" x-data="posApp()">

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- LEFT PANEL — Product Catalog                                   --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="lg:col-span-7 flex flex-col bg-surface-container-lowest rounded-2xl border border-slate-200/80 shadow-lg overflow-hidden h-auto lg:h-[calc(100vh-9.5rem)]">

        {{-- Panel Header: Search + Category filters --}}
        <div class="p-lg border-b border-slate-100 flex-shrink-0 space-y-md bg-gradient-to-b from-slate-50/80 to-white">

            {{-- Search input --}}
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-indigo-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </div>
                <input type="text" x-model="searchQuery"
                    placeholder="Cari nama produk atau barcode..."
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-slate-800 placeholder-slate-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all duration-200 outline-none text-sm font-semibold">
            </div>

            {{-- Category pill filters --}}
            <div class="flex gap-sm overflow-x-auto pb-0.5 scrollbar-thin">
                <button @click="selectedCategory = null"
                    :class="selectedCategory === null
                        ? 'bg-indigo-600 text-white shadow-md ring-2 ring-indigo-200'
                        : 'bg-surface-container-lowest text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 border border-slate-200'"
                    class="px-md py-sm rounded-lg text-xs font-bold transition-all duration-150 whitespace-nowrap flex-shrink-0">
                    Semua Kategori
                </button>
                <template x-for="cat in categories" :key="cat.id">
                    <button @click="selectedCategory = cat.id"
                        :class="selectedCategory === cat.id
                            ? 'bg-indigo-600 text-white shadow-md ring-2 ring-indigo-200'
                            : 'bg-surface-container-lowest text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 border border-slate-200'"
                        class="px-md py-sm rounded-lg text-xs font-bold transition-all duration-150 whitespace-nowrap flex-shrink-0"
                        x-text="cat.name">
                    </button>
                </template>
            </div>
        </div>

        {{-- Product Grid --}}
        <div class="flex-1 overflow-y-auto p-lg scrollbar-thin">
            <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-md">
                <template x-for="product in filteredProducts()" :key="product.id">
                    <button
                        @click="addToCart(product)"
                        :disabled="product.stock <= 0"
                        class="group bg-surface-container-lowest hover:bg-indigo-50 border border-slate-200 hover:border-indigo-300 rounded-2xl p-md text-left flex flex-col justify-between transition-all duration-200 relative disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-surface-container-lowest disabled:hover:border-slate-200 hover:shadow-md hover:-translate-y-0.5">

                        {{-- Stock badge --}}
                        <div class="absolute top-2 right-2">
                            <span :class="product.stock < product.min_stock_threshold
                                ? 'bg-rose-100 text-rose-700 border border-rose-200'
                                : 'bg-slate-100 text-slate-600 border border-slate-200'"
                                class="text-[9px] font-black px-1.5 py-0.5 rounded-md whitespace-nowrap">
                                Stok: <span x-text="product.stock"></span>
                            </span>
                        </div>

                        {{-- Product info --}}
                        <div class="space-y-1 mt-md">
                            <span class="text-[9px] uppercase font-extrabold text-indigo-500 tracking-wider"
                                x-text="product.category.name"></span>
                            <h4 class="font-extrabold text-slate-900 text-xs line-clamp-2 leading-tight group-hover:text-indigo-900"
                                x-text="product.name"></h4>
                            <span class="block font-mono text-[9px] text-slate-400"
                                x-text="'Barcode: ' + product.barcode"></span>
                        </div>

                        {{-- Price row --}}
                        <div class="mt-md flex items-center justify-between border-t border-slate-100 pt-2 w-full">
                            <span class="font-black text-xs text-slate-900 whitespace-nowrap"
                                x-text="formatRupiah(product.selling_price)"></span>
                            <span class="text-indigo-500 group-hover:text-indigo-700 group-hover:translate-x-0.5 transition-all duration-200">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                            </span>
                        </div>
                    </button>
                </template>
            </div>

            {{-- Empty state --}}
            <div x-show="filteredProducts().length === 0" class="text-center py-16 text-slate-400 font-semibold space-y-md">
                <div class="inline-flex items-center justify-center w-14 h-14 bg-slate-100 rounded-2xl">
                    <i data-lucide="package-search" class="w-7 h-7 text-slate-300"></i>
                </div>
                <p class="text-sm">Produk tidak ditemukan atau habis.</p>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- RIGHT PANEL — Cart & Payment                                   --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="lg:col-span-5 w-full lg:w-[420px] xl:w-[450px] flex flex-col bg-white rounded-2xl border border-slate-200 overflow-y-auto max-h-[calc(100vh-6rem)] shadow-sm p-4 gap-3 relative">

        {{-- Compact Copy Center & Shift Widgets Wrapper --}}
        <div class="flex flex-col gap-2 shrink-0">
            {{-- Panel header: Shift status + Close Shift button --}}
            <div class="flex items-center justify-between bg-slate-50 p-2 rounded-xl border border-slate-200">
                <div class="flex items-center gap-1.5">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span class="text-[10px] font-bold text-slate-600 uppercase tracking-wider">Shift Aktif</span>
                </div>
                <button type="button" @click="openCloseShiftModal()"
                    class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-[10px] font-black px-2 py-1 rounded-lg transition-all duration-200 shadow-sm flex items-center gap-1 hover:shadow-md whitespace-nowrap">
                    <i data-lucide="power" class="w-3 h-3"></i>
                    <span>Tutup Shift</span>
                </button>
            </div>

            {{-- Barcode scanner input (AUTOFOCUS) --}}
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-indigo-500">
                    <i data-lucide="scan-barcode" class="w-4 h-4 animate-pulse"></i>
                </div>
                <input type="text" id="barcode-scanner"
                    x-model="barcodeInput"
                    @keydown.enter.prevent="scanBarcode()"
                    placeholder="Scan barcode di sini..."
                    autofocus
                    class="w-full bg-indigo-50/70 border border-indigo-200 rounded-xl pl-9 pr-3 py-2 text-slate-800 placeholder-indigo-400/80 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200/70 transition-all duration-200 outline-none text-xs font-bold">
            </div>

            {{-- Jasa Copy Center quick buttons --}}
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-1.5 px-1">
                    <div class="p-0.5 bg-indigo-100 rounded">
                        <i data-lucide="printer" class="w-3 h-3 text-indigo-600"></i>
                    </div>
                    <span class="text-[10px] font-extrabold text-slate-600 uppercase tracking-wider">Jasa Copy Center</span>
                </div>
                <div class="max-h-[110px] overflow-y-auto grid grid-cols-3 gap-1.5 p-2 bg-slate-50 rounded-xl border border-slate-200 text-xs">
                    <button type="button" @click="addServiceByName('Print Full Hitam')"
                        class="text-left bg-white hover:bg-indigo-50 border border-slate-200 hover:border-indigo-200 p-1.5 rounded-lg transition-all duration-150 flex flex-col justify-between hover:shadow-sm group">
                        <span class="text-[9px] font-extrabold text-slate-800 leading-tight group-hover:text-indigo-900 truncate">Print Full Hitam</span>
                        <span class="text-[9px] font-bold text-indigo-600 mt-0.5 whitespace-nowrap font-mono" x-text="getServicePrice('Print Full Hitam')"></span>
                    </button>
                    <button type="button" @click="addServiceByName('Print Setengah Warna')"
                        class="text-left bg-white hover:bg-indigo-50 border border-slate-200 hover:border-indigo-200 p-1.5 rounded-lg transition-all duration-150 flex flex-col justify-between hover:shadow-sm group">
                        <span class="text-[9px] font-extrabold text-slate-800 leading-tight group-hover:text-indigo-900 truncate">Print ½ Warna</span>
                        <span class="text-[9px] font-bold text-indigo-600 mt-0.5 whitespace-nowrap font-mono" x-text="getServicePrice('Print Setengah Warna')"></span>
                    </button>
                    <button type="button" @click="addServiceByName('Print Full Warna')"
                        class="text-left bg-white hover:bg-indigo-50 border border-slate-200 hover:border-indigo-200 p-1.5 rounded-lg transition-all duration-150 flex flex-col justify-between hover:shadow-sm group">
                        <span class="text-[9px] font-extrabold text-slate-800 leading-tight group-hover:text-indigo-900 truncate">Print Full Warna</span>
                        <span class="text-[9px] font-bold text-indigo-600 mt-0.5 whitespace-nowrap font-mono" x-text="getServicePrice('Print Full Warna')"></span>
                    </button>
                    <button type="button" @click="addServiceByName('Fotokopi 1 Muka')"
                        class="text-left bg-white hover:bg-indigo-50 border border-slate-200 hover:border-indigo-200 p-1.5 rounded-lg transition-all duration-150 flex flex-col justify-between hover:shadow-sm group">
                        <span class="text-[9px] font-extrabold text-slate-800 leading-tight group-hover:text-indigo-900 truncate">Fotokopi 1 Muka</span>
                        <span class="text-[9px] font-bold text-indigo-600 mt-0.5 whitespace-nowrap font-mono" x-text="getServicePrice('Fotokopi 1 Muka')"></span>
                    </button>
                    <button type="button" @click="addServiceByName('Fotokopi Bolak-Balik')"
                        class="text-left bg-white hover:bg-indigo-50 border border-slate-200 hover:border-indigo-200 p-1.5 rounded-lg transition-all duration-150 flex flex-col justify-between hover:shadow-sm group">
                        <span class="text-[9px] font-extrabold text-slate-800 leading-tight group-hover:text-indigo-900 truncate">Fotokopi B-B</span>
                        <span class="text-[9px] font-bold text-indigo-600 mt-0.5 whitespace-nowrap font-mono" x-text="getServicePrice('Fotokopi Bolak-Balik')"></span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Flexible Cart Items Area --}}
        <div class="flex-1 min-h-[140px] max-h-[220px] overflow-y-auto bg-slate-50/50 p-3 rounded-xl border border-slate-200 divide-y divide-slate-100 my-1 scrollbar-thin">
            <template x-for="item in cart" :key="item.id">
                <div class="flex items-center gap-2 py-2 first:pt-0 last:pb-0">

                    {{-- Product details --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-1.5">
                            <template x-if="item.is_service">
                                <span class="inline-block text-[8px] bg-indigo-100 text-indigo-700 font-extrabold px-1 py-0.5 rounded border border-indigo-200/70 uppercase tracking-wider flex-shrink-0">JASA</span>
                            </template>
                            <template x-if="!item.is_service">
                                <span class="inline-block text-[8px] bg-emerald-100 text-emerald-700 font-extrabold px-1 py-0.5 rounded border border-emerald-200/70 uppercase tracking-wider flex-shrink-0">RETAIL</span>
                            </template>
                            <h5 class="text-[11px] font-semibold text-slate-900 truncate" :title="item.name" x-text="item.name"></h5>
                        </div>
                        <p class="text-[10px] text-slate-500 font-semibold whitespace-nowrap font-mono" x-text="formatRupiah(item.selling_price)"></p>
                    </div>

                    {{-- Qty stepper --}}
                    <div class="flex items-center bg-white border border-slate-300 rounded-lg overflow-hidden flex-shrink-0 shadow-sm h-7">
                        <button type="button" @click="decrementQty(item)"
                            class="px-2 h-full text-slate-600 hover:bg-slate-100 hover:text-indigo-600 font-extrabold transition-colors flex items-center justify-center text-sm leading-none">−</button>
                        <input type="number" x-model.number="item.quantity" @input="validateQty(item)"
                            class="w-8 h-full text-center text-[11px] font-bold text-slate-800 outline-none p-0.5 border-x border-slate-200 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                        <button type="button" @click="incrementQty(item)"
                            class="px-2 h-full text-slate-600 hover:bg-slate-100 hover:text-indigo-600 font-extrabold transition-colors flex items-center justify-center text-sm leading-none">+</button>
                    </div>

                    {{-- Subtotal + Delete --}}
                    <div class="flex items-center gap-1 justify-end flex-shrink-0">
                        <span class="font-bold text-[11px] text-slate-900 whitespace-nowrap font-mono min-w-[64px] text-right"
                            x-text="formatRupiah(item.selling_price * item.quantity)"></span>
                        <button type="button" @click="removeFromCart(item)"
                            class="text-rose-400 hover:text-rose-600 p-1 hover:bg-rose-50 rounded-lg transition-all duration-150 flex-shrink-0">
                            <i data-lucide="trash-2" class="w-3 h-3"></i>
                        </button>
                    </div>
                </div>
            </template>

            {{-- Cart empty state --}}
            <div x-show="cart.length === 0" class="flex flex-col items-center justify-center py-4 text-slate-400">
                <i data-lucide="shopping-cart" class="w-5 h-5 text-slate-300 mb-1"></i>
                <p class="text-[10px] font-semibold">Keranjang kosong</p>
            </div>
        </div>

        {{-- Hold & Recall buttons --}}
        <div class="flex gap-2 shrink-0">
            <button type="button" @click="openHoldModal()" :disabled="cart.length === 0"
                class="flex-1 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-bold py-1.5 rounded-xl transition-all duration-200 flex items-center justify-center gap-1.5 disabled:opacity-40 shadow-sm hover:shadow-md whitespace-nowrap">
                <i data-lucide="folder-lock" class="w-3.5 h-3.5"></i>
                <span>Tahan (Hold)</span>
            </button>

            {{-- Recall dropdown --}}
            <div class="relative flex-1" x-data="{ open: false }">
                <button type="button" @click="open = !open"
                    class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 text-xs font-bold py-1.5 rounded-xl transition-all duration-200 flex items-center justify-center gap-1.5 shadow-sm hover:shadow-md whitespace-nowrap">
                    <i data-lucide="folder-sync" class="w-3.5 h-3.5"></i>
                    <span>Panggil (<span x-text="heldCarts.length"></span>)</span>
                </button>

                <div class="absolute bottom-10 right-0 left-0 bg-white border border-slate-200 rounded-xl shadow-2xl p-2 space-y-2 z-50 max-h-48 overflow-y-auto scrollbar-thin"
                    x-show="open" @click.away="open = false" x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center py-1">Keranjang Ditahan</p>
                    <template x-for="(held, index) in heldCarts" :key="index">
                        <div class="flex items-center justify-between p-2 hover:bg-indigo-50 rounded-lg border border-slate-100 text-xs transition-colors">
                            <div class="cursor-pointer flex-1 min-w-0" @click="recallCart(index); open = false">
                                <span class="font-bold text-slate-800 block leading-tight truncate" x-text="held.name"></span>
                                <span class="text-[10px] text-slate-400 block" x-text="held.time"></span>
                            </div>
                            <button @click="deleteHeldCart(index)"
                                class="text-rose-400 hover:text-rose-600 ml-2 flex-shrink-0 p-1 hover:bg-rose-50 rounded-lg transition-colors">
                                <i data-lucide="x" class="w-3 h-3"></i>
                            </button>
                        </div>
                    </template>
                    <p x-show="heldCarts.length === 0" class="text-center text-slate-400 text-xs py-1">Tidak ada data.</p>
                </div>
            </div>
        </div>

        {{-- Pinned Payment Calculator Section --}}
        <div class="sticky bottom-0 bg-white pt-3 border-t border-slate-200 flex flex-col gap-2 shrink-0 z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">

            {{-- Subtotal row --}}
            <div class="flex justify-between items-center text-xs font-semibold text-slate-500 px-1">
                <span>Subtotal</span>
                <span class="whitespace-nowrap font-mono" x-text="formatRupiah(calculateTotal())"></span>
            </div>

            {{-- Total bill gradient card --}}
            <div class="rounded-xl overflow-hidden shadow-sm">
                <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-3 py-2 flex justify-between items-center">
                    <span class="text-[11px] font-bold text-indigo-200 uppercase tracking-wider">Total Tagihan</span>
                    <span class="text-xl font-black text-white tracking-tight whitespace-nowrap font-mono"
                        x-text="formatRupiah(calculateTotal())"></span>
                </div>
            </div>

            {{-- Cash paid input --}}
            <div class="space-y-1">
                <label for="cash-amount" class="block text-[10px] font-bold uppercase tracking-wider text-slate-600">Uang Bayar (Tunai)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500 font-extrabold text-sm">Rp</span>
                    <input type="number" id="cash-amount"
                        x-model.number="paidAmount"
                        @input="calculateChangeDue()"
                        placeholder="Masukkan nominal..."
                        class="w-full bg-slate-50 border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 rounded-xl pl-9 pr-3 py-2 text-base font-bold text-slate-900 transition-all duration-200 outline-none shadow-sm font-mono">
                </div>

                {{-- Denomination quick buttons --}}
                <div class="flex flex-wrap gap-1">
                    <button type="button" @click="setPaidAmount(calculateTotal())"
                        class="bg-indigo-50 hover:bg-indigo-600 hover:text-white text-indigo-700 border border-indigo-200 text-[10px] font-bold px-2 py-1 rounded-lg transition-all duration-150 whitespace-nowrap shadow-sm font-mono">
                        Uang Pas
                    </button>
                    <button type="button" @click="setPaidAmount(10000)"
                        class="bg-slate-100 hover:bg-indigo-600 hover:text-white text-slate-700 border border-slate-200 text-[10px] font-bold px-2 py-1 rounded-lg transition-all duration-150 whitespace-nowrap shadow-sm font-mono">
                        10.000
                    </button>
                    <button type="button" @click="setPaidAmount(20000)"
                        class="bg-slate-100 hover:bg-indigo-600 hover:text-white text-slate-700 border border-slate-200 text-[10px] font-bold px-2 py-1 rounded-lg transition-all duration-150 whitespace-nowrap shadow-sm font-mono">
                        20.000
                    </button>
                    <button type="button" @click="setPaidAmount(50000)"
                        class="bg-slate-100 hover:bg-indigo-600 hover:text-white text-slate-700 border border-slate-200 text-[10px] font-bold px-2 py-1 rounded-lg transition-all duration-150 whitespace-nowrap shadow-sm font-mono">
                        50.000
                    </button>
                    <button type="button" @click="setPaidAmount(100000)"
                        class="bg-slate-100 hover:bg-indigo-600 hover:text-white text-slate-700 border border-slate-200 text-[10px] font-bold px-2 py-1 rounded-lg transition-all duration-150 whitespace-nowrap shadow-sm font-mono">
                        100.000
                    </button>
                </div>
            </div>

            {{-- Change due display --}}
            <div :class="changeDue < 0
                    ? 'bg-slate-50 border-slate-200 text-slate-400'
                    : 'bg-gradient-to-r from-emerald-50 to-teal-50 border-emerald-300'"
                class="border rounded-xl px-3 py-2 flex justify-between items-center transition-all duration-300">
                <span class="text-[10px] font-bold uppercase tracking-wider"
                    :class="changeDue < 0 ? 'text-slate-400' : 'text-emerald-700'">Uang Kembalian</span>
                <span class="text-xl font-black tracking-tight whitespace-nowrap font-mono"
                    :class="changeDue < 0 ? 'text-slate-300' : 'text-emerald-700'"
                    x-text="changeDue < 0 ? 'Rp 0' : formatRupiah(changeDue)">
                </span>
            </div>

            {{-- Payment method selector --}}
            <div class="space-y-1">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-600">Metode Pembayaran</span>
                <div class="grid grid-cols-2 gap-1.5">
                    <label class="flex items-center justify-center gap-1.5 border-2 border-indigo-500 bg-indigo-50 text-indigo-900 rounded-xl p-1.5 cursor-pointer shadow-sm">
                        <input type="radio" name="payment_method" checked class="text-indigo-600 focus:ring-0 w-3.5 h-3.5">
                        <span class="text-xs font-bold whitespace-nowrap">Tunai / Cash</span>
                    </label>
                    <label class="flex items-center justify-center gap-1.5 border border-slate-200 text-slate-400 bg-slate-50 rounded-xl p-1.5 opacity-50 cursor-not-allowed">
                        <input type="radio" name="payment_method" disabled class="text-slate-300 w-3.5 h-3.5">
                        <span class="text-xs font-bold whitespace-nowrap">QRIS (Soon)</span>
                    </label>
                </div>
            </div>

            {{-- Pay / Submit button --}}
            <button type="button" @click="submitCheckout()"
                :disabled="cart.length === 0 || paidAmount < calculateTotal() || isSubmitting"
                class="w-full bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-700 hover:to-emerald-600 text-white font-extrabold py-2.5 px-4 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 disabled:opacity-40 disabled:cursor-not-allowed text-xs tracking-wide flex items-center justify-center gap-1.5">
                <span x-show="isSubmitting"
                    class="animate-spin border-2 border-white border-t-transparent rounded-full h-4 w-4 flex-shrink-0"></span>
                <i x-show="!isSubmitting" data-lucide="check-square" class="w-4 h-4 flex-shrink-0"></i>
                <span class="whitespace-nowrap"
                    x-text="isSubmitting ? 'Memproses...' : 'Proses Pembayaran (Bayar)'"></span>
            </button>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- TOAST NOTIFICATION STACK                                       --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="fixed top-20 right-lg z-50 flex flex-col gap-sm w-80 print:hidden">
        <template x-for="toast in toasts" :key="toast.id">
            <div :class="toast.type === 'success'
                    ? 'bg-emerald-50 text-emerald-900 border-emerald-200 shadow-emerald-100'
                    : 'bg-rose-50 text-rose-900 border-rose-200 shadow-rose-100'"
                class="p-lg rounded-2xl border shadow-xl flex items-start gap-md transition-all duration-300"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-x-4"
                x-transition:enter-end="opacity-100 translate-x-0">
                <div :class="toast.type === 'success' ? 'bg-emerald-100' : 'bg-rose-100'"
                    class="p-sm rounded-lg flex-shrink-0">
                    <i :data-lucide="toast.type === 'success' ? 'check-circle' : 'alert-circle'"
                        class="w-4 h-4"
                        :class="toast.type === 'success' ? 'text-emerald-600' : 'text-rose-600'"></i>
                </div>
                <div class="flex-1">
                    <p class="text-xs font-bold" x-text="toast.message"></p>
                </div>
                <button type="button" @click="removeToast(toast.id)"
                    class="text-slate-400 hover:text-slate-600 transition-colors flex-shrink-0">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        </template>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- MODAL: HOLD CART NAME                                          --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 backdrop-blur-md px-4"
        x-show="showHoldModal" x-transition x-cloak>
        <div class="bg-surface-container-lowest rounded-3xl border border-slate-200 shadow-2xl p-xl w-full max-w-sm space-y-lg"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">
            <div class="flex items-center gap-md">
                <div class="bg-amber-100 text-amber-700 p-2.5 rounded-2xl shadow-sm">
                    <i data-lucide="folder-lock" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-sm">Tahan Antrean Keranjang</h3>
                    <p class="text-[10px] text-slate-500 mt-0.5">Keranjang akan disimpan sementara di memori.</p>
                </div>
            </div>

            <div class="space-y-md">
                <label for="hold_name_input" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Nama Penanda / Antrean</label>
                <input type="text" id="hold_name_input"
                    x-model="holdCartName"
                    placeholder="Contoh: Pembeli A / Kak Budi"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-lg py-md text-slate-800 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none text-sm font-semibold">
            </div>

            <div class="flex gap-sm">
                <button type="button" @click="confirmHoldCart()"
                    class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl text-sm transition-all shadow-md hover:shadow-lg">
                    Simpan
                </button>
                <button type="button" @click="showHoldModal = false; focusScanner()"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-3 px-5 rounded-xl text-sm transition-all">
                    Batal
                </button>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- MODAL: GENERIC CONFIRM DIALOGUE                                --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 backdrop-blur-md px-4"
        x-show="showConfirmModal" x-transition x-cloak>
        <div class="bg-surface-container-lowest rounded-3xl border border-slate-200 shadow-2xl p-xl w-full max-w-sm space-y-md"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">
            <div class="flex items-center gap-md">
                <div class="bg-indigo-100 text-indigo-700 p-2.5 rounded-2xl shadow-sm">
                    <i data-lucide="help-circle" class="w-5 h-5"></i>
                </div>
                <h3 class="font-extrabold text-slate-900 text-sm" x-text="confirmTitle"></h3>
            </div>

            <p class="text-xs text-slate-600 leading-relaxed" x-text="confirmMessage"></p>

            <div class="flex gap-sm pt-xs">
                <button type="button" @click="executeConfirmAction()"
                    class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl text-sm transition-all shadow-md hover:shadow-lg">
                    Konfirmasi
                </button>
                <button type="button" @click="showConfirmModal = false; focusScanner()"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-md px-lg rounded-xl text-sm transition-all">
                    Batal
                </button>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- MODAL: CLOSE SHIFT FORM                                        --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 backdrop-blur-md px-4"
        x-show="showCloseShiftModal" x-transition x-cloak>
        <div class="bg-surface-container-lowest rounded-3xl border border-slate-200 shadow-2xl p-xl w-full max-w-sm space-y-lg"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">
            <div class="flex items-center gap-md">
                <div class="bg-rose-100 text-rose-700 p-2.5 rounded-2xl shadow-sm">
                    <i data-lucide="power" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-sm">Tutup Shift Kasir</h3>
                    <p class="text-[10px] text-slate-500 mt-0.5">Hitung uang fisik sebelum menutup shift.</p>
                </div>
            </div>

            <form action="{{ route('cashier.shift-close') }}" method="POST" class="space-y-md">
                @csrf
                <div class="space-y-md">
                    <label for="actual_physical_cash" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Uang Tunai Fisik di Laci</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-xs">Rp</span>
                        <input type="number" name="actual_physical_cash" id="actual_physical_cash" required
                            placeholder="Hitung total uang fisik..."
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-lg py-md text-slate-800 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none text-sm font-extrabold shadow-inner">
                    </div>
                </div>

                <div class="space-y-md">
                    <label for="note" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Catatan Shift (Opsional)</label>
                    <textarea name="note" id="note" rows="2"
                        placeholder="Catat selisih atau kendala..."
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-md py-md text-slate-800 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none text-xs font-semibold resize-none"></textarea>
                </div>

                <div class="flex gap-sm pt-xs">
                    <button type="submit"
                        class="flex-1 bg-rose-600 hover:bg-rose-700 text-white font-bold py-3 rounded-xl text-sm transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-1.5">
                        <i data-lucide="power" class="w-4 h-4"></i>
                        <span class="whitespace-nowrap">Akhiri Shift &amp; Keluar</span>
                    </button>
                    <button type="button" @click="showCloseShiftModal = false; focusScanner()"
                        class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-md px-lg rounded-xl text-sm transition-all">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
{{-- END: POS grid wrapper --}}

{{-- ─────────────────────────────────────────────────────────────────── --}}
{{-- THERMAL RECEIPT — Hidden wrapper, revealed only on window.print() --}}
{{-- Structure must remain unchanged for 58mm/80mm thermal printers    --}}
{{-- ─────────────────────────────────────────────────────────────────── --}}
<div id="thermal-receipt" class="hidden print:block w-[78mm] mx-auto p-2 font-mono text-[11px] leading-tight text-black">
    <div class="text-center space-y-1">
        <h2 class="font-extrabold text-sm uppercase tracking-wide">TOKO ALAT TULIS KANTOR</h2>
        <p class="text-[9px]">Jl. Raya ATK No.123, Indonesia</p>
        <p class="text-[9px]">Telp: 0812-3456-7890</p>
    </div>

    <div class="border-t border-dashed border-black my-2"></div>

    <div class="space-y-0.5 text-[10px]">
        <div class="flex justify-between">
            <span>Invoice:</span>
            <span class="font-bold" id="receipt-invoice">INV-XXXXXXXX</span>
        </div>
        <div class="flex justify-between">
            <span>Tanggal:</span>
            <span id="receipt-date">2026-06-13 00:00:00</span>
        </div>
        <div class="flex justify-between">
            <span>Kasir:</span>
            <span id="receipt-cashier">Kasir Utama</span>
        </div>
    </div>

    <div class="border-t border-dashed border-black my-2"></div>

    <table class="w-full text-left text-[10px]">
        <thead>
            <tr class="border-b border-black">
                <th class="pb-1">Nama Barang</th>
                <th class="pb-1 text-center">Qty</th>
                <th class="pb-1 text-right">Total</th>
            </tr>
        </thead>
        <tbody id="receipt-items">
            {{-- Populated dynamically by submitCheckout() --}}
        </tbody>
    </table>

    <div class="border-t border-dashed border-black my-2"></div>

    <div class="space-y-1 text-[10px] text-right font-medium">
        <div class="flex justify-between">
            <span>TOTAL BELANJA:</span>
            <span class="font-bold text-xs" id="receipt-total">Rp 0</span>
        </div>
        <div class="flex justify-between">
            <span>TUNAI BAYAR:</span>
            <span id="receipt-paid">Rp 0</span>
        </div>
        <div class="flex justify-between border-t border-black pt-1">
            <span>KEMBALIAN:</span>
            <span id="receipt-change">Rp 0</span>
        </div>
    </div>

    <div class="border-t border-dashed border-black my-2"></div>

    <div class="text-center text-[9px] mt-4 space-y-1 font-bold">
        <p>Terima Kasih Atas Kunjungan Anda</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan kecuali cacat bawaan pabrik.</p>
    </div>
</div>

{{-- Thermal print media styles --}}
<style>
    @media print {
        body * { visibility: hidden; }
        #thermal-receipt, #thermal-receipt * { visibility: visible; }
        #thermal-receipt {
            position: absolute;
            left: 0; top: 0;
            width: 80mm;
            margin: 0; padding: 5px;
            background: white; color: black;
        }
        @page { size: 80mm auto; margin: 0; }
    }
</style>
@endsection

@section('scripts')
<script>
    function posApp() {
        return {
            categories: @json($categories),
            products: @json($products),
            searchQuery: '',
            selectedCategory: null,
            barcodeInput: '',
            cart: [],
            heldCarts: [],
            paidAmount: '',
            changeDue: 0,
            isSubmitting: false,

            // Toasts & Modals state
            toasts: [],
            showHoldModal: false,
            holdCartName: '',
            showConfirmModal: false,
            confirmTitle: '',
            confirmMessage: '',
            confirmAction: null,
            showCloseShiftModal: false,

            init() {
                // Restore held carts from localStorage
                const stored = localStorage.getItem('pos_held_carts');
                if (stored) { this.heldCarts = JSON.parse(stored); }

                // Refocus scanner on init
                this.focusScanner();
                document.addEventListener('click', (e) => {
                    const active = document.activeElement;
                    if (active && (active.tagName === 'INPUT' || active.tagName === 'SELECT' || active.tagName === 'TEXTAREA' || active.id === 'hold_name_input')) {
                        return;
                    }
                    if (this.showHoldModal || this.showConfirmModal || this.showCloseShiftModal) {
                        return;
                    }
                    this.focusScanner();
                });
            },

            focusScanner() {
                const scanner = document.getElementById('barcode-scanner');
                if (scanner) scanner.focus();
            },

            // ── Toast system ─────────────────────────────────────────────
            addToast(message, type = 'error') {
                const id = Date.now();
                this.toasts.push({ id, message, type });
                this.$nextTick(() => lucide.createIcons());
                setTimeout(() => { this.removeToast(id); }, 4000);
            },

            removeToast(id) {
                this.toasts = this.toasts.filter(t => t.id !== id);
            },

            // ── Product filtering ─────────────────────────────────────────
            filteredProducts() {
                return this.products.filter(p => {
                    if (p.is_service || p.is_internal_supply) return false;
                    const matchesSearch = p.name.toLowerCase().includes(this.searchQuery.toLowerCase());
                    const matchesCategory = this.selectedCategory === null || p.category_id === this.selectedCategory;
                    return matchesSearch && matchesCategory;
                });
            },

            getServicePrice(name) {
                const prod = this.products.find(p => p.is_service && p.name.toLowerCase() === name.toLowerCase());
                return prod ? this.formatRupiah(prod.selling_price) : 'Belum Terdaftar';
            },

            addServiceByName(name) {
                const prod = this.products.find(p => p.is_service && p.name.toLowerCase() === name.toLowerCase());
                if (prod) {
                    this.addToCart(prod);
                } else {
                    this.addToast(`Layanan Jasa "${name}" belum terdaftar di sistem!`, 'error');
                }
            },

            // ── Barcode scan trigger ──────────────────────────────────────
            scanBarcode() {
                if (!this.barcodeInput.trim()) return;
                const code = this.barcodeInput.trim();
                const product = this.products.find(p => p.barcode === code);
                if (product) {
                    this.addToCart(product);
                    this.barcodeInput = '';
                } else {
                    this.addToast('Barcode "' + code + '" tidak terdaftar di sistem!');
                    this.barcodeInput = '';
                }
                this.focusScanner();
            },

            // ── Cart management ───────────────────────────────────────────
            addToCart(product) {
                const existing = this.cart.find(item => item.id === product.id);
                if (existing) {
                    if (!product.is_service && existing.quantity >= product.stock) {
                        this.addToast('Stok produk tidak mencukupi untuk ditambahkan lagi!', 'error');
                        return;
                    }
                    existing.quantity += 1;
                } else {
                    if (!product.is_service && product.stock <= 0) {
                        this.addToast('Stok produk kosong / habis!', 'error');
                        return;
                    }
                    this.cart.push({
                        id: product.id,
                        name: product.name,
                        selling_price: parseFloat(product.selling_price),
                        stock: parseInt(product.stock),
                        quantity: 1,
                        is_service: !!product.is_service
                    });
                }
                this.calculateChangeDue();
                this.focusScanner();
                this.$nextTick(() => lucide.createIcons());
            },

            incrementQty(item) {
                if (!item.is_service && item.quantity >= item.stock) {
                    this.addToast('Stok produk tidak mencukupi!', 'error');
                    return;
                }
                item.quantity += 1;
                this.calculateChangeDue();
            },

            decrementQty(item) {
                if (item.quantity > 1) {
                    item.quantity -= 1;
                } else {
                    this.removeFromCart(item);
                }
                this.calculateChangeDue();
            },

            validateQty(item) {
                if (typeof item.quantity !== 'number' || isNaN(item.quantity)) { item.quantity = 1; }
                if (item.quantity < 1) { item.quantity = 1; }
                if (!item.is_service && item.quantity > item.stock) {
                    this.addToast('Jumlah melebihi stok yang tersedia (' + item.stock + ' pcs). Qty disesuaikan.', 'error');
                    item.quantity = item.stock;
                }
                this.calculateChangeDue();
            },

            removeFromCart(item) {
                const index = this.cart.indexOf(item);
                if (index > -1) { this.cart.splice(index, 1); }
                this.calculateChangeDue();
                this.focusScanner();
            },

            calculateTotal() {
                return this.cart.reduce((total, item) => total + (item.selling_price * item.quantity), 0);
            },

            setPaidAmount(amount) {
                this.paidAmount = amount;
                this.calculateChangeDue();
            },

            calculateChangeDue() {
                const total = this.calculateTotal();
                if (typeof this.paidAmount === 'number' && this.paidAmount >= total) {
                    this.changeDue = this.paidAmount - total;
                } else {
                    this.changeDue = -1; // Flag insufficient
                }
            },

            // ── Shift close modal ─────────────────────────────────────────
            openCloseShiftModal() {
                this.showCloseShiftModal = true;
                this.$nextTick(() => {
                    const input = document.getElementById('actual_physical_cash');
                    if (input) input.focus();
                });
            },

            // ── Hold cart modal ───────────────────────────────────────────
            openHoldModal() {
                if (this.cart.length === 0) return;
                this.holdCartName = 'Keranjang Ditahan #' + (this.heldCarts.length + 1);
                this.showHoldModal = true;
                this.$nextTick(() => {
                    const input = document.getElementById('hold_name_input');
                    if (input) { input.focus(); input.select(); }
                });
            },

            confirmHoldCart() {
                const name = this.holdCartName.trim() || 'Keranjang Ditahan #' + (this.heldCarts.length + 1);
                const payload = {
                    name: name,
                    time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }),
                    cart: [...this.cart]
                };
                this.heldCarts.push(payload);
                localStorage.setItem('pos_held_carts', JSON.stringify(this.heldCarts));
                this.cart = [];
                this.paidAmount = '';
                this.changeDue = 0;
                this.showHoldModal = false;
                this.addToast('Keranjang berhasil ditahan!', 'success');
                this.focusScanner();
            },

            // ── Cart recall ───────────────────────────────────────────────
            recallCart(index) {
                if (this.cart.length > 0) {
                    this.confirmTitle = 'Konfirmasi Muat Keranjang';
                    this.confirmMessage = 'Keranjang aktif Anda saat ini tidak kosong. Memuat keranjang ditahan akan menimpa (overwrite) keranjang Anda yang aktif. Lanjutkan?';
                    this.confirmAction = () => { this.executeRecall(index); };
                    this.showConfirmModal = true;
                } else {
                    this.executeRecall(index);
                }
            },

            executeRecall(index) {
                const held = this.heldCarts[index];
                this.cart = held.cart;
                this.deleteHeldCart(index);
                this.calculateChangeDue();
                this.showConfirmModal = false;
                this.focusScanner();
                this.$nextTick(() => lucide.createIcons());
                this.addToast('Keranjang dipanggil kembali!', 'success');
            },

            executeConfirmAction() {
                if (this.confirmAction) { this.confirmAction(); }
            },

            deleteHeldCart(index) {
                this.heldCarts.splice(index, 1);
                localStorage.setItem('pos_held_carts', JSON.stringify(this.heldCarts));
            },

            // ── Currency formatter ────────────────────────────────────────
            formatRupiah(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
            },

            // ── Submit transaction via AJAX ───────────────────────────────
            async submitCheckout() {
                if (this.cart.length === 0) return;
                const total = this.calculateTotal();
                if (this.paidAmount < total) {
                    this.addToast('Uang pembayaran kurang!', 'error');
                    return;
                }

                this.isSubmitting = true;

                try {
                    const response = await fetch("{{ route('cashier.checkout') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            cart: this.cart,
                            paid_amount: this.paidAmount
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        this.addToast(data.message, 'success');

                        // 1. Update client-side product stock array (avoids full page reload)
                        data.items.forEach(soldItem => {
                            const prod = this.products.find(p => p.id === soldItem.product_id);
                            if (prod && !prod.is_service) {
                                prod.stock -= soldItem.quantity;
                            }
                        });

                        // 2. Populate thermal receipt layout elements
                        document.getElementById('receipt-invoice').textContent = data.invoice_number;
                        document.getElementById('receipt-date').textContent = data.date;
                        document.getElementById('receipt-cashier').textContent = data.cashier;
                        document.getElementById('receipt-total').textContent = this.formatRupiah(data.total_amount);
                        document.getElementById('receipt-paid').textContent = this.formatRupiah(data.paid_amount);
                        document.getElementById('receipt-change').textContent = this.formatRupiah(data.change_amount);

                        // 3. Populate receipt line items
                        const tbody = document.getElementById('receipt-items');
                        tbody.innerHTML = '';
                        data.items.forEach(itm => {
                            const tr = document.createElement('tr');
                            tr.innerHTML = `
                                <td class="py-1">${itm.name}</td>
                                <td class="py-1 text-center">${itm.quantity}</td>
                                <td class="py-1 text-right">${this.formatRupiah(itm.subtotal)}</td>
                            `;
                            tbody.appendChild(tr);
                        });

                        // 4. Trigger browser print dialog
                        window.print();

                        // 5. Reset cart
                        this.cart = [];
                        this.paidAmount = '';
                        this.changeDue = 0;
                    } else {
                        this.addToast('Error: ' + data.message, 'error');
                    }
                } catch (err) {
                    console.error(err);
                    this.addToast('Gagal memproses transaksi. Periksa koneksi atau log server.', 'error');
                } finally {
                    this.isSubmitting = false;
                    this.focusScanner();
                }
            }
        };
    }
</script>
@endsection
