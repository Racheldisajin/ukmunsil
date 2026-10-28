@extends('layouts.dashboard')

@section('title', 'Dokumen Resmi UKM - ' . $ukm->name)
@section('header_title', 'Dokumen & Berkas Resmi UKM')

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar & Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Total Berkas UKM</span>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ $documents->total() }}</div>
                <div class="text-[11px] text-slate-500 mt-0.5">Tersimpan dalam arsip digital</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 border border-teal-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Status Akses Anda</span>
                <div class="text-sm font-extrabold text-emerald-800 mt-1 flex items-center gap-1.5">
                    @if(auth()->user()->isCurrentPeriodRepresentative())
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Perwakilan Utama UKM</span>
                    @elseif($canUploadDocument)
                        <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                        <span>Pengurus (Akses Dokumen)</span>
                    @else
                        <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                        <span>Anggota (Akses Arsip)</span>
                    @endif
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5">{{ $ukm->name }}</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Aksi & Mode Akses</span>
                <div class="mt-2">
                    @if($canUploadDocument)
                        <button type="button" onclick="document.getElementById('modal-upload-document').classList.remove('hidden')"
                                class="px-4 py-2 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-700 hover:from-teal-700 hover:to-emerald-800 text-white text-xs font-bold shadow-md shadow-teal-950/20 transition flex items-center gap-2">
                            <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span>Unggah Dokumen Baru</span>
                        </button>
                    @else
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-600 text-xs font-semibold">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span>Mode Baca & Unduh Berkas</span>
                        </div>
                    @endif
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0 border border-amber-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
            </div>
        </div>
    </div>

    <!-- Document Info Card -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Arsip Dokumen UKM</h3>
                <p class="text-xs text-slate-500 mt-0.5">Dokumen yang diunggah dapat diakses oleh Dosen Pembimbing dan Administrator Kemahasiswaan.</p>
            </div>
            @if($canUploadDocument)
                <button type="button" onclick="document.getElementById('modal-upload-document').classList.remove('hidden')"
                        class="px-4 py-2 rounded-xl bg-teal-50 text-teal-800 hover:bg-teal-100 border border-teal-200 text-xs font-bold transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Upload Dokumen</span>
                </button>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-500 border border-slate-200 text-xs font-semibold">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Mode Baca & Unduh</span>
                </span>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-6">Nama & Judul Dokumen</th>
                        <th class="py-3.5 px-4">Kategori Berkas</th>
                        <th class="py-3.5 px-4">Format / Ukuran</th>
                        <th class="py-3.5 px-4">Pengunggah</th>
                        <th class="py-3.5 px-4">Tanggal Unggah</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($documents as $doc)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-600 font-bold uppercase text-[11px] shrink-0">
                                        {{ $doc->file_type ?? 'FILE' }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $doc->title }}</p>
                                        <p class="text-[11px] text-slate-400 truncate max-w-xs">{{ $doc->file_name }}</p>
                                        @if($doc->description)
                                            <p class="text-[10px] text-slate-500 mt-0.5 line-clamp-1">{{ $doc->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-lg bg-teal-50 text-teal-800 border border-teal-200 font-semibold text-[11px]">
                                    {{ $doc->category_label }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-slate-500">
                                <span class="font-bold text-slate-700 uppercase">{{ $doc->file_type ?? 'PDF' }}</span>
                                <span class="text-[11px] block text-slate-400">{{ $doc->formatted_size }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-bold text-slate-900">{{ $doc->user->name ?? 'Pengurus UKM' }}</div>
                                <div class="text-[11px] text-slate-400">
                                    @if($doc->user && $doc->user->isCurrentPeriodRepresentative())
                                        <span class="text-emerald-700 font-semibold">Perwakilan Resmi</span>
                                    @else
                                        <span>Anggota Pengurus</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-4 text-slate-500 text-[11px]">
                                {{ $doc->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Download Button -->
                                    <a href="{{ route('mahasiswa.documents.download', $doc->id) }}"
                                       class="p-2 rounded-lg text-teal-700 hover:bg-teal-50 border border-teal-200 transition" title="Unduh File">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    </a>

                                    <!-- Delete Button (Only for uploader with document upload permission or main representative) -->
                                    @if(($doc->user_id === auth()->id() && $canUploadDocument) || auth()->user()->isCurrentPeriodRepresentative())
                                        <form action="{{ route('mahasiswa.documents.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Hapus dokumen {{ $doc->title }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 border border-rose-200 transition" title="Hapus Dokumen">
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
                                Belum ada berkas atau dokumen yang diunggah untuk UKM ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($documents->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $documents->links() }}
            </div>
        @endif
    </div>
</div>

@if($canUploadDocument)
<!-- Modal Upload Document -->
<div id="modal-upload-document" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 sm:p-6 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full shadow-2xl relative flex flex-col max-h-[90vh] my-auto overflow-hidden">
        <!-- Header -->
        <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-start justify-between gap-4 shrink-0 bg-white">
            <div>
                <h3 class="text-lg font-bold text-slate-900 mb-0.5">Unggah Dokumen Resmi UKM</h3>
                <p class="text-xs text-slate-500">Unggah berkas seperti SK Kepengurusan, AD/ART, Proposal, atau LPJ UKM.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-upload-document').classList.add('hidden')"
                    class="p-2 -mr-2 -mt-1 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition shrink-0" title="Tutup Modal">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('mahasiswa.documents.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf

            <!-- Scrollable Form Body -->
            <div class="p-5 sm:p-6 overflow-y-auto flex-1 min-h-0 space-y-4 overscroll-contain">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Judul / Nama Dokumen</label>
                    <input type="text" name="title" required placeholder="Contoh: SK Kepengurusan Periode 2025/2026"
                           class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori Dokumen</label>
                    <select name="category" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white">
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Pilih Berkas File (Maks. 10MB)</label>
                    <input type="file" name="file" required accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.zip"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                    <p class="text-[10px] text-slate-400 mt-1">Mendukung format PDF, Word, Excel, Gambar, dan Zip.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi / Catatan Tambahan (Opsional)</label>
                    <textarea name="description" rows="3" placeholder="Tuliskan keterangan singkat mengenai dokumen ini..."
                              class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500"></textarea>
                </div>
            </div>

            <!-- Sticky Footer -->
            <div class="p-4 sm:p-6 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end gap-3 shrink-0 rounded-b-3xl">
                <button type="button" onclick="document.getElementById('modal-upload-document').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-700 hover:from-teal-700 hover:to-emerald-800 text-white text-xs font-bold shadow-md shadow-teal-950/20 transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    <span>Unggah Berkas</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
