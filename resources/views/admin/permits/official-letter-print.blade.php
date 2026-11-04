<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Izin Kegiatan - {{ $permit->letter_number ?? $permit->permit_number }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Times New Roman", Times, serif;
        }

        body {
            background-color: #f1f5f9;
            color: #000000;
            padding: 25px 15px;
            font-size: 12pt;
            line-height: 1.45;
        }

        .no-print {
            max-width: 800px;
            margin: 0 auto 20px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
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
            background: #047857;
            color: #ffffff;
            border: none;
        }

        .btn-primary:hover {
            background: #065f46;
        }

        .btn-secondary {
            background: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
        }

        .btn-secondary:hover {
            background: #f8fafc;
        }

        .page {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            padding: 40px 60px 50px 60px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        /* Kop Surat Resmi Universitas */
        .kop {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            padding-bottom: 12px;
            border-bottom: 3px double #000000;
            margin-bottom: 22px;
            text-align: center;
        }

        .kop-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .kop-text h3 {
            font-size: 12pt;
            font-weight: normal;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .kop-text h1 {
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }

        .kop-text h2 {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .kop-text p {
            font-size: 9pt;
            margin-top: 1px;
            line-height: 1.25;
        }

        /* Header Info: Nomor, Lampiran, Hal & Tanggal */
        .letter-meta-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
            font-size: 11pt;
        }

        .meta-left table {
            border-collapse: collapse;
        }

        .meta-left td {
            padding: 1px 4px;
            vertical-align: top;
        }

        .meta-right {
            text-align: right;
            padding-top: 2px;
        }

        /* Penerima */
        .letter-recipient {
            margin-bottom: 18px;
            font-size: 11pt;
            line-height: 1.4;
        }

        /* Body Paragraphs */
        .letter-body {
            font-size: 11pt;
            line-height: 1.5;
            text-align: justify;
        }

        .letter-body p {
            margin-bottom: 12px;
            text-indent: 35px;
        }

        .letter-body p.no-indent {
            text-indent: 0;
        }

        /* Schedule Details Table */
        table.schedule-table {
            margin: 10px 0 14px 45px;
            border-collapse: collapse;
            font-size: 11pt;
        }

        table.schedule-table td {
            padding: 2px 6px;
            vertical-align: top;
        }

        table.schedule-table td.colon {
            width: 15px;
            text-align: center;
        }

        /* Ketentuan List */
        ol.conditions-list {
            margin: 6px 0 16px 50px;
            padding-left: 0;
            font-size: 11pt;
            line-height: 1.45;
        }

        ol.conditions-list li {
            margin-bottom: 5px;
            text-align: justify;
        }

        /* Tanda Tangan */
        .signature-section {
            margin-top: 25px;
            display: flex;
            justify-content: flex-end;
        }

        .signature-box {
            width: 320px;
            text-align: left;
            font-size: 11pt;
            line-height: 1.35;
        }

        .sig-space {
            height: 70px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .digital-seal-wrap {
            position: absolute;
            left: -10px;
            top: 2px;
            display: flex;
            align-items: center;
            gap: 8px;
            opacity: 0.9;
        }

        .qr-stamp {
            width: 60px;
            height: 60px;
            border: 1px solid #94a3b8;
            padding: 2px;
            background: #ffffff;
            border-radius: 4px;
        }

        .stamp-mark {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 8px;
            line-height: 1.2;
            color: #065f46;
            font-weight: 700;
            text-transform: uppercase;
            border-left: 2px solid #059669;
            padding-left: 6px;
        }

        .signatory-name {
            font-weight: bold;
            text-decoration: underline;
        }

        /* BLU Emblem (Bottom Right) */
        .blu-emblem {
            position: absolute;
            right: 50px;
            bottom: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .blu-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, #38bdf8 0%, #0284c7 50%, #0369a1 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            border: 2px solid #bae6fd;
            box-shadow: 0 2px 4px rgba(2, 132, 199, 0.25);
        }

        .blu-main {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 14px;
            font-weight: 900;
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .blu-sub {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 6px;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: #f0f9ff;
            margin-top: 1.5px;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
                margin: 0;
            }
            .page {
                border: none;
                box-shadow: none;
                padding: 15mm 20mm;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            &larr; Kembali
        </a>
        <div style="display: flex; gap: 10px;">
            @if(auth()->check() && (auth()->user()->isUniversityStaff() || auth()->user()->isAdmin()))
                <a href="{{ route('admin.permits.letter.edit', $permit->id) }}" class="btn btn-secondary">
                    ✏️ Edit Template Surat
                </a>
            @endif
            <button onclick="window.print()" class="btn btn-primary">
                🖨️ Cetak Surat Dinas (PDF)
            </button>
        </div>
    </div>

    <div class="page">
        <!-- Kop Surat Resmi (Sesuai Format Fisik Unsil) -->
        <div class="kop">
            <img src="{{ asset('images/logo-unsil.png') }}" alt="Logo Universitas Siliwangi" class="kop-logo"
                 onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/2/29/Logo_Universitas_Siliwangi.png'">
            <div class="kop-text">
                <h3 style="font-size: 12.5pt; font-weight: 700; text-transform: uppercase; margin: 0; line-height: 1.25;">KEMENTERIAN PENDIDIKAN TINGGI, SAINS,<br>DAN TEKNOLOGI</h3>
                <h1 style="font-size: 14pt; font-weight: 800; text-transform: uppercase; margin: 3px 0 2px; line-height: 1.25;">UNIVERSITAS SILIWANGI</h1>
                <p style="font-size: 8.5pt; margin: 2px 0 0; line-height: 1.3;">Jalan Siliwangi Nomor 24 Kota Tasikmalaya Kode Pos 46115</p>
                <p style="font-size: 8.5pt; margin: 0; line-height: 1.3;">Jalan Mugarsari Kecamatan Tamansari 46146</p>
                <p style="font-size: 8.5pt; margin: 0; line-height: 1.3;">Telepon (0265) 330634, 333092 Faksimil (0265) 325812</p>
                <p style="font-size: 8.5pt; margin: 0; line-height: 1.3;">Laman: www.unsil.ac.id Posel: info@unsil.ac.id</p>
            </div>
        </div>

        <!-- Meta Header Surat -->
        <div class="letter-meta-header">
            <div class="meta-left">
                <table>
                    <tr>
                        <td style="width: 75px;">Nomor</td>
                        <td style="width: 15px; text-align: center;">:</td>
                        <td><strong>{{ $permit->letter_number ?? ($permit->permit_number ?: \App\Models\ActivityPermit::generateOfficialLetterNumber()) }}</strong></td>
                    </tr>
                    <tr>
                        <td>Lampiran</td>
                        <td style="text-align: center;">:</td>
                        <td>{{ $permit->letter_attachment ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td>Hal</td>
                        <td style="text-align: center;">:</td>
                        <td><strong>{{ $permit->letter_subject ?: 'Surat Izin Kegiatan' }}</strong></td>
                    </tr>
                </table>
            </div>
            <div class="meta-right">
                <p>
                    {{ $permit->letter_date ? $permit->letter_date->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}
                </p>
            </div>
        </div>

        <!-- Yth. Penerima -->
        <div class="letter-recipient">
            <p>Yth. {!! nl2br(e($permit->letter_recipient ?: $permit->getDefaultRecipient())) !!}</p>
        </div>

        <!-- Isi Surat -->
        <div class="letter-body">
            <p>
                Sehubungan dengan surat Saudara Nomor: {{ $permit->reference_letter_number ?: '019/B/SPM/RK-UNSIL/IX/' . date('Y') }} perihal permohonan izin kegiatan {{ $permit->title }} yang akan dilaksanakan sesuai jadwal pada,
            </p>

            <table class="schedule-table">
                <tr>
                    <td style="width: 120px;">Hari, Tanggal</td>
                    <td class="colon">:</td>
                    <td><strong>{{ $permit->letter_schedule_day_date ?: $permit->getDefaultScheduleDayDate() }}</strong></td>
                </tr>
                @if($permit->letter_schedule_time && $permit->letter_schedule_time !== 'Sesuai Jadwal')
                <tr>
                    <td>Waktu</td>
                    <td class="colon">:</td>
                    <td>{{ $permit->letter_schedule_time }}</td>
                </tr>
                @endif
                <tr>
                    <td>Tempat</td>
                    <td class="colon">:</td>
                    <td>{{ $permit->letter_schedule_place ?: $permit->location }}</td>
                </tr>
            </table>

            <p class="no-indent">
                Pada prinsipnya {{ $permit->signatory_title ?: 'Wakil Rektor Bidang Kemahasiswaan dan Alumni' }} memberikan izin untuk mengikuti kegiatan tersebut, dengan ketentuan sebagai berikut:
            </p>

            <ol class="conditions-list">
                @foreach($permit->getConditionsArray() as $condition)
                    <li>{{ $condition }}</li>
                @endforeach
            </ol>

            <p class="no-indent">
                Demikian hal ini disampaikan, atas perhatiannya kami ucapkan terima kasih.
            </p>
        </div>

        <!-- Tanda Tangan -->
        <div class="signature-section">
            <div class="signature-box">
                <p>{{ $permit->signatory_title ?: 'Wakil Rektor Bidang Kemahasiswaan' }}</p>
                <p>dan Alumni,</p>

                <div class="sig-space">
                    <div class="digital-seal-wrap">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode(route('sik.verify', $permit->permit_number ?: $permit->id)) }}"
                             alt="QR Validasi" class="qr-stamp">
                        <div class="stamp-mark">
                            <span>Tanda Tangan Digital</span><br>
                            <span style="font-size: 7px; color: #475569;">Biro Kemahasiswaan UNSIL</span><br>
                            @if($permit->letter_signed_at)
                                <span style="font-size: 7px; color: #047857; font-weight: bold;">Sah &amp; Tervalidasi WR 3</span><br>
                                <span style="font-size: 6.5px; color: #64748b;">{{ $permit->letter_signed_at->format('d/m/Y H:i') }} WIB</span>
                            @else
                                <span style="font-size: 7px; color: #047857;">Sah &amp; Tervalidasi</span>
                            @endif
                        </div>
                    </div>
                </div>

                <p class="signatory-name">{{ $permit->signatory_name ?: 'Nurul Hiron' }}</p>
                <p>NIP {{ $permit->signatory_nip ?: '197508192021211003' }}</p>
            </div>
        </div>

        <!-- BLU Logo Emblem (Bottom Right) -->
        <div class="blu-emblem">
            <div class="blu-circle">
                <span class="blu-main">BLU</span>
                <span class="blu-sub">SPEED</span>
            </div>
        </div>

    </div>

</body>
</html>

