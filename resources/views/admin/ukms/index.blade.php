@extends('layouts.dashboard')

@section('title', 'Manajemen UKM Kampus')
@section('header_title', 'Kelola Seluruh Data UKM')

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <!-- Search & Filter -->
        <form action="{{ route('admin.ukms.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <select name="category_id" onchange="this.form.submit()" class="text-xs p-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">-- Semua Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()" class="text-xs p-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">-- Semua Status --</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="submitted_to_lecturer" {{ request('status') === 'submitted_to_lecturer' ? 'selected' : '' }}>Review Dosen</option>
                <option value="revision_required" {{ request('status') === 'revision_required' ? 'selected' : '' }}>Perlu Revisi</option>
                <option value="approved_by_lecturer" {{ request('status') === 'approved_by_lecturer' ? 'selected' : '' }}>Validasi Admin</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Dipublikasikan</option>
            </select>

            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari UKM..."
                   class="text-xs p-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </form>

        <a href="{{ route('admin.ukms.create') }}"
           class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/25 transition flex items-center gap-2 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Daftarkan UKM Baru</span>
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-6">UKM</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Dosen Pembimbing</th>
                        <th class="py-3.5 px-4">Ketua (Mahasiswa)</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($ukms as $u)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $u->logo_url }}" alt="{{ $u->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                                    <div>
                                        <p class="font-bold text-slate-900 text-xs">{{ $u->name }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $u->members_count }} Pengurus &bull; {{ $u->activities_count }} Kegiatan</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 font-semibold text-slate-800">
                                {{ $u->category->name }}
                            </td>
                            <td class="py-4 px-4 text-slate-700">
                                @php
                                    $advisors = $u->advisors->isNotEmpty() ? $u->advisors : ($u->advisor ? collect([$u->advisor]) : collect());
                                @endphp
                                @if($advisors->isNotEmpty())
                                    <div class="space-y-1">
                                        <p class="font-semibold text-slate-900 leading-tight">{{ $advisors->first()->name }}</p>
                                        @if($advisors->count() > 1)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                                +{{ $advisors->count() - 1 }} Pembina Lainnya
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-slate-400 italic">Belum ada</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-slate-700">
                                @if($u->leader)
                                    <div>
                                        <p class="font-semibold text-slate-900 leading-tight">{{ $u->leader->name }}</p>
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-800 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200 mt-0.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            1 Perwakilan
                                        </span>
                                    </div>
                                @else
                                    <span class="text-slate-400 italic">Belum ada</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <x-status-badge :status="$u->status" />
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($u->isPublished())
                                        <a href="{{ route('ukm.show', $u->slug) }}" target="_blank"
                                           class="p-2 rounded-lg text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 transition" title="Lihat Publik">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                    @endif

                                    <a href="{{ route('admin.ukms.edit', $u->id) }}"
                                       class="p-2 rounded-lg text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </a>

                                    <form action="{{ route('admin.ukms.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus UKM {{ $u->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400 italic">
                                Belum ada data UKM yang sesuai kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $ukms->links() }}
        </div>
    </div>
</div>
@endsection
