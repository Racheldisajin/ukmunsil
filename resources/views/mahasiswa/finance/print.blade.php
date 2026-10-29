<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Buku Kas - {{ $ukm->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            @page { margin: 1.5cm; size: A4 portrait; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 font-sans p-4 sm:p-8">

    <!-- Top Action Bar -->
    <div class="max-w-4xl mx-auto mb-6 flex items-center justify-between no-print">
        <a href="{{ route('mahasiswa.finance.index') }}"
           class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-white border border-slate-300 hover:bg-slate-50 shadow-xs transition">
            &larr; Kembali ke Dashboard Kas
        </a>

        <button type="button" onclick="window.print()"
                class="px-6 py-2 rounded-xl text-xs font-bold text-white bg-slate-900 hover:bg-slate-800 shadow-md transition flex items-center gap-1.5">
            <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    <!-- Official A4 Paper Container -->
    <div class="max-w-4xl mx-auto bg-white p-8 sm:p-12 shadow-md rounded-2xl print:shadow-none print:rounded-none border border-slate-200 print:border-none space-y-6">

        <!-- Kop Surat Resmi -->
        <div class="flex items-center justify-between border-b-4 border-double border-slate-900 pb-4 mb-6">
            <div class="flex items-center gap-4">
                <img src="{{ $ukm->logo_url }}" alt="{{ $ukm->name }}" class="w-16 h-16 rounded-xl object-cover">
                <div>
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-widest">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</h3>
                    <h2 class="text-base font-extrabold text-slate-900 uppercase">Universitas Siliwangi</h2>
                    <h1 class="text-lg font-black text-emerald-800 uppercase">{{ $ukm->name }}</h1>
                    <p class="text-[11px] text-slate-500">Sekretariat: Gedung Pusat Kegiatan Mahasiswa (PKM) Universitas Siliwangi, Tasikmalaya</p>
                </div>
            </div>
            <div class="text-right text-[11px] text-slate-500 hidden sm:block">
                <span>Dokumen Resmi Ormawa</span><br>
                <strong class="text-slate-800">Laporan Kas Internal</strong>
            </div>
        </div>

        <!-- Judul Laporan -->
        <div class="text-center space-y-1">
            <h2 class="text-base font-black text-slate-900 uppercase tracking-wide">
                BUKU KAS UMUM & REKAPITULASI ARUS KAS
            </h2>
            <p class="text-xs text-slate-600">
                @if($startDate && $endDate)
                    Periode: {{ date('d F Y', strtotime($startDate)) }} s/d {{ date('d F Y', strtotime($endDate)) }}
                @else
                    Periode: Keseluruhan Transaksi Berjalan (Tahun Buku {{ date('Y') }})
                @endif
            </p>
        </div>

        <!-- Ringkasan Mutasi (Summary Cards) -->
        <div class="grid grid-cols-3 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200 text-center text-xs">
            <div>
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Total Pemasukan</span>
                <span class="text-base font-black text-emerald-700 font-mono">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
            </div>
            <div>
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Total Pengeluaran</span>
                <span class="text-base font-black text-rose-600 font-mono">Rp {{ number_format($totalExpense, 0, ',', '.') }}</span>
            </div>
            <div>
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Saldo Akhir</span>
                <span class="text-base font-black font-mono {{ $balance >= 0 ? 'text-slate-900' : 'text-rose-600' }}">
                    Rp {{ number_format($balance, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <!-- Tabel Rincian Buku Kas -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border border-slate-300 border-collapse">
                <thead>
                    <tr class="bg-slate-100 text-slate-700 font-bold text-[11px] border-b border-slate-300">
                        <th class="py-2.5 px-3 border-r border-slate-300 w-12 text-center">No</th>
                        <th class="py-2.5 px-3 border-r border-slate-300 w-24">Tanggal</th>
                        <th class="py-2.5 px-3 border-r border-slate-300 w-32">Kode Transaksi</th>
                        <th class="py-2.5 px-3 border-r border-slate-300">Uraian / Keterangan</th>
                        <th class="py-2.5 px-3 border-r border-slate-300 text-right w-28">Pemasukan (Rp)</th>
                        <th class="py-2.5 px-3 text-right w-28">Pengeluaran (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($transactions as $index => $trx)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2 px-3 border-r border-slate-300 text-center">{{ $index + 1 }}</td>
                            <td class="py-2 px-3 border-r border-slate-300">{{ $trx->transaction_date->format('d/m/Y') }}</td>
                            <td class="py-2 px-3 border-r border-slate-300 font-mono text-[10px]">{{ $trx->transaction_code }}</td>
                            <td class="py-2 px-3 border-r border-slate-300">
                                <span class="font-bold text-slate-900">{{ $trx->title }}</span>
                                <span class="text-[10px] text-slate-500 block">Kategori: {{ $trx->category }}</span>
                            </td>
                            <td class="py-2 px-3 border-r border-slate-300 text-right font-mono text-emerald-800">
                                {{ $trx->isIncome() ? number_format($trx->amount, 0, ',', '.') : '-' }}
                            </td>
                            <td class="py-2 px-3 text-right font-mono text-rose-800">
                                {{ $trx->isExpense() ? number_format($trx->amount, 0, ',', '.') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400 italic">Tidak ada transaksi pada periode yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-slate-100 font-bold border-t-2 border-slate-300 text-slate-900">
                        <td colspan="4" class="py-2.5 px-3 border-r border-slate-300 text-right font-black uppercase text-[10px]">
                            Jumlah Total Transaksi:
                        </td>
                        <td class="py-2.5 px-3 border-r border-slate-300 text-right font-mono text-emerald-900">
                            Rp {{ number_format($totalIncome, 0, ',', '.') }}
                        </td>
                        <td class="py-2.5 px-3 text-right font-mono text-rose-900">
                            Rp {{ number_format($totalExpense, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr class="bg-slate-200/80 font-black text-slate-900">
                        <td colspan="4" class="py-2.5 px-3 border-r border-slate-300 text-right uppercase text-[11px]">
                            Saldo Kas Akhir:
                        </td>
                        <td colspan="2" class="py-2.5 px-3 text-right font-mono text-sm {{ $balance >= 0 ? 'text-slate-900' : 'text-rose-700' }}">
                            Rp {{ number_format($balance, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Kolom Tanda Tangan Resmi Pengurus -->
        <div class="pt-8 grid grid-cols-2 text-center text-xs text-slate-800">
            <div>
                <span>Mengetahui,</span><br>
                <strong>Ketua Umum UKM</strong>
                <div class="h-20"></div>
                <strong class="underline block">{{ $ukm->leader?->name ?? '....................................' }}</strong>
                <span class="text-[11px] text-slate-500">NIM: {{ $ukm->leader?->nip_nim ?? '........................' }}</span>
            </div>

            <div>
                <span>Tasikmalaya, {{ date('d F Y') }}</span><br>
                <strong>Bendahara Umum UKM</strong>
                <div class="h-20"></div>
                <strong class="underline block">{{ auth()->user()->name }}</strong>
                <span class="text-[11px] text-slate-500">NIM: {{ auth()->user()->nip_nim ?? '........................' }}</span>
            </div>
        </div>

    </div>

</body>
</html>

