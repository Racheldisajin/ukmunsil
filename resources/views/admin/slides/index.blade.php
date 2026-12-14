@extends('layouts.dashboard')

@section('title', 'Kelola Slide Halaman Utama')
@section('header_title', 'Slide Halaman Utama (Hero Slider)')

@section('content')
<div class="space-y-6" x-data="{ addOpen: false, editOpen: false, editItem: { id: '', badge: '', title: '', subtitle: '', image_path: '', cta_label: '', cta_url: '', sort_order: 0, is_active: true } }">
    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-bold text-emerald-900">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-900">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Pengaturan Slide Landing Page (Contoh: Duta Kampus)</h2>
            <p class="text-xs text-slate-500 mt-0.5">Tambahkan, urutkan, atau sesuaikan slide foto sorotan mahasiswa &amp; Duta Kampus di beranda publik.</p>
        </div>
        <button type="button" @click="addOpen = true"
                class="px-4 py-2.5 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-white text-xs font-extrabold transition shadow-xs">
            + Tambah Slide Baru
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($slides as $slide)
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden flex flex-col">
                <div class="relative aspect-video bg-slate-100">
                    <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="w-full h-full object-cover">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-slate-900/80 text-white">
                        Urutan #{{ $slide->sort_order }}
                    </span>
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-extrabold {{ $slide->is_active ? 'bg-emerald-600 text-white' : 'bg-slate-600 text-white' }}">
                        {{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between gap-3">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700">{{ $slide->badge }}</span>
                        <h3 class="text-sm font-extrabold text-slate-900 mt-0.5">{{ $slide->title }}</h3>
                        <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $slide->subtitle }}</p>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button"
                                @click="editItem = {{ Js::from([
                                    'id' => $slide->id,
                                    'badge' => $slide->badge ?? '',
                                    'title' => $slide->title,
                                    'subtitle' => $slide->subtitle ?? '',
                                    'image_path' => $slide->image_path ?? '',
                                    'cta_label' => $slide->cta_label ?? '',
                                    'cta_url' => $slide->cta_url ?? '',
                                    'sort_order' => $slide->sort_order,
                                    'is_active' => (bool) $slide->is_active,
                                ]) }}; editOpen = true"
                                class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                            Edit
                        </button>
                        <form action="{{ route('admin.slides.destroy', $slide) }}" method="POST" onsubmit="return confirm('Hapus slide ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-3xl border border-dashed border-slate-300 p-10 text-center text-xs text-slate-500">
                Belum ada slide kustom tersimpan (beranda menampilkan slide bawaan Duta Kampus).
            </div>
        @endforelse
    </div>

    {{-- Modal Add --}}
    <div x-show="addOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
        <div @click.away="addOpen = false" class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto p-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Tambah Slide Landing Page</h3>
                <button type="button" @click="addOpen = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>
            <form action="{{ route('admin.slides.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 mt-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Badge Sorotan</label>
                        <input type="text" name="badge" value="DUTA KAMPUS" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil</label>
                        <input type="number" name="sort_order" value="1" min="0" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Slide <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" required placeholder="Contoh: Duta Kampus Universitas Siliwangi" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Subjudul / Deskripsi Singkat</label>
                    <textarea name="subtitle" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Unggah Gambar Slide (JPG/PNG/WEBP)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-xs">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Label Tombol (Opsional)</label>
                        <input type="text" name="cta_label" placeholder="Lihat Proker" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tautan Tombol (Opsional)</label>
                        <input type="text" name="cta_url" placeholder="/proker" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                </div>
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-emerald-700">
                    Tampilkan Slide di Beranda Publik
                </label>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="addOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-900 text-white text-xs font-extrabold">Simpan Slide</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div x-show="editOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
        <div @click.away="editOpen = false" class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto p-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Edit Slide Landing Page</h3>
                <button type="button" @click="editOpen = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>
            <form :action="'{{ url('/admin/slides') }}/' + editItem.id" method="POST" enctype="multipart/form-data" class="space-y-4 mt-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Badge Sorotan</label>
                        <input type="text" name="badge" x-model="editItem.badge" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil</label>
                        <input type="number" name="sort_order" x-model="editItem.sort_order" min="0" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Slide <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" x-model="editItem.title" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Subjudul / Deskripsi Singkat</label>
                    <textarea name="subtitle" x-model="editItem.subtitle" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Gambar Slide (Opsional)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-xs">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Label Tombol</label>
                        <input type="text" name="cta_label" x-model="editItem.cta_label" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tautan Tombol</label>
                        <input type="text" name="cta_url" x-model="editItem.cta_url" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                </div>
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700">
                    <input type="checkbox" name="is_active" value="1" x-model="editItem.is_active" class="rounded border-slate-300 text-emerald-700">
                    Tampilkan Slide di Beranda Publik
                </label>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="editOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-900 text-white text-xs font-extrabold">Perbarui Slide</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
