@extends('layouts.dashboard')

@section('title', 'Virtual Account Rektorat - Pembina UKM')
@section('header_title', 'Virtual Account ke Rekening Rektorat')

@section('content')
<div class="space-y-6" x-data="{ createOpen: false, payOpen: false, payItem: { id: '', va_number: '', target_amount: '' } }">
    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-bold text-emerald-900">
            {{ session('success') }}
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

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase text-slate-500">Total VA Diterbitkan</p>
            <p class="text-2xl font-black text-slate-900 mt-1 tabular-nums-kpi">{{ $stats['total_va'] }}</p>
        </div>
        <div class="bg-amber-50/70 rounded-2xl border border-amber-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase text-amber-800">VA Aktif Menunggu Setor</p>
            <p class="text-2xl font-black text-amber-700 mt-1 tabular-nums-kpi">{{ $stats['active_va'] }}</p>
        </div>
        <div class="bg-emerald-50/70 rounded-2xl border border-emerald-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase text-emerald-800">VA Lunas Masuk Rektorat</p>
            <p class="text-2xl font-black text-emerald-800 mt-1 tabular-nums-kpi">{{ $stats['paid_va'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase text-slate-500">Total Dana Masuk Rektorat</p>
            <p class="text-xl font-black text-emerald-900 mt-1 tabular-nums-kpi">Rp {{ number_format($stats['total_collected'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Penerbitan Virtual Account Rektorat (Terintegrasi)</h2>
                <p class="text-xs text-slate-500 mt-0.5">Dikelola oleh Dosen Pembina UKM untuk penerimaan dana/setoran IGU ke rekening resmi Rektorat.</p>
            </div>
            <button type="button" @click="createOpen = true"
                    class="px-4 py-2.5 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-white text-xs font-extrabold transition shadow-xs shrink-0">
                + Buat Virtual Account Rektorat
            </button>
        </div>
        <div class="rounded-2xl bg-emerald-50/80 border border-emerald-200 px-4 py-3 text-[11px] text-emerald-900 flex flex-col md:flex-row md:items-center justify-between gap-2">
            <div>
                <strong class="font-extrabold">Integrasi Otomatis Aktif:</strong>
                Nomor VA otomatis muncul di menu <strong>Bendahara (Khusus) UKM</strong>, dan setiap pelunasan (via Pembina atau webhook callback gateway) langsung menyinkronkan saldo <strong>IGU Pelaporan</strong>, <strong>Buku Kas Bendahara Khusus</strong>, serta <strong>Monitoring WR 3</strong>.
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-white border border-emerald-200 font-mono text-[10px] font-bold text-emerald-950 shrink-0">
                Mode: {{ strtoupper(config('services.rectorate_va.driver', 'internal')) }}
            </span>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-5">Nomor VA &amp; Bank</th>
                        <th class="py-3.5 px-4">UKM &amp; Keperluan</th>
                        <th class="py-3.5 px-4 text-right">Target Nominal</th>
                        <th class="py-3.5 px-4 text-right">Sudah Masuk</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi Pembina</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($virtualAccounts as $va)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-4 px-5">
                                <p class="font-mono font-black text-sm text-emerald-900">{{ $va->va_number }}</p>
                                <p class="text-[11px] font-bold text-slate-600">{{ $va->bank_name }} &bull; {{ $va->account_name }}</p>
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-900">{{ $va->ukm->name ?? '-' }}</p>
                                <p class="text-[11px] text-slate-600">{{ $va->purpose }}</p>
                            </td>
                            <td class="py-4 px-4 text-right font-mono font-bold text-slate-800">Rp {{ number_format($va->target_amount, 0, ',', '.') }}</td>
                            <td class="py-4 px-4 text-right font-mono font-bold text-emerald-800">Rp {{ number_format($va->paid_amount, 0, ',', '.') }}</td>
                            <td class="py-4 px-4 text-center">
                                @if($va->status === 'paid')
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-extrabold">Masuk Rektorat</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-extrabold">Aktif</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap space-x-1.5">
                                @php
                                    $vaPayload = [
                                        'id' => $va->id,
                                        'va_number' => $va->va_number,
                                        'ukm_name' => $va->ukm->name ?? 'UKM',
                                        'bank_name' => $va->bank_name,
                                        'account_name' => $va->account_name,
                                        'purpose' => $va->purpose,
                                        'target_amount' => $va->target_amount,
                                        'status' => $va->status,
                                        'qris_svg' => $va->qris_svg,
                                        'qris_payload' => $va->qris_payload,
                                        'qris_download_url' => route('virtual-accounts.qris', $va),
                                    ];
                                @endphp
                                <button type="button"
                                        onclick="openVaPaymentModal({{ \Illuminate\Support\Js::from($vaPayload) }})"
                                        class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-[11px] font-bold">
                                    Lihat VA &amp; QRIS
                                </button>
                                @if($va->status !== 'paid')
                                    <button type="button"
                                            @click='payItem = { id: {{ $va->id }}, va_number: "{{ $va->va_number }}", target_amount: "{{ $va->target_amount }}" }; payOpen = true'
                                            class="px-3 py-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-[11px] font-bold">
                                        Konfirmasi Setoran
                                    </button>
                                @endif
                                <form action="{{ route('dosen.virtual-accounts.destroy', $va) }}" method="POST" class="inline" onsubmit="return confirm('Hapus Virtual Account ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-[11px] font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">Belum ada Virtual Account yang diterbitkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $virtualAccounts->links() }}</div>
    </div>

    {{-- Modal Create VA --}}
    <div x-show="createOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
        <div @click.away="createOpen = false" class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-lg p-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Buat Virtual Account ke Rekening Rektorat</h3>
                <button type="button" @click="createOpen = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>
            <form action="{{ route('dosen.virtual-accounts.store') }}" method="POST" class="space-y-4 mt-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pilih UKM Binaan</label>
                    <select name="ukm_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                        @foreach($guidedUkms as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Bank Penampung Rektorat</label>
                        <select name="bank_name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                            <option value="Bank BSI Rektorat">Bank BSI Rektorat</option>
                            <option value="Bank Mandiri Rektorat">Bank Mandiri Rektorat</option>
                            <option value="Bank BNI Rektorat">Bank BNI Rektorat</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Rekening Tujuan</label>
                        <input type="text" name="account_name" value="Rektorat UIN / Kemahasiswaan" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keperluan / Sumber Setoran</label>
                    <input type="text" name="purpose" required placeholder="Contoh: Setoran IGU Sponsorship & Pengembalian Sisa Dana" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Target Nominal (Rp)</label>
                    <input type="text" inputmode="numeric" data-nominal-input name="target_amount" required placeholder="Contoh: 1.500.000" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan (Opsional)</label>
                    <textarea name="notes" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="createOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-900 text-white text-xs font-extrabold">Terbitkan VA</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Confirm Payment --}}
    <div x-show="payOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
        <div @click.away="payOpen = false" class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-md p-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Konfirmasi Dana Masuk VA <span class="font-mono" x-text="payItem.va_number"></span></h3>
                <button type="button" @click="payOpen = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>
            <form :action="'{{ url('/dosen/virtual-accounts') }}/' + payItem.id + '/mark-paid'" method="POST" class="space-y-4 mt-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Setoran Masuk (Rp)</label>
                    <input type="text" inputmode="numeric" data-nominal-input name="paid_amount" x-model="payItem.target_amount" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Verifikasi</label>
                    <textarea name="notes" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="payOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-800 text-white text-xs font-extrabold">Konfirmasi Lunas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<x-va-payment-modal :can-settle="true" />

@if(session('created_va_id'))
    @php
        $newlyCreatedVa = $virtualAccounts->firstWhere('id', session('created_va_id'))
            ?? \App\Models\UkmVirtualAccount::with('ukm')->find(session('created_va_id'));
        $newVaPayload = $newlyCreatedVa ? [
            'id' => $newlyCreatedVa->id,
            'va_number' => $newlyCreatedVa->va_number,
            'ukm_name' => $newlyCreatedVa->ukm->name ?? 'UKM',
            'bank_name' => $newlyCreatedVa->bank_name,
            'account_name' => $newlyCreatedVa->account_name,
            'purpose' => $newlyCreatedVa->purpose,
            'target_amount' => $newlyCreatedVa->target_amount,
            'status' => $newlyCreatedVa->status,
            'qris_svg' => $newlyCreatedVa->qris_svg,
            'qris_payload' => $newlyCreatedVa->qris_payload,
            'qris_download_url' => route('virtual-accounts.qris', $newlyCreatedVa),
        ] : null;
    @endphp
    @if($newVaPayload)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                openVaPaymentModal({{ \Illuminate\Support\Js::from($newVaPayload) }});
            });
        </script>
    @endif
@endif
@endsection
