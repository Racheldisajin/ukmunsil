@extends('layouts.dashboard')

@section('title', 'Kelola Berita & Informasi Kampus')
@section('header_title', 'Berita & Kabar UKM (News Portal)')

@section('content')
<div class="space-y-6" x-data="{ addOpen: false, editOpen: false, editItem: { id: '', title: '', category: 'Berita UKM', ukm_id: '', excerpt: '', content: '', is_published: true } }">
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
            <h2 class="text-base font-extrabold text-slate-900">Portal Berita UKM &amp; Kemahasiswaan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Publikasikan berita prestasi, liputan proker, dan pengumuman kampus pada halaman /berita.</p>
        </div>
        <button type="button" @click="addOpen = true"
                class="px-4 py-2.5 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-white text-xs font-extrabold transition shadow-xs">
            + Tulis Berita Baru
        </button>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-5">Judul Berita</th>
                        <th class="py-3.5 px-4">Kategori &amp; UKM</th>
                        <th class="py-3.5 px-4">Tanggal Terbit</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($news as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-4 px-5">
                                <p class="font-bold text-slate-900 text-sm">{{ $item->title }}</p>
                                <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $item->excerpt }}</p>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-bold text-[10px]">{{ $item->category }}</span>
                                <p class="text-[11px] text-emerald-800 font-semibold mt-1">{{ $item->ukm?->name ?? 'Kemahasiswaan Umum' }}</p>
                            </td>
                            <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                {{ $item->published_at ? $item->published_at->translatedFormat('j M Y') : 'Draf' }}
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $item->is_published ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                    {{ $item->is_published ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap space-x-1.5">
                                <a href="{{ route('news.show', $item->slug) }}" target="_blank" class="px-2.5 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 font-bold text-[11px]">Lihat</a>
                                <button type="button"
                                        @click="editItem = {{ Js::from([
                                            'id' => $item->id,
                                            'title' => $item->title,
                                            'category' => $item->category,
                                            'ukm_id' => $item->ukm_id ?? '',
                                            'excerpt' => $item->excerpt ?? '',
                                            'content' => $item->content,
                                            'is_published' => (bool) $item->is_published,
                                        ]) }}; editOpen = true"
                                        class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px]">Edit</button>
                                <form action="{{ route('admin.news.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px]">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">Belum ada berita yang dipublikasikan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $news->links() }}</div>
    </div>

    {{-- Modal Add --}}
    <div x-show="addOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
        <div @click.away="addOpen = false" class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-xl max-h-[90vh] overflow-y-auto p-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Tulis Berita Baru</h3>
                <button type="button" @click="addOpen = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>
            <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 mt-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berita <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Berita</label>
                        <select name="category" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                            <option value="Berita UKM">Berita UKM</option>
                            <option value="Prestasi Mahasiswa">Prestasi Mahasiswa</option>
                            <option value="Liputan Event">Liputan Event</option>
                            <option value="Pengumuman Resmi">Pengumuman Resmi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Terkait UKM (Opsional)</label>
                        <select name="ukm_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                            <option value="">Umum / Kemahasiswaan</option>
                            @foreach($ukms as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Singkat</label>
                    <input type="text" name="excerpt" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Isi Lengkap Berita <span class="text-rose-500">*</span></label>
                    <textarea name="content" required rows="5" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Gambar Utama Berita</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-xs">
                </div>
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700">
                    <input type="checkbox" name="is_published" value="1" checked class="rounded border-slate-300 text-emerald-700">
                    Terbitkan langsung di portal News
                </label>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="addOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-900 text-white text-xs font-extrabold">Publikasikan Berita</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div x-show="editOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
        <div @click.away="editOpen = false" class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-xl max-h-[90vh] overflow-y-auto p-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Edit Berita</h3>
                <button type="button" @click="editOpen = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>
            <form :action="'{{ url('/admin/news') }}/' + editItem.id" method="POST" enctype="multipart/form-data" class="space-y-4 mt-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berita <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" x-model="editItem.title" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                        <select name="category" x-model="editItem.category" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                            <option value="Berita UKM">Berita UKM</option>
                            <option value="Prestasi Mahasiswa">Prestasi Mahasiswa</option>
                            <option value="Liputan Event">Liputan Event</option>
                            <option value="Pengumuman Resmi">Pengumuman Resmi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Terkait UKM</label>
                        <select name="ukm_id" x-model="editItem.ukm_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                            <option value="">Umum / Kemahasiswaan</option>
                            @foreach($ukms as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan</label>
                    <input type="text" name="excerpt" x-model="editItem.excerpt" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Isi Lengkap Berita <span class="text-rose-500">*</span></label>
                    <textarea name="content" x-model="editItem.content" required rows="5" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Gambar (Opsional)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-xs">
                </div>
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700">
                    <input type="checkbox" name="is_published" value="1" x-model="editItem.is_published" class="rounded border-slate-300 text-emerald-700">
                    Terbitkan di portal News
                </label>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="editOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-900 text-white text-xs font-extrabold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
