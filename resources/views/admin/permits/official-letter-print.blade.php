<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Izin Kegiatan - {{ $permit->letter_number ?? $permit->permit_number }}</title>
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

        /* Kop Surat Resmi Universitas (Sesuai Spesifikasi Teknis) */
        .kop-container {
            position: relative;
            width: 170mm; /* Selebar area teks 17 cm */
            margin-bottom: 12px;
        }

        .kop-logo {
            position: absolute;
            left: 0; /* Rata margin kiri (offset ≈ 0 cm) */
            top: 1.3mm; /* ±0,13 cm di bawah awal paragraf pertama */
            width: 30mm; /* 3 × 3 cm (rasio dikunci) */
            height: 30mm;
            object-fit: contain;
            pointer-events: none;
            z-index: 10;
        }

        .kop-content {
            margin-left: 17.5mm; /* Indent kiri 1,75 cm agar tidak tertimpa logo */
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
            font-weight: bold;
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

        /* Garis Pemisah Kop: Panjang 17 cm, tebal 2.75 pt solid, 5 pt di bawah baris ke-7 */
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

        /* Header Info: Nomor, Lampiran, Hal & Tanggal */
        .letter-meta-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
            font-size: 12pt;
            line-height: 1.25;
        }

        .meta-left table {
            border-collapse: collapse;
        }

        .meta-left td {
            padding: 1px 0;
            vertical-align: top;
            font-size: 12pt;
            line-height: 1.25;
        }

        .meta-right {
            text-align: right;
            padding-top: 1px;
            font-size: 12pt;
            line-height: 1.25;
        }

        /* Penerima */
        .letter-recipient {
            margin-bottom: 12px;
            font-size: 12pt;
            line-height: 1.25;
        }

        .letter-recipient p {
            margin: 0;
            line-height: 1.25;
        }

        /* Body Paragraphs */
        .letter-body {
            font-size: 12pt;
            line-height: 1.25;
            text-align: justify;
        }

        .letter-body p {
            margin-bottom: 8px;
            text-indent: 0;
            text-align: justify;
            line-height: 1.25;
        }

        /* Schedule Details Table */
        table.schedule-table {
            margin: 4px 0 8px 0;
            border-collapse: collapse;
            font-size: 12pt;
            line-height: 1.25;
            width: 100%;
        }

        table.schedule-table td {
            padding: 1px 0;
            vertical-align: top;
        }

        table.schedule-table td.colon {
            width: 15px;
            text-align: center;
        }

        /* Ketentuan List */
        ol.conditions-list {
            margin: 4px 0 8px 0;
            padding-left: 20px;
            font-size: 12pt;
            line-height: 1.25;
        }

        ol.conditions-list li {
            margin-bottom: 2px;
            text-align: justify;
            padding-left: 2px;
            line-height: 1.25;
        }

        /* Tanda Tangan */
        .signature-section {
            margin-top: 14px;
            width: 100%;
        }

        .signature-block {
            margin-left: 58%;
            width: 42%;
            text-align: left;
            font-size: 12pt;
            line-height: 1.25;
        }

        .signature-block p {
            margin: 0;
            line-height: 1.25;
        }

        .sig-space {
            height: 88px;
            min-height: 88px;
        }

        .signatory-name {
            font-size: 12pt;
            font-weight: normal;
            text-decoration: none;
            margin: 0;
            line-height: 1.25;
        }

        .signatory-nip {
            font-size: 12pt;
            font-weight: normal;
            margin: 0;
            line-height: 1.25;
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

        /* Editable field inline on sheet */
        .editable-field {
            border-radius: 4px;
            padding: 1px 4px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .editable-field:hover {
            background-color: #f1f5f9;
            box-shadow: 0 0 0 1px #94a3b8;
        }

        .editable-field:focus {
            background-color: #ffffff;
            box-shadow: 0 0 0 2px #0d9488;
            outline: none;
        }

        @media print {
            html, body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 210mm !important;
                height: 297mm !important;
            }
            .editable-field {
                background: transparent !important;
                box-shadow: none !important;
                outline: none !important;
                padding: 0 !important;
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
            .no-print {
                display: none !important;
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
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            &larr; Kembali
        </a>
        <div style="display: flex; gap: 10px;">
            @if(auth()->check() && (auth()->user()->isUniversityStaff() || auth()->user()->isAdmin()))
                <a href="{{ route('admin.permits.letter.edit', $permit->id) }}" class="btn btn-secondary">
                    Edit Template Surat
                </a>
            @endif
            <button onclick="window.print()" class="btn btn-primary">
                Cetak Surat Dinas (PDF)
            </button>
        </div>
    </div>

    <div class="page">
        <!-- Kop Surat Resmi (Sesuai Spesifikasi Teknis) -->
        <div class="kop-container">
            <img src="{{ asset('images/logo-unsil.png') }}" alt="Logo Universitas Siliwangi" class="kop-logo"
                 onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/2/29/Logo_Universitas_Siliwangi.png'">
            <div class="kop-content">
                <p class="kop-p kop-line-1">KEMENTERIAN PENDIDIKAN TINGGI, SAINS,</p>
                <p class="kop-p kop-line-2">DAN TEKNOLOGI</p>
                <p class="kop-p kop-line-3">UNIVERSITAS SILIWANGI</p>
                <p class="kop-p kop-line-4">Jalan Siliwangi Nomor 24 Kota Tasikmalaya Kode Pos 46115</p>
                <p class="kop-p kop-line-5">Jalan Mugarsari Kecamatan Tamansari 46146</p>
                <p class="kop-p kop-line-6">Telepon (0265) 330634, 333092 Faksimile (0265) 325812</p>
                <p class="kop-p kop-line-7">Laman: <a href="http://www.unsil.ac.id">www.unsil.ac.id</a> Posel: <a href="mailto:info@unsil.ac.id">info@unsil.ac.id</a></p>
            </div>
            <div class="kop-divider-p">
                <div class="kop-divider-line"></div>
            </div>
        </div>

        <!-- Meta Header Surat: Nomor, Lampiran, Hal & Tanggal -->
        <div class="letter-meta-header">
            <div class="meta-left">
                <table>
                    <tr>
                        <td style="width: 75px;">Nomor</td>
                        <td style="width: 15px; text-align: center;">:</td>
                        <td>
                            <span id="dispOfficialLetterNumber" class="editable-field" contenteditable="true" title="Klik langsung untuk mengedit nomor surat dinas" onblur="saveOfficialLetterNumber()">{{ $permit->letter_number ?: ($permit->permit_number ?: '.../UN58/KM.01.00/' . date('Y')) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td>Lampiran</td>
                        <td style="text-align: center;">:</td>
                        <td>{{ $permit->letter_attachment ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td>Hal</td>
                        <td style="text-align: center;">:</td>
                        <td>{{ $permit->letter_subject ?: 'Izin Kegiatan' }}</td>
                    </tr>
                </table>
            </div>
            <div class="meta-right">
                <p>
                    @if(request('date_mode') === 'month_year')
                        {{ $permit->letter_date ? $permit->letter_date->translatedFormat('F Y') : now()->translatedFormat('F Y') }}
                    @elseif(request('date_mode') === 'dmy_slash' || request('date_mode') === 'slash')
                        {{ $permit->letter_date ? $permit->letter_date->format('d/m/Y') : now()->format('d/m/Y') }}
                    @else
                        {{ $permit->letter_date ? $permit->letter_date->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}
                    @endif
                </p>
            </div>
        </div>

        <!-- Yth. Penerima -->
        @php
            $rawRecipient = $permit->letter_recipient ?: $permit->getDefaultRecipient();
            $recipientName = trim(preg_replace('/\s*di Universitas Siliwangi\s*$/i', '', $rawRecipient));
        @endphp
        <div class="letter-recipient">
            <p>Yth. {{ $recipientName }}</p>
            <p>di Universitas Siliwangi</p>
        </div>

        <!-- Isi Surat -->
        <div class="letter-body">
            <p>
                Sehubungan dengan surat Saudara Nomor: <span id="dispRefLetterNumber" class="editable-field" contenteditable="true" title="Klik langsung untuk mengedit nomor surat pemohon" onblur="saveOfficialLetterNumber()">{{ $permit->reference_letter_number ?: '019/B/SPM/RK-UNSIL/IX/' . date('Y') }}</span> perihal permohonan izin kegiatan {{ $permit->title }} yang akan dilaksanakan sesuai jadwal pada;
            </p>

            <table class="schedule-table">
                <tr>
                    <td style="width: 110px;">Hari, Tanggal</td>
                    <td class="colon">:</td>
                    <td>
                        <span id="dispOfficialScheduleDayDate" class="editable-field" contenteditable="true" title="Klik langsung untuk mengedit hari & tanggal kegiatan" onblur="saveOfficialLetterNumber()">{{ $permit->formatted_schedule_day_date }}</span>
                    </td>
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

            <p>
                Pada prinsipnya {{ $permit->signatory_title ?: 'Wakil Rektor Bidang Kemahasiswaan dan Alumni' }} memberikan izin untuk mengikuti kegiatan tersebut, dengan ketentuan sebagai berikut:
            </p>

            <ol class="conditions-list">
                @foreach($permit->getConditionsArray() as $condition)
                    <li>{!! \App\Models\ActivityPermit::formatConditionWithEmphasis($condition) !!}</li>
                @endforeach
            </ol>

            <p style="margin-bottom: 14px;">
                Demikian hal ini disampaikan, atas perhatiannya kami ucapkan terima kasih.
            </p>
        </div>

        <!-- Tanda Tangan (Left-aligned at 58% page width, exactly like template) -->
        <div class="signature-section">
            <div class="signature-block">
                <p>{!! nl2br(e($permit->signatory_title ?: "Wakil Rektor Bidang Kemahasiswaan\ndan Alumni")) !!},</p>

                <!-- Ruang Kosong untuk Tanda Tangan Fisik & Cap Stempel Resmi (Space 4 Baris / ~88px) atau Gambar TTD -->
                <div class="sig-space" style="display: flex; align-items: center; justify-content: flex-start;">
                    @if($permit->signatory_signature_url)
                        <img src="{{ $permit->signatory_signature_url }}" alt="Tanda Tangan Pejabat" style="height: 80px; max-height: 86px; max-width: 250px; object-fit: contain;">
                    @endif
                </div>

                <p class="signatory-name">{{ $permit->signatory_name ?: 'Nurul Hiron' }}</p>
                <p class="signatory-nip">NIP {{ $permit->signatory_nip ?: '197508192021211003' }}</p>
            </div>
        </div>

        <!-- BLU Logo Emblem (Bottom Right Footer) -->
        <div class="blu-footer">
            <img src="{{ asset('images/logo-blu.png') }}" alt="Logo BLU SPEED">
        </div>

    </div>

    <script>
        const officialStorageKey = 'sik_official_print_{{ $permit->id }}';

        function loadOfficialStored() {
            try {
                const stored = localStorage.getItem(officialStorageKey);
                if (stored) {
                    const data = JSON.parse(stored);
                    if (data.letterNumber) document.getElementById('dispOfficialLetterNumber').innerText = data.letterNumber;
                    if (data.refLetterNumber) document.getElementById('dispRefLetterNumber').innerText = data.refLetterNumber;
                    if (data.scheduleDayDate) document.getElementById('dispOfficialScheduleDayDate').innerText = data.scheduleDayDate;
                }
            } catch (e) {}
        }

        function saveOfficialLetterNumber() {
            const letterNumber = document.getElementById('dispOfficialLetterNumber').innerText.trim();
            const refLetterNumber = document.getElementById('dispRefLetterNumber').innerText.trim();
            const scheduleDayDate = document.getElementById('dispOfficialScheduleDayDate') ? document.getElementById('dispOfficialScheduleDayDate').innerText.trim() : '';
            try {
                localStorage.setItem(officialStorageKey, JSON.stringify({ letterNumber, refLetterNumber, scheduleDayDate }));
            } catch (e) {}
        }

        document.addEventListener('DOMContentLoaded', loadOfficialStored);
    </script>

</body>
</html>
