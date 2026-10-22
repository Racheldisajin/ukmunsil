@extends('layouts.dashboard')

@section('title', 'Dashboard Admin Kemahasiswaan')
@section('header_title', 'Dashboard Pengelola Sistem')

@section('content')
<div class="space-y-8">
    <!-- Top Stats Row -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total UKM Terdaftar</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['total_ukms'] }}</div>
            <div class="text-xs text-slate-500 mt-1">Seluruh unit kegiatan</div>
        </div>

        <div class="bg-white rounded-3xl border border-emerald-300 p-6 shadow-xs bg-emerald-50/30">
            <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider block">Menunggu Validasi Admin</span>
            <div class="text-3xl font-extrabold text-emerald-700 mt-2">{{ $stats['pending_admin_validation'] }}</div>
            <div class="text-xs text-emerald-700 mt-1 font-semibold">Telah disetujui dosen</div>
        </div>

        <div class="bg-white rounded-3xl border border-emerald-200 p-6 shadow-xs bg-emerald-50/10">
            <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider block">Tayang di Publik</span>
            <div class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $stats['published_ukms'] }}</div>
            <div class="text-xs text-emerald-700 mt-1 font-semibold">Aktif terverifikasi</div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs">
            <span class="text-xs font-bold text-amber-600 uppercase tracking-wider block">Review Pembimbing</span>
            <div class="text-3xl font-extrabold text-amber-600 mt-2">{{ $stats['pending_lecturer_review'] }}</div>
            <div class="text-xs text-slate-500 mt-1">Sedang ditinjau dosen</div>
        </div>
    </div>

    <!-- Secondary Metrics (Users & Master Data + Funding Overview) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-xs">
            <span class="text-[11px] text-slate-500 font-medium block">Pengurus UKM</span>
            <div class="text-lg font-black text-slate-800 mt-0.5">{{ $stats['total_students'] }}</div>
        </div>
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-xs">
            <span class="text-[11px] text-slate-500 font-medium block">Dosen Pembimbing</span>
            <div class="text-lg font-black text-slate-800 mt-0.5">{{ $stats['total_lecturers'] }}</div>
        </div>
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-xs">
            <span class="text-[11px] text-slate-500 font-medium block">Kategori UKM</span>
            <div class="text-lg font-black text-slate-800 mt-0.5">{{ $stats['total_categories'] }}</div>
        </div>
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-xs">
            <span class="text-[11px] text-slate-500 font-medium block">Periode Aktif</span>
            <div class="text-lg font-black text-emerald-700 mt-0.5">{{ $activePeriod?->name ?? '-' }}</div>
        </div>
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-xs">
            <span class="text-[11px] text-amber-700 font-medium block">Usulan Dana Baru</span>
            <div class="text-lg font-black text-amber-600 mt-0.5">{{ $stats['pending_funding'] }} Proposal</div>
        </div>
        <div class="p-3.5 rounded-2xl bg-emerald-50/60 border border-emerald-200 text-center shadow-xs">
            <span class="text-[11px] text-emerald-800 font-medium block">Dana Bantuan Cair</span>
            <div class="text-sm font-black text-emerald-950 mt-1 truncate">Rp {{ number_format($stats['total_disbursed'], 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Section: Pending Admin Final Validation -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200/80 uppercase tracking-wider">
                    Tahap Akhir Publikasi
                </span>
                <h3 class="text-base font-bold text-slate-900 mt-1">Pengajuan Menunggu Validasi Akhir Admin</h3>
                <p class="text-xs text-slate-500 mt-0.5">UKM di bawah ini telah disetujui Dosen Pembimbing dan siap untuk divalidasi & dipublikasikan.</p>
            </div>
            <a href="{{ route('admin.submissions.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-900 transition">
                Lihat Seluruh Antrean &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-6">UKM</th>
                        <th class="py-3.5 px-4">Dosen Pembimbing</th>
                        <th class="py-3.5 px-4">Rekomendasi Dosen</th>
                        <th class="py-3.5 px-4">Waktu Persetujuan</th>
                        <th class="py-3.5 px-6 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($pendingSubmissions as $sub)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $sub->logo_url }}" alt="{{ $sub->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                                    <div>
                                        <p class="font-bold text-slate-900 text-xs">{{ $sub->name }}</p>
                                        <p class="text-[11px] text-slate-500">{{ $sub->category->name }} &bull; Ketua: {{ $sub->leader?->name ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-slate-800">
                                {{ $sub->advisor?->name ?? 'Belum ditentukan' }}
                            </td>
                            <td class="py-4 px-4 max-w-xs truncate text-slate-600 italic">
                                "{{ $sub->lecturer_notes ?? 'Disetujui dosen pembimbing.' }}"
                            </td>
                            <td class="py-4 px-4 text-slate-500 text-[11px]">
                                {{ $sub->reviewed_by_lecturer_at ? $sub->reviewed_by_lecturer_at->diffForHumans() : '-' }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('admin.submissions.show', $sub->id) }}"
                                    class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white font-bold text-xs shadow-sm shadow-emerald-700/20 transition inline-flex items-center gap-1.5">
                                    <span>Validasi & Publikasi</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400 italic">
                                Tidak ada pengajuan yang menunggu validasi admin saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section: Usulan Bantuan Dana Menunggu Keputusan Admin -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900 border border-amber-200 uppercase tracking-wider">
                    Keuangan & Bantuan Kemahasiswaan
                </span>
                <h3 class="text-base font-bold text-slate-900 mt-1">Usulan Dana Bantuan UKM Butuh Verifikasi</h3>
                <p class="text-xs text-slate-500 mt-0.5">Proposal anggaran kegiatan dari perwakilan UKM yang menunggu penetapan nominal dan pencairan.</p>
            </div>
            <a href="{{ route('admin.funding.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-900 transition">
                Kelola Seluruh Pengajuan Dana &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-6">UKM Pemohon</th>
                        <th class="py-3.5 px-4">Judul Kegiatan</th>
                        <th class="py-3.5 px-4">Nominal Usulan</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-6 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($pendingFundingProposals as $prop)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <p class="font-bold text-slate-900 text-xs">{{ $prop->ukm->name }}</p>
                                <p class="text-[11px] text-slate-500">{{ $prop->ukm->category->name ?? 'Umum' }} • Pengusul: {{ $prop->user->name ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-4 font-semibold text-slate-800 line-clamp-1 max-w-xs">
                                {{ $prop->title }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap font-black text-slate-900">
                                Rp {{ number_format($prop->amount_requested, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-300">
                                    {{ $prop->status === 'reviewed_by_lecturer' ? 'Disetujui Dosen / Siap Admin' : 'Menunggu Telaah' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <a href="{{ route('admin.funding.show', $prop) }}"
                                   class="px-3.5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs shadow-xs transition inline-flex items-center gap-1">
                                    <span>Audit & Penetapan Dana</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400 italic">
                                Belum ada proposal bantuan dana yang menunggu verifikasi admin.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section: Recent Audit Trail Logs -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <h3 class="text-base font-bold text-slate-900 mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <span>Log Aktivitas Sistem Terkini</span>
        </h3>

        <div class="space-y-3">
            @forelse($recentLogs as $log)
                <div class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl bg-white border border-slate-200 flex items-center justify-center font-bold text-[11px] text-slate-700 shadow-xs shrink-0">
                            {{ substr($log->user->name, 0, 2) }}
                        </span>
                        <div>
                            <p class="font-bold text-slate-900">
                                {{ $log->user->name }}
                                <span class="font-normal text-slate-500">({{ ucfirst($log->user->role) }})</span>
                                &bull; <span class="text-emerald-700 font-semibold">{{ $log->ukm->name }}</span>
                            </p>
                            <p class="text-[11px] text-slate-600 mt-0.5">
                                {{ $log->action_label }}: {{ $log->notes ? '"' . Str::limit($log->notes, 80) . '"' : '' }}
                            </p>
                        </div>
                    </div>
                    <span class="text-[11px] text-slate-400 shrink-0 ml-4">{{ $log->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <p class="text-xs text-slate-400 italic text-center py-4">Belum ada riwayat aktivitas tercatat.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
