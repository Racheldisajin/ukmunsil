@extends('layouts.dashboard')

@section('title', 'Mitra UKM - ' . $ukm->name)
@section('header_title', 'Mitra UKM & Kemitraan')

@section('content')
<div class="space-y-6" x-data="{ addOpen: false, editOpen: false, editItem: { id: '', name: '', partner_type: 'sponsor', cooperation_field: '', description: '', website: '', start_date: '', end_date: '', is_active: true } }">
    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm font-semibold text-rose-800">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Daftar Mitra Resmi {{ $ukm->name }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Mitra yang tercatat akan ditampilkan pada profil publik UKM Anda.</p>
        </div>
        @if($canManagePartners)
            <button type="button" @click="addOpen = true"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-white text-xs font-extrabold transition shadow-xs">
                <span>+ Tambah Mitra UKM</span>
            </button>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($partners as $partner)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 flex flex-col justify-between gap-4">
                <div class="space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($partner->logo)
                                <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-center justify-center font-black text-base shrink-0">
                                    {{ strtoupper(substr($partner->name, 0, 2)) }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <h3 class="text-sm font-extrabold text-slate-900 truncate">{{ $partner->name }}</h3>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 uppercase mt-1">
                                    {{ $partner->partner_type }}
                                </span>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $partner->is_active ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                            {{ $partner->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    @if($partner->cooperation_field)
                        <p class="text-xs font-bold text-emerald-900">Bidang: {{ $partner->cooperation_field }}</p>
                    @endif

                    @if($partner->description)
                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">{{ $partner->description }}</p>
                    @endif

                    <div class="text-[11px] text-slate-500 space-y-1 pt-2 border-t border-slate-100">
                        @if($partner->start_date || $partner->end_date)
                            <div>Masa Kerja Sama: {{ $partner->start_date?->format('d M Y') ?? '-' }} s/d {{ $partner->end_date?->format('d M Y') ?? 'Sekarang' }}</div>
                        @endif
                        @if($partner->website)
                            <div class="truncate">
                                <a href="{{ $partner->website }}" target="_blank" rel="noopener" class="text-emerald-700 hover:underline font-semibold">{{ $partner->website }}</a>
                            </div>
                        @endif
                    </div>
                </div>

                @if($canManagePartners)
                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button"
                                @click="editItem = {{ Js::from([
                                    'id' => $partner->id,
                                    'name' => $partner->name,
                                    'partner_type' => $partner->partner_type,
                                    'cooperation_field' => $partner->cooperation_field ?? '',
                                    'description' => $partner->description ?? '',
                                    'website' => $partner->website ?? '',
                                    'start_date' => $partner->start_date?->format('Y-m-d') ?? '',
                                    'end_date' => $partner->end_date?->format('Y-m-d') ?? '',
                                    'is_active' => (bool) $partner->is_active,
                                ]) }}; editOpen = true"
                                class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                            Edit
                        </button>
                        @if(Auth::user()->isCurrentPeriodRepresentative())
                            <form action="{{ route('mahasiswa.partners.destroy', $partner) }}" method="POST" onsubmit="return confirm('Hapus mitra ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold border border-rose-200 transition">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center">
                <p class="text-sm font-bold text-slate-600">Belum ada data mitra UKM.</p>
                <p class="text-xs text-slate-400 mt-1">Tambahkan mitra industri, komunitas, sponsor, atau instansi kerja sama UKM.</p>
            </div>
        @endforelse
    </div>

    <div>{{ $partners->links() }}</div>

    {{-- Modal Tambah Mitra --}}
    <div x-show="addOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
        <div @click.away="addOpen = false" class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto p-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Tambah Mitra UKM</h3>
                <button type="button" @click="addOpen = false" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
            </div>
            <form action="{{ route('mahasiswa.partners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 mt-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Mitra / Instansi <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Mitra <span class="text-rose-500">*</span></label>
                        <select name="partner_type" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white">
                            <option value="industri">Industri / Perusahaan</option>
                            <option value="sponsor">Sponsor</option>
                            <option value="instansi">Instansi Pemerintah</option>
                            <option value="komunitas">Komunitas / Organisasi</option>
                            <option value="media">Media Partner</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Bidang Kerja Sama</label>
                        <input type="text" name="cooperation_field" placeholder="Contoh: Pelatihan & Sponsorship" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Selesai</label>
                        <input type="date" name="end_date" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Website / Tautan</label>
                    <input type="url" name="website" placeholder="https://..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Kerja Sama</label>
                    <textarea name="description" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Logo Mitra (JPG/PNG/WEBP)</label>
                    <input type="file" name="logo" accept="image/*" class="w-full text-xs text-slate-500">
                </div>
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-emerald-700">
                    Status Kerja Sama Aktif
                </label>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="addOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-600">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-900 text-white text-xs font-extrabold">Simpan Mitra</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Mitra --}}
    <div x-show="editOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
        <div @click.away="editOpen = false" class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto p-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Edit Mitra UKM</h3>
                <button type="button" @click="editOpen = false" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
            </div>
            <form :action="'{{ url('/mahasiswa/partners') }}/' + editItem.id" method="POST" enctype="multipart/form-data" class="space-y-4 mt-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Mitra / Instansi <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" x-model="editItem.name" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Mitra</label>
                        <select name="partner_type" x-model="editItem.partner_type" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white">
                            <option value="industri">Industri / Perusahaan</option>
                            <option value="sponsor">Sponsor</option>
                            <option value="instansi">Instansi Pemerintah</option>
                            <option value="komunitas">Komunitas / Organisasi</option>
                            <option value="media">Media Partner</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Bidang Kerja Sama</label>
                        <input type="text" name="cooperation_field" x-model="editItem.cooperation_field" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai</label>
                        <input type="date" name="start_date" x-model="editItem.start_date" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Selesai</label>
                        <input type="date" name="end_date" x-model="editItem.end_date" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Website / Tautan</label>
                    <input type="url" name="website" x-model="editItem.website" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Kerja Sama</label>
                    <textarea name="description" x-model="editItem.description" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Logo Mitra (Opsional)</label>
                    <input type="file" name="logo" accept="image/*" class="w-full text-xs text-slate-500">
                </div>
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700">
                    <input type="checkbox" name="is_active" value="1" x-model="editItem.is_active" class="rounded border-slate-300 text-emerald-700">
                    Status Kerja Sama Aktif
                </label>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="editOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-600">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-900 text-white text-xs font-extrabold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
