@extends('layouts.dashboard')

@section('title', 'Plafon Pagu Anggaran Tahunan UKM')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-emerald-800 uppercase tracking-wider mb-1">
                <span>Tata Kelola Keuangan Kemahasiswaan</span>
                <span>•</span>
                <span>Periode {{ $activePeriod->name ?? 'Aktif' }}</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Plafon Pagu Anggaran Tahunan UKM</h1>
            <p class="text-xs text-slate-500 mt-1">
                Penetapan batas maksimal alokasi dana bantuan per lembaga UKM untuk mengontrol rasionalisasi anggaran dan mencegah *overbudget*.
            </p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.funding.index') }}"
               class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition shadow-xs flex items-center gap-1.5">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Usulan Proposal Dana</span>
            </a>

            <button type="button" onclick="openBatchModal()"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition shadow-xs flex items-center gap-1.5">
                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span>Terapkan Pagu Serentak (Batch)</span>
            </button>
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950">&times;</button>
        </div>
    @endif

    <!-- Alert Errors -->
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-bold">
            <p class="font-black mb-1">Gagal memperbarui pagu anggaran:</p>
            <ul class="list-disc list-inside space-y-0.5 font-normal">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Metric Cards: Status Plafon Kampus -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Plafon Kampus -->
        <div class="ui-surface ui-card-interactive p-5 rounded-2xl">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Plafon Kampus</span>
            <p class="text-xl sm:text-2xl font-black text-slate-900 mt-1.5 truncate tabular-nums-kpi">Rp {{ number_format($totalAllocatedCampus, 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Akumulasi kuota pagu seluruh UKM</p>
        </div>

        <!-- Total Pagu Terpakai -->
        <div class="ui-surface ui-card-interactive p-5 rounded-2xl border-emerald-200 bg-emerald-50/20">
            <span class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider block">Pagu Terpakai (Disetujui)</span>
            <p class="text-xl sm:text-2xl font-black text-emerald-950 mt-1.5 truncate tabular-nums-kpi">Rp {{ number_format($totalApprovedProposals, 0, ',', '.') }}</p>
            <p class="text-[11px] text-emerald-700 font-semibold mt-1">Total pencairan dana terverifikasi</p>
        </div>

        <!-- Sisa Kuota Kampus -->
        <div class="ui-surface ui-card-interactive p-5 rounded-2xl">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Sisa Kuota Pagu Kampus</span>
            <p class="text-xl sm:text-2xl font-black text-slate-900 mt-1.5 truncate tabular-nums-kpi">Rp {{ number_format($totalRemainingCampus, 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Dapat diajukan di sisa periode</p>
        </div>

        <!-- Rasio Serapan -->
        <div class="ui-surface ui-card-interactive p-5 rounded-2xl">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Serapan Pagu Kampus</span>
            <p class="text-xl sm:text-2xl font-black text-slate-900 mt-1.5 tabular-nums-kpi">{{ $campusAbsorptionRate }}%</p>
            <div class="w-full bg-slate-100 rounded-full h-1.5 mt-2 overflow-hidden">
                <div class="bg-emerald-600 h-1.5 rounded-full" style="width: {{ min(100, $campusAbsorptionRate) }}%"></div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.budgets.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Periode Kepengurusan</label>
                <select name="period_id" onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 bg-white font-medium">
                    @foreach($periods as $period)
                        <option value="{{ $period->id }}" {{ $activePeriod?->id == $period->id ? 'selected' : '' }}>
                            {{ $period->name }} {{ $period->is_active ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kategori UKM</label>
                <select name="category_id" onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 bg-white font-medium">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $selectedCategoryId == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Cari Lembaga UKM</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Ketik nama UKM..."
                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 bg-white">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 px-3 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition shadow-2xs">
                    Terapkan Filter
                </button>
                @if($selectedCategoryId || $search)
                    <a href="{{ route('admin.budgets.index', ['period_id' => $activePeriod?->id]) }}" class="py-2 px-3 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table UKM Budget Ceilings -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Daftar Plafon Pagu Anggaran per UKM</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Periode: <strong>{{ $activePeriod?->name }}</strong> &bull; Total: {{ $ukms->count() }} Lembaga UKM</p>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-bold border border-emerald-200">
                    <span>Tersedia: {{ $healthyCnt }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 text-[10px] font-bold border border-amber-200">
                    <span>Habis: {{ $exhaustedCnt }}</span>
                </span>
                @if($overbudgetCnt > 0)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 text-rose-800 text-[10px] font-bold border border-rose-200">
                        <span>Overbudget: {{ $overbudgetCnt }}</span>
                    </span>
                @endif
            </div>
        </div>

        @if($ukms->isEmpty())
            <div class="p-12 text-center text-slate-400 italic">
                Tidak ada data UKM yang sesuai dengan filter.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/75 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3.5">No</th>
                            <th class="px-4 py-3.5">Lembaga UKM</th>
                            <th class="px-4 py-3.5">Kategori</th>
                            <th class="px-4 py-3.5">Plafon Pagu Ditetapkan</th>
                            <th class="px-4 py-3.5">Pagu Terpakai</th>
                            <th class="px-4 py-3.5">Sisa Kuota</th>
                            <th class="px-4 py-3.5">Serapan</th>
                            <th class="px-4 py-3.5">Status Pagu</th>
                            <th class="px-4 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($ukms as $idx => $ukm)
                            @php
                                $budget = $ukm->budgetForPeriod($activePeriod);
                                $allocated = $ukm->getAllocatedBudget($activePeriod);
                                $used = $ukm->getUsedBudget($activePeriod);
                                $remaining = $ukm->getRemainingBudget($activePeriod);
                                $pct = $ukm->getBudgetUsagePercentage($activePeriod);
                                $badge = $budget ? $budget->status_badge : [
                                    'label' => 'Belum Ditetapkan',
                                    'bg' => 'bg-slate-50',
                                    'text' => 'text-slate-500',
                                    'border' => 'border-slate-200'
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-4 text-slate-400 font-semibold">{{ $idx + 1 }}</td>
                                <td class="px-4 py-4 min-w-[220px]">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" class="w-8 h-8 rounded-lg object-cover ring-1 ring-slate-200 shrink-0">
                                        <div>
                                            <span class="text-xs font-bold text-slate-900 block">{{ $ukm->name }}</span>
                                            @if($budget && $budget->notes)
                                                <p class="text-[10px] text-slate-400 mt-0.5 truncate max-w-[200px]" title="{{ $budget->notes }}">
                                                    SK: {{ $budget->notes }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $ukm->category->name }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if($allocated > 0)
                                        <span class="font-extrabold text-slate-900">Rp {{ number_format($allocated, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-slate-400 italic">Rp 0 (Belum diatur)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if($used > 0)
                                        <span class="font-bold text-emerald-900">Rp {{ number_format($used, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-slate-400">Rp 0</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if($allocated > 0)
                                        @if($used > $allocated)
                                            <span class="font-black text-rose-600 block">Melebihi Rp {{ number_format($used - $allocated, 0, ',', '.') }}</span>
                                        @else
                                            <span class="font-bold text-slate-800">Rp {{ number_format($remaining, 0, ',', '.') }}</span>
                                        @endif
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap min-w-[120px]">
                                    @if($allocated > 0)
                                        <div class="flex items-center justify-between text-[10px] font-bold mb-1">
                                            <span class="{{ $pct > 100 ? 'text-rose-600' : 'text-slate-600' }}">{{ $pct }}%</span>
                                        </div>
                                        <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                            <div class="{{ $pct > 100 ? 'bg-rose-500' : ($pct >= 75 ? 'bg-amber-500' : 'bg-emerald-600') }} h-1.5 rounded-full"
                                                 style="width: {{ min(100, $pct) }}%"></div>
                                        </div>
                                    @else
                                        <span class="text-slate-400 text-[10px]">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $badge['bg'] }} {{ $badge['text'] }} {{ $badge['border'] }}">
                                        {{ $badge['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-right">
                                    <button type="button"
                                            onclick="openEditModal({{ $ukm->id }}, '{{ addslashes($ukm->name) }}', {{ $allocated }}, '{{ addslashes($budget?->notes ?? '') }}')"
                                            class="px-3 py-1.5 rounded-lg text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition shadow-2xs">
                                        Atur Pagu
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

<!-- ========================================================================= -->
<!-- MODAL: Edit Plafon Pagu UKM                                               -->
<!-- ========================================================================= -->
<div id="editModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-md w-full p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-sm font-black text-slate-900">Tetapkan Plafon Pagu Anggaran</h3>
                <p id="modalUkmName" class="text-xs text-emerald-800 font-bold mt-0.5"></p>
            </div>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form id="editForm" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="period_id" value="{{ $activePeriod?->id }}">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Plafon Pagu Tahunan (Rupiah) <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-xs font-bold text-slate-500">Rp</span>
                    <input type="text" inputmode="numeric" data-nominal-input name="allocated_amount" id="modalAllocatedAmount" required placeholder="Contoh: 15.000.000"
                           class="w-full pl-9 pr-3 py-2.5 text-xs font-bold rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                </div>
                <p class="text-[10px] text-slate-500 mt-1">Batas maksimal pagu anggaran bantuan kemahasiswaan untuk UKM ini di periode {{ $activePeriod?->name }}.</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Nomor SK Penetapan / Catatan Anggaran <span class="text-slate-400 font-normal">(Opsional)</span>
                </label>
                <input type="text" name="notes" id="modalNotes" placeholder="Contoh: SK Rektor No. 124/UNSIL/2026 atau Pagu Hibah Ormawa"
                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition shadow-xs">
                    Simpan Plafon Pagu
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: Batch Pagu Serentak                                                -->
<!-- ========================================================================= -->
<div id="batchModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-md w-full p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-sm font-black text-slate-900">Alokasi Pagu Standar Serentak</h3>
                <p class="text-xs text-slate-500 mt-0.5">Terapkan nominal pagu serentak ke lembaga UKM di periode {{ $activePeriod?->name }}.</p>
            </div>
            <button type="button" onclick="closeBatchModal()" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.budgets.batch') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="period_id" value="{{ $activePeriod?->id }}">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Nominal Pagu Standar per UKM (Rupiah) <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-xs font-bold text-slate-500">Rp</span>
                    <input type="text" inputmode="numeric" data-nominal-input name="default_amount" required value="15000000" placeholder="Contoh: 15.000.000"
                           class="w-full pl-9 pr-3 py-2.5 text-xs font-bold rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Terapkan Kepada:</label>
                <div class="space-y-1.5 text-xs text-slate-700">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="apply_to" value="unallocated_only" checked class="text-emerald-700 focus:ring-emerald-600">
                        <span>Hanya UKM yang <strong>belum memiliki pagu</strong> (Aman, tidak menimpa data)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="apply_to" value="all" class="text-emerald-700 focus:ring-emerald-600">
                        <span>Seluruh UKM aktif (Timpa seluruh pagu yang ada)</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Dasar Alokasi</label>
                <input type="text" name="notes" value="Pagu Standar Bantuan Ormawa Periode {{ $activePeriod?->name }}"
                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="closeBatchModal()"
                        class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                    Batal
                </button>
                <button type="submit"
                        onclick="return confirm('Terapkan alokasi pagu standar ini ke lembaga UKM?')"
                        class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition shadow-xs">
                    Terapkan Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(ukmId, ukmName, allocatedAmount, notes) {
    document.getElementById('modalUkmName').textContent = ukmName;
    const allocInput = document.getElementById('modalAllocatedAmount');
    allocInput.value = allocatedAmount || '';
    if (window.formatNominalInput) {
        window.formatNominalInput(allocInput);
    }
    document.getElementById('modalNotes').value = notes || '';
    document.getElementById('editForm').action = "/admin/budgets/" + ukmId;
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

function openBatchModal() {
    document.getElementById('batchModal').classList.remove('hidden');
}

function closeBatchModal() {
    document.getElementById('batchModal').classList.add('hidden');
}

// Close on backdrop click
window.addEventListener('click', function(e) {
    const editModal = document.getElementById('editModal');
    const batchModal = document.getElementById('batchModal');
    if (e.target === editModal) closeEditModal();
    if (e.target === batchModal) closeBatchModal();
});
</script>
@endsection
