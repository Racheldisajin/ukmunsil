@extends('layouts.dashboard')

@section('title', 'Arsip Dokumen Ormawa')
@section('header_title', 'Repositori & Arsip Dokumen Digital Ormawa')

@section('content')
<div class="space-y-6">

    <!-- Stat Summary Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <!-- Total Arsip -->
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Berkas Arsip</span>
                <span class="p-2.5 rounded-2xl bg-slate-100 text-slate-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </span>
            </div>
            <p class="text-2xl font-black text-slate-900 tracking-tight">{{ $stats['total'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Dokumen tersimpan dari {{ $stats['ukm_with_docs'] }} UKM</p>
        </div>

        <!-- SK Kepengurusan -->
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">SK Kepengurusan</span>
                <span class="p-2.5 rounded-2xl bg-emerald-50 text-emerald-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="text-2xl font-black text-emerald-700 tracking-tight">{{ $stats['sk'] }}</p>
            <p class="text-xs text-emerald-800/80 mt-1">Legitimasi kepengurusan sah</p>
        </div>

        <!-- AD/ART -->
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-teal-800">AD / ART Ormawa</span>
                <span class="p-2.5 rounded-2xl bg-teal-50 text-teal-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </span>
            </div>
            <p class="text-2xl font-black text-teal-700 tracking-tight">{{ $stats['ad_art'] }}</p>
            <p class="text-xs text-teal-800/80 mt-1">Landasan hukum organisasi</p>
        </div>

        <!-- Proposal & LPJ -->
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-purple-800">Proposal &amp; LPJ</span>
                <span class="p-2.5 rounded-2xl bg-purple-50 text-purple-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
            </div>
            <p class="text-2xl font-black text-purple-700 tracking-tight">{{ $stats['proposal'] + $stats['lpj'] }}</p>
            <p class="text-xs text-purple-800/80 mt-1">Laporan agenda &amp; kegiatan</p>
        </div>
    </div>

    <!-- Feedback Alerts -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-semibold space-y-1">
            <p class="font-bold">Terjadi kesalahan saat mengunggah arsip:</p>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Action & Filter Bar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <!-- Search & Filter Form -->
        <form action="{{ route('admin.documents.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <!-- Filter UKM -->
            <select name="ukm_id" onchange="this.form.submit()" class="text-xs p-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">-- Semua Ormawa UKM --</option>
                @foreach($ukms as $u)
                    <option value="{{ $u->id }}" {{ request('ukm_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>

            <!-- Filter Kategori Dokumen -->
            <select name="category" onchange="this.form.submit()" class="text-xs p-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">-- Semua Jenis Dokumen --</option>
                @foreach($categories as $catKey => $catLabel)
                    <option value="{{ $catKey }}" {{ request('category') === $catKey ? 'selected' : '' }}>{{ $catLabel }}</option>
                @endforeach
            </select>

            <!-- Keyword Search -->
            <div class="relative flex-1 sm:w-64">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau berkas..."
                       class="w-full text-xs pl-8 pr-3 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            @if(request()->anyFilled(['ukm_id', 'category', 'q']))
                <a href="{{ route('admin.documents.index') }}" class="text-xs text-rose-600 hover:underline font-bold px-1">Reset</a>
            @endif
        </form>

        @if(auth()->user()->canManageArchives())
            <!-- Tambah Arsip Button -->
            <button type="button" onclick="openUploadModal()"
                    class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-md shadow-emerald-700/20 transition flex items-center gap-2 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Unggah &amp; Tambah Arsip</span>
            </button>
        @else
            <div class="px-3.5 py-2 rounded-xl bg-purple-50 border border-purple-200 text-purple-800 text-xs font-semibold flex items-center gap-1.5 shrink-0">
                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <span>Akses Pengawasan Arsip (Unduh &amp; Pantau)</span>
            </div>
        @endif
    </div>

    <!-- Documents Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-6">Nama Dokumen &amp; Arsip</th>
                        <th class="py-3.5 px-4">Organisasi (UKM)</th>
                        <th class="py-3.5 px-4">Klasifikasi Dokumen</th>
                        <th class="py-3.5 px-4">Ukuran &amp; Format</th>
                        <th class="py-3.5 px-4">Pengunggah &amp; Waktu</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($documents as $doc)
                        <tr class="hover:bg-slate-50/60 transition">
                            <!-- Judul & Keterangan -->
                            <td class="py-4 px-6 max-w-xs">
                                <div class="flex items-start gap-3">
                                    <div class="p-2 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 truncate" title="{{ $doc->title }}">{{ $doc->title }}</p>
                                        <p class="text-[11px] text-slate-400 font-mono truncate" title="{{ $doc->file_name }}">{{ $doc->file_name }}</p>
                                        @if($doc->description)
                                            <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">{{ $doc->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- UKM -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="font-bold text-slate-800">{{ $doc->ukm ? $doc->ukm->name : '-' }}</span>
                                @if($doc->ukm && $doc->ukm->category)
                                    <span class="block text-[10px] text-slate-400 font-semibold">{{ $doc->ukm->category->name }}</span>
                                @endif
                            </td>

                            <!-- Klasifikasi -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border
                                    {{ $doc->category === \App\Models\UkmDocument::CATEGORY_SK_KEPENGURUSAN ? 'bg-emerald-50 text-emerald-800 border-emerald-200' :
                                       ($doc->category === \App\Models\UkmDocument::CATEGORY_AD_ART ? 'bg-teal-50 text-teal-800 border-teal-200' :
                                       ($doc->category === \App\Models\UkmDocument::CATEGORY_PROPOSAL ? 'bg-indigo-50 text-indigo-800 border-indigo-200' :
                                       ($doc->category === \App\Models\UkmDocument::CATEGORY_LAPORAN_KEGIATAN ? 'bg-purple-50 text-purple-800 border-purple-200' : 'bg-slate-100 text-slate-700 border-slate-200'))) }}">
                                    {{ \App\Models\UkmDocument::CATEGORIES[$doc->category] ?? ucfirst($doc->category) }}
                                </span>
                            </td>

                            <!-- Ukuran & Format -->
                            <td class="py-4 px-4 whitespace-nowrap font-mono text-[11px] text-slate-500">
                                <span class="uppercase font-bold text-slate-700">{{ $doc->file_type ?: 'PDF' }}</span>
                                <span>&bull;</span>
                                <span>{{ $doc->file_size ? number_format($doc->file_size / 1024, 0) . ' KB' : '-' }}</span>
                            </td>

                            <!-- Pengunggah & Waktu -->
                            <td class="py-4 px-4 whitespace-nowrap text-[11px]">
                                <span class="font-semibold text-slate-800 block">{{ $doc->user ? $doc->user->name : 'Sistem' }}</span>
                                <span class="text-slate-400">{{ $doc->created_at ? $doc->created_at->translatedFormat('d M Y H:i') : '-' }}</span>
                            </td>

                            <!-- Aksi (Unduh & Hapus) -->
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.documents.download', $doc->id) }}"
                                       class="p-2 rounded-xl text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 border border-transparent hover:border-emerald-200 transition"
                                       title="Unduh Berkas">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    </a>

                                    @if(auth()->user()->canManageArchives())
                                        <form action="{{ route('admin.documents.destroy', $doc->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus berkas arsip \'{{ addslashes($doc->title) }}\'?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-2 rounded-xl text-slate-500 hover:text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-200 transition"
                                                    title="Hapus Berkas Arsip">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400 italic">
                                Belum ada berkas arsip dokumen yang tersimpan atau sesuai kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $documents->links() }}
        </div>
    </div>
</div>

<!-- Modal Upload & Tambah Arsip Baru -->
<div id="modal-upload-archive" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 hidden" onclick="if(event.target === this) closeUploadModal()">
    <div class="bg-white rounded-3xl max-w-lg w-full border border-slate-200 shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-150">
        <!-- Modal Header -->
        <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center border border-emerald-200 font-bold shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Unggah &amp; Tambah Arsip Ormawa</h3>
                    <p class="text-xs text-slate-500 font-medium">Pengarsipan resmi dokumen UKM oleh Biro Kemahasiswaan</p>
                </div>
            </div>
            <button type="button" onclick="closeUploadModal()" class="text-slate-400 hover:text-slate-700 text-lg font-bold p-1">&times;</button>
        </div>

        <!-- Form Upload -->
        <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf

            <!-- Pilih UKM -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Organisasi Mahasiswa (UKM) <span class="text-rose-500">*</span>
                </label>
                <select name="ukm_id" required class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    <option value="">-- Pilih UKM Terkait --</option>
                    @foreach($ukms as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Judul Dokumen -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Judul / Nama Dokumen Arsip <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="title" required placeholder="Contoh: SK Pengesahan Kepengurusan Masa Bakti 2026/2027"
                       class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
            </div>

            <!-- Kategori / Jenis Dokumen -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Klasifikasi Dokumen <span class="text-rose-500">*</span>
                </label>
                <select name="category" required class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    @foreach($categories as $catKey => $catLabel)
                        <option value="{{ $catKey }}">{{ $catLabel }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Berkas File Upload -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Pilih Berkas Dokumen <span class="text-rose-500">*</span>
                </label>
                <input type="file" name="file" required accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.zip"
                       class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50">
                <p class="text-[10px] text-slate-400 mt-1">Format PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, atau ZIP (Maksimal 10 MB).</p>
            </div>

            <!-- Deskripsi / Catatan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Keterangan Tambahan (Opsional)
                </label>
                <textarea name="description" rows="2" placeholder="Catatan nomor surat keputusan atau rincian peruntukan berkas..."
                          class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white"></textarea>
            </div>

            <!-- Buttons -->
            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeUploadModal()"
                        class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100 font-bold text-xs transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md shadow-emerald-700/20 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    <span>Simpan ke Arsip</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openUploadModal() {
        document.getElementById('modal-upload-archive').classList.remove('hidden');
    }
    function closeUploadModal() {
        document.getElementById('modal-upload-archive').classList.add('hidden');
    }
</script>
@endsection

