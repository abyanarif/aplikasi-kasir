@extends('layouts.app')

@section('title', 'Kategori Produk')

@section('content')
<div class="space-y-6" x-data="{ editMode: false, editId: null, editName: '' }">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Kategori Produk</h1>
        <p class="text-slate-500 font-medium mt-1">Kelola kategori pengelompokan produk stationery toko ATK Anda.</p>
    </div>

    <!-- 2 Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- List Categories Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 lg:col-span-2">
            <h3 class="font-bold text-slate-800 text-lg mb-4">Daftar Kategori</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase text-[10px] tracking-wider">
                            <th class="pb-3">Nama Kategori</th>
                            <th class="pb-3">Slug</th>
                            <th class="pb-3">Jumlah Produk</th>
                            <th class="pb-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($categories as $cat)
                        <tr class="text-slate-700">
                            <td class="py-3.5 font-bold text-slate-950">{{ $cat->name }}</td>
                            <td class="py-3.5 text-xs text-slate-500">{{ $cat->slug }}</td>
                            <td class="py-3.5 text-sm">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200 text-xs">
                                    {{ $cat->products_count }} Produk
                                </span>
                            </td>
                            <td class="py-3.5 text-right space-x-2">
                                <button 
                                    @click="editMode = true; editId = '{{ $cat->id }}'; editName = '{{ $cat->name }}'; window.scrollTo({top: 0, behavior: 'smooth'})"
                                    class="text-indigo-600 hover:text-indigo-800 text-xs font-bold transition">
                                    Edit
                                </button>
                                
                                <form action="{{ route('admin.categories.delete', $cat->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-bold transition">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-slate-400">Belum ada kategori. Silakan tambahkan di kolom kanan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div class="mt-6">
                {{ $categories->links() }}
            </div>
        </div>

        <!-- Add / Edit Form Column -->
        <div class="space-y-6">
            <!-- Add Form (Visible by default) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6" x-show="!editMode">
                <h3 class="font-bold text-slate-800 text-lg mb-4">Tambah Kategori Baru</h3>
                
                <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Nama Kategori</label>
                        <input type="text" name="name" id="name" required placeholder="Contoh: Alat Tulis Kantor"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 outline-none text-sm">
                    </div>
                    
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl transition text-sm shadow-sm">
                        Simpan Kategori
                    </button>
                </form>
            </div>

            <!-- Edit Form (Visible on edit toggle) -->
            <div class="bg-white rounded-2xl border border-indigo-200 shadow-md p-6 bg-indigo-50/10" x-show="editMode" x-cloak>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-indigo-900 text-lg">Edit Kategori</h3>
                    <button @click="editMode = false" class="text-xs text-slate-400 hover:text-slate-600 font-bold">Batal</button>
                </div>
                
                <form :action="'{{ url('admin/categories') }}/' + editId" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-1">
                        <label for="edit_name" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Nama Kategori</label>
                        <input type="text" name="name" id="edit_name" x-model="editName" required
                            class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 outline-none text-sm">
                    </div>
                    
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl transition text-sm shadow-sm">
                            Perbarui Kategori
                        </button>
                        <button type="button" @click="editMode = false" class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold py-3 px-4 rounded-xl transition text-sm">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
