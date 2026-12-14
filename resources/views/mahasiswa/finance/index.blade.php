@extends('layouts.dashboard')

@section('title', 'Bendahara (Khusus) - ' . $ukm->name)
@section('header_title', 'Bendahara (Khusus) UKM')

@section('content')
<div class="space-y-6">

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

    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-emerald-800 via-teal-900 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative overflow-hidden border border-emerald-700/40">
        <div class="relative z-10">
            <div class="mb-2">
                <span class="text-xs font-semibold text-emerald-200">UKM {{ $ukm->name }}</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black">Bendahara (Khusus) &amp; Disposisi Dana UKM</h2>
            <p class="text-xs sm:text-sm text-emerald-100/90 mt-1 max-w-xl leading-relaxed">
                Pencatatan arus dana Bendahara Khusus, iuran berkala anggota, detail disposisi dana bantuan universitas, dan realisasi IGU organisasi.
            </p>
        </div>

        <div class="relative z-10 flex flex-wrap items-center gap-2.5 w-full md:w-auto">
            <!-- Modal Tambah Transaksi -->
            <button type="button" onclick="document.getElementById('modal-transaction').classList.remove('hidden')"
                    class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-slate-950 font-extrabold text-xs shadow-md transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Catat Mutasi Kas</span>
            </button>

            <!-- Modal Buat Tagihan Iuran -->
            <button type="button" onclick="document.getElementById('modal-create-due').classList.remove('hidden')"
                    class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs transition flex items-center gap-1.5 backdrop-blur-xs">
                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span>Terbitkan Tagihan Iuran</span>
            </button>

            <!-- Cetak Laporan -->
            <a href="{{ route('mahasiswa.finance.print') }}" target="_blank"
               class="px-3.5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs transition flex items-center gap-1.5 backdrop-blur-xs">
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Buku Kas</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Saldo Kas Berjalan -->
        <div class="bg-white rounded-3xl border-2 border-emerald-500/40 p-5 shadow-xs">
            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block mb-1">Saldo Kas Saat Ini</span>
            <div class="text-2xl font-black {{ $currentBalance >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                Rp {{ number_format($currentBalance, 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-slate-500 mt-1 block">Akumulasi seluruh mutasi kas</span>
        </div>

        <!-- Total Pemasukan -->
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-extrabold text-emerald-700 uppercase tracking-wider block">Total Pemasukan</span>
            </div>
            <div class="text-2xl font-black text-slate-900">
                Rp {{ number_format($totalIncome, 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-slate-500 mt-1 block">Iuran, tiket, sponsorship & donasi</span>
        </div>

        <!-- Total Pengeluaran -->
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-extrabold text-rose-600 uppercase tracking-wider block">Total Pengeluaran</span>
            </div>
            <div class="text-2xl font-black text-slate-900">
                Rp {{ number_format($totalExpense, 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-slate-500 mt-1 block">Operasional, konsumsi & ATK</span>
        </div>

        <!-- Tagihan Iuran Terkumpul vs Tunggakan -->
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-extrabold text-indigo-700 uppercase tracking-wider block">Iuran Terkumpul</span>
                <span class="text-[10px] font-bold text-amber-600">{{ $duesStats['paid_count'] }} Lunas</span>
            </div>
            <div class="text-2xl font-black text-indigo-900">
                Rp {{ number_format($duesStats['total_collected'], 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-slate-500 mt-1 block">
                Tunggakan: <strong class="text-amber-600">Rp {{ number_format($duesStats['total_unpaid'], 0, ',', '.') }}</strong> ({{ $duesStats['unpaid_count'] }} tertunda)
            </span>
        </div>
    </div>

    <!-- Main Navigation Tabs -->
    <div x-data="{ tab: '{{ request('tab', 'transactions') }}' }" class="space-y-6">

        <div class="flex items-center gap-2 border-b border-slate-200 pb-2">
            <button type="button" @click="tab = 'transactions'"
                    :class="tab === 'transactions' ? 'bg-slate-900 text-white font-bold' : 'text-slate-600 hover:bg-slate-100 font-semibold'"
                    class="px-4 py-2.5 rounded-xl text-xs transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span>Buku Kas & Mutasi Transaksi ({{ $transactions->total() }})</span>
            </button>

            <button type="button" @click="tab = 'dues'"
                    :class="tab === 'dues' ? 'bg-slate-900 text-white font-bold' : 'text-slate-600 hover:bg-slate-100 font-semibold'"
                    class="px-4 py-2.5 rounded-xl text-xs transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span>Tagihan & Iuran Anggota ({{ $dues->total() }})</span>
            </button>

            <button type="button" @click="tab = 'disposisi'"
                    :class="tab === 'disposisi' ? 'bg-slate-900 text-white font-bold' : 'text-slate-600 hover:bg-slate-100 font-semibold'"
                    class="px-4 py-2.5 rounded-xl text-xs transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Detail Disposisi Dana Bantuan ({{ isset($disbursedProposals) ? $disbursedProposals->count() : 0 }})</span>
            </button>
        </div>

        <!-- ================= TAB 1: BUKU KAS & MUTASI TRANSAKSI ================= -->
        <div x-show="tab === 'transactions'" class="space-y-4">

            <!-- Filter Mutasi -->
            <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col md:flex-row items-center justify-between gap-4">
                <form action="{{ route('mahasiswa.finance.index') }}" method="GET" class="w-full flex flex-wrap items-center gap-2.5 text-xs">
                    <input type="hidden" name="tab" value="transactions">

                    <!-- Type Filter -->
                    <select name="type" onchange="this.form.submit()" class="p-2 rounded-xl border border-slate-300 font-semibold">
                        <option value="">Semua Tipe Kas</option>
                        <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>

                    <!-- Search Input -->
                    <div class="relative flex-1 min-w-[200px]">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode transaksi, judul, atau catatan..."
                               class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-slate-300 focus:border-emerald-600 text-xs">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <button type="submit" class="px-3.5 py-2 bg-slate-900 text-white rounded-xl font-bold hover:bg-slate-800 transition">
                        Filter
                    </button>

                    @if(request('type') || request('q'))
                        <a href="{{ route('mahasiswa.finance.index', ['tab' => 'transactions']) }}" class="px-2.5 py-2 text-slate-400 hover:text-slate-600">Reset</a>
                    @endif
                </form>
            </div>

            <!-- Transactions Table -->
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-extrabold uppercase tracking-wider text-[11px]">
                                <th class="py-4 px-6">Tanggal & Kode</th>
                                <th class="py-4 px-4">Kategori & Keterangan</th>
                                <th class="py-4 px-4">Tipe Kas</th>
                                <th class="py-4 px-4">Nominal Transaksi</th>
                                <th class="py-4 px-4">Bukti Nota</th>
                                <th class="py-4 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($transactions as $trx)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-4 px-6">
                                        <div class="font-extrabold text-slate-900 text-xs">{{ $trx->transaction_date->translatedFormat('d M Y') }}</div>
                                        <span class="font-mono text-[10px] text-slate-400 block mt-0.5">{{ $trx->transaction_code }}</span>
                                    </td>

                                    <td class="py-4 px-4 max-w-xs">
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 mb-1">
                                            {{ $trx->category }}
                                        </span>
                                        <div class="font-bold text-slate-900">{{ $trx->title }}</div>
                                        @if($trx->notes)
                                            <p class="text-[11px] text-slate-500 line-clamp-1 italic mt-0.5">"{{ $trx->notes }}"</p>
                                        @endif
                                    </td>

                                    <td class="py-4 px-4">
                                        @if($trx->isIncome())
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                                <span>Pemasukan</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-300">
                                                <span>Pengeluaran</span>
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-4 font-mono font-bold text-sm {{ $trx->isIncome() ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $trx->isIncome() ? '+' : '-' }} {{ $trx->formatted_amount }}
                                    </td>

                                    <td class="py-4 px-4">
                                        @if($trx->receipt_path)
                                            <a href="{{ $trx->receipt_url }}" target="_blank"
                                               class="inline-flex items-center gap-1 text-[11px] font-bold text-indigo-700 hover:underline">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                <span>Lihat Nota</span>
                                            </a>
                                        @else
                                            <span class="text-slate-400 text-[11px]">-</span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-6 text-right">
                                        <form action="{{ route('mahasiswa.finance.transactions.destroy', $trx->id) }}" method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan transaksi {{ $trx->transaction_code }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Transaksi">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-12 text-slate-400 text-xs">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-100 mx-auto flex items-center justify-center text-slate-400 mb-3">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <span class="font-bold text-slate-700 block text-sm">Belum Ada Transaksi Kas</span>
                                        <span class="text-[11px] text-slate-500 mt-1 block">Catat mutasi pemasukan atau pengeluaran kas pertama Anda.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($transactions->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>

        </div>

        <!-- ================= TAB 2: TAGIHAN & IURAN ANGGOTA ================= -->
        <div x-show="tab === 'dues'" class="space-y-4">

            <!-- Filter Iuran -->
            <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col md:flex-row items-center justify-between gap-4">
                <form action="{{ route('mahasiswa.finance.index') }}" method="GET" class="w-full flex flex-wrap items-center gap-2.5 text-xs">
                    <input type="hidden" name="tab" value="dues">

                    <!-- Status Filter -->
                    <select name="due_status" onchange="this.form.submit()" class="p-2 rounded-xl border border-slate-300 font-semibold">
                        <option value="">Semua Status Iuran</option>
                        <option value="unpaid" {{ request('due_status') === 'unpaid' ? 'selected' : '' }}>Belum Lunas / Tertunda</option>
                        <option value="paid" {{ request('due_status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                    </select>

                    <!-- Search Input -->
                    <div class="relative flex-1 min-w-[200px]">
                        <input type="text" name="due_q" value="{{ request('due_q') }}" placeholder="Cari nama anggota atau nama tagihan..."
                               class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-slate-300 focus:border-emerald-600 text-xs">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <button type="submit" class="px-3.5 py-2 bg-slate-900 text-white rounded-xl font-bold hover:bg-slate-800 transition">
                        Cari
                    </button>

                    @if(request('due_status') || request('due_q'))
                        <a href="{{ route('mahasiswa.finance.index', ['tab' => 'dues']) }}" class="px-2.5 py-2 text-slate-400 hover:text-slate-600">Reset</a>
                    @endif
                </form>
            </div>

            <!-- Dues Table -->
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-extrabold uppercase tracking-wider text-[11px]">
                                <th class="py-4 px-6">Anggota Pengurus</th>
                                <th class="py-4 px-4">Nama Tagihan</th>
                                <th class="py-4 px-4">Nominal</th>
                                <th class="py-4 px-4">Tenggat Waktu</th>
                                <th class="py-4 px-4">Status & Pembayaran</th>
                                <th class="py-4 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($dues as $due)
                                @php $badge = $due->getStatusBadgeDetails(); @endphp
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-4 px-6">
                                        <div class="font-extrabold text-slate-900 text-xs">{{ $due->member->name }}</div>
                                        <span class="text-[10px] text-slate-400 font-mono">{{ $due->member->nim ?: 'NIM -' }}</span>
                                        <span class="text-[10px] text-emerald-700 block">{{ $due->member->position }}</span>
                                    </td>

                                    <td class="py-4 px-4 max-w-xs">
                                        <div class="font-bold text-slate-900">{{ $due->title }}</div>
                                        @if($due->notes)
                                            <p class="text-[10px] text-slate-500 italic">"{{ $due->notes }}"</p>
                                        @endif
                                    </td>

                                    <td class="py-4 px-4 font-mono font-bold text-sm text-slate-900">
                                        {{ $due->formatted_amount }}
                                    </td>

                                    <td class="py-4 px-4 text-xs">
                                        @if($due->due_date)
                                            <span class="{{ $due->isUnpaid() && now()->startOfDay()->gt($due->due_date) ? 'text-rose-600 font-bold' : 'text-slate-600' }}">
                                                {{ $due->due_date->translatedFormat('d M Y') }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badge['bg'] }} {{ $badge['text'] }} {{ $badge['border'] }}">
                                            {{ $badge['label'] }}
                                        </span>

                                        @if($due->isPaid())
                                            <div class="text-[10px] text-slate-500 mt-1">
                                                Lunas: {{ $due->paid_at ? $due->paid_at->format('d/m/Y') : '-' }} via {{ strtoupper($due->payment_method ?: 'cash') }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="py-4 px-6 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            @if($due->isUnpaid())
                                                <button type="button" onclick="openPayModal({{ $due->id }}, '{{ addslashes($due->member->name) }}', '{{ addslashes($due->title) }}', '{{ $due->amount }}')"
                                                        class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition inline-flex items-center gap-1 shadow-xs">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                    <span>Tandai Lunas</span>
                                                </button>
                                            @endif

                                            <form action="{{ route('mahasiswa.finance.dues.destroy', $due->id) }}" method="POST"
                                                  onsubmit="return confirm('Hapus tagihan iuran ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Tagihan">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-12 text-slate-400 text-xs">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-100 mx-auto flex items-center justify-center text-slate-400 mb-3">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        </div>
                                        <span class="font-bold text-slate-700 block text-sm">Belum Ada Tagihan Iuran</span>
                                        <span class="text-[11px] text-slate-500 mt-1 block">Gunakan tombol "Terbitkan Tagihan Iuran" untuk menagih iuran ke pengurus/anggota.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($dues->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $dues->links() }}
                    </div>
                @endif
            </div>

        </div>

        <!-- ================= TAB 3: DETAIL DISPOSISI DANA BANTUAN & IGU ================= -->
        <div x-show="tab === 'disposisi'" x-cloak class="space-y-4">
            @if(isset($periodReport) && $periodReport)
                <div class="bg-emerald-50 border border-emerald-200 rounded-3xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-800">Pendapatan / Uang Masuk (IGU) UKM</p>
                        <p class="text-xl font-black text-emerald-950 mt-0.5">Rp {{ number_format((int) $periodReport->igu_amount, 0, ',', '.') }}</p>
                        @if($periodReport->notes)
                            <p class="text-xs text-emerald-800 mt-0.5">{{ $periodReport->notes }}</p>
                        @endif
                    </div>
                    @if($periodReport->presentation_percent !== null)
                        <div class="px-4 py-2.5 rounded-2xl bg-white border border-emerald-200 text-center">
                            <span class="block text-[10px] font-bold text-slate-500 uppercase">Capaian Presentasi Laporan</span>
                            <span class="text-lg font-black text-emerald-800">{{ $periodReport->presentation_percent }}%</span>
                        </div>
                    @endif
                </div>
            @endif

            @if(config('services.rectorate_va.enabled'))
            <!-- Virtual Account Rektorat Terintegrasi -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Virtual Account ke Rekening Rektorat (Terintegrasi)</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Nomor VA diterbitkan Dosen Pembina. Pelunasan otomatis tercatat pada Buku Kas Bendahara Khusus, IGU, dan Monitoring WR 3.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-extrabold shrink-0">
                        {{ isset($virtualAccounts) ? $virtualAccounts->count() : 0 }} Akun VA
                    </span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-5">Nomor VA &amp; Bank</th>
                                <th class="py-3 px-4">Keperluan &amp; Rekening Tujuan</th>
                                <th class="py-3 px-4 text-right">Target Nominal</th>
                                <th class="py-3 px-4 text-right">Sudah Masuk</th>
                                <th class="py-3 px-5 text-center">Status Sinkron</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($virtualAccounts ?? collect() as $va)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3.5 px-5">
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono font-black text-sm text-emerald-900">{{ $va->va_number }}</span>
                                            <button type="button"
                                                    onclick="navigator.clipboard?.writeText('{{ $va->va_number }}'); this.textContent='Tersalin'; setTimeout(() => this.textContent='Salin', 1500);"
                                                    class="px-2 py-0.5 rounded bg-slate-100 hover:bg-emerald-50 text-slate-600 hover:text-emerald-800 border border-slate-200 text-[10px] font-bold transition">
                                                Salin
                                            </button>
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $va->bank_name }}</p>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <p class="font-bold text-slate-900">{{ $va->purpose }}</p>
                                        <p class="text-[11px] text-slate-500">{{ $va->account_name }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-mono font-bold text-slate-700">Rp {{ number_format($va->target_amount, 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-800">Rp {{ number_format($va->paid_amount, 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-5 text-center space-y-1.5">
                                        @php
                                            $vaPayload = [
                                                'id' => $va->id,
                                                'va_number' => $va->va_number,
                                                'ukm_name' => $ukm->name,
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
                                        @if($va->status === 'paid')
                                            <span class="block px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-extrabold">Lunas &amp; Tersinkron</span>
                                        @else
                                            <span class="block px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-extrabold">Menunggu Pembayaran</span>
                                        @endif
                                        <button type="button"
                                                onclick="openVaPaymentModal({{ \Illuminate\Support\Js::from($vaPayload) }})"
                                                class="px-3 py-1 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-[10px] font-bold transition">
                                            Bayar / Lihat VA &amp; QRIS
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400">Belum ada Virtual Account Rektorat yang diterbitkan oleh Dosen Pembina untuk UKM ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h3 class="text-sm font-extrabold text-slate-900">Rincian Disposisi Dana Bantuan Universitas</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Detail dana bantuan yang disahkan, catatan pejabat, realisasi kuitansi LPJ, dan sisa anggaran.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-5">Program Kerja / Proposal</th>
                                <th class="py-3 px-4 text-right">Dana Disahkan</th>
                                <th class="py-3 px-4 text-right">Terpakai (LPJ)</th>
                                <th class="py-3 px-4 text-right">Sisa Dana</th>
                                <th class="py-3 px-5">Catatan Disposisi &amp; Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($disbursedProposals ?? collect() as $prop)
                                @php
                                    $approved = (int) ($prop->amount_approved ?? 0);
                                    $spent = (int) ($prop->receipts_sum_amount ?? 0);
                                    $rem = max(0, $approved - $spent);
                                @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3.5 px-5">
                                        <p class="font-bold text-slate-900">{{ $prop->title }}</p>
                                        @if($prop->activity)
                                            <p class="text-[11px] text-emerald-700 font-semibold">Proker: {{ $prop->activity->title }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-800">Rp {{ number_format($approved, 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-4 text-right font-mono text-slate-700">Rp {{ number_format($spent, 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-4 text-right font-mono font-bold {{ $rem > 0 ? 'text-amber-700' : 'text-slate-500' }}">Rp {{ number_format($rem, 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-5 text-[11px] text-slate-600">
                                        <p class="font-semibold text-slate-800">{{ $prop->status_badge['label'] ?? $prop->status }}</p>
                                        @if($prop->admin_notes)
                                            <p class="mt-0.5 text-slate-500">{{ $prop->admin_notes }}</p>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-slate-400">Belum ada disposisi dana bantuan yang dicairkan untuk periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Modal 1: Catat Mutasi Kas (Pemasukan / Pengeluaran) -->
<div id="modal-transaction" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative border border-slate-200">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="text-base font-extrabold text-slate-900">Catat Mutasi Kas Baru</h3>
            <button type="button" onclick="document.getElementById('modal-transaction').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form action="{{ route('mahasiswa.finance.transactions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf

            <!-- Tipe Kas: Pemasukan / Pengeluaran -->
            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Tipe Transaksi <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-emerald-50/50 has-checked:border-emerald-500 has-checked:bg-emerald-50/50">
                        <input type="radio" name="type" value="income" checked class="text-emerald-600 focus:ring-emerald-500">
                        <span class="font-bold text-slate-900 flex items-center gap-1.5">Pemasukan Kas</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-rose-50/50 has-checked:border-rose-500 has-checked:bg-rose-50/50">
                        <input type="radio" name="type" value="expense" class="text-rose-600 focus:ring-rose-500">
                        <span class="font-bold text-slate-900 flex items-center gap-1.5">Pengeluaran Kas</span>
                    </label>
                </div>
            </div>

            <!-- Kategori -->
            <div>
                <label class="block font-bold text-slate-700 mb-1">Kategori Transaksi <span class="text-rose-500">*</span></label>
                <input type="text" name="category" list="category-suggestions" required placeholder="Contoh: Iuran Anggota, Konsumsi, ATK, Sponsor..."
                       class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 text-xs">
                <datalist id="category-suggestions">
                    <option value="Iuran Anggota">
                    <option value="Sponsor & Kemitraan">
                    <option value="Penjualan Tiket / Event">
                    <option value="Penjualan Merchandise">
                    <option value="Konsumsi Rapat / Acara">
                    <option value="Perlengkapan & ATK">
                    <option value="Transportasi & Logistik">
                    <option value="Honorarium / Pemateri">
                    <option value="Sewa Alat & Tempat">
                    <option value="Lain-lain">
                </datalist>
            </div>

            <!-- Judul Transaksi -->
            <div>
                <label class="block font-bold text-slate-700 mb-1">Uraian / Judul Transaksi <span class="text-rose-500">*</span></label>
                <input type="text" name="title" required placeholder="Contoh: Pembelian Snack Rapat Pleno Iuran"
                       class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 text-xs">
            </div>

            <!-- Nominal & Tanggal Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nominal (Rp) <span class="text-rose-500">*</span></label>
                    <input type="text" inputmode="numeric" data-nominal-input name="amount" required placeholder="Contoh: 150.000"
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 text-xs font-mono font-bold">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                    <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 text-xs">
                </div>
            </div>

            <!-- Upload Nota / Bukti -->
            <div>
                <label class="block font-bold text-slate-700 mb-1">Bukti Nota / Kuitansi / Struk <span class="text-slate-400 font-normal">(Opsional)</span></label>
                <input type="file" name="receipt" accept=".jpg,.jpeg,.png,.pdf"
                       class="w-full p-2 text-xs rounded-xl border border-slate-200 bg-slate-50 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-700 file:text-white">
            </div>

            <!-- Catatan -->
            <div>
                <label class="block font-bold text-slate-700 mb-1">Catatan Tambahan</label>
                <textarea name="notes" rows="2" placeholder="Keterangan tambahan mutasi kas..."
                          class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-emerald-600 text-xs"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-transaction').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-slate-300 font-bold hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold transition">
                    Simpan Transaksi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Terbitkan Tagihan Iuran Anggota -->
<div id="modal-create-due" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative border border-slate-200">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="text-base font-extrabold text-slate-900">Terbitkan Tagihan Iuran</h3>
            <button type="button" onclick="document.getElementById('modal-create-due').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form action="{{ route('mahasiswa.finance.dues.store') }}" method="POST" class="space-y-4 text-xs" x-data="{ target: 'all' }">
            @csrf

            <!-- Target Tagihan: Semua Pengurus vs Satu Orang -->
            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Target Penagihan <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 has-checked:border-emerald-600 has-checked:bg-emerald-50/50">
                        <input type="radio" name="target_type" value="all" x-model="target" class="text-emerald-600 focus:ring-emerald-500">
                        <div>
                            <span class="font-bold text-slate-900 block">Semua Pengurus Aktif</span>
                            <span class="text-[10px] text-slate-500">({{ $activeMembers->count() }} Anggota)</span>
                        </div>
                    </label>
                    <label class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 has-checked:border-emerald-600 has-checked:bg-emerald-50/50">
                        <input type="radio" name="target_type" value="single" x-model="target" class="text-emerald-600 focus:ring-emerald-500">
                        <div>
                            <span class="font-bold text-slate-900 block">Satu Anggota Tertentu</span>
                            <span class="text-[10px] text-slate-500">Pilih perorangan</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Pilih Anggota Jika Single -->
            <div x-show="target === 'single'">
                <label class="block font-bold text-slate-700 mb-1">Pilih Anggota <span class="text-rose-500">*</span></label>
                <select name="organization_member_id" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 text-xs">
                    <option value="">Pilih Anggota Pengurus</option>
                    @foreach($activeMembers as $mem)
                        <option value="{{ $mem->id }}">{{ $mem->name }} ({{ $mem->position }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Judul Tagihan -->
            <div>
                <label class="block font-bold text-slate-700 mb-1">Nama / Periode Tagihan <span class="text-rose-500">*</span></label>
                <input type="text" name="title" required placeholder="Contoh: Iuran Wajib Kas Bulan Oktober 2026"
                       class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 text-xs">
            </div>

            <!-- Nominal & Tenggat Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nominal per Anggota (Rp) <span class="text-rose-500">*</span></label>
                    <input type="text" inputmode="numeric" data-nominal-input name="amount" required placeholder="Contoh: 20.000"
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 text-xs font-mono font-bold">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Tenggat Waktu Pembayaran</label>
                    <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+14 days')) }}"
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 text-xs">
                </div>
            </div>

            <!-- Catatan -->
            <div>
                <label class="block font-bold text-slate-700 mb-1">Instruksi Pembayaran (No Rekening / QRIS)</label>
                <textarea name="notes" rows="2" placeholder="Transfer ke BCA 12345678 a.n Bendahara UKM..."
                          class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-emerald-600 text-xs"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-create-due').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-slate-300 font-bold hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold transition">
                    Terbitkan Tagihan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Konfirmasi Pembayaran Iuran (Tandai Lunas) -->
<div id="modal-pay" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative border border-slate-200">
        <h3 class="text-base font-extrabold text-slate-900 mb-1">Konfirmasi Pembayaran Iuran</h3>
        <p class="text-xs text-slate-500 mb-4">
            Tandai lunas iuran <strong id="pay-due-title" class="text-slate-800"></strong> untuk <strong id="pay-member-name" class="text-emerald-800"></strong>.
        </p>

        <form id="form-pay" action="" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <!-- Metode Pembayaran -->
            <div>
                <label class="block font-bold text-slate-700 mb-1">Metode Pembayaran <span class="text-rose-500">*</span></label>
                <select name="payment_method" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-emerald-600 text-xs">
                    <option value="cash">Tunai (Cash ke Bendahara)</option>
                    <option value="transfer_bank">Transfer Bank</option>
                    <option value="qris">QRIS / E-Wallet</option>
                </select>
            </div>

            <!-- Tanggal Bayar -->
            <div>
                <label class="block font-bold text-slate-700 mb-1">Tanggal Diterima</label>
                <input type="date" name="paid_at" value="{{ date('Y-m-d') }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-emerald-600 text-xs">
            </div>

            <!-- Upload Bukti Bayar -->
            <div>
                <label class="block font-bold text-slate-700 mb-1">Bukti Transfer / Struk (Opsional)</label>
                <input type="file" name="receipt" accept=".jpg,.jpeg,.png,.pdf"
                       class="w-full p-1.5 text-xs rounded-xl border border-slate-200 bg-slate-50 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[11px] file:bg-slate-700 file:text-white">
            </div>

            <!-- Opsi Otomatis Catat ke Buku Kas -->
            <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200">
                <label class="flex items-start gap-2.5 cursor-pointer">
                    <input type="checkbox" name="record_to_cashbook" value="1" checked class="rounded text-emerald-600 focus:ring-emerald-500 mt-0.5">
                    <div class="text-[11px] text-emerald-950 leading-relaxed">
                        <strong class="block font-bold">Otomatis Catat ke Buku Kas (Pemasukan)</strong>
                        Nominal akan langsung menambah Saldo Kas UKM.
                    </div>
                </label>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closePayModal()"
                        class="px-4 py-2 rounded-xl border border-slate-300 font-bold hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition shadow-xs">
                    Konfirmasi Lunas
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openPayModal(id, memberName, dueTitle, amount) {
        document.getElementById('pay-member-name').textContent = memberName;
        document.getElementById('pay-due-title').textContent = dueTitle;
        document.getElementById('form-pay').action = '/mahasiswa/finance/dues/' + id + '/pay';
        document.getElementById('modal-pay').classList.remove('hidden');
    }

    function closePayModal() {
        document.getElementById('modal-pay').classList.add('hidden');
    }
</script>

@if(config('services.rectorate_va.enabled'))
    <x-va-payment-modal :can-settle="false" />
@endif
@endsection

