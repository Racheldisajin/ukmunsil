@props(['status', 'submissionNotes' => null, 'lecturerNotes' => null, 'adminNotes' => null])

@php
    // Determine active stage index:
    // 1 = Mahasiswa Draft / Revision
    // 2 = Dosen Review (Submitted to lecturer)
    // 3 = Admin Validation (Approved by lecturer)
    // 4 = Published
    $currentStep = match($status) {
        \App\Models\Ukm::STATUS_DRAFT, \App\Models\Ukm::STATUS_REVISION_REQUIRED => 1,
        \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER => 2,
        \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER => 3,
        \App\Models\Ukm::STATUS_PUBLISHED => 4,
        default => 1,
    };

    $isRevision = ($status === \App\Models\Ukm::STATUS_REVISION_REQUIRED);

    $steps = [
        [
            'num' => 1,
            'tag' => 'Tahap 1',
            'title' => 'Pengajuan Berkas Legalitas',
            'desc' => 'SK, AD/ART & Profil oleh Pengurus',
            'role_label' => 'Pengurus Mahasiswa',
        ],
        [
            'num' => 2,
            'tag' => 'Tahap 2',
            'title' => 'Telaah & Rekomendasi Pembina',
            'desc' => 'Pemeriksaan AD/ART & Dosen Pembimbing',
            'role_label' => 'Dosen Pembina',
        ],
        [
            'num' => 3,
            'tag' => 'Tahap 3',
            'title' => 'Verifikasi Kemahasiswaan',
            'desc' => 'Audit Kelayakan Administratif Admin',
            'role_label' => 'Biro Kemahasiswaan',
        ],
        [
            'num' => 4,
            'tag' => 'Tahap 4',
            'title' => 'Pengesahan & Publikasi',
            'desc' => 'SK Disahkan & Tayang Direktori',
            'role_label' => 'Direktori Kampus',
        ],
    ];
@endphp

<div class="bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-7 shadow-xs">
    <!-- Header Row -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-slate-100">
        <div>
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                <h4 class="text-base font-extrabold text-slate-900 tracking-tight">Alur Progres Tata Kelola & Pengesahan Ormawa</h4>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Siklus verifikasi bertingkat: <span class="font-bold text-teal-800">Pengurus Mahasiswa (Ketua UKM)</span> &rarr; <span class="font-bold text-amber-800">Dosen Pembina</span> &rarr; <span class="font-bold text-emerald-800">Biro Kemahasiswaan</span> &rarr; <span class="font-semibold text-emerald-700">Direktori Kampus</span>
            </p>
        </div>
        <div class="self-start sm:self-auto shrink-0">
            <x-status-badge :status="$status" />
        </div>
    </div>

    <!-- Revision Required Alert -->
    @if($isRevision)
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-start gap-3.5 text-sm text-rose-900 shadow-xs">
            <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 mt-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div class="flex-1">
                <p class="font-extrabold text-rose-950">Catatan Permintaan Revisi:</p>
                <p class="mt-1 text-xs sm:text-sm text-rose-800 leading-relaxed font-medium">
                    {{ $lecturerNotes ?? $adminNotes ?? 'Silakan periksa dan perbaiki data profil atau struktur organisasi UKM Anda sesuai instruksi, lalu ajukan kembali.' }}
                </p>
            </div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- DESKTOP & TABLET STEPPER (SM & UP)                                        -->
    <!-- Unified column-based layout: Circle & Text in same column = 100% Selaras  -->
    <!-- ========================================================================= -->
    <div class="hidden sm:block pt-3 pb-2">
        <div class="grid grid-cols-4 gap-0 relative">
            @foreach($steps as $index => $step)
                @php
                    $isPassed = ($currentStep > $step['num']);
                    $isCurrent = ($currentStep === $step['num']);
                    $isLineActive = ($currentStep > $step['num']);
                @endphp

                <div class="relative flex flex-col items-center text-center px-2">
                    <!-- Connector line to the next step (Starts at circle center, stretches to next circle center) -->
                    @if(!$loop->last)
                        <div class="absolute top-5 left-1/2 w-full h-1 {{ $isLineActive ? 'bg-emerald-600' : 'bg-slate-200' }} transition-colors duration-500 z-0"></div>
                    @endif

                    <!-- Step Circle (Centered on column, sitting on top of connector line) -->
                    <div class="relative z-10 w-10 h-10 rounded-full flex items-center justify-center font-bold text-xs ring-4 ring-white shadow-xs transition-all duration-300
                        @if($isPassed)
                            bg-emerald-600 text-white shadow-emerald-900/20
                        @elseif($isCurrent)
                            @if($isRevision && $step['num'] === 1)
                                bg-rose-600 text-white ring-4 ring-rose-100 shadow-md shadow-rose-900/20
                            @elseif($step['num'] === 1)
                                bg-teal-600 text-white ring-4 ring-teal-100 shadow-md shadow-teal-900/20
                            @elseif($step['num'] === 2)
                                bg-amber-500 text-white ring-4 ring-amber-100 shadow-md shadow-amber-900/20 animate-pulse
                            @elseif($step['num'] === 3)
                                bg-emerald-600 text-white ring-4 ring-emerald-100 shadow-md shadow-emerald-900/20 animate-pulse
                            @else
                                bg-gradient-to-r from-emerald-600 to-amber-500 text-white ring-4 ring-emerald-100 shadow-md shadow-emerald-900/20
                            @endif
                        @else
                            bg-slate-100 border-2 border-slate-300 text-slate-400
                        @endif
                    ">
                        @if($isPassed)
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @elseif($isCurrent)
                            @if($isRevision && $step['num'] === 1)
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            @elseif($step['num'] === 4)
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            @else
                                <span class="text-sm font-black">{{ $step['num'] }}</span>
                            @endif
                        @else
                            <span class="text-sm font-semibold">{{ $step['num'] }}</span>
                        @endif
                    </div>

                    <!-- Step Labels (In the exact same column, guaranteed 100% vertically aligned) -->
                    <div class="mt-3 w-full">
                        <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider
                            @if($isPassed)
                                text-emerald-700
                            @elseif($isCurrent)
                                @if($isRevision) text-rose-700 @else text-emerald-700 @endif
                            @else
                                text-slate-400
                            @endif
                        ">
                            {{ $step['tag'] }}
                        </span>
                        <p class="text-xs lg:text-sm font-extrabold mt-0.5 leading-snug
                            @if($isPassed)
                                text-slate-800
                            @elseif($isCurrent)
                                @if($isRevision) text-rose-950 @else text-emerald-950 @endif
                            @else
                                text-slate-400
                            @endif
                        ">
                            {{ $step['title'] }}
                        </p>
                        <p class="text-[11px] text-slate-500 mt-0.5 hidden md:block">
                            {{ $step['desc'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MOBILE VIEW (< SM): VERTICAL TIMELINE LAYOUT                              -->
    <!-- ========================================================================= -->
    <div class="sm:hidden space-y-4 pt-1">
        @foreach($steps as $index => $step)
            @php
                $isPassed = ($currentStep > $step['num']);
                $isCurrent = ($currentStep === $step['num']);
                $isLast = ($index === count($steps) - 1);
            @endphp

            <div class="flex items-start gap-3 relative">
                <!-- Vertical Connector Line -->
                @if(! $isLast)
                    <div class="absolute left-4 top-8 bottom-0 w-0.5 {{ $isPassed ? 'bg-emerald-600' : 'bg-slate-200' }} -mb-4"></div>
                @endif

                <!-- Circle -->
                <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs shrink-0 ring-2 ring-white shadow-xs z-10
                    @if($isPassed)
                        bg-emerald-600 text-white
                    @elseif($isCurrent)
                        @if($isRevision) bg-rose-600 text-white ring-rose-200 @else bg-emerald-600 text-white ring-emerald-200 @endif
                    @else
                        bg-slate-100 border border-slate-300 text-slate-400
                    @endif
                ">
                    @if($isPassed)
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    @elseif($isCurrent && $isRevision)
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @else
                        <span>{{ $step['num'] }}</span>
                    @endif
                </div>

                <!-- Text Info -->
                <div class="min-w-0 flex-1 pt-0.5">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider {{ $isCurrent ? 'text-emerald-700' : 'text-slate-400' }}">{{ $step['tag'] }}</span>
                        @if($isCurrent)
                            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-emerald-100 text-emerald-800">Sedang Berjalan</span>
                        @elseif($isPassed)
                            <span class="text-[10px] font-semibold text-emerald-600 flex items-center gap-0.5">&check; Selesai</span>
                        @endif
                    </div>
                    <p class="text-xs font-bold {{ $isCurrent ? 'text-slate-900' : 'text-slate-700' }}">{{ $step['title'] }}</p>
                    <p class="text-[11px] text-slate-500">{{ $step['desc'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
