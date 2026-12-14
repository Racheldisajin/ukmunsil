@extends('layouts.dashboard')

@section('title', 'Ajukan Proposal Dana Bantuan UKM')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('mahasiswa.funding.index') }}" class="hover:text-emerald-800 transition">Dana Bantuan</a>
                <span>/</span>
                <span class="text-slate-800">Pengajuan Baru</span>
            </nav>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Ajukan Proposal Bantuan Dana UKM</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pengajuan dana kegiatan UKM ke Biro Kemahasiswaan untuk Periode {{ $activePeriod->name }}.</p>
        </div>

        <a href="{{ route('mahasiswa.funding.index') }}"
           class="px-3 py-2 rounded-xl text-xs font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition shadow-xs">
            &larr; Kembali
        </a>
    </div>

    <!-- Errors -->
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-bold">
            <p class="font-extrabold mb-1">Terdapat kesalahan pengisian formulir:</p>
            <ul class="list-disc list-inside space-y-0.5 font-normal">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Informasi Kuota Pagu Anggaran UKM -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <div class="flex items-center justify-between mb-3 border-b border-slate-100 pb-2.5">
            <div class="flex items-center gap-2">
                <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs">Rp</span>
                <h3 class="text-xs font-bold text-slate-900">Status Pagu Anggaran Tahunan UKM (Periode {{ $activePeriod->name }})</h3>
            </div>
            @if($allocatedBudget > 0)
                <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full {{ $remainingBudget > 0 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' }}">
                    {{ $remainingBudget > 0 ? 'Pagu Tersedia' : 'Pagu Telah Terpakai Penuh' }}
                </span>
            @else
                <span class="text-[10px] font-bold text-slate-400 italic">Plafon belum dibatasi</span>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs mb-3">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Plafon Pagu Tahunan</span>
                <span class="font-extrabold text-slate-900 text-sm mt-0.5 block">
                    {{ $allocatedBudget > 0 ? 'Rp ' . number_format($allocatedBudget, 0, ',', '.') : 'Bebas Plafon' }}
                </span>
            </div>

            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Telah Disetujui / Cair</span>
                <span class="font-bold text-emerald-900 text-sm mt-0.5 block">
                    Rp {{ number_format($usedBudget, 0, ',', '.') }}
                </span>
            </div>

            <div class="p-3 rounded-xl {{ $remainingBudget > 0 ? 'bg-emerald-50/60 border-emerald-200' : 'bg-rose-50/60 border-rose-200' }} border">
                <span class="text-[10px] font-bold {{ $remainingBudget > 0 ? 'text-emerald-800' : 'text-rose-800' }} uppercase tracking-wider block">Sisa Kuota Pagu Tersedia</span>
                <span class="font-black {{ $remainingBudget > 0 ? 'text-emerald-950' : 'text-rose-950' }} text-sm mt-0.5 block">
                    {{ $allocatedBudget > 0 ? 'Rp ' . number_format($remainingBudget, 0, ',', '.') : 'Bebas Kuota' }}
                </span>
            </div>
        </div>

        @if($allocatedBudget > 0)
            <div class="pt-1">
                <div class="flex items-center justify-between text-[10px] font-bold text-slate-500 mb-1">
                    <span>Penggunaan Kuota Pagu: {{ $budgetUsagePct }}%</span>
                    <span>Sisa: Rp {{ number_format($remainingBudget, 0, ',', '.') }}</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                    <div class="{{ $budgetUsagePct > 100 ? 'bg-rose-500' : ($budgetUsagePct >= 75 ? 'bg-amber-500' : 'bg-emerald-600') }} h-1.5 rounded-full"
                         style="width: {{ min(100, $budgetUsagePct) }}%"></div>
                </div>
            </div>
        @endif

        <div id="overbudgetWarning" class="hidden mt-3 p-3 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-xs flex items-start gap-2">
            <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <div>
                <span class="font-black block">Perhatian: Usulan Melebihi Sisa Plafon Pagu!</span>
                <p class="text-[11px] mt-0.5 text-amber-800 leading-relaxed">
                    Nominal anggaran yang Anda ketikkan melebihi sisa kuota pagu tahunan UKM (Sisa: <strong>Rp {{ number_format($remainingBudget, 0, ',', '.') }}</strong>). Proposal tetap dapat diajukan, namun memerlukan pertimbangan dan rasionalisasi khusus dari Pembina UKM, Katim Kemahasiswaan, dan Wakil Rektor 3.
                </p>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
        <form method="POST" action="{{ route('mahasiswa.funding.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <!-- Pilih Program Kerja (Proker) Terkait -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Hubungkan dengan Program Kerja (Proker) <span class="text-slate-400 font-normal">(Disarankan)</span>
                </label>
                <select name="activity_id" id="activity_id"
                        class="w-full px-3 py-2.5 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 bg-white">
                    <option value="">Usulan Umum / Tidak Terkait Proker Tertentu</option>
                    @foreach($activities as $act)
                        <option value="{{ $act->id }}"
                                data-title="{{ $act->title }}"
                                {{ (old('activity_id') == $act->id || request('activity_id') == $act->id) ? 'selected' : '' }}>
                            [{{ $act->category_badge['label'] }}] {{ $act->title }} ({{ $act->start_date ? $act->start_date->format('d M Y') : 'Jadwal belum ditentukan' }})
                        </option>
                    @endforeach
                </select>
                <p class="text-[10px] text-slate-500 mt-1">Mengaitkan usulan dengan proker (Lomba, Pelatihan, Pelaksanaan Lomba) akan memudahkan verifikasi rekap akhir tahun.</p>
            </div>

            <!-- Judul -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Nama Kegiatan / Judul Proposal Usulan <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="title" id="title_input" value="{{ old('title') }}" required
                       placeholder="Contoh: Pengajuan Bantuan Dana Pelatihan & Kejuaraan UKM 2026"
                       class="w-full px-3 py-2.5 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
            </div>

            <!-- Nominal -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Nominal Anggaran yang Diajukan (RAB) <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-xs font-bold text-slate-500">Rp</span>
                    <input type="text" inputmode="numeric" data-nominal-input name="amount_requested" value="{{ old('amount_requested') }}"
                           required
                           placeholder="Contoh: 5.000.000"
                           class="w-full pl-9 pr-3 py-2.5 text-xs font-bold rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                </div>
                <p class="text-[10px] text-slate-500 mt-1">Total kebutuhan biaya sesuai rincian RAB yang diajukan ke Pembina dan Operator Kemahasiswaan.</p>
            </div>

            <!-- Uraian / RAB -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Uraian Kegiatan & Rincian Rencana Anggaran (RAB) <span class="text-rose-500">*</span>
                </label>
                <textarea name="description" rows="5" required
                          placeholder="Jelaskan tujuan kegiatan, waktu & tempat pelaksanaan, target luaran, serta rincian pos belanja (honorarium, akomodasi, konsumsi, perlengkapan, pendaftaran lomba, dll)..."
                          class="w-full p-3 text-xs rounded-xl border border-slate-300 focus:outline-hidden focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">{{ old('description') }}</textarea>
            </div>

            <!-- Upload Grid: Proposal & RAB File -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Unggah Berkas RAB -->
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Unggah Rincian RAB (PDF / Excel)
                    </label>
                    <input type="file" name="rab_file" accept=".pdf,.xlsx,.xls,.docx,.doc"
                           class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-800 hover:file:bg-emerald-100 cursor-pointer border border-slate-200 rounded-xl p-1 bg-white">
                    <p class="text-[10px] text-slate-500 mt-1">Format PDF atau Excel (.xlsx/.xls), maks 10 MB. Rincian tabel biaya RAB detail.</p>
                </div>

                <!-- Unggah Berkas Proposal Resmi -->
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Unggah Berkas Proposal Resmi (PDF)
                    </label>
                    <input type="file" name="proposal_file" accept=".pdf"
                           class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-800 hover:file:bg-emerald-100 cursor-pointer border border-slate-200 rounded-xl p-1 bg-white">
                    <p class="text-[10px] text-slate-500 mt-1">Format PDF, maks 10 MB. Memuat lembar pengesahan dan proposal lengkap.</p>
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('mahasiswa.funding.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition shadow-sm">
                    Ajukan ke Pembina UKM
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    document.getElementById('activity_id')?.addEventListener('change', function() {
        const titleInput = document.getElementById('title_input');
        const selected = this.options[this.selectedIndex];
        if (selected && selected.value && !titleInput.value) {
            titleInput.value = 'Pengajuan RAB: ' + selected.getAttribute('data-title');
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const amountInput = document.querySelector('input[name="amount_requested"]');
        const warningEl = document.getElementById('overbudgetWarning');
        const allocatedBudget = {{ $allocatedBudget }};
        const remainingBudget = {{ $remainingBudget }};

        if (amountInput && warningEl && allocatedBudget > 0) {
            const readAmount = (val) => window.parseNominalValue
                ? window.parseNominalValue(val)
                : (parseInt(String(val || '').replace(/\D/g, ''), 10) || 0);

            amountInput.addEventListener('input', function() {
                const val = readAmount(this.value);
                if (val > remainingBudget) {
                    warningEl.classList.remove('hidden');
                } else {
                    warningEl.classList.add('hidden');
                }
            });
            // Initial check if old input exists
            if (readAmount(amountInput.value) > remainingBudget) {
                warningEl.classList.remove('hidden');
            }
        }
    });
</script>
@endsection
