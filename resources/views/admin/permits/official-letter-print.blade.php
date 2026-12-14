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

        .btn-docx {
            background: #2563eb;
            color: #ffffff;
            border: none;
        }

        .btn-docx:hover {
            background: #1d4ed8;
        }

        .btn-pdf {
            background: #be123c;
            color: #ffffff;
            border: none;
        }

        .btn-pdf:hover {
            background: #9f1239;
        }

        .btn-secondary {
            background: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
        }

        .btn-secondary:hover {
            background: #f8fafc;
        }

        /* True A4 Paper Dimension (210mm x 297mm, Margins: Top 12mm, Bottom 15mm, Left 20mm, Right 20mm) */
        .page {
            width: 210mm;
            height: 296mm;
            min-height: 296mm;
            max-height: 296mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 12mm 20mm 15mm 20mm;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: relative;
            box-sizing: border-box;
            overflow: hidden;
            font-size: 11pt;
            line-height: 1.25;
            page-break-after: avoid !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }

        /* Kop Surat Resmi Universitas (Sesuai Spesifikasi Teknis) */
        .kop-container {
            position: relative;
            width: 170mm; /* Selebar area teks 17 cm */
            margin-bottom: 8px;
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
            margin-bottom: 8px;
            font-size: 10pt;
            line-height: 1.25;
        }

        .meta-left table {
            border-collapse: collapse;
        }

        .meta-left td {
            padding: 1px 0;
            vertical-align: top;
            font-size: 10pt;
            line-height: 1.25;
        }

        .meta-right {
            text-align: right;
            padding-top: 1px;
            font-size: 10pt;
            line-height: 1.25;
        }

        /* Penerima */
        .letter-recipient {
            margin-bottom: 8px;
            font-size: 10pt;
            line-height: 1.25;
        }

        .letter-recipient p {
            margin: 0;
            line-height: 1.25;
        }

        /* Body Paragraphs */
        .letter-body {
            font-size: 10pt;
            line-height: 1.25;
            text-align: justify;
        }

        .letter-body p {
            margin-bottom: 6px;
            text-indent: 0;
            text-align: justify;
            line-height: 1.25;
        }

        /* Schedule Details Table */
        table.schedule-table {
            margin: 2px 0 6px 0;
            border-collapse: collapse;
            font-size: 10pt;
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
            margin: 2px 0 6px 0;
            padding-left: 20px;
            font-size: 9.5pt;
            line-height: 1.22;
        }

        ol.conditions-list li {
            margin-bottom: 1px;
            text-align: justify;
            padding-left: 2px;
            line-height: 1.22;
        }

        /* Tanda Tangan */
        .signature-section {
            margin-top: 10px;
            width: 100%;
        }

        .signature-block {
            margin-left: 58%;
            width: 42%;
            text-align: left;
            font-size: 10pt;
            line-height: 1.25;
        }

        .signature-block p {
            margin: 0;
            line-height: 1.25;
        }

        .sig-space {
            height: 65px;
            min-height: 65px;
        }

        .signatory-name {
            font-size: 10pt;
            font-weight: normal;
            text-decoration: none;
            margin: 0;
            line-height: 1.25;
        }

        .signatory-nip {
            font-size: 10pt;
            font-weight: normal;
            margin: 0;
            line-height: 1.25;
        }

        /* BLU Emblem (Bottom Right of A4 Page Footer) */
        .blu-footer {
            position: absolute;
            right: 20mm;
            bottom: 8mm;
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
            @page {
                size: A4 portrait;
                margin: 0;
            }
            html, body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 210mm !important;
                height: 100% !important;
                overflow: hidden !important;
            }
            .editable-field {
                background: transparent !important;
                box-shadow: none !important;
                outline: none !important;
                padding: 0 !important;
            }
            .page {
                width: 210mm !important;
                height: 296mm !important;
                min-height: 296mm !important;
                max-height: 296mm !important;
                border: none !important;
                box-shadow: none !important;
                padding: 12mm 20mm 15mm 20mm !important;
                margin: 0 !important;
                overflow: hidden !important;
                page-break-after: avoid !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            .no-print {
                display: none !important;
            }
            .blu-footer {
                position: absolute !important;
                right: 20mm !important;
                bottom: 8mm !important;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            &larr; Kembali
        </a>
        <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            @php
                $docxRoute = (auth()->check() && (auth()->user()->isUniversityStaff() || auth()->user()->isAdmin()))
                    ? route('admin.permits.letter.docx', $permit->id)
                    : route('mahasiswa.permits.letter.docx', $permit->id);

                $logoUnsilPath = public_path('images/logo-unsil.png');
                $logoUnsilBase64 = file_exists($logoUnsilPath)
                    ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoUnsilPath))
                    : asset('images/logo-unsil.png');

                $logoBluPath = public_path('images/logo-blu.png');
                $logoBluBase64 = file_exists($logoBluPath)
                    ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoBluPath))
                    : asset('images/logo-blu.png');
            @endphp

            <a href="{{ $docxRoute }}" class="btn btn-docx" id="btnDownloadDocx" title="Unduh naskah surat dalam format Microsoft Word (.docx)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Unduh .docx</span>
            </a>

            <button type="button" onclick="downloadPdf()" class="btn btn-pdf" id="btnDownloadPdf" title="Unduh berkas PDF resmi secara langsung">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Unduh PDF Langsung</span>
            </button>

            @if(auth()->check() && (auth()->user()->isUniversityStaff() || auth()->user()->isAdmin()))
                <a href="{{ route('admin.permits.letter.edit', $permit->id) }}" class="btn btn-secondary">
                    Edit Template Surat
                </a>
            @endif

            <button onclick="window.print()" class="btn btn-primary" title="Buka dialog pencetakan browser">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Dialog Cetak</span>
            </button>
        </div>
    </div>

    @if(request('download') === 'pdf')
        <div id="pdfDownloadingAlert" class="no-print" style="background: #f0fdf4; border: 1px solid #86efac; border-radius: 10px; padding: 10px 16px; margin: 0 auto 15px auto; width: 210mm; display: flex; align-items: center; justify-content: space-between; font-size: 13px; color: #166534; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: #16a34a;"><path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span id="pdfAlertText"><strong>Menyiapkan unduhan PDF...</strong> Berkas PDF resmi Anda sedang dibuat dan akan segera terunduh otomatis.</span>
            </div>
            <button onclick="document.getElementById('pdfDownloadingAlert').style.display='none'" style="background: transparent; border: none; font-size: 16px; cursor: pointer; color: #166534;">&times;</button>
        </div>
    @endif

    <div class="page">
        <!-- Kop Surat Resmi (Sesuai Spesifikasi Teknis) -->
        <div class="kop-container">
            <img src="{{ $logoUnsilBase64 }}" alt="Logo Universitas Siliwangi" class="kop-logo">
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
            <img src="{{ $logoBluBase64 }}" alt="Logo BLU SPEED">
        </div>

    </div>

    <script src="{{ asset('vendor/html2pdf/html2pdf.bundle.min.js') }}"></script>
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

        let isGeneratingPdf = false;

        function downloadPdf() {
            if (isGeneratingPdf) return;
            isGeneratingPdf = true;

            const btn = document.getElementById('btnDownloadPdf');
            const originalBtnHtml = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = `
                    <svg class="animate-spin" style="width: 15px; height: 15px; display: inline-block; vertical-align: middle; margin-right: 6px; animation: spin 1s linear infinite;" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="10" stroke-width="4" stroke="currentColor" stroke-dasharray="32" stroke-linecap="round" fill="none"/>
                    </svg>
                    <span>Membuat PDF...</span>
                `;
            }

            const alertText = document.getElementById('pdfAlertText');
            if (alertText) {
                alertText.innerHTML = '<strong>Memproses lembar surat resmi...</strong> Mohon tunggu sejenak, berkas PDF sedang di-render.';
            }

            const pageElement = document.querySelector('.page');
            if (!pageElement) {
                alert('Lembar surat tidak ditemukan.');
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalBtnHtml;
                }
                isGeneratingPdf = false;
                return;
            }

            if (typeof html2pdf === 'undefined') {
                alert('Pustaka pembuat PDF sedang dimuat. Silakan gunakan tombol Dialog Cetak untuk Simpan sebagai PDF.');
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalBtnHtml;
                }
                isGeneratingPdf = false;
                return;
            }

            const rawTitle = "{{ $permit->title }}";
            const cleanTitle = rawTitle.replace(/[^a-zA-Z0-9_-]/g, '_').substring(0, 40);
            const cleanDate = "{{ $permit->letter_date ? $permit->letter_date->format('Y_m_d') : date('Y_m_d') }}";
            const filename = `Format_SIK_${cleanTitle}_${cleanDate}.pdf`;

            // Save original styling
            const originalShadow = pageElement.style.boxShadow;
            const originalBorder = pageElement.style.border;

            pageElement.style.boxShadow = 'none';
            pageElement.style.border = 'none';

            const opt = {
                margin: 0,
                filename: filename,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    allowTaint: false,
                    letterRendering: true,
                    logging: false,
                    scrollY: 0,
                    scrollX: 0
                },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
                pagebreak: { mode: 'avoid-all' }
            };

            html2pdf().from(pageElement).set(opt).toPdf().get('pdf').then((pdf) => {
                while (pdf.internal.getNumberOfPages() > 1) {
                    pdf.deletePage(pdf.internal.getNumberOfPages());
                }
            }).save()
                .then(() => {
                    isGeneratingPdf = false;
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = `
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: middle; margin-right: 6px;"><path d="M5 13l4 4L19 7"/></svg>
                            <span>Unduh Lagi (.pdf)</span>
                        `;
                    }
                    if (alertText) {
                        alertText.innerHTML = '<strong>✓ Berkas PDF berhasil diunduh!</strong> Silakan periksa folder unduhan Anda.';
                    }
                })
                .catch((err) => {
                    console.error('PDF error:', err);
                    isGeneratingPdf = false;
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = originalBtnHtml;
                    }
                    alert('Gagal membuat PDF otomatis. Silakan gunakan tombol Dialog Cetak.');
                })
                .finally(() => {
                    pageElement.style.boxShadow = originalShadow;
                    pageElement.style.border = originalBorder;
                    isGeneratingPdf = false;
                });
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadOfficialStored();
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('download') === 'pdf') {
                setTimeout(downloadPdf, 600);
            }
        });
    </script>

</body>
</html>
