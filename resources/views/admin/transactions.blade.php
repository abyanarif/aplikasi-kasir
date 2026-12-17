@extends('layouts.app')

@section('title', 'Riwayat Transaksi & Refund')

@section('content')
<div class="space-y-6" x-data="{ showRefundModal: false, refundActionUrl: '', invoiceNum: '', refundAmount: 0 }">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Riwayat Transaksi &amp; Refund</h1>
        <p class="text-slate-500 font-medium mt-1">Pantau seluruh catatan transaksi penjualan dan lakukan pembatalan/refund jika terjadi kesalahan/cacat produk.</p>
    </div>

    <!-- Multi Tab Section (Transactions vs Refund Logs) -->
    <div class="grid grid-cols-1 gap-6" x-data="{ activeTab: '{{ request()->query('refund_page') || request()->query('tab') === 'refunds' ? 'refunds' : 'transactions' }}' }">
        <!-- Tab Navigation -->
        <div class="flex gap-2 bg-slate-200/50 p-1.5 rounded-xl self-start w-fit">
            <button 
                @click="activeTab = 'transactions'" 
                :class="activeTab === 'transactions' ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-600 hover:text-slate-800'"
                class="px-4 py-2 rounded-lg text-sm font-bold transition">
                Semua Transaksi
            </button>
            <button 
                @click="activeTab = 'refunds'" 
                :class="activeTab === 'refunds' ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-600 hover:text-slate-800'"
                class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-1.5">
                <span>Audit Log Refund</span>
                @if ($refundLogs->total() > 0)
                <span class="inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-amber-100 bg-amber-600 rounded-full">{{ $refundLogs->total() }}</span>
                @endif
            </button>
        </div>

        <!-- Tab 1: Transactions Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6" x-show="activeTab === 'transactions'">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase text-[10px] tracking-wider">
                            <th class="pb-3">No. Invoice</th>
                            <th class="pb-3">Kasir</th>
                            <th class="pb-3">Rincian Belanja</th>
                            <th class="pb-3">Total Belanja</th>
                            <th class="pb-3">Metode Pembayaran</th>
                            <th class="pb-3">Tanggal &amp; Waktu</th>
                            <th class="pb-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($transactions as $tx)
                        <tr class="text-slate-700 hover:bg-slate-50/30 transition">
                            <td class="py-4 font-bold text-slate-950">
                                <div>{{ $tx->invoice_number }}</div>
                                @if ($tx->status === 'success')
                                <span class="px-2 py-0.5 mt-1 inline-block text-[9px] font-bold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100">Sukses</span>
                                @else
                                <span class="px-2 py-0.5 mt-1 inline-block text-[9px] font-bold rounded-full bg-rose-50 text-rose-700 border border-rose-100">Refunded</span>
                                @endif
                            </td>
                            <td class="py-4 text-xs font-semibold text-slate-600">{{ $tx->user->name }}</td>
                            <td class="py-4 text-xs">
                                <ul class="list-disc pl-4 space-y-1">
                                    @foreach ($tx->details as $d)
                                    <li>{{ $d->product->name ?? 'Produk Dihapus' }} <span class="font-bold text-slate-900">(x{{ $d->quantity }})</span></li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="py-4">
                                <div class="font-bold text-slate-900">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</div>
                                <div class="text-[10px] text-slate-500 mt-0.5">Bayar: Rp {{ number_format($tx->paid_amount, 0, ',', '.') }}</div>
                            </td>
                            <td class="py-4 text-xs font-semibold text-slate-500">
                                Cash (Tunai)
                            </td>
                            <td class="py-4 text-slate-500 text-xs">{{ $tx->created_at->format('d M Y, H:i') }}</td>
                            <td class="py-4 text-right">
                                @if ($tx->status === 'success')
                                <button 
                                    @click="showRefundModal = true; refundActionUrl = '{{ route('transactions.refund', $tx->id) }}'; invoiceNum = '{{ $tx->invoice_number }}'; refundAmount = {{ $tx->total_amount }}"
                                    class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-sm transition">
                                    Refund / Batal
                                </button>
                                @else
                                <span class="text-xs text-slate-400 font-bold italic">Sudah Direfund</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada transaksi terekam.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div class="mt-6">
                {{ $transactions->appends(['tab' => 'transactions'])->links() }}
            </div>
        </div>

        <!-- Tab 2: Refund Logs Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6" x-show="activeTab === 'refunds'" x-cloak>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase text-[10px] tracking-wider">
                            <th class="pb-3">Invoice Terkait</th>
                            <th class="pb-3">Disetujui Oleh</th>
                            <th class="pb-3">Alasan Pembatalan</th>
                            <th class="pb-3">Jumlah Finansial Refund</th>
                            <th class="pb-3">Tanggal Refund</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($refundLogs as $log)
                        <tr class="text-slate-700 bg-amber-50/20">
                            <td class="py-4 font-bold text-slate-900">{{ $log->transaction->invoice_number }}</td>
                            <td class="py-4 text-xs font-semibold text-slate-600">{{ $log->user->name }}</td>
                            <td class="py-4 text-xs text-slate-800">{{ $log->reason }}</td>
                            <td class="py-4 font-bold text-rose-600">Rp -{{ number_format($log->total_refunded_amount, 0, ',', '.') }}</td>
                            <td class="py-4 text-slate-500 text-xs">{{ $log->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Belum ada data refund terekam.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div class="mt-6">
                {{ $refundLogs->appends(['tab' => 'refunds'])->links() }}
            </div>
        </div>
    </div>

    <!-- Refund Reason Dialog / Modal -->
    <div 
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm px-4" 
        x-show="showRefundModal" 
        x-transition
        x-cloak>
        <div 
            class="bg-white rounded-3xl border border-slate-200 shadow-2xl p-6 w-full max-w-md space-y-6"
            @click.away="showRefundModal = false">
            <div class="flex items-center gap-3">
                <div class="bg-amber-100 text-amber-800 p-2 rounded-xl">
                    <i data-lucide="help-circle" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-sm">Konfirmasi Refund Penjualan</h3>
                    <p class="text-xs text-slate-500 mt-0.5" x-text="'Invoice: ' + invoiceNum"></p>
                </div>
            </div>

            <!-- Finance notification reminder -->
            <div class="bg-rose-50 text-rose-900 p-4 rounded-2xl border border-rose-100 text-xs space-y-1">
                <div class="font-bold">INFORMASI PENYESUAIAN STOK:</div>
                <p>Proses refund hanya akan mengurangi keuntungan finansial. <strong>Barang belanjaan TIDAK AKAN ditambahkan kembali ke stok gudang</strong> secara otomatis untuk mencegah pencatatan produk cacat/rusak.</p>
            </div>

            <form :action="refundActionUrl" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1">
                    <label for="reason" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Alasan Pembatalan / Refund</label>
                    <input type="text" name="reason" id="reason" required placeholder="Contoh: Barang cacat / Robek / Salah beli"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 outline-none text-sm font-medium">
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-rose-600 hover:bg-rose-700 text-white font-bold py-3.5 rounded-xl text-sm transition shadow-md">
                        Setujui &amp; Refund (<span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(refundAmount)"></span>)
                    </button>
                    <button type="button" @click="showRefundModal = false" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-3.5 px-5 rounded-xl text-sm transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
