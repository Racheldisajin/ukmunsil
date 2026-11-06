<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Permohonan Izin Kegiatan - {{ $permit->reference_letter_number ?: $permit->title }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Times New Roman", Times, serif;
        }

        body {
            background-color: #f1f5f9;
            color: #000000;
            padding: 25px 0;
            font-size: 12pt;
            line-height: 1.25;
        }

        .no-print {
            width: 210mm;
            max-width: 100%;
            margin: 0 auto 20px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            padding: 0 5px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-primary {
            background: #0d9488;
            color: #ffffff;
            border: none;
        }

        .btn-primary:hover {
            background: #0f766e;
        }

        .btn-secondary {
            background: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
        }

        .btn-secondary:hover {
            background: #f8fafc;
        }

        /* True A4 Paper Dimension (210mm x 297mm, Margins: Top 15mm, Bottom 20mm, Left 20mm, Right 20mm) */
        .page {
            width: 210mm;
            height: 297mm;
            min-height: 297mm;
            max-height: 297mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 15mm 20mm 20mm 20mm;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: relative;
            box-sizing: border-box;
            overflow: hidden;
            font-size: 12pt;
            line-height: 1.25;
        }

        /* Kop Surat Resmi Ormawa (Logo Unsil di Kiri, Logo UKM di Kanan) */
        .kop-container {
            position: relative;
            width: 170mm; /* Selebar area teks 17 cm */
            margin-bottom: 12px;
        }

        .kop-logo,
        .kop-logo-left {
            position: absolute;
            left: 0; /* Rata margin kiri (offset ≈ 0 cm) */
            top: 1.3mm; /* ±0,13 cm di bawah awal paragraf pertama */
            width: 30mm; /* 3 × 3 cm (rasio dikunci) */
            height: 30mm;
            object-fit: contain;
            pointer-events: none;
            z-index: 10;
        }

        .kop-logo-right {
            position: absolute;
            right: 0; /* Rata margin kanan */
            top: 1.3mm; /* ±0,13 cm di bawah awal paragraf pertama */
            width: 30mm; /* 3 × 3 cm (rasio dikunci) */
            height: 30mm;
            object-fit: contain;
            pointer-events: none;
            z-index: 10;
        }

        .kop-content {
            margin: 0;
            padding: 0 24mm; /* Ruang simetris agar teks rata tengah sempurna di antara kedua logo */
            text-align: center; /* Rata tengah (center) */
            color: #000000;
            font-family: "Times New Roman", Times, serif;
            letter-spacing: normal;
        }

        .kop-p {
            margin: 0;
            padding: 0;
            line-height: 1.15; /* Spasi Single */
            font-family: "Times New Roman", Times, serif;
            color: #000000;
        }

        .kop-line-1,
        .kop-line-2 {
            font-size: 16pt;
            font-weight: normal;
        }

        .kop-line-3 {
            font-size: 14pt;
            font-weight: normal;
        }

        .kop-line-ormawa {
            font-size: 14pt;
            font-weight: normal;
        }

        .kop-line-4,
        .kop-line-5,
        .kop-line-6,
        .kop-line-7 {
            font-size: 12pt;
            font-weight: normal;
        }

        .kop-line-7 a {
            color: #000000;
            text-decoration: none;
        }

        /* Garis Pemisah Kop: Panjang 17 cm, tebal 2.75 pt solid, 5 pt di bawah baris */
        .kop-divider-p {
            margin: 0;
            padding-top: 5pt;
            width: 170mm;
        }

        .kop-divider-line {
            width: 170mm;
            border-bottom: 2.75pt solid #000000;
            height: 0;
            margin: 0;
        }

        /* Meta Header Surat */
        .letter-meta-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 10pt;
            line-height: 1.25;
        }

        .meta-left table {
            border-collapse: collapse;
            font-size: 10pt;
            line-height: 1.25;
        }

        .meta-left td {
            padding: 1px 0;
            vertical-align: top;
        }

        .meta-right {
            text-align: right;
            font-size: 10pt;
            line-height: 1.25;
            white-space: nowrap;
        }

        /* Yth */
        .letter-recipient {
            margin-bottom: 12px;
            font-size: 10pt;
            line-height: 1.25;
        }

        /* Isi */
        .letter-body {
            text-align: justify;
            margin-bottom: 14px;
            font-size: 10.5pt;
            line-height: 1.25;
        }

        .letter-body p {
            margin-bottom: 8px;
            text-indent: 0;
        }

        .letter-body p.no-indent {
            text-indent: 0;
        }

        .schedule-table {
            width: 100%;
            margin: 8px 0;
            border-collapse: collapse;
            font-size: 10pt;
            line-height: 1.25;
        }

        .schedule-table td {
            padding: 1.5px 0;
            vertical-align: top;
        }

        .schedule-table td.colon {
            width: 15px;
            text-align: center;
        }

        /* Tanda Tangan */
        .signature-grid {
            margin-top: 15px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            font-size: 10pt;
            line-height: 1.2;
            text-align: center;
        }

        .sig-block {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .sig-space {
            height: 72px;
            min-height: 72px;
            line-height: 18px;
        }

        .sig-name {
            font-weight: 700;
            text-decoration: underline;
        }

        .sig-nim {
            font-weight: 700;
        }

        /* BLU Emblem (Bottom Right of A4 Page Footer) */
        .blu-footer {
            position: absolute;
            right: 20mm;
            bottom: 10mm;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .blu-footer img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            display: block;
        }

        @media print {
            html, body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 210mm !important;
                height: 297mm !important;
            }

            .no-print {
                display: none !important;
            }

            .page {
                width: 210mm !important;
                height: 297mm !important;
                min-height: 297mm !important;
                max-height: 297mm !important;
                border: none !important;
                box-shadow: none !important;
                padding: 15mm 20mm 20mm 20mm !important;
                margin: 0 !important;
                overflow: hidden !important;
                page-break-after: avoid !important;
                page-break-inside: avoid !important;
            }

            .blu-footer {
                position: absolute !important;
                right: 20mm !important;
                bottom: 10mm !important;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="{{ route('mahasiswa.permits.show', $permit->id) }}" class="btn btn-secondary">
            &larr; Kembali ke Rincian Pengajuan
        </a>
        <div style="display: flex; gap: 10px;">
            <button onclick="window.print()" class="btn btn-primary">
                Cetak Surat Permohonan (PDF)
            </button>
        </div>
    </div>

    <div class="page">
        <!-- Kop Surat Resmi Ormawa (Logo Unsil di Kiri, Logo UKM di Kanan) -->
        <div class="kop-container">
            <img src="{{ asset('images/logo-unsil.png') }}" alt="Logo Universitas Siliwangi" class="kop-logo-left"
                 onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/2/29/Logo_Universitas_Siliwangi.png'">
            @php
                $ukmLogoUrl = $permit->ukm?->logo_url;
            @endphp
            @if($ukmLogoUrl)
                <img src="{{ $ukmLogoUrl }}" alt="Logo {{ $permit->organizer_display }}" class="kop-logo-right"
                     onerror="this.style.display='none'">
            @endif
            <div class="kop-content">
                <p class="kop-p kop-line-1">KEMENTERIAN PENDIDIKAN TINGGI, SAINS,</p>
                <p class="kop-p kop-line-2">DAN TEKNOLOGI</p>
                <p class="kop-p kop-line-3">UNIVERSITAS SILIWANGI</p>
                <p class="kop-p kop-line-ormawa">{{ strtoupper($permit->organizer_display) }}</p>
                <p class="kop-p kop-line-4">Jalan Siliwangi Nomor 24 Kota Tasikmalaya Kode Pos 46115</p>
                <p class="kop-p kop-line-5">Jalan Mugarsari Kecamatan Tamansari 46146</p>
                <p class="kop-p kop-line-6">Telepon (0265) 330634, 333092 Faksimile (0265) 325812</p>
                <p class="kop-p kop-line-7">Laman: <a href="http://www.unsil.ac.id">www.unsil.ac.id</a> Posel: <a href="mailto:{{ $permit->ukm->email ?? 'info@unsil.ac.id' }}">{{ $permit->ukm->email ?? 'info@unsil.ac.id' }}</a></p>
            </div>
            <div class="kop-divider-p">
                <div class="kop-divider-line"></div>
            </div>
        </div>

        <!-- Meta Header Surat Permohonan -->
        <div class="letter-meta-header">
            <div class="meta-left">
                <table>
                    <tr>
                        <td style="width: 85px;">Nomor</td>
                        <td style="width: 15px; text-align: center;">:</td>
                        <td>{{ $permit->reference_letter_number ?: \App\Models\ActivityPermit::generateReferenceLetterNumber($permit->ukm_id) }}</td>
                    </tr>
                    <tr>
                        <td>Lampiran</td>
                        <td style="text-align: center;">:</td>
                        <td>1 (satu) Berkas Proposal Kegiatan</td>
                    </tr>
                    <tr>
                        <td>Hal</td>
                        <td style="text-align: center;">:</td>
                        <td>Permohonan Izin Kegiatan (SIK)</td>
                    </tr>
                </table>
            </div>
            <div class="meta-right">
                <p>
                    Tasikmalaya, {{ $permit->created_at ? $permit->created_at->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}
                </p>
            </div>
        </div>

        <!-- Yth. Penerima -->
        <div class="letter-recipient">
            <p>
                Yth. Wakil Rektor Bidang Kemahasiswaan dan Alumni<br>
                Universitas Siliwangi<br>
                di Tasikmalaya
            </p>
        </div>

        <!-- Isi Surat Permohonan -->
        <div class="letter-body">
            <p>
                Dengan hormat,
            </p>
            <p>
                Sehubungan dengan program kerja dan agenda kegiatan mahasiswa pada {{ $permit->organizer_display }}, bersama ini kami mengajukan permohonan izin penyelenggaraan kegiatan resmi kampus "{{ $permit->title }}" yang insya Allah akan dilaksanakan pada:
            </p>

            <table class="schedule-table">
                <tr>
                    <td style="width: 130px;">Hari, Tanggal</td>
                    <td class="colon">:</td>
                    <td>{{ $permit->formatted_schedule_day_date }}</td>
                </tr>
                @if($permit->letter_schedule_time && $permit->letter_schedule_time !== 'Sesuai Jadwal')
                <tr>
                    <td>Waktu</td>
                    <td class="colon">:</td>
                    <td>{{ $permit->letter_schedule_time }}</td>
                </tr>
                @endif
                <tr>
                    <td>Tempat / Lokasi</td>
                    <td class="colon">:</td>
                    <td>{{ $permit->location }}</td>
                </tr>
                <tr>
                    <td>Lingkup Kegiatan</td>
                    <td class="colon">:</td>
                    <td>{{ $permit->isInternal() ? 'Internal Lingkungan Kampus Unsil' : 'Eksternal / Luar Kampus' }}</td>
                </tr>
                <tr>
                    <td>Estimasi Peserta</td>
                    <td class="colon">:</td>
                    <td>&plusmn; {{ $permit->participant_count }} Orang Peserta / Delegasi</td>
                </tr>
                <tr>
                    <td>Penanggung Jawab</td>
                    <td class="colon">:</td>
                    <td>{{ $permit->person_in_charge_name }} (HP: {{ $permit->person_in_charge_phone }})</td>
                </tr>
            </table>

            <p>
                Sebagai bahan pertimbangan dan kelengkapan administrasi, bersama surat ini kami lampirkan dokumen pendukung berupa proposal kegiatan, susunan kepanitiaan, serta rundown acara.
            </p>

            <p class="no-indent">
                Demikian surat permohonan izin kegiatan ini kami sampaikan. Atas perhatian, arahan, dan izin yang Bapak Wakil Rektor berikan, kami haturkan terima kasih.
            </p>
        </div>

        <!-- Tanda Tangan Pengaju Mahasiswa -->
        <div class="signature-grid">
            <div class="sig-block">
                <p>Hormat kami,</p>
                <p>Ketua Pelaksana Kegiatan,</p>
                <div class="sig-space">
                    <br><br><br><br>
                </div>
                <p class="sig-name">{{ $permit->person_in_charge_name }}</p>
                <p class="sig-nim">NIM. {{ $permit->person_in_charge_nim ?: '-' }}</p>
            </div>

            <div class="sig-block">
                <p>Mengetahui,</p>
                <p>Ketua Umum {{ $permit->organizer_display }},</p>
                <div class="sig-space">
                    <br><br><br><br>
                </div>
                <p class="sig-name">{{ $permit->ukm?->leader?->name ?: $permit->user->name }}</p>
                <p class="sig-nim">NIM. {{ $permit->ukm?->leader?->nip_nim ?: $permit->user->nip_nim ?? '-' }}</p>
            </div>
        </div>

        <!-- BLU Logo Emblem (Bottom Right Footer) -->
        <div class="blu-footer">
            <img src="{{ asset('images/logo-blu.png') }}" alt="Logo BLU SPEED">
        </div>
    </div>

</body>
</html>
