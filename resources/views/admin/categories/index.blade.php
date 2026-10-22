@extends('layouts.dashboard')

@section('title', 'Master Data Kategori UKM')
@section('header_title', 'Master Data Kategori UKM')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-base font-bold text-slate-900">Kategori Bidang Minat & Bakat UKM</h3>
            <p class="text-xs text-slate-500 mt-0.5">Pengelompokan bidang organisasi (Penalaran, Seni Budaya, Olahraga, Kerohanian, dll).</p>
        </div>

        <button type="button" onclick="document.getElementById('modal-add-category').classList.remove('hidden')"
                class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-950/20 transition flex items-center gap-2">
            <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Kategori Baru</span>
        </button>
    </div>

    <!-- Categories Grid / Table -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categories as $cat)
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between hover:border-emerald-400 hover:shadow-lg transition duration-200">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                            {{ $cat->ukms_count }} UKM
                        </span>
                        <div class="flex items-center gap-1">
                            <button type="button" onclick="openEditCategoryModal({{ json_encode($cat) }})"
                                    class="p-1.5 rounded-lg text-slate-400 hover:text-emerald-700 hover:bg-slate-50 transition" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </button>
                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-slate-50 transition" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <h4 class="font-bold text-slate-900 text-base">{{ $cat->name }}</h4>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        {{ $cat->description ?? 'Tidak ada keterangan khusus.' }}
                    </p>
                </div>

                <div class="mt-6 pt-3 border-t border-slate-100 text-[11px] text-slate-400 flex items-center justify-between">
                    <span>Slug: {{ $cat->slug }}</span>
                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-semibold">Tema: {{ $cat->color_theme }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal Add Category -->
<div id="modal-add-category" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-md w-full p-6 shadow-2xl relative">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Tambah Kategori UKM Baru</h3>
        <p class="text-xs text-slate-500 mb-6">Master data pengelompokan UKM universitas.</p>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Kategori</label>
                <input type="text" name="name" required placeholder="Contoh: Bela Diri & Ketahanan Fisik"
                       class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tema Warna</label>
                <select name="color_theme" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    <option value="emerald">Emerald / Hijau UNSIL</option>
                    <option value="amber">Amber / Kuning Emas</option>
                    <option value="teal">Teal / Biru Toska</option>
                    <option value="sky">Sky / Biru Langit</option>
                    <option value="rose">Rose / Merah Marun</option>
                    <option value="purple">Purple / Ungu</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="3" placeholder="Keterangan bidang kategori..."
                          class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-add-category').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-950/20 transition">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Category -->
<div id="modal-edit-category" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 hidden">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-md w-full p-6 shadow-2xl relative">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Edit Kategori UKM</h3>
        <p class="text-xs text-slate-500 mb-6">Perbarui data kategori.</p>

        <form id="form-edit-category" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Kategori</label>
                <input type="text" name="name" id="edit-cat-name" required
                       class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tema Warna</label>
                <select name="color_theme" id="edit-cat-theme" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    <option value="emerald">Emerald / Hijau UNSIL</option>
                    <option value="amber">Amber / Kuning Emas</option>
                    <option value="teal">Teal / Biru Toska</option>
                    <option value="sky">Sky / Biru Langit</option>
                    <option value="rose">Rose / Merah Marun</option>
                    <option value="purple">Purple / Ungu</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                <textarea name="description" id="edit-cat-desc" rows="3"
                          class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-edit-category').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-950/20 transition">
                    Perbarui Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditCategoryModal(cat) {
        document.getElementById('form-edit-category').action = `/admin/categories/${cat.id}`;
        document.getElementById('edit-cat-name').value = cat.name || '';
        document.getElementById('edit-cat-theme').value = cat.color_theme || 'emerald';
        document.getElementById('edit-cat-desc').value = cat.description || '';
        document.getElementById('modal-edit-category').classList.remove('hidden');
    }
</script>
@endsection
