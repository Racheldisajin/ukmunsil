@extends('layouts.dashboard')

@section('title', 'Edit UKM - ' . $ukm->name)
@section('header_title', 'Edit UKM: ' . $ukm->name)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.ukms.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-700 transition flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Daftar UKM</span>
        </a>
        <x-status-badge :status="$ukm->status" />
    </div>

    <form action="{{ route('admin.ukms.update', $ukm->id) }}" method="POST" class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
        @csrf
        @method('PUT')

        <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Perbarui Pengaturan & Penugasan UKM</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama UKM</label>
                <input type="text" name="name" value="{{ old('name', $ukm->name) }}" required
                       class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori UKM</label>
                <select name="category_id" required class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $ukm->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Status Publikasi</label>
                <select name="status" required class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    <option value="draft" {{ old('status', $ukm->status) === 'draft' ? 'selected' : '' }}>Draft (Pengisian)</option>
                    <option value="submitted_to_lecturer" {{ old('status', $ukm->status) === 'submitted_to_lecturer' ? 'selected' : '' }}>Menunggu Review Dosen</option>
                    <option value="revision_required" {{ old('status', $ukm->status) === 'revision_required' ? 'selected' : '' }}>Perlu Revisi</option>
                    <option value="approved_by_lecturer" {{ old('status', $ukm->status) === 'approved_by_lecturer' ? 'selected' : '' }}>Menunggu Validasi Admin</option>
                    <option value="published" {{ old('status', $ukm->status) === 'published' ? 'selected' : '' }}>Dipublikasikan (Aktif)</option>
                    <option value="inactive" {{ old('status', $ukm->status) === 'inactive' ? 'selected' : '' }}>Non-Aktif / Dibekukan</option>
                </select>
            </div>
        </div>

        <!-- Perwakilan Mahasiswa (1 Orang) & Dosen Pembina (Bisa Lebih Dari 1) -->
        <div class="space-y-4 pt-4 border-t border-slate-100">
            <!-- Penanggung Jawab / Perwakilan Mahasiswa (Tepat 1 Orang) -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Penanggung Jawab / Perwakilan Mahasiswa UKM
                    </label>
                    <span class="text-[10px] font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                        1 Mahasiswa / UKM
                    </span>
                </div>
                <select name="leader_id" class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    <option value="">-- Tanpa Perwakilan Aktif --</option>
                    @foreach($students as $mhs)
                        @php
                            $isCurrent = old('leader_id', $ukm->leader_id) == $mhs->id;
                            $otherUkm = $mhs->ukmAsLeader && $mhs->ukmAsLeader->id !== $ukm->id ? $mhs->ukmAsLeader->name : null;
                        @endphp
                        <option value="{{ $mhs->id }}" {{ $isCurrent ? 'selected' : '' }}>
                            {{ $mhs->name }} (NIM: {{ $mhs->nip_nim ?? '-' }})
                            @if($isCurrent)
                                &bull; [Perwakilan Aktif UKM Ini]
                            @elseif($otherUkm)
                                &bull; [Memimpin: {{ $otherUkm }}]
                            @endif
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-slate-500 mt-1">
                    Masing-masing UKM hanya diberikan <strong>1 perwakilan mahasiswa</strong> untuk memegang akses login dan pengelolaan akun UKM. Menugaskan mahasiswa yang sudah memegang UKM lain akan otomatis memindahkan hak aksesnya ke UKM ini.
                </p>
            </div>

            <!-- Dosen Pembina / Pembimbing (Bisa Lebih dari 1 Orang) -->
            @php
                $assignedAdvisorIds = old('advisor_ids', $ukm->advisors->isNotEmpty() ? $ukm->advisors->pluck('id')->all() : ($ukm->advisor_id ? [$ukm->advisor_id] : []));
            @endphp
            <div class="p-4 bg-amber-50/50 rounded-2xl border border-amber-200">
                <div class="flex items-center justify-between mb-2">
                    <div>
                        <label class="block text-xs font-bold text-amber-950 uppercase tracking-wider">
                            Dosen Pembina / Pembimbing UKM
                        </label>
                        <p class="text-[11px] text-amber-800 mt-0.5">
                            Dosen bina bisa <strong>lebih dari 1 orang</strong>. Semua dosen terpilih berhak meninjau, menyetujui, dan menerima laporan pengajuan UKM ini.
                        </p>
                    </div>
                    <span class="text-[10px] font-bold text-amber-900 bg-amber-200/80 px-2.5 py-0.5 rounded-full shrink-0">
                        Multi-Dosen Pembina
                    </span>
                </div>

                <div class="max-h-52 overflow-y-auto space-y-2 pr-1 border border-amber-200/80 bg-white rounded-xl p-3" style="max-height: 13rem; overflow-y: auto;">
                    @forelse($lecturers as $lec)
                        @php
                            $isChecked = in_array($lec->id, (array) $assignedAdvisorIds, false);
                        @endphp
                        <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-amber-50/60 cursor-pointer transition text-xs">
                            <input type="checkbox" name="advisor_ids[]" value="{{ $lec->id }}"
                                   {{ $isChecked ? 'checked' : '' }}
                                   class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                            <div class="flex-1 min-w-0">
                                <span class="font-bold text-slate-900 block truncate">{{ $lec->name }}</span>
                                <span class="text-[11px] text-slate-500">NIP: {{ $lec->nip_nim ?? '-' }} &bull; {{ $lec->department ?? 'Dosen Universitas' }}</span>
                            </div>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 italic py-2 text-center">Belum ada akun Dosen terdaftar di sistem.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Motto / Slogan</label>
            <input type="text" name="slogan" value="{{ old('slogan', $ukm->slogan) }}"
                   class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Ringkas</label>
            <textarea name="short_description" rows="2"
                      class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('short_description', $ukm->short_description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ruang Sekretariat</label>
                <input type="text" name="room_location" value="{{ old('room_location', $ukm->room_location) }}"
                       class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email UKM</label>
                <input type="email" name="email" value="{{ old('email', $ukm->email) }}"
                       class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
            <a href="{{ route('admin.ukms.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white text-xs font-bold shadow-md shadow-emerald-700/25 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>

    <!-- Historical Period Representatives for this UKM -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Riwayat Kontak Perwakilan Mahasiswa Per Periode</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Daftar mahasiswa yang pernah menjadi ketua / perwakilan resmi {{ $ukm->name }} dari masa ke masa.
                </p>
            </div>
            <span class="text-xs font-bold px-3 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200">
                {{ $periodRepresentatives->count() }} Periode Terdata
            </span>
        </div>

        @if($periodRepresentatives->isEmpty())
            <p class="text-xs text-slate-400 italic py-4 text-center">Belum ada riwayat perwakilan tercatat untuk UKM ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Periode</th>
                            <th class="py-3 px-4">Nama Perwakilan</th>
                            <th class="py-3 px-4">NIM</th>
                            <th class="py-3 px-4">Kontak WhatsApp</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4 text-right">Direktori Periode</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach($periodRepresentatives as $prep)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3.5 px-4 font-extrabold text-slate-900">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold {{ $prep->period->is_active ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                        Periode {{ $prep->period->name }}
                                        @if($prep->period->is_active)
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        @endif
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900">{{ $prep->name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $prep->department ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-[11px] text-slate-800">
                                    {{ $prep->nim ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($prep->whatsapp_url)
                                        <a href="{{ $prep->whatsapp_url }}" target="_blank"
                                           class="inline-flex items-center gap-1 text-emerald-700 hover:text-emerald-900 font-bold font-mono">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                            {{ $prep->phone }}
                                        </a>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-slate-600 truncate max-w-[150px]" title="{{ $prep->email }}">
                                    {{ $prep->email ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('admin.periods.representatives', $prep->period_id) }}"
                                       class="text-emerald-700 hover:text-emerald-900 font-bold hover:underline">
                                        Lihat Periode &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
