<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Acara Dana Bantuan UKM - {{ $proposal->ukm->name }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900" rel="stylesheet" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        body { background: #f1f5f9; color: #0f172a; padding: 24px; font-size: 12px; line-height: 1.5; }
        .page { max-width: 840px; margin: 0 auto; background: #ffffff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .kop-surat { display: flex; align-items: center; gap: 16px; border-bottom: 3px double #0f172a; padding-bottom: 16px; margin-bottom: 24px; }
        .kop-surat img { width: 72px; height: 72px; object-fit: contain; }
        .kop-text { flex: 1; text-align: center; }
        .kop-text h2 { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #334155; }
        .kop-text h1 { font-size: 16px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.5px; color: #064e3b; margin: 2px 0; }
        .kop-text p { font-size: 10px; color: #475569; }
        
        .doc-title { text-align: center; margin-bottom: 24px; }
        .doc-title h3 { font-size: 14px; font-weight: 900; text-transform: uppercase; text-decoration: underline; letter-spacing: 0.5px; }
        .doc-title span { font-size: 11px; font-weight: 600; color: #64748b; }

        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 11px; }
        .meta-table td { padding: 4px 6px; vertical-align: top; }
        .meta-table td.label { width: 180px; font-weight: 600; color: #475569; }
        .meta-table td.colon { width: 12px; text-align: center; font-weight: 600; }
        .meta-table td.value { font-weight: 700; color: #0f172a; }

        .receipts-table { width: 100%; border-collapse: collapse; margin-top: 12px; margin-bottom: 20px; font-size: 11px; }
        .receipts-table th, .receipts-table td { border: 1px solid #cbd5e1; padding: 6px 8px; }
        .receipts-table th { background: #f8fafc; font-weight: 700; text-align: left; text-transform: uppercase; font-size: 10px; color: #334155; }
        .receipts-table td.amount { text-align: right; font-weight: 600; }
        .receipts-table tr.total-row td { background: #f1f5f9; font-weight: 800; }

        .signatures { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-top: 36px; text-align: center; font-size: 11px; }
        .sign-box { display: flex; flex-direction: column; justify-content: space-between; height: 130px; }
        .sign-box .role { font-weight: 600; color: #475569; line-height: 1.3; }
        .sign-box .name { font-weight: 800; text-decoration: underline; color: #0f172a; }
        .sign-box .id-num { font-size: 10px; color: #64748b; }

        .print-btn-bar { max-width: 840px; margin: 0 auto 16px auto; display: flex; justify-content: space-between; align-items: center; }
        .btn-print { background: #065f46; color: #ffffff; padding: 8px 18px; border-radius: 8px; font-weight: 700; font-size: 12px; border: none; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-print:hover { background: #047857; }
        .btn-back { background: #ffffff; color: #334155; padding: 8px 16px; border-radius: 8px; font-weight: 600; font-size: 12px; border: 1px solid #cbd5e1; text-decoration: none; }

        @media print {
            body { background: #ffffff; padding: 0; }
            .page { box-shadow: none; padding: 0; }
            .print-btn-bar { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="print-btn-bar">
        <a href="{{ route('admin.funding.show', $proposal) }}" class="btn-back">&larr; Kembali ke Detail Pengajuan</a>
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
                <h2>Biro Akademik, Kemahasiswaan, Perencanaan, dan Kerjasama</h2>
                <p>Jl. Siliwangi No. 24, Tasikmalaya, Jawa Barat 46115 | Laman: https://unsil.ac.id | Pos-el: kemahasiswaan@unsil.ac.id</p>
            </div>
        </div>

        <!-- JUDUL SURAT -->
        <div class="doc-title">
            <h3>Berita Acara Penetapan Dan Pertanggungjawaban Dana Bantuan UKM</h3>
            <span>Nomor: BA-DANA/UNSIL/BKM/{{ $proposal->period->start_year ?? date('Y') }}/{{ str_pad($proposal->id, 4, '0', STR_PAD_LEFT) }}</span>
        </div>

        <!-- IDENTITAS -->
        <table class="meta-table">
            <tr>
                <td class="label">Unit Kegiatan Mahasiswa</td>
                <td class="colon">:</td>
                <td class="value">{{ $proposal->ukm->name }} ({{ $proposal->ukm->category->name ?? 'Umum' }})</td>
            </tr>
            <tr>
                <td class="label">Periode Kepengurusan</td>
                <td class="colon">:</td>
                <td class="value">{{ $proposal->period->name ?? 'Tahun Berjalan' }}</td>
            </tr>
            <tr>
                <td class="label">Nama Kegiatan / Usulan</td>
                <td class="colon">:</td>
                <td class="value">{{ $proposal->title }}</td>
            </tr>
            <tr>
                <td class="label">Ketua / Perwakilan Pengusul</td>
                <td class="colon">:</td>
                <td class="value">{{ $proposal->user->name ?? $proposal->ukm->leader->name }} (NIM: {{ $proposal->user->nip_nim ?? '-' }})</td>
            </tr>
            <tr>
                <td class="label">Dosen Pembimbing UKM</td>
                <td class="colon">:</td>
                <td class="value">{{ $proposal->ukm->advisor->name ?? 'Belum Ditugaskan' }} (NIP: {{ $proposal->ukm->advisor->nip_nim ?? '-' }})</td>
            </tr>
            <tr>
                <td class="label">Nominal Dana Disetujui</td>
                <td class="colon">:</td>
                <td class="value">Rp {{ number_format($proposal->amount_approved ?? $proposal->amount_requested, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Penetapan & Pencairan</td>
                <td class="colon">:</td>
                <td class="value">{{ $proposal->approved_by_admin_at ? $proposal->approved_by_admin_at->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}</td>
            </tr>
        </table>

        <!-- DESKRIPSI RINGKAS -->
        <div style="margin-bottom: 16px; padding: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 11px;">
            <strong>Catatan & Disposisi Administrasi:</strong><br>
            {{ $proposal->admin_notes ?? 'Dana bantuan dialokasikan untuk pelaksanaan kegiatan mahasiswa sesuai dengan proposal yang disetujui. Bukti pengeluaran sah diverifikasi di bawah ini.' }}
        </div>

        <!-- TABEL RINCIAN KUITANSI SAH -->
        <h4 style="font-size: 11px; font-weight: 800; text-transform: uppercase; margin-bottom: 6px; color: #1e293b;">
            Rincian Bukti Kuitansi & Pengeluaran Terverifikasi (LPJ)
        </h4>

        @php
            $verifiedReceipts = $proposal->receipts->where('status', 'verified');
            $totalSah = $verifiedReceipts->sum('amount');
            $approved = $proposal->amount_approved ?? 0;
            $sisa = max(0, $approved - $totalSah);
        @endphp

        <table class="receipts-table">
            <thead>
                <tr>
                    <th style="width: 35px; text-align: center;">No.</th>
                    <th style="width: 90px;">Tanggal</th>
                    <th>Keperluan / Uraian Pengeluaran</th>
                    <th style="width: 120px; text-align: right;">Nominal (Rp)</th>
                    <th style="width: 90px; text-align: center;">Status Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($verifiedReceipts as $index => $r)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $r->receipt_date->format('d/m/Y') }}</td>
                        <td>{{ $r->title }}</td>
                        <td class="amount">Rp {{ number_format($r->amount, 0, ',', '.') }}</td>
                        <td style="text-align: center; color: #065f46; font-weight: 700;">SAH</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #64748b; padding: 12px;">
                            Belum ada bukti kuitansi yang diverifikasi sah.
                        </td>
                    </tr>
                @endforelse

                <tr class="total-row">
                    <td colspan="3" style="text-align: right;">TOTAL PENGELUARAN SAH (LPJ):</td>
                    <td class="amount" style="color: #065f46;">Rp {{ number_format($totalSah, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
                <tr class="total-row">
                    <td colspan="3" style="text-align: right;">ALOKASI DANA BANTUAN DISETUJUI:</td>
                    <td class="amount">Rp {{ number_format($approved, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
                @if($sisa > 0)
                    <tr class="total-row">
                        <td colspan="3" style="text-align: right;">SISA DANA BELUM TERSERAP:</td>
                        <td class="amount" style="color: #b45309;">Rp {{ number_format($sisa, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                @endif
            </tbody>
        </table>

        <!-- LEMBAR TANDA TANGAN RESMI EMPAT PIHAK (MAHASISWA, PEMBINA, KATIM, WR 3) -->
        <p style="text-align: right; margin-bottom: 8px; font-size: 11px;">Tasikmalaya, {{ now()->translatedFormat('d F Y') }}</p>

        <div class="signatures" style="grid-template-columns: repeat(4, 1fr); gap: 12px; font-size: 10px;">
            <div class="sign-box">
                <div class="role">
                    Ketua / Pengusul<br>
                    <strong>{{ $proposal->ukm->name }}</strong>
                </div>
                <div>
                    <p class="name">{{ $proposal->user->name ?? $proposal->ukm->leader->name }}</p>
                    <p class="id-num">NIM. {{ $proposal->user->nip_nim ?? '....................' }}</p>
                </div>
            </div>

            <div class="sign-box">
                <div class="role">
                    Menyetujui,<br>
                    Dosen Pembina UKM
                </div>
                <div>
                    <p class="name">{{ $proposal->ukm->advisor->name ?? '............................................' }}</p>
                    <p class="id-num">NIP. {{ $proposal->ukm->advisor->nip_nim ?? '....................' }}</p>
                </div>
            </div>

            <div class="sign-box">
                <div class="role">
                    Evaluasi Anggaran,<br>
                    Ketua Kemahasiswaan
                </div>
                <div>
                    <p class="name">Ketua Tim Kemahasiswaan</p>
                    <p class="id-num">NIP. 198501012010121001</p>
                </div>
            </div>

            <div class="sign-box">
                <div class="role">
                    Mengesahkan Disposisi,<br>
                    Wakil Rektor 3
                </div>
                <div>
                    <p class="name">Dr. H. Wakil Rektor III, M.Si.</p>
                    <p class="id-num">NIP. 197103151998021001</p>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
