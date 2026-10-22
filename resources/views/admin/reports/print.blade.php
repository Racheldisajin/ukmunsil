<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Eksekutif Kinerja UKM - Universitas Siliwangi</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900" rel="stylesheet" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        body { background: #f1f5f9; color: #0f172a; padding: 24px; font-size: 11px; line-height: 1.4; }
        .page { max-width: 960px; margin: 0 auto; background: #ffffff; padding: 36px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .kop-surat { display: flex; align-items: center; gap: 16px; border-bottom: 3px double #0f172a; padding-bottom: 14px; margin-bottom: 20px; }
        .kop-surat img { width: 68px; height: 68px; object-fit: contain; }
        .kop-text { flex: 1; text-align: center; }
        .kop-text h2 { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #334155; }
        .kop-text h1 { font-size: 15px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.5px; color: #064e3b; margin: 2px 0; }
        .kop-text p { font-size: 10px; color: #475569; }

        .doc-title { text-align: center; margin-bottom: 20px; }
        .doc-title h3 { font-size: 13px; font-weight: 900; text-transform: uppercase; text-decoration: underline; letter-spacing: 0.5px; }
        .doc-title span { font-size: 11px; font-weight: 600; color: #475569; }

        .summary-boxes { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 20px; }
        .s-box { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; }
        .s-box span { font-size: 9px; font-weight: 700; text-transform: uppercase; color: #64748b; display: block; }
        .s-box p { font-size: 13px; font-weight: 900; color: #0f172a; margin-top: 2px; }

        .report-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: 10px; }
        .report-table th, .report-table td { border: 1px solid #94a3b8; padding: 5px 6px; }
        .report-table th { background: #f1f5f9; font-weight: 800; text-align: left; text-transform: uppercase; font-size: 9px; color: #1e293b; }
        .report-table td.center { text-align: center; }
        .report-table td.right { text-align: right; }
        .report-table tr.total-row td { background: #e2e8f0; font-weight: 800; }

        .signatures { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 30px; text-align: center; font-size: 11px; page-break-inside: avoid; }
        .sign-box { display: flex; flex-direction: column; justify-content: space-between; height: 110px; }
        .sign-box .role { font-weight: 600; color: #334155; }
        .sign-box .name { font-weight: 800; text-decoration: underline; color: #0f172a; }
        .sign-box .id-num { font-size: 10px; color: #64748b; }

        .print-btn-bar { max-width: 960px; margin: 0 auto 16px auto; display: flex; justify-content: space-between; align-items: center; }
        .btn-print { background: #065f46; color: #ffffff; padding: 8px 18px; border-radius: 8px; font-weight: 700; font-size: 12px; border: none; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-back { background: #ffffff; color: #334155; padding: 8px 16px; border-radius: 8px; font-weight: 600; font-size: 12px; border: 1px solid #cbd5e1; text-decoration: none; }

        @media print {
            body { background: #ffffff; padding: 0; }
            .page { box-shadow: none; padding: 0; max-width: 100%; }
            .print-btn-bar { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="print-btn-bar">
        <a href="{{ route('admin.reports.index') }}" class="btn-back">&larr; Kembali ke Rekapitulasi</a>
        <button onclick="window.print()" class="btn-print">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak Dokumen Laporan (PDF)</span>
        </button>
    </div>

    <div class="page">
        <!-- KOP SURAT RESMI -->
        <div class="kop-surat">
            <img src="{{ asset('images/logo-unsil.png') }}" alt="Logo Universitas Siliwangi">
            <div class="kop-text">
                <h2>Kementerian Pendidikan Tinggi, Sains, dan Teknologi</h2>
                <h1>Universitas Siliwangi</h1>
                <h2>Biro Akademik, Kemahasiswaan, Perencanaan, dan Kerjasama</h2>
                <p>Jl. Siliwangi No. 24, Tasikmalaya, Jawa Barat 46115 | Laman: https://unsil.ac.id | Pos-el: kemahasiswaan@unsil.ac.id</p>
            </div>
        </div>

        <!-- JUDUL -->
        <div class="doc-title">
            <h3>Laporan Eksekutif Kinerja & Akuntabilitas Unit Kegiatan Mahasiswa (UKM)</h3>
            <span>Tahun Akademik / Periode Kepengurusan: {{ $activePeriod->name ?? '2025/2026' }}</span>
        </div>

        <!-- SUMMARY BOXES -->
        <div class="summary-boxes">
            <div class="s-box">
                <span>Total UKM Terdaftar</span>
                <p>{{ $ukms->count() }} Lembaga</p>
            </div>
            <div class="s-box">
                <span>UKM Aktif & Terpublikasi</span>
                <p>{{ $ukms->where('status', \App\Models\Ukm::STATUS_PUBLISHED)->count() }} Lembaga</p>
            </div>
            <div class="s-box">
                <span>Alokasi Bantuan Disetujui</span>
                <p>Rp {{ number_format($totalApprovedFunding, 0, ',', '.') }}</p>
            </div>
            <div class="s-box">
                <span>Realisasi LPJ Terverifikasi</span>
                <p>Rp {{ number_format($totalVerifiedReceipts, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- TABEL RINCIAN 33 UKM -->
        <table class="report-table">
            <thead>
                <tr>
                    <th style="width: 25px;" class="center">No</th>
                    <th>Nama UKM</th>
                    <th>Kategori</th>
                    <th>Ketua / Perwakilan</th>
                    <th>Dosen Pembimbing</th>
                    <th class="center" style="width: 45px;">Proker</th>
                    <th class="right" style="width: 90px;">Dana Cair (Rp)</th>
                    <th class="right" style="width: 90px;">LPJ Sah (Rp)</th>
                    <th class="center" style="width: 45px;">Serapan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ukms as $index => $u)
                    @php
                        $approvedSum = $u->fundingProposals->whereIn('status', ['approved_by_admin', 'completed'])->sum('amount_approved');
                        $verifiedSum = $u->fundingProposals->sum(fn ($p) => $p->receipts->where('status', 'verified')->sum('amount'));
                        $absorption = $approvedSum > 0 ? min(100, round(($verifiedSum / $approvedSum) * 100)) : 0;
                        $rep = $u->periodRepresentatives->first() ?? null;
                        $leaderName = $rep?->user->name ?? $u->leader?->name ?? '-';
                        $advisorName = $u->advisor?->name ?? 'Belum Ditugaskan';
                        $completedProker = $u->activities->where('status', 'completed')->count();
                    @endphp
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td style="font-weight: 700;">{{ $u->name }}</td>
                        <td>{{ $u->category->name ?? '-' }}</td>
                        <td>{{ $leaderName }}</td>
                        <td>{{ $advisorName }}</td>
                        <td class="center">{{ $completedProker }}</td>
                        <td class="right">{{ $approvedSum > 0 ? number_format($approvedSum, 0, ',', '.') : '-' }}</td>
                        <td class="right">{{ $verifiedSum > 0 ? number_format($verifiedSum, 0, ',', '.') : '-' }}</td>
                        <td class="center">{{ $approvedSum > 0 ? $absorption . '%' : '-' }}</td>
                    </tr>
                @endforeach

                <tr class="total-row">
                    <td colspan="6" class="right">TOTAL REKAPITULASI KAMPUS:</td>
                    <td class="right">Rp {{ number_format($totalApprovedFunding, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($totalVerifiedReceipts, 0, ',', '.') }}</td>
                    <td class="center">
                        {{ $totalApprovedFunding > 0 ? round(($totalVerifiedReceipts / $totalApprovedFunding) * 100) . '%' : '-' }}
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- PENGESAHAN LAPORAN -->
        <p style="text-align: right; margin-bottom: 12px; font-size: 11px;">Tasikmalaya, {{ now()->translatedFormat('d F Y') }}</p>

        <div class="signatures">
            <div class="sign-box">
                <div class="role">
                    Mengetahui,<br>
                    Koordinator Pokja Kemahasiswaan & Alumni
                </div>
                <div>
                    <p class="name">Administrator Kemahasiswaan</p>
                    <p class="id-num">NIP. 198501012010121001</p>
                </div>
            </div>

            <div class="sign-box">
                <div class="role">
                    Menyetujui,<br>
                    Wakil Rektor Bidang Kemahasiswaan dan Alumni
                </div>
                <div>
                    <p class="name">Prof. Dr. H. Dedi Kusmayadi, M.Si.</p>
                    <p class="id-num">NIP. 196803121993031002</p>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
