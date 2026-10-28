@extends('layouts.dashboard')

@section('title', 'Pengajuan Dana Bantuan & LPJ UKM')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-emerald-800 uppercase tracking-wider mb-1">
                <span>{{ $ukm->name }}</span>
                <span>•</span>
                <span>Periode {{ $activePeriod->name ?? 'Aktif' }}</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Pengajuan Dana Bantuan & LPJ</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola usulan dana operasional/kegiatan UKM dan unggah bukti kuitansi pertanggungjawaban (LPJ).</p>
        </div>

        <div>
            @if(auth()->user()->isCurrentPeriodRepresentative())
                <a href="{{ route('mahasiswa.funding.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition shadow-sm">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Ajukan Proposal Dana Baru</span>
                </a>
            @else
                <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Mode Arsip Realisasi: Pengajuan baru oleh Ketua UKM</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Alert / Messages -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-rose-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Financial KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Usulan Diajukan</span>
            <p class="text-xl font-black text-slate-900 mt-2 truncate">Rp {{ number_format($stats['total_requested'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-500 mt-1">{{ $stats['total_proposals'] }} usulan proposal</p>
        </div>

        <div class="p-4 rounded-2xl bg-white border border-emerald-200 shadow-xs ring-1 ring-emerald-600/10">
            <span class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider block">Dana Disetujui & Cair</span>
            <p class="text-xl font-black text-emerald-950 mt-2 truncate">Rp {{ number_format($stats['total_approved'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-emerald-800 font-semibold mt-1">Alokasi resmi dari kampus</p>
        </div>

        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold text-teal-700 uppercase tracking-wider block">Kuitansi LPJ Sah Terverifikasi</span>
            <p class="text-xl font-black text-slate-900 mt-2 truncate">Rp {{ number_format($stats['total_verified_receipts'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-teal-800 font-semibold mt-1">Realisasi nota terakreditasi sah</p>
        </div>
    </div>

    <!-- Proposals List -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900">Riwayat Pengajuan Bantuan Dana</h2>
            <span class="text-xs font-semibold text-slate-500">{{ $proposals->total() }} Pengajuan</span>
        </div>

        @if($proposals->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </div>
                <h3 class="text-sm font-extrabold text-slate-800">Belum ada usulan pengajuan dana</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">UKM Anda belum mengajukan bantuan dana untuk kegiatan atau operasional pada periode ini.</p>
                <div class="mt-4">
                    <a href="{{ route('mahasiswa.funding.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition">
                        <span>Buat Pengajuan Sekarang</span>
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/75 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5">Judul Kegiatan / Usulan & Proker</th>
                            <th class="px-4 py-3.5">Nominal Diajukan</th>
                            <th class="px-4 py-3.5">Nominal Disetujui</th>
                            <th class="px-4 py-3.5">Status Persetujuan</th>
                            <th class="px-4 py-3.5">Status LPJ</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($proposals as $prop)
                            @php
                                $badge = $prop->status_badge;
                                $compBadge = $prop->comparison_badge;
                                $lpjBadge = $prop->lpj_badge;
                                $verified = $prop->effective_realized_amount;
                                $approved = $prop->amount_approved ?? 0;
                                $absorption = $approved > 0 ? min(100, round(($verified / $approved) * 100)) : 0;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        @if($prop->activity)
                                            @php $catBadge = $prop->activity->category_badge; @endphp
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold border {{ $catBadge['bg'] }} {{ $catBadge['text'] }} {{ $catBadge['border'] }}">
                                                {{ $catBadge['label'] }}
                                            </span>
                                        @endif
                                        <p class="font-extrabold text-slate-900 line-clamp-1">{{ $prop->title }}</p>
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-1">
                                        Diajukan pada {{ $prop->created_at->format('d M Y') }} • Periode {{ $prop->period->name ?? '-' }}
                                    </p>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap font-bold text-slate-700">
                                    Rp {{ number_format($prop->amount_requested, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if($prop->amount_approved)
                                        <span class="font-black text-emerald-900 block">Rp {{ number_format($prop->amount_approved, 0, ',', '.') }}</span>
                                        @if($compBadge)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold border mt-0.5 {{ $compBadge['bg'] }} {{ $compBadge['text'] }} {{ $compBadge['border'] }}">
                                                {{ $compBadge['label'] }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-slate-400 italic text-[11px]">Menunggu keputusan</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badge['bg'] }} {{ $badge['text'] }} {{ $badge['border'] }}">
                                        {{ $badge['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $lpjBadge['bg'] }} {{ $lpjBadge['text'] }} {{ $lpjBadge['border'] }}">
                                        {{ $lpjBadge['label'] }}
                                    </span>
                                    @if($prop->amount_approved)
                                        <p class="text-[10px] text-slate-500 mt-1">
                                            Realisasi: Rp {{ number_format($prop->effective_realized_amount, 0, ',', '.') }} ({{ $absorption }}%)
                                        </p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('mahasiswa.funding.show', $prop) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 transition border border-emerald-200">
                                        <span>Kelola LPJ</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($proposals->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $proposals->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
