<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Realisasi Anggaran & LPJ Akhir Tahun - Universitas Siliwangi</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900" rel="stylesheet" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        body { background: #f1f5f9; color: #0f172a; padding: 24px; font-size: 11px; line-height: 1.4; }
        .page { max-width: 1040px; margin: 0 auto; background: #ffffff; padding: 36px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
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

        .signatures { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-top: 32px; text-align: center; font-size: 10px; page-break-inside: avoid; }
        .sign-box { display: flex; flex-direction: column; justify-content: space-between; height: 125px; border: 1px solid #e2e8f0; padding: 10px; border-radius: 8px; background: #fafafa; }
        .sign-box .role { font-weight: 700; color: #334155; line-height: 1.3; }
        .sign-box .name { font-weight: 800; text-decoration: underline; color: #0f172a; }
        .sign-box .id-num { font-size: 9px; color: #64748b; }

        .print-btn-bar { max-width: 1040px; margin: 0 auto 16px auto; display: flex; justify-content: space-between; align-items: center; }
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
        <a href="{{ route('admin.reports.realization') }}" class="btn-back">&larr; Kembali ke Rekapitulasi Realisasi</a>
        <button onclick="window.print()" class="btn-print">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak Dokumen Resmi (PDF)</span>
        </button>
    </div>

    <div class="page">
        <!-- KOP SURAT RESMI -->
        <div class="kop-surat">
            <img src="{{ asset('images/logo-unsil.png') }}" alt="Logo Universitas Siliwangi">
            <div class="kop-text">
                <h2>Kementerian Pendidikan Tinggi, Sains, dan Teknologi</h2>
                <h1>Universitas Siliwangi</h1>
                <h2>Biro Akademik, Kemahasiswaan, Perencanaan, dan Keuangan</h2>
                <p>Jl. Siliwangi No. 24, Tasikmalaya, Jawa Barat 46115 | Laman: https://unsil.ac.id | Pos-el: kemahasiswaan@unsil.ac.id</p>
            </div>
        </div>

        <!-- JUDUL DOKUMEN -->
        <div class="doc-title">
            <h3>BERITA ACARA REKAPITULASI REALISASI ANGGARAN & LPJ KEGIATAN KEMAHASISWAAN AKHIR TAHUN</h3>
            <span>Tahun Anggaran / Periode: {{ $activePeriod->name ?? '2026/2027' }}</span>
        </div>

        <!-- SUMMARY FINANCIAL BOXES -->
        <div class="summary-boxes">
            <div class="s-box">
                <span>Total Usulan RAB Diajukan</span>
                <p>Rp {{ number_format($totalRequested, 0, ',', '.') }}</p>
            </div>
            <div class="s-box">
                <span>Plafon Disetujui Operator</span>
                <p>Rp {{ number_format($totalApproved, 0, ',', '.') }}</p>
            </div>
            <div class="s-box">
                <span>Realisasi Belanja Aktual (LPJ)</span>
                <p>Rp {{ number_format($totalRealized, 0, ',', '.') }}</p>
            </div>
            <div class="s-box">
                <span>Sisa / Efisiensi Anggaran</span>
                <p>Rp {{ number_format($totalRemaining, 0, ',', '.') }} ({{ $absorptionRate }}%)</p>
            </div>
        </div>

        <!-- TABEL RINCIAN REALISASI -->
        <table class="report-table">
            <thead>
                <tr>
                    <th style="width: 25px;" class="center">No</th>
                    <th>Nama UKM & Kegiatan Proker</th>
                    <th style="width: 110px;">Kategori Proker</th>
                    <th style="width: 100px;" class="right">RAB Diajukan</th>
                    <th style="width: 100px;" class="right">Disetujui Operator</th>
                    <th style="width: 100px;" class="right">Realisasi LPJ</th>
                    <th style="width: 90px;" class="right">Sisa/Efisiensi</th>
                    <th style="width: 50px;" class="center">Serapan</th>
                    <th style="width: 80px;" class="center">Status LPJ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proposals as $idx => $prop)
                    @php
                        $appr = $prop->amount_approved ?? 0;
                        $real = $prop->effective_realized_amount;
                        $diff = $prop->difference_amount;
                        $serapan = $appr > 0 ? round(($real / $appr) * 100) : 0;
                        $catName = match($prop->activity?->category) {
                            'lomba' => 'Lomba',
                            'pelatihan' => 'Pelatihan',
                            'pelaksanaan_lomba' => 'Penyelenggara',
                            default => 'Lainnya',
                        };
                    @endphp
                    <tr>
                        <td class="center">{{ $idx + 1 }}</td>
                        <td>
                            <strong>{{ $prop->ukm->name }}</strong><br>
                            <span style="color: #475569;">{{ $prop->title }}</span>
                        </td>
                        <td>{{ $catName }}</td>
                        <td class="right">Rp {{ number_format($prop->amount_requested, 0, ',', '.') }}</td>
                        <td class="right">Rp {{ number_format($appr, 0, ',', '.') }}</td>
                        <td class="right">Rp {{ number_format($real, 0, ',', '.') }}</td>
                        <td class="right">Rp {{ number_format($diff, 0, ',', '.') }}</td>
                        <td class="center">{{ $serapan }}%</td>
                        <td class="center">
                            @if($prop->lpj_status === 'verified')
                                <span style="color: #065f46; font-weight: 700;">SAH</span>
                            @elseif($prop->lpj_status === 'pending')
                                <span style="color: #b45309; font-weight: 700;">Menunggu</span>
                            @else
                                <span style="color: #64748b;">Belum</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="center" style="padding: 18px; color: #64748b; font-style: italic;">
                            Belum ada data usulan dan realisasi anggaran pada periode ini.
                        </td>
                    </tr>
                @endforelse

                <tr class="total-row">
                    <td colspan="3" class="right">TOTAL REKAPITULASI AKHIR TAHUN:</td>
                    <td class="right">Rp {{ number_format($totalRequested, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($totalApproved, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($totalRealized, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($totalRemaining, 0, ',', '.') }}</td>
                    <td class="center">{{ $absorptionRate }}%</td>
                    <td class="center">-</td>
                </tr>
            </tbody>
        </table>

        <!-- PENGESAHAN DOKUMEN BERTINGKAT (4 ROLES UNIVERSITAS) -->
        <p style="text-align: right; margin-bottom: 12px; font-size: 11px;">Tasikmalaya, {{ now()->translatedFormat('d F Y') }}</p>

        <div class="signatures">
            <!-- 1. Operator Kemahasiswaan -->
            <div class="sign-box">
                <div class="role">
                    Diverifikasi oleh,<br>
                    <strong>Operator Kemahasiswaan</strong>
                </div>
                <div>
                    <p class="name">Rizal Firmansyah, S.Kom.</p>
                    <p class="id-num">NIP. 199008152019031008</p>
                </div>
            </div>

            <!-- 2. Bendahara Universitas -->
            <div class="sign-box">
                <div class="role">
                    Diperiksa oleh,<br>
                    <strong>Bendahara Universitas</strong>
                </div>
                <div>
                    <p class="name">Hj. Siti Rohmah, S.E., M.M.</p>
                    <p class="id-num">NIP. 198205102008122003</p>
                </div>
            </div>

            <!-- 3. Katim Kemahasiswaan Univ -->
            <div class="sign-box">
                <div class="role">
                    Disetujui oleh,<br>
                    <strong>Ketua Tim Kemahasiswaan</strong>
                </div>
                <div>
                    <p class="name">Dr. H. Asep Suryana, M.Pd.</p>
                    <p class="id-num">NIP. 197406122001121002</p>
                </div>
            </div>

            <!-- 4. Wakil Rektor 3 -->
            <div class="sign-box">
                <div class="role">
                    Mengetahui,<br>
                    <strong>Wakil Rektor Bidang Kemahasiswaan (WR 3)</strong>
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
