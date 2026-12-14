@extends('layouts.dashboard')

@section('title', 'Monitoring Detail WR 3 - Aktivitas & Dana UKM')
@section('header_title', 'Monitoring Detail Eksekutif WR 3')

@section('content')
<div class="space-y-6">
    <!-- Filter Bar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Pemantauan Proker Berjalan, Dana Cair &amp; Prestasi UKM{{ config('services.rectorate_va.enabled') ? ' & VA Rektorat' : '' }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">UKM yang dinilai paling aktif diurutkan berdasarkan jumlah program kerja terbanyak. WR 3 memantau proker berjalan dan proker belum diusulkan pendanaannya.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <a href="{{ route('admin.monitoring') }}" class="px-3 py-1.5 rounded-xl border {{ $filter === 'all' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200' }}">Semua UKM</a>
            <a href="{{ route('admin.monitoring', ['filter' => 'running']) }}" class="px-3 py-1.5 rounded-xl border {{ $filter === 'running' ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-white text-slate-700 border-slate-200' }}">Sedang Menjalankan Proker</a>
            <a href="{{ route('admin.monitoring', ['filter' => 'disbursed']) }}" class="px-3 py-1.5 rounded-xl border {{ $filter === 'disbursed' ? 'bg-purple-700 text-white border-purple-700' : 'bg-white text-slate-700 border-slate-200' }}">Sudah Dana Cair</a>
        </div>
    </div>

    <!-- Detail Table per UKM -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-extrabold text-slate-900">Status Detail Pelaksanaan per UKM (Urutan Proker Terbanyak)</h3>
            <span class="px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-900 text-[11px] font-extrabold">
                Capaian Prestasi Total: {{ $totalAchievements }} Prestasi
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-5">UKM &amp; Pembina</th>
                        <th class="py-3.5 px-3 text-center">Total Proker</th>
                        <th class="py-3.5 px-3 text-center">Sedang Berjalan</th>
                        <th class="py-3.5 px-3 text-center">Belum Diusulkan</th>
                        <th class="py-3.5 px-4 text-right">Dana Cair</th>
                        <th class="py-3.5 px-4 text-right">LPJ Terverifikasi</th>
                        <th class="py-3.5 px-3 text-center">Prestasi</th>
                        <th class="py-3.5 px-4 text-right">{{ config('services.rectorate_va.enabled') ? 'VA Masuk Rektorat & IGU' : 'IGU & Presentasi Laporan' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($ukms as $u)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-4 px-5">
                                <p class="font-bold text-slate-900 text-sm">{{ $u->name }}</p>
                                <p class="text-[11px] text-slate-500">Pembina: {{ $u->advisor?->name ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-3 text-center font-black text-slate-900">{{ $u->activities_count }}</td>
                            <td class="py-4 px-3 text-center">
                                @if($u->ongoing_activities_count > 0)
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold text-[10px]">{{ $u->ongoing_activities_count }} Berjalan</span>
                                @else
                                    <span class="text-slate-400">0</span>
                                @endif
                            </td>
                            <td class="py-4 px-3 text-center">
                                <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200 font-bold">{{ $u->unproposed_activities_count }}</span>
                            </td>
                            <td class="py-4 px-4 text-right font-mono font-bold text-purple-900">
                                Rp {{ number_format($u->disbursed_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4 text-right font-mono text-emerald-800">
                                Rp {{ number_format($u->lpj_realized_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-3 text-center font-bold text-amber-700">{{ $u->achievements_count }}</td>
                            <td class="py-4 px-4 text-right text-[11px]">
                                @if(config('services.rectorate_va.enabled'))
                                    <p class="font-mono font-bold text-slate-800">VA: Rp {{ number_format($u->va_paid_total, 0, ',', '.') }}</p>
                                @endif
                                @if($u->latest_period_report)
                                    <p class="text-emerald-700 font-semibold">IGU: Rp {{ number_format((int) $u->latest_period_report->igu_amount, 0, ',', '.') }} ({{ $u->latest_period_report->presentation_percent ?? 0 }}%)</p>
                                @elseif(!config('services.rectorate_va.enabled'))
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400">Tidak ada UKM yang sesuai dengan filter monitoring.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Proker Belum Diusulkan (Dengan Filter Lomba / Non-Lomba) -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Daftar Proker yang Belum Diusulkan Pendanaannya</h3>
                <p class="text-xs text-slate-500">Pemantauan WR 3 atas rancangan proker yang belum masuk pengajuan RAB/dana.</p>
            </div>
            <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 border border-slate-200 text-xs font-bold">
                <a href="{{ route('admin.monitoring', ['filter' => $filter, 'program_type' => 'all']) }}" class="px-3 py-1 rounded-lg {{ $programType === 'all' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600' }}">Semua</a>
                <a href="{{ route('admin.monitoring', ['filter' => $filter, 'program_type' => 'lomba']) }}" class="px-3 py-1 rounded-lg {{ $programType === 'lomba' ? 'bg-amber-600 text-white shadow-xs' : 'text-slate-600' }}">Lomba</a>
                <a href="{{ route('admin.monitoring', ['filter' => $filter, 'program_type' => 'non_lomba']) }}" class="px-3 py-1 rounded-lg {{ $programType === 'non_lomba' ? 'bg-emerald-700 text-white shadow-xs' : 'text-slate-600' }}">Non-Lomba</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-5">UKM &amp; Nama Proker</th>
                        <th class="py-3 px-4">Jenis</th>
                        <th class="py-3 px-4">Jadwal</th>
                        <th class="py-3 px-4">Status Pelaksanaan</th>
                        <th class="py-3 px-5">Validasi Pembina</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($unproposedProkers as $act)
                        <tr>
                            <td class="py-3.5 px-5">
                                <p class="font-bold text-slate-900">{{ $act->title }}</p>
                                <p class="text-[11px] text-emerald-700 font-semibold">{{ $act->ukm?->name ?? '-' }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $act->isLomba() ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-slate-50 text-slate-700 border-slate-200' }}">
                                    {{ $act->isLomba() ? 'Lomba' : 'Non-Lomba' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $act->event_date ? $act->event_date->translatedFormat('j M Y') : 'Tentatif' }}</td>
                            <td class="py-3.5 px-4">{{ ucfirst($act->status) }}</td>
                            <td class="py-3.5 px-5">
                                @php $vb = $act->validation_badge; @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $vb['bg'] }} {{ $vb['text'] }} {{ $vb['border'] }}">{{ $vb['label'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Seluruh proker sudah diajukan pendanaannya.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $unproposedProkers->links() }}</div>
    </div>
</div>
@endsection
