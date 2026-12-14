@extends('layouts.dashboard')

@section('title', 'Perancangan & Evaluasi Proker UKM')
@section('header_title', 'Perancangan & Evaluasi Proker Pembina')

@section('content')
<div class="space-y-6" x-data="{ addOpen: false, evalOpen: false, photoOpen: false, selectedAct: {}, selectedPhotos: [] }">
    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-bold text-emerald-900">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-bold text-rose-900">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-900">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Stats Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Proker Binaan</p>
            <p class="text-2xl font-black text-slate-900 mt-1 tabular-nums-kpi">{{ $counts['total'] }}</p>
        </div>
        <div class="bg-amber-50/70 rounded-2xl border border-amber-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-800">Menunggu Evaluasi Pembina</p>
            <p class="text-2xl font-black text-amber-700 mt-1 tabular-nums-kpi">{{ $counts['pending'] }}</p>
        </div>
        <div class="bg-emerald-50/70 rounded-2xl border border-emerald-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">Disahkan &amp; Dikunci Pembina</p>
            <p class="text-2xl font-black text-emerald-800 mt-1 tabular-nums-kpi">{{ $counts['approved'] }}</p>
        </div>
        <div class="bg-rose-50/70 rounded-2xl border border-rose-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-rose-800">Dikembalikan untuk Revisi</p>
            <p class="text-2xl font-black text-rose-700 mt-1 tabular-nums-kpi">{{ $counts['revision'] }}</p>
        </div>
    </div>

    <!-- Header & Filter Bar -->
    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3">
            <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 border border-slate-200 text-xs font-bold">
                <a href="{{ route('dosen.prokers.index', ['validation' => $validationFilter]) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ $programType === 'all' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600' }}">Semua</a>
                <a href="{{ route('dosen.prokers.index', ['program_type' => 'lomba', 'validation' => $validationFilter]) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ $programType === 'lomba' ? 'bg-amber-600 text-white shadow-xs' : 'text-slate-600' }}">Lomba</a>
                <a href="{{ route('dosen.prokers.index', ['program_type' => 'non_lomba', 'validation' => $validationFilter]) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ $programType === 'non_lomba' ? 'bg-emerald-700 text-white shadow-xs' : 'text-slate-600' }}">Non-Lomba</a>
            </div>

            <form method="GET" action="{{ route('dosen.prokers.index') }}" class="inline-flex items-center gap-2">
                <input type="hidden" name="program_type" value="{{ $programType }}">
                <select name="validation" onchange="this.form.submit()" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold bg-white">
                    <option value="all" {{ $validationFilter === 'all' ? 'selected' : '' }}>Semua Status Validasi</option>
                    <option value="pending_pembina" {{ $validationFilter === 'pending_pembina' ? 'selected' : '' }}>Menunggu Validasi</option>
                    <option value="approved_pembina" {{ $validationFilter === 'approved_pembina' ? 'selected' : '' }}>Disahkan &amp; Dikunci</option>
                    <option value="revision_pembina" {{ $validationFilter === 'revision_pembina' ? 'selected' : '' }}>Revisi Pembina</option>
                </select>
            </form>
        </div>

        <button type="button" @click="addOpen = true"
                class="px-4 py-2.5 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-white text-xs font-extrabold transition shadow-xs">
            + Rancang Proker Baru (Terkunci)
        </button>
    </div>

    <!-- Proker Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-5">UKM &amp; Program Kerja</th>
                        <th class="py-3.5 px-4">Capaian Dampak</th>
                        <th class="py-3.5 px-4 text-center">Jenis &amp; Validasi</th>
                        <th class="py-3.5 px-4 text-center">Dokumentasi</th>
                        <th class="py-3.5 px-5 text-right">Evaluasi &amp; Aksi Pembina</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($activities as $act)
                        @php $valBadge = $act->validation_badge; @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-4 px-5 align-top">
                                <span class="text-[11px] font-extrabold text-emerald-800">{{ $act->ukm->name ?? '-' }}</span>
                                <h4 class="font-bold text-slate-900 text-sm mt-0.5">{{ $act->title }}</h4>
                                <p class="text-[11px] text-slate-500 mt-1">
                                    {{ $act->event_date ? $act->event_date->translatedFormat('j M Y') : 'Jadwal Tentatif' }}
                                    &bull; {{ $act->location ?? 'Kampus Utama' }}
                                </p>
                                @if($act->achievement_title)
                                    <p class="mt-1 inline-flex items-center px-2 py-0.5 rounded bg-amber-50 border border-amber-200 text-amber-900 text-[10px] font-bold">
                                        Prestasi: {{ $act->achievement_title }} {{ $act->achievement_level ? '(' . $act->achievement_level . ')' : '' }}
                                    </p>
                                @endif
                            </td>

                            <td class="py-4 px-4 align-top max-w-xs">
                                @if(!empty($act->impact_categories))
                                    <div class="flex flex-wrap gap-1 mb-1.5">
                                        @foreach($act->impact_categories as $imp)
                                            <span class="px-1.5 py-0.5 rounded bg-teal-50 text-teal-800 border border-teal-200 text-[9px] font-bold uppercase">{{ $impactOptions[$imp] ?? $imp }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                <p class="text-[11px] text-slate-600 line-clamp-3">{{ $act->impact_description ?: '-' }}</p>
                            </td>

                            <td class="py-4 px-4 text-center align-top space-y-1.5">
                                <div>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $act->isLomba() ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                        {{ $act->isLomba() ? 'Lomba' : 'Non-Lomba' }}
                                    </span>
                                </div>
                                <div>
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $valBadge['bg'] }} {{ $valBadge['text'] }} {{ $valBadge['border'] }}">
                                        {{ $valBadge['label'] }}
                                    </span>
                                </div>
                            </td>

                            @php
                                $prokerPhotoAct = ['id' => $act->id, 'title' => $act->title];
                                $prokerEvalAct = [
                                    'id' => $act->id,
                                    'title' => $act->title,
                                    'validation_notes' => $act->validation_notes ?? '',
                                    'achievement_title' => $act->achievement_title ?? '',
                                    'achievement_level' => $act->achievement_level ?? '',
                                ];
                            @endphp
                            <td class="py-4 px-4 text-center align-top">
                                <button type="button"
                                        @click="selectedAct = {{ \Illuminate\Support\Js::from($prokerPhotoAct) }}; selectedPhotos = {{ \Illuminate\Support\Js::from($act->photos) }}; photoOpen = true"
                                        class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-900 font-bold text-[11px] transition">
                                    {{ $act->photos->count() }} Foto
                                </button>
                            </td>

                            <td class="py-4 px-5 text-right align-top whitespace-nowrap space-x-1.5">
                                <button type="button"
                                        @click="selectedAct = {{ \Illuminate\Support\Js::from($prokerEvalAct) }}; evalOpen = true"
                                        class="px-3 py-1.5 rounded-xl bg-teal-800 hover:bg-teal-900 text-white text-[11px] font-bold transition">
                                    Evaluasi / Validasi
                                </button>
                                <form action="{{ route('dosen.prokers.destroy', $act) }}" method="POST" class="inline" onsubmit="return confirm('Hapus rancangan proker ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-[11px] font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">Belum ada program kerja untuk UKM binaan Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $activities->links() }}</div>
    </div>

    {{-- Modal Rancang Proker Baru oleh Pembina --}}
    <div x-show="addOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
        <div @click.away="addOpen = false" class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-xl max-h-[90vh] overflow-y-auto p-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Rancang Proker Baru (Milik Pembina)</h3>
                    <p class="text-xs text-slate-500">Proker yang dirancang Pembina otomatis terkunci agar mahasiswa tidak dapat mengubah atau menghapusnya.</p>
                </div>
                <button type="button" @click="addOpen = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>
            <form action="{{ route('dosen.prokers.store') }}" method="POST" class="space-y-4 mt-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">UKM Binaan <span class="text-rose-500">*</span></label>
                        <select name="ukm_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                            @foreach($guidedUkms as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Program <span class="text-rose-500">*</span></label>
                        <select name="program_type" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                            <option value="non_lomba">Non-Lomba</option>
                            <option value="lomba">Lomba</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Program Kerja</label>
                    <select name="category" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                        @foreach(\App\Models\Activity::CATEGORY_OPTIONS as $catKey => $catLabel)
                            <option value="{{ $catKey }}" {{ $catKey === \App\Models\Activity::CATEGORY_LAINNYA ? 'selected' : '' }}>{{ $catLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Program Kerja <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal</label>
                        <input type="date" name="event_date" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi</label>
                        <input type="text" name="location" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select name="status" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                            <option value="upcoming">Akan Datang</option>
                            <option value="ongoing">Sedang Berjalan</option>
                            <option value="completed">Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-2.5">
                    <label class="block text-xs font-bold text-emerald-950">Capaian Dampak Program (Pilih &ge; 1) <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($impactOptions as $impKey => $impLabel)
                            <label class="flex items-center gap-2 p-2 rounded-xl bg-white border border-emerald-200 text-xs font-semibold">
                                <input type="checkbox" name="impact_categories[]" value="{{ $impKey }}" class="rounded border-slate-300 text-emerald-700">
                                <span>{{ $impLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-emerald-950 mb-1">Deskripsi Capaian Dampak <span class="text-rose-500">*</span></label>
                        <textarea name="impact_description" required rows="2" class="w-full rounded-xl border border-emerald-300 px-3 py-2 text-xs bg-white"></textarea>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Arahan Pembina</label>
                    <textarea name="validation_notes" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="addOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-900 text-white text-xs font-extrabold">Simpan &amp; Kunci Proker</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Evaluasi & Validasi Proker --}}
    <div x-show="evalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
        <div @click.away="evalOpen = false" class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-lg p-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Evaluasi Proker: <span x-text="selectedAct.title"></span></h3>
                <button type="button" @click="evalOpen = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>
            <form :action="'{{ url('/dosen/prokers') }}/' + selectedAct.id + '/evaluate'" method="POST" class="space-y-4 mt-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keputusan Evaluasi Pembina</label>
                    <select name="decision" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white font-bold">
                        <option value="approve">Sahkan &amp; Kunci Rancangan Proker</option>
                        <option value="revision">Kembalikan untuk Revisi Pengurus</option>
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Capaian Prestasi (Opsional)</label>
                        <input type="text" name="achievement_title" x-model="selectedAct.achievement_title" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tingkat Prestasi</label>
                        <input type="text" name="achievement_level" x-model="selectedAct.achievement_level" placeholder="Nasional / Internasional" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Evaluasi Pembina</label>
                    <textarea name="validation_notes" x-model="selectedAct.validation_notes" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" placeholder="Masukkan evaluasi pelaksanaan, capaian dampak, atau catatan revisi..."></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="evalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold">Tutup</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-teal-800 text-white text-xs font-extrabold">Simpan Evaluasi</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Moderasi & Hapus Dokumentasi Foto (Khusus Pembina) --}}
    <div x-show="photoOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
        <div @click.away="photoOpen = false" class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-2xl max-h-[85vh] overflow-y-auto p-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Moderasi Dokumentasi: <span x-text="selectedAct.title"></span></h3>
                    <p class="text-xs text-slate-500">Hanya Dosen Pembina yang memiliki wewenang menghapus versi foto dokumentasi kegiatan.</p>
                </div>
                <button type="button" @click="photoOpen = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-4">
                <template x-for="photo in selectedPhotos" :key="photo.id">
                    <div class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50 flex flex-col">
                        <div class="relative aspect-video bg-slate-200">
                            <img :src="photo.photo_path.startsWith('http') ? photo.photo_path : '/storage/' + photo.photo_path" class="w-full h-full object-cover">
                            <span class="absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded bg-slate-900/80 text-white text-[10px] font-bold" x-text="'v' + (photo.version || 1)"></span>
                        </div>
                        <div class="p-2.5 flex items-center justify-between gap-2">
                            <span class="text-[11px] text-slate-600 truncate" x-text="photo.caption || photo.version_note || 'Dokumentasi'"></span>
                            <form :action="'{{ url('/dosen/prokers') }}/' + selectedAct.id + '/photos/' + photo.id" method="POST" onsubmit="return confirm('Hapus foto dokumentasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2 py-1 rounded-lg bg-rose-600 text-white text-[10px] font-bold hover:bg-rose-700">Hapus</button>
                            </form>
                        </div>
                    </div>
                </template>
                <div x-show="selectedPhotos.length === 0" class="col-span-full py-8 text-center text-xs text-slate-400">
                    Belum ada foto dokumentasi pada kegiatan ini.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
