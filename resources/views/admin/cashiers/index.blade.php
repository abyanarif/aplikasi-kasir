@extends('layouts.app')

@section('title', 'Manajemen Kasir')

@section('content')
<div class="space-y-xl" x-data="{
    showAddModal: false,
    showEditModal: false,
    editCashierId: null,
    editCashierName: '',
    editCashierEmail: '',
    editCashierRoute: '',

    openEditModal(id, name, email, route) {
        this.editCashierId = id;
        this.editCashierName = name;
        this.editCashierEmail = email;
        this.editCashierRoute = route;
        this.showEditModal = true;
    }
}">

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- PAGE HEADER                                                     --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-md">
        <div>
            <div class="flex items-center gap-sm mb-xs">
                <div class="p-sm bg-indigo-100 rounded-lg">
                    <i data-lucide="users" class="w-4 h-4 text-indigo-600"></i>
                </div>
                <span class="text-[10px] font-extrabold text-indigo-600 uppercase tracking-widest">Cashier Management</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Manajemen &amp; Rekonsiliasi Kasir</h1>
            <p class="text-sm text-slate-500 font-medium mt-1">Pantau shift aktif, kelola akun staf, dan audit hasil rekonsiliasi laci kas.</p>
        </div>
        <button @click="showAddModal = true"
            class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold py-3 px-5 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-sm self-start sm:self-auto">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Kasir</span>
        </button>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- FILTER BAR                                                      --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="bg-surface-container-lowest border border-slate-200 rounded-2xl p-lg shadow-sm mb-6">
        <div class="flex items-center gap-sm mb-md">
            <i data-lucide="filter" class="w-4 h-4 text-slate-500"></i>
            <h2 class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">Filter Riwayat &amp; Audit Trail</h2>
        </div>
        <form action="{{ route('admin.cashiers.index') }}" method="GET">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-md items-end">
                {{-- Dropdown Kasir --}}
                <div class="space-y-sm">
                    <label for="filter_user_id" class="block text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Staf Kasir</label>
                    <select name="user_id" id="filter_user_id"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-md py-sm text-slate-800 text-sm font-semibold outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all duration-200">
                        <option value="">Semua Kasir</option>
                        @foreach ($allCashiers as $u)
                            <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal Mulai --}}
                <div class="space-y-sm">
                    <label for="filter_start_date" class="block text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Tanggal Mulai</label>
                    <input type="date" name="start_date" id="filter_start_date"
                        value="{{ request('start_date') }}"
                        class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-md py-sm text-slate-800 text-sm font-semibold outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all duration-200">
                </div>

                {{-- Tanggal Selesai --}}
                <div class="space-y-sm">
                    <label for="filter_end_date" class="block text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Tanggal Selesai</label>
                    <input type="date" name="end_date" id="filter_end_date"
                        value="{{ request('end_date') }}"
                        class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-md py-sm text-slate-800 text-sm font-semibold outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all duration-200">
                </div>

                {{-- Dropdown Status Selisih --}}
                <div class="space-y-sm">
                    <label for="filter_discrepancy" class="block text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Status Selisih</label>
                    <select name="filter_discrepancy" id="filter_discrepancy"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-md py-sm text-slate-800 text-sm font-semibold outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all duration-200">
                        <option value="">Semua Riwayat</option>
                        <option value="only_tekor" {{ request('filter_discrepancy') === 'only_tekor' ? 'selected' : '' }}>
                            Hanya yang Selisih/Tekor
                        </option>
                    </select>
                </div>
            </div>

            {{-- Action buttons --}}
            <div class="flex items-center justify-end gap-sm mt-md">
                <button type="submit"
                    class="h-11 px-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl flex items-center justify-center gap-sm transition-all duration-200 shadow-md hover:shadow-lg whitespace-nowrap">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                    <span>Terapkan Filter</span>
                </button>
                <a href="{{ route('admin.cashiers.index') }}"
                    class="h-11 px-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl flex items-center justify-center gap-sm transition-all duration-200 whitespace-nowrap">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    <span>Reset</span>
                </a>
            </div>
        </form>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- SECTION 1: ACTIVE SHIFTS & CASHIER CRUD                        --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-slate-200 shadow-md overflow-hidden">
        <div class="px-xl py-lg border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-extrabold text-slate-800 text-base">Staf Kasir &amp; Sesi Aktif</h2>
            <span class="text-xs font-bold text-slate-400 bg-slate-100 px-md py-sm rounded-lg">
                {{ $cashiers->total() }} Staf Terdaftar
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-slate-400 font-extrabold uppercase text-[10px] tracking-wider">
                        <th class="px-xl py-md whitespace-nowrap">Nama</th>
                        <th class="px-xl py-md whitespace-nowrap">Email</th>
                        <th class="px-xl py-md whitespace-nowrap">Status Shift</th>
                        <th class="px-xl py-md whitespace-nowrap">Modal Awal Laci</th>
                        <th class="px-xl py-md whitespace-nowrap">Ekspektasi Kas (Sistem)</th>
                        <th class="px-xl py-md whitespace-nowrap text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse ($cashiers as $c)
                        @php
                            $activeShift = $activeShifts->firstWhere('user_id', $c->id);
                        @endphp
                        <tr class="text-slate-700 hover:bg-slate-50/80 transition-colors duration-150">
                            <td class="px-xl py-md font-bold text-slate-950 whitespace-nowrap">
                                <div class="flex items-center gap-md">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-100 to-slate-100 text-indigo-700 font-black text-xs flex items-center justify-center border border-indigo-200">
                                        {{ strtoupper(substr($c->name, 0, 1)) }}
                                    </div>
                                    <span>{{ $c->name }}</span>
                                </div>
                            </td>
                            <td class="px-xl py-md text-slate-500 whitespace-nowrap">{{ $c->email }}</td>
                            <td class="px-xl py-md whitespace-nowrap">
                                @if ($activeShift)
                                    <span class="inline-flex items-center gap-xs px-md py-sm text-[10px] rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-extrabold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                                        Shift Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-xs px-md py-sm text-[10px] rounded-full bg-slate-100 text-slate-500 border border-slate-200 font-bold">
                                        Offline
                                    </span>
                                @endif
                            </td>
                            <td class="px-xl py-md font-mono text-slate-900 whitespace-nowrap">
                                @if ($activeShift)
                                    Rp {{ number_format($activeShift->opening_cash, 0, ',', '.') }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-xl py-md font-mono text-slate-900 whitespace-nowrap">
                                @if ($activeShift)
                                    <span class="font-extrabold text-indigo-600">Rp {{ number_format($activeShift->system_expected_cash, 0, ',', '.') }}</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-xl py-md text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-sm">
                                    <button type="button" 
                                        @click="openEditModal({{ $c->id }}, '{{ addslashes($c->name) }}', '{{ $c->email }}', '{{ route('admin.cashiers.update', $c->id) }}')"
                                        class="p-sm bg-slate-50 hover:bg-indigo-50 border border-slate-200 hover:border-indigo-300 text-slate-600 hover:text-indigo-700 rounded-lg transition-colors">
                                        <i data-lucide="edit" class="w-3.5 h-3.5"></i>
                                    </button>
                                    
                                    <form action="{{ route('admin.cashiers.delete', $c->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus staf kasir ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-sm bg-slate-50 hover:bg-rose-50 border border-slate-200 hover:border-rose-300 text-slate-600 hover:text-rose-700 rounded-lg transition-colors">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-xl py-xl text-center text-slate-400 font-semibold">Tidak ada kasir terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($cashiers->hasPages())
            <div class="px-xl py-md border-t border-slate-100 bg-slate-50/50">
                {{ $cashiers->appends(request()->except('cashier_page'))->links() }}
            </div>
        @endif
    </div>

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- SECTION 2: SHIFT RECONCILIATION HISTORY                        --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-slate-200 shadow-md overflow-hidden">
        <div class="px-xl py-lg border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-extrabold text-slate-800 text-base">Riwayat Rekonsiliasi Sesi &amp; Laci</h2>
            <span class="text-xs font-bold text-slate-400 bg-slate-100 px-md py-sm rounded-lg">
                Reconciliation History
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-slate-400 font-extrabold uppercase text-[10px] tracking-wider">
                        <th class="px-xl py-md whitespace-nowrap">Kasir</th>
                        <th class="px-xl py-md whitespace-nowrap">Sesi Dibuka</th>
                        <th class="px-xl py-md whitespace-nowrap">Sesi Ditutup</th>
                        <th class="px-xl py-md whitespace-nowrap">Modal Awal</th>
                        <th class="px-xl py-md whitespace-nowrap">Target Sistem</th>
                        <th class="px-xl py-md whitespace-nowrap">Fisik Terhitung</th>
                        <th class="px-xl py-md whitespace-nowrap">Selisih (Discrepancy)</th>
                        <th class="px-xl py-md whitespace-nowrap">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse ($shiftHistory as $s)
                        <tr class="text-slate-700 hover:bg-slate-50/80 transition-colors duration-150">
                            <td class="px-xl py-md font-bold text-slate-950 whitespace-nowrap">{{ $s->user->name }}</td>
                            <td class="px-xl py-md text-xs text-slate-500 whitespace-nowrap">
                                {{ $s->opened_at->format('d M H:i') }}
                            </td>
                            <td class="px-xl py-md text-xs text-slate-500 whitespace-nowrap">
                                {{ $s->closed_at ? $s->closed_at->format('d M H:i') : '—' }}
                            </td>
                            <td class="px-xl py-md font-mono text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($s->opening_cash, 0, ',', '.') }}
                            </td>
                            <td class="px-xl py-md font-mono text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($s->system_expected_cash, 0, ',', '.') }}
                            </td>
                            <td class="px-xl py-md font-mono text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($s->actual_physical_cash, 0, ',', '.') }}
                            </td>
                            <td class="px-xl py-md whitespace-nowrap">
                                @if ($s->discrepancy == 0)
                                    <span class="inline-flex items-center gap-xs px-md py-sm text-[10px] rounded-full bg-emerald-50 text-emerald-700 border-l-4 border-l-emerald-500 font-extrabold">
                                        Mulus (Rp 0)
                                    </span>
                                @elseif ($s->discrepancy > 0)
                                    <span class="inline-flex items-center gap-xs px-md py-sm text-[10px] rounded-full bg-teal-50 text-teal-700 border-l-4 border-l-teal-500 font-extrabold">
                                        Surplus (+Rp {{ number_format($s->discrepancy, 0, ',', '.') }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-xs px-md py-sm text-[10px] rounded-full bg-rose-50 text-rose-700 border-l-4 border-l-rose-500 font-extrabold">
                                        Defisit (-Rp {{ number_format(abs($s->discrepancy), 0, ',', '.') }})
                                    </span>
                                @endif
                            </td>
                            <td class="px-xl py-md text-xs text-slate-500 max-w-xs truncate" title="{{ $s->notes }}">
                                {{ $s->notes ?: '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-xl py-xl text-center text-slate-400 font-semibold">Belum ada riwayat shift yang ditutup.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($shiftHistory->hasPages())
            <div class="px-xl py-md border-t border-slate-100 bg-slate-50/50">
                {{ $shiftHistory->appends(request()->except('history_page'))->links() }}
            </div>
        @endif
    </div>

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- SECTION 3: CASHIER ACTIVITY AUDIT LOG                          --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-slate-200 shadow-md overflow-hidden">
        <div class="px-xl py-lg border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-extrabold text-slate-800 text-base">Audit Trail Aktivitas Kasir</h2>
            <span class="text-xs font-bold text-slate-400 bg-slate-100 px-md py-sm rounded-lg">
                Cashier Log Stream
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-slate-400 font-extrabold uppercase text-[10px] tracking-wider">
                        <th class="px-xl py-md whitespace-nowrap">Timestamp</th>
                        <th class="px-xl py-md whitespace-nowrap">Kasir</th>
                        <th class="px-xl py-md whitespace-nowrap">Tipe Aksi</th>
                        <th class="px-xl py-md whitespace-nowrap">Deskripsi Kegiatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse ($auditLogs as $log)
                        <tr class="text-slate-700 hover:bg-slate-50/80 transition-colors duration-150">
                            <td class="px-xl py-md text-xs text-slate-400 whitespace-nowrap">
                                {{ $log->created_at->format('d M Y H:i:s') }}
                            </td>
                            <td class="px-xl py-md font-bold text-slate-800 whitespace-nowrap">
                                {{ $log->user->name }}
                            </td>
                            <td class="px-xl py-md whitespace-nowrap">
                                @if ($log->action_type === 'SHIFT_OPEN')
                                    <span class="inline-flex items-center px-2 py-0.5 text-[9px] rounded bg-indigo-50 text-indigo-700 border border-indigo-200 font-extrabold">SHIFT OPEN</span>
                                @elseif ($log->action_type === 'SHIFT_CLOSE')
                                    <span class="inline-flex items-center px-2 py-0.5 text-[9px] rounded bg-amber-50 text-amber-700 border border-amber-200 font-extrabold">SHIFT CLOSE</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 text-[9px] rounded bg-slate-100 text-slate-600 border border-slate-200 font-bold">{{ $log->action_type }}</span>
                                @endif
                            </td>
                            <td class="px-xl py-md text-slate-600 text-xs">{{ $log->description }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-xl py-xl text-center text-slate-400 font-semibold">Tidak ada log aktivitas kasir saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($auditLogs->hasPages())
            <div class="px-xl py-md border-t border-slate-100 bg-slate-50/50">
                {{ $auditLogs->appends(request()->except('audit_page'))->links() }}
            </div>
        @endif
    </div>

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- MODAL: TAMBAH KASIR (ADD)                                       --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 backdrop-blur-md px-4"
        x-show="showAddModal" x-transition x-cloak>
        <div class="bg-surface-container-lowest rounded-3xl border border-slate-200 shadow-2xl p-xl w-full max-w-sm space-y-lg"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            @click.away="showAddModal = false">
            <div class="flex items-center gap-md">
                <div class="bg-indigo-100 text-indigo-700 p-2.5 rounded-2xl shadow-sm">
                    <i data-lucide="user-plus" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-sm">Registrasi Kasir Baru</h3>
                    <p class="text-[10px] text-slate-500 mt-0.5">Daftarkan akun kasir baru ke dalam sistem.</p>
                </div>
            </div>

            <form action="{{ route('admin.cashiers.store') }}" method="POST" class="space-y-md">
                @csrf
                <div class="space-y-sm">
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Nama Lengkap</label>
                    <input type="text" name="name" id="name" required placeholder="Nama kasir..."
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-lg py-md text-slate-800 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none text-sm font-semibold">
                </div>

                <div class="space-y-sm">
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Alamat Email</label>
                    <input type="email" name="email" id="email" required placeholder="email@toko.com"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-lg py-md text-slate-800 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none text-sm font-semibold">
                </div>

                <div class="space-y-sm">
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Password</label>
                    <input type="password" name="password" id="password" required placeholder="Min. 8 karakter"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-lg py-md text-slate-800 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none text-sm font-semibold">
                </div>

                <div class="space-y-sm">
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Ulangi password"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-lg py-md text-slate-800 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none text-sm font-semibold">
                </div>

                <div class="flex gap-sm pt-xs">
                    <button type="submit"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl text-sm transition-all shadow-md hover:shadow-lg">
                        Simpan Akun
                    </button>
                    <button type="button" @click="showAddModal = false"
                        class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-md px-lg rounded-xl text-sm transition-all">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════ --}}
    {{-- MODAL: EDIT KASIR (UPDATE)                                      --}}
    {{-- ═══════════════════════════════════════════════════════════════ --}}
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 backdrop-blur-md px-4"
        x-show="showEditModal" x-transition x-cloak>
        <div class="bg-surface-container-lowest rounded-3xl border border-slate-200 shadow-2xl p-xl w-full max-w-sm space-y-lg"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            @click.away="showEditModal = false">
            <div class="flex items-center gap-md">
                <div class="bg-indigo-100 text-indigo-700 p-2.5 rounded-2xl shadow-sm">
                    <i data-lucide="edit" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-sm">Perbarui Data Kasir</h3>
                    <p class="text-[10px] text-slate-500 mt-0.5">Ubah rincian profil staf kasir aktif.</p>
                </div>
            </div>

            <form :action="editCashierRoute" method="POST" class="space-y-md">
                @csrf
                @method('PUT')
                <div class="space-y-sm">
                    <label for="edit_name" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Nama Lengkap</label>
                    <input type="text" name="name" id="edit_name" required x-model="editCashierName"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-lg py-md text-slate-800 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none text-sm font-semibold">
                </div>

                <div class="space-y-sm">
                    <label for="edit_email" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Alamat Email</label>
                    <input type="email" name="email" id="edit_email" required x-model="editCashierEmail"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-lg py-md text-slate-800 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none text-sm font-semibold">
                </div>

                <div class="space-y-sm">
                    <label for="edit_password" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Password Baru (Opsional)</label>
                    <input type="password" name="password" id="edit_password" placeholder="Kosongkan jika tidak diubah"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-lg py-md text-slate-800 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none text-sm font-semibold">
                </div>

                <div class="space-y-sm">
                    <label for="edit_password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" id="edit_password_confirmation" placeholder="Ulangi password baru"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-lg py-md text-slate-800 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none text-sm font-semibold">
                </div>

                <div class="flex gap-sm pt-xs">
                    <button type="submit"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl text-sm transition-all shadow-md hover:shadow-lg">
                        Simpan Perubahan
                    </button>
                    <button type="button" @click="showEditModal = false"
                        class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-md px-lg rounded-xl text-sm transition-all">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
