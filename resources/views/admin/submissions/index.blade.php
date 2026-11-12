@extends('layouts.dashboard')

@section('title', 'Validasi Pengajuan UKM')
@section('header_title', 'Validasi Pengajuan Profil UKM')

@section('content')
<div class="space-y-6">
    <!-- Status Tabs Navigation -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 text-xs font-bold">
        <a href="{{ route('admin.submissions.index', ['status' => \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER]) }}"
           class="px-4 py-2.5 rounded-2xl transition shrink-0 flex items-center gap-2 {{ $status === \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER ? 'bg-gradient-to-r from-emerald-700 to-teal-800 text-white shadow-sm shadow-emerald-700/25' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200' }}">
            <span>Menunggu Validasi Admin</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $status === \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">
                {{ $counts['pending_admin'] }}
            </span>
        </a>

        <a href="{{ route('admin.submissions.index', ['status' => \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER]) }}"
           class="px-4 py-2.5 rounded-2xl transition shrink-0 flex items-center gap-2 {{ $status === \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER ? 'bg-amber-600 text-white shadow-sm' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200' }}">
            <span>Review Dosen</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $status === \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">
                {{ $counts['pending_lecturer'] }}
            </span>
        </a>

        <a href="{{ route('admin.submissions.index', ['status' => \App\Models\Ukm::STATUS_REVISION_REQUIRED]) }}"
           class="px-4 py-2.5 rounded-2xl transition shrink-0 flex items-center gap-2 {{ $status === \App\Models\Ukm::STATUS_REVISION_REQUIRED ? 'bg-rose-600 text-white shadow-sm' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200' }}">
            <span>Perlu Revisi</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $status === \App\Models\Ukm::STATUS_REVISION_REQUIRED ? 'bg-white/20 text-white' : 'bg-rose-100 text-rose-800' }}">
                {{ $counts['revision_required'] }}
            </span>
        </a>

        <a href="{{ route('admin.submissions.index', ['status' => \App\Models\Ukm::STATUS_PUBLISHED]) }}"
           class="px-4 py-2.5 rounded-2xl transition shrink-0 flex items-center gap-2 {{ $status === \App\Models\Ukm::STATUS_PUBLISHED ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200' }}">
            <span>Sudah Publikasi</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $status === \App\Models\Ukm::STATUS_PUBLISHED ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">
                {{ $counts['published'] }}
            </span>
        </a>

        <a href="{{ route('admin.submissions.index', ['status' => 'all']) }}"
           class="px-4 py-2.5 rounded-2xl transition shrink-0 flex items-center gap-2 {{ $status === 'all' ? 'bg-slate-800 text-white shadow-sm' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200' }}">
            <span>Semua Status</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] bg-slate-100 text-slate-700">
                {{ $counts['all'] }}
            </span>
        </a>
    </div>

    <!-- Submissions Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-900">Daftar Pengajuan UKM</h3>
            <p class="text-xs text-slate-500 mt-0.5">Pantau status verifikasi dan lakukan tindakan pengesahan akhir.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-6">UKM</th>
                        <th class="py-3.5 px-4">Pengurus (Ketua)</th>
                        <th class="py-3.5 px-4">Dosen Pembimbing</th>
                        <th class="py-3.5 px-4">Status & Waktu</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($submissions as $sub)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $sub->logo_url }}" alt="{{ $sub->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                                    <div>
                                        <p class="font-bold text-slate-900 text-xs">{{ $sub->name }}</p>
                                        <p class="text-[11px] text-emerald-700 font-semibold">{{ $sub->category->name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-900">{{ $sub->leader?->name ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400">NIM: {{ $sub->leader?->nip_nim ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-4 text-slate-800">
                                {{ $sub->advisor?->name ?? 'Belum ditentukan' }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <x-status-badge :status="$sub->status" />
                                <span class="block text-[11px] text-slate-400 mt-1">Update: {{ $sub->updated_at->diffForHumans() }}</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('admin.submissions.show', $sub->id) }}"
                                   class="px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-700 text-emerald-800 hover:text-white border border-emerald-200/60 font-bold text-xs transition inline-flex items-center gap-1.5 shadow-xs">
                                    <span>Periksa Detail</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 italic">
                                Tidak ada pengajuan dengan filter status ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $submissions->links() }}
        </div>
    </div>
</div>
@endsection
