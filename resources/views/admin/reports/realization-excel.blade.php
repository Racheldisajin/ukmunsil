<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <!--[if gte mso 9]>
    @verbatim
    <xml>
        <x:ExcelWorkbook>
            <x:ExcelWorksheets>
                <x:ExcelWorksheet>
                    <x:Name>Realisasi Anggaran Ormawa</x:Name>
                    <x:WorksheetOptions>
                        <x:DisplayGridlines/>
                    </x:WorksheetOptions>
                </x:ExcelWorksheet>
            </x:ExcelWorksheets>
        </x:ExcelWorkbook>
    </xml>
    @endverbatim
    <![endif]-->
    <style>
        body, table {
            font-family: Calibri, 'Segoe UI', Arial, sans-serif;
            font-size: 11pt;
            color: #1e293b;
        }
        .title-main {
            font-size: 16pt;
            font-weight: bold;
            color: #065f46;
            text-align: center;
        }
        .title-sub {
            font-size: 12pt;
            font-weight: bold;
            color: #334155;
            text-align: center;
        }
        .title-meta {
            font-size: 10pt;
            color: #64748b;
            text-align: center;
            font-style: italic;
        }
        .table-border {
            border-collapse: collapse;
            width: 100%;
        }
        .table-border th {
            background-color: #065f46;
            color: #ffffff;
            font-weight: bold;
            border: 1px solid #0f766e;
            padding: 8px 10px;
            text-align: center;
            vertical-align: middle;
        }
        .table-border td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            vertical-align: middle;
        }
        .kpi-table {
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .kpi-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: bold;
            border: 1px solid #cbd5e1;
            padding: 6px 10px;
            text-align: left;
        }
        .kpi-table td {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            padding: 6px 10px;
        }
        .num {
            text-align: right;
            mso-number-format: "\#\,\#\#0";
        }
        .pct {
            text-align: right;
            mso-number-format: "0\.0%";
        }
        .center {
            text-align: center;
        }
        .bold {
            font-weight: bold;
        }
        .total-row td {
            background-color: #e2e8f0;
            font-weight: bold;
            border-top: 2px solid #065f46;
            border-bottom: 2px solid #065f46;
        }
        .zebra-even {
            background-color: #f8fafc;
        }
        .badge-verified {
            color: #065f46;
            font-weight: bold;
        }
        .badge-pending {
            color: #b45309;
            font-weight: bold;
        }
        .badge-unsubmitted {
            color: #64748b;
            font-style: italic;
        }
    </style>
</head>
<body>

    <!-- Header Dokumen Naskah Dinas -->
    <table style="width: 100%; margin-bottom: 15px;">
        <tr>
            <td colspan="15" class="title-main">REKAPITULASI REALISASI ANGGARAN & LPJ ORMAWA / UKM</td>
        </tr>
        <tr>
            <td colspan="15" class="title-sub">UNIVERSITAS SILIWANGI — BIRO KEMAHASISWAAN & KEUANGAN</td>
        </tr>
        <tr>
            <td colspan="15" class="title-meta">
                Tahun Anggaran / Periode: {{ $activePeriod?->name ?? 'Semua Periode' }} &bull;
                Tanggal Ekspor: {{ now()->translatedFormat('d F Y H:i:s') }} WIB &bull;
                Pengekspor: {{ auth()->user()?->name ?? 'Bendahara Universitas' }}
            </td>
        </tr>
        <tr>
            <td colspan="15" class="title-meta">
                Filter Kategori: {{ $selectedCategory ? ucwords(str_replace('_', ' ', $selectedCategory)) : 'Semua Kategori Proker' }} &bull;
                Filter UKM: {{ $selectedUkmId ? ($proposals->first()?->ukm?->name ?? 'UKM Terpilih') : 'Semua Lembaga UKM' }}
            </td>
        </tr>
    </table>

    <br />

    <!-- Tabel Ringkasan Eksekutif Anggaran -->
    <table class="kpi-table" style="width: 100%;">
        <tr>
            <th colspan="2" style="background-color: #065f46; color: #ffffff; text-align: center; font-size: 12pt;">
                RINGKASAN EKSEKUTIF REALISASI ANGGARAN
            </th>
            <th colspan="2" style="background-color: #065f46; color: #ffffff; text-align: center; font-size: 12pt;">
                STATUS KEPATUHAN LPJ
            </th>
        </tr>
        <tr>
            <th style="width: 30%;">Total Pagu Diajukan (RAB)</th>
            <td class="num bold" style="width: 20%;">Rp {{ number_format($totalRequested, 0, ',', '.') }}</td>
            <th style="width: 30%;">Total Usulan Program Kerja</th>
            <td class="bold center" style="width: 20%;">{{ $proposals->count() }} Usulan</td>
        </tr>
        <tr>
            <th>Total Pagu Disetujui WR 3</th>
            <td class="num bold" style="color: #065f46;">Rp {{ number_format($totalApproved, 0, ',', '.') }}</td>
            <th>LPJ Sah &amp; Terverifikasi</th>
            <td class="bold center badge-verified">{{ $lpjVerifiedCount }} Usulan</td>
        </tr>
        <tr>
            <th>Total Realisasi Belanja LPJ</th>
            <td class="num bold" style="color: #0f766e;">Rp {{ number_format($totalRealized, 0, ',', '.') }}</td>
            <th>LPJ Menunggu Verifikasi</th>
            <td class="bold center badge-pending">{{ $lpjPendingCount }} Usulan</td>
        </tr>
        <tr>
            <th>Total Sisa Anggaran (Efisiensi)</th>
            <td class="num bold">Rp {{ number_format($totalRemaining, 0, ',', '.') }}</td>
            <th>Belum Mengunggah LPJ</th>
            <td class="bold center badge-unsubmitted">{{ $lpjUnsubmittedCount }} Usulan</td>
        </tr>
        <tr>
            <th style="background-color: #ecfdf5; color: #065f46;">Tingkat Penyerapan Anggaran (%)</th>
            <td class="num bold" style="background-color: #ecfdf5; color: #065f46; font-size: 12pt;">{{ $absorptionRate }}%</td>
            <th style="background-color: #ecfdf5;">Keterangan Audit</th>
            <td style="background-color: #ecfdf5; font-size: 10pt;">
                @if($absorptionRate >= 80)
                    Penyerapan Sangat Efektif (Optimal)
                @elseif($absorptionRate >= 50)
                    Penyerapan Sedang (Realisasi Berjalan)
                @else
                    Penyerapan Rendah (Menunggu LPJ)
                @endif
            </td>
        </tr>
    </table>

    <br />

    <!-- Tabel Rincian Data Per Program Kerja -->
    <table class="table-border">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th style="width: 200px;">Lembaga UKM</th>
                <th style="width: 240px;">Judul Program Kerja / Kegiatan</th>
                <th style="width: 140px;">Kategori Proker</th>
                <th style="width: 150px;">PIC Pengusul</th>
                <th style="width: 100px;">Jadwal Pelaksanaan</th>
                <th style="width: 130px;">Pagu Diajukan (Rp)</th>
                <th style="width: 130px;">Pagu Disetujui (Rp)</th>
                <th style="width: 130px;">Realisasi Belanja (Rp)</th>
                <th style="width: 130px;">Sisa Anggaran (Rp)</th>
                <th style="width: 90px;">Serapan (%)</th>
                <th style="width: 160px;">Status Usulan</th>
                <th style="width: 160px;">Status LPJ</th>
                <th style="width: 120px;">Tgl Verifikasi LPJ</th>
                <th style="width: 150px;">Verifikator LPJ</th>
            </tr>
        </thead>
        <tbody>
            @forelse($proposals as $idx => $prop)
                @php
                    $appr = $prop->amount_approved ?? 0;
                    $real = $prop->effective_realized_amount;
                    $diff = max(0, $appr - $real);
                    $rate = $appr > 0 ? round(($real / $appr) * 100, 1) : 0;
                    $catLabel = $prop->activity ? ($prop->activity->category_badge['label'] ?? ucfirst($prop->activity->category)) : 'Umum';
                    $rowClass = ($idx % 2 === 1) ? 'zebra-even' : '';
                @endphp
                <tr class="{{ $rowClass }}">
                    <td class="center">{{ $idx + 1 }}</td>
                    <td class="bold">{{ $prop->ukm->name }}</td>
                    <td>{{ $prop->title }}</td>
                    <td class="center">{{ $catLabel }}</td>
                    <td>{{ $prop->user?->name ?? '-' }}</td>
                    <td class="center">{{ $prop->activity?->event_date ? $prop->activity->event_date->format('d/m/Y') : 'Tentatif' }}</td>
                    <td class="num">{{ $prop->amount_requested }}</td>
                    <td class="num bold">{{ $appr }}</td>
                    <td class="num bold" style="color: #065f46;">{{ $real }}</td>
                    <td class="num">{{ $diff }}</td>
                    <td class="num bold">{{ $rate }}%</td>
                    <td class="center">{{ $prop->status_badge['label'] ?? $prop->status }}</td>
                    <td class="center">
                        @if($prop->lpj_status === \App\Models\FundingProposal::LPJ_STATUS_VERIFIED)
                            <span class="badge-verified">✓ LPJ Terverifikasi</span>
                        @elseif($prop->lpj_status === \App\Models\FundingProposal::LPJ_STATUS_PENDING)
                            <span class="badge-pending">Menunggu Audit</span>
                        @else
                            <span class="badge-unsubmitted">Belum Upload</span>
                        @endif
                    </td>
                    <td class="center">{{ $prop->lpj_verified_at ? $prop->lpj_verified_at->format('d/m/Y H:i') : '-' }}</td>
                    <td>{{ $prop->lpjVerifier?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="15" class="center" style="padding: 20px; font-style: italic; color: #94a3b8;">
                        Tidak ada data usulan RAB dan kegiatan yang sesuai dengan filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="6" class="center bold">TOTAL KESELURUHAN</td>
                <td class="num bold">{{ $totalRequested }}</td>
                <td class="num bold">{{ $totalApproved }}</td>
                <td class="num bold">{{ $totalRealized }}</td>
                <td class="num bold">{{ $totalRemaining }}</td>
                <td class="num bold">{{ $absorptionRate }}%</td>
                <td colspan="4" class="center bold">
                    {{ $proposals->count() }} Kegiatan ({{ $lpjVerifiedCount }} LPJ Sah)
                </td>
            </tr>
        </tfoot>
    </table>

    <br /><br />

    <!-- Blok Pengesahan Resmi -->
    <table style="width: 100%; border: none;">
        <tr>
            <td colspan="7" style="text-align: center; border: none; width: 50%;">
                Mengetahui,<br />
                <strong>Bendahara Universitas</strong><br />
                (PIC Pelaporan &amp; Realisasi Ormawa)
                <br /><br /><br /><br />
                <strong><u>{{ auth()->user()->isBendahara() ? auth()->user()->name : 'Dra. Hj. Nunung Rohimah, M.M.' }}</u></strong><br />
                NIP. {{ auth()->user()->isBendahara() ? (auth()->user()->nip_nim ?? '197103141998022001') : '197103141998022001' }}
            </td>
            <td colspan="8" style="text-align: center; border: none; width: 50%;">
                Tasikmalaya, {{ now()->translatedFormat('d F Y') }}<br />
                Mengesahkan,<br />
                <strong>Wakil Rektor Bidang Kemahasiswaan &amp; Alumni</strong><br />
                (Wakil Rektorat 3)
                <br /><br /><br /><br />
                <strong><u>{{ auth()->user()->isWr3() ? auth()->user()->name : 'Prof. Dr. Ir. H. Asep Hidayat, M.Si.' }}</u></strong><br />
                NIP. {{ auth()->user()->isWr3() ? (auth()->user()->nip_nim ?? '196805121994031002') : '196805121994031002' }}
            </td>
        </tr>
    </table>

</body>
</html>
