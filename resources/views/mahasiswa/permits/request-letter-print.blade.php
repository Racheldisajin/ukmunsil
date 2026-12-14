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
            font-weight: bold;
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

        /* Bidang Teks Bisa Diedit Langsung di Lembar */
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

        /* Modal Styles */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(2px);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
        }

        .modal-card {
            background: #ffffff;
            border-radius: 20px;
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15), 0 10px 10px -5px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            text-align: left;
        }

        .modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }

        .modal-body {
            padding: 18px 20px;
            overflow-y: auto;
            max-height: calc(90vh - 140px);
        }

        .modal-footer {
            padding: 14px 20px;
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .form-section-title {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #475569;
            margin: 14px 0 8px 0;
            padding-bottom: 4px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 4px;
        }

        .form-input {
            width: 100%;
            box-sizing: border-box;
            padding: 7px 12px;
            font-size: 12px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
        }

        .form-input:focus {
            outline: none;
            border-color: #0d9488;
            box-shadow: 0 0 0 2px rgba(13, 148, 136, 0.2);
        }

        .sig-tab-container {
            display: flex;
            align-items: center;
            gap: 4px;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 10px;
            margin-bottom: 8px;
        }

        .sig-tab-btn {
            flex: 1;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            background: transparent;
            color: #64748b;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .sig-tab-btn.active {
            background: #ffffff;
            color: #0f172a;
            font-weight: 700;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }

        .sig-upload-box {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 12px;
            text-align: center;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.2s;
            display: block;
        }

        .sig-upload-box:hover {
            border-color: #94a3b8;
            background: #f1f5f9;
        }

        .sig-canvas-box {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
        }

        .sig-canvas-el {
            width: 100%;
            height: 120px;
            display: block;
            touch-action: none;
            cursor: crosshair;
            background: #ffffff;
        }

        .sig-status-badge {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            margin-top: 8px;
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

            .modal-backdrop {
                display: none !important;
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
        <div style="display: flex; gap: 10px; align-items: center;">
            <button type="button" onclick="openSigModal()" class="btn btn-secondary" style="color: #0f766e; border-color: #99f6e4; background: #f0fdfa;">
                <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                <span>Isi Manual Nomor Surat & TTD</span>
            </button>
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
                <p class="kop-p kop-line-7">Laman: <a href="http://www.unsil.ac.id">www.unsil.ac.id</a> Posel: <a href="mailto:{{ $permit->ukm?->email ?? 'info@unsil.ac.id' }}">{{ $permit->ukm?->email ?? 'info@unsil.ac.id' }}</a></p>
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
                        <td>
                            <span id="dispLetterNumber" class="editable-field" contenteditable="true" title="Klik langsung untuk mengedit nomor surat" onblur="syncSigFromSheet()">{{ $permit->reference_letter_number ?: \App\Models\ActivityPermit::generateReferenceLetterNumber($permit->ukm_id) }}</span>
                        </td>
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
                    <td>
                        <span id="dispScheduleDayDate" class="editable-field" contenteditable="true" title="Klik langsung untuk mengedit hari & tanggal kegiatan" onblur="syncSigFromSheet()">{{ $permit->formatted_schedule_day_date }}</span>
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
                <div class="sig-space" style="display: flex; align-items: center; justify-content: center; min-height: 88px; height: 88px;">
                    <img id="dispPicSig" src="{{ $permit->pic_signature_url ?: '' }}" alt="TTD Ketua Pelaksana"
                         style="height: 80px; max-height: 86px; max-width: 250px; object-fit: contain; {{ $permit->pic_signature_url ? '' : 'display: none;' }}">
                    <span id="dispPicPlaceholder" style="{{ $permit->pic_signature_url ? 'display: none;' : '' }}"><br><br><br><br></span>
                </div>
                <p class="sig-name editable-field" id="dispPicName" contenteditable="true" title="Klik langsung untuk mengedit nama Ketua Pelaksana" onblur="syncSigFromSheet()">{{ $permit->person_in_charge_name }}</p>
                <p class="sig-nim editable-field" id="dispPicNim" contenteditable="true" title="Klik langsung untuk mengedit NIM Ketua Pelaksana" onblur="syncSigFromSheet()">{{ str_starts_with($permit->person_in_charge_nim ?? '', 'NIM.') ? $permit->person_in_charge_nim : ('NIM. ' . ($permit->person_in_charge_nim ?: '-')) }}</p>
            </div>

            <div class="sig-block">
                <p>Mengetahui,</p>
                <p id="dispApproverTitle" class="editable-field" contenteditable="true" title="Klik langsung untuk mengedit jabatan manual" onblur="syncSigFromSheet()">{{ $permit->approver_title_display }},</p>
                <div class="sig-space" style="display: flex; align-items: center; justify-content: center; min-height: 88px; height: 88px;">
                    <img id="dispApproverSig" src="{{ $permit->approver_signature_url ?: '' }}" alt="TTD Mengetahui"
                         style="height: 80px; max-height: 86px; max-width: 250px; object-fit: contain; {{ $permit->approver_signature_url ? '' : 'display: none;' }}">
                    <span id="dispApproverPlaceholder" style="{{ $permit->approver_signature_url ? 'display: none;' : '' }}"><br><br><br><br></span>
                </div>
                <p class="sig-name editable-field" id="dispApproverName" contenteditable="true" title="Klik langsung untuk mengedit nama manual" onblur="syncSigFromSheet()">{{ $permit->approver_name_display }}</p>
                <p class="sig-nim editable-field" id="dispApproverNim" contenteditable="true" title="Klik langsung untuk mengedit NIM manual" onblur="syncSigFromSheet()">{{ str_starts_with($permit->approver_nim_display, 'NIM.') ? $permit->approver_nim_display : ('NIM. ' . $permit->approver_nim_display) }}</p>
            </div>
        </div>

        <!-- BLU Logo Emblem (Bottom Right Footer) -->
        <div class="blu-footer">
            <img src="{{ asset('images/logo-blu.png') }}" alt="Logo BLU SPEED">
        </div>
    </div>

    <!-- Modal Isi Manual Nomor Surat & TTD -->
    <div id="sigModal" class="modal-backdrop" style="display: none;">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <h3 style="margin: 0; font-size: 15px; font-weight: 700; color: #0f172a;">Isi Manual Nomor Surat &amp; TTD</h3>
                    <p style="margin: 3px 0 0 0; font-size: 11px; color: #64748b;">Sesuaikan nomor surat, nama, jabatan, NIM, atau tanda tangan digital/manual.</p>
                </div>
                <button type="button" onclick="closeSigModal()" style="border: none; background: transparent; cursor: pointer; color: #94a3b8; padding: 4px;">
                    <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="sigForm" onsubmit="submitSigForm(event)">
                <div class="modal-body">

                    <!-- Section: Meta Surat -->
                    <div class="form-section-title">
                        <span>Informasi Surat</span>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="inputLetterNumber">Nomor Surat Permohonan</label>
                        <input type="text" id="inputLetterNumber" class="form-input" placeholder="Contoh: 020/KM/UN58.33.4/2026">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="inputScheduleDayDate">Hari, Tanggal Pelaksanaan</label>
                        <input type="text" id="inputScheduleDayDate" class="form-input" placeholder="Contoh: Kamis - Senin, 5 - 9 November 2026">
                    </div>

                    <!-- Section: Ketua Pelaksana (Hormat Kami) -->
                    <div class="form-section-title">
                        <span>1. Ketua Pelaksana Kegiatan (Hormat Kami)</span>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 8px;">
                        <div>
                            <label class="form-label" for="inputPicName">Nama Ketua Pelaksana</label>
                            <input type="text" id="inputPicName" class="form-input" placeholder="Contoh: {{ $permit->person_in_charge_name }}">
                        </div>
                        <div>
                            <label class="form-label" for="inputPicNim">NIM Ketua Pelaksana</label>
                            <input type="text" id="inputPicNim" class="form-input" placeholder="Contoh: {{ $permit->person_in_charge_nim }}">
                        </div>
                    </div>

                    <!-- TTD Ketua Pelaksana: Unggah vs Gambar Langsung -->
                    <div style="margin-bottom: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px;">
                        <label class="form-label" style="margin-bottom: 6px;">Tanda Tangan Ketua Pelaksana:</label>
                        <div class="sig-tab-container">
                            <button type="button" id="tabBtnPicUpload" onclick="switchPicTab('upload')" class="sig-tab-btn active">
                                <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <span>Unggah PNG</span>
                            </button>
                            <button type="button" id="tabBtnPicDraw" onclick="switchPicTab('draw')" class="sig-tab-btn">
                                <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                <span>Buat TTD Langsung</span>
                            </button>
                        </div>

                        <!-- Tab Unggah PIC -->
                        <div id="tabContentPicUpload">
                            <label class="sig-upload-box">
                                <input type="file" id="filePicSig" accept="image/png,image/jpeg,image/webp" style="display: none;" onchange="handlePicFileUpload(event)">
                                <div style="font-size: 11px; font-weight: 600; color: #0f766e;">+ Pilih File TTD PNG / Gambar</div>
                                <div style="font-size: 10px; color: #94a3b8; margin-top: 2px;">PNG transparan direkomendasikan (maks. 2MB)</div>
                            </label>
                        </div>

                        <!-- Tab Draw PIC -->
                        <div id="tabContentPicDraw" style="display: none;">
                            <div class="sig-canvas-box">
                                <canvas id="canvasPicSig" class="sig-canvas-el" style="touch-action: none; width: 100%; height: 120px;"></canvas>
                                <div style="position: absolute; bottom: 4px; left: 6px; font-size: 9px; color: #94a3b8; pointer-events: none;">Goreskan tanda tangan di sini</div>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 6px;">
                                <button type="button" onclick="clearPicPad()" class="btn btn-secondary" style="font-size: 11px; padding: 4px 8px;">Bersihkan</button>
                                <button type="button" onclick="savePicPad()" class="btn btn-primary" style="font-size: 11px; padding: 4px 10px; background: #0f766e;">Terapkan TTD</button>
                            </div>
                        </div>

                        <!-- Status TTD PIC -->
                        <div class="sig-status-badge">
                            <div style="width: 50px; height: 35px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                                <img id="previewPicSigImg" src="" alt="TTD PIC" style="max-height: 33px; max-width: 48px; object-fit: contain; display: none;">
                                <span id="previewPicSigEmpty" style="font-size: 8px; color: #94a3b8; text-align: center;">Kosong<br>(Manual)</span>
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div id="previewPicSigStatus" style="font-size: 11px; font-weight: 700; color: #334155;">Tanda Tangan Manual (Basah)</div>
                                <div style="font-size: 10px; color: #64748b;">Ruang 4 enter disediakan untuk tanda tangan fisik.</div>
                            </div>
                            <button type="button" onclick="removePicSig()" id="btnRemovePicSig" style="display: none; border: none; background: transparent; color: #e11d48; font-size: 11px; font-weight: 600; cursor: pointer; padding: 4px;">
                                Hapus
                            </button>
                        </div>
                    </div>

                    <!-- Section: Mengetahui (Ketua Umum / Pembina) -->
                    <div class="form-section-title">
                        <span>2. Pejabat Mengetahui (Ketua Umum / Pembina)</span>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="inputApproverTitle">Jabatan Penandatangan (Mengetahui)</label>
                        <input type="text" id="inputApproverTitle" class="form-input" placeholder="Contoh: Ketua Umum UKM Taekwondo Siliwangi">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 8px;">
                        <div>
                            <label class="form-label" for="inputApproverName">Nama Lengkap</label>
                            <input type="text" id="inputApproverName" class="form-input" placeholder="Contoh: Ahmad Farhan">
                        </div>
                        <div>
                            <label class="form-label" for="inputApproverNim">NIM Penandatangan</label>
                            <input type="text" id="inputApproverNim" class="form-input" placeholder="Contoh: 220102001">
                        </div>
                    </div>

                    <!-- TTD Mengetahui: Unggah vs Gambar Langsung -->
                    <div style="margin-bottom: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px;">
                        <label class="form-label" style="margin-bottom: 6px;">Tanda Tangan Mengetahui:</label>
                        <div class="sig-tab-container">
                            <button type="button" id="tabBtnApproverUpload" onclick="switchApproverTab('upload')" class="sig-tab-btn active">
                                <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <span>Unggah PNG</span>
                            </button>
                            <button type="button" id="tabBtnApproverDraw" onclick="switchApproverTab('draw')" class="sig-tab-btn">
                                <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                <span>Buat TTD Langsung</span>
                            </button>
                        </div>

                        <!-- Tab Unggah Approver -->
                        <div id="tabContentApproverUpload">
                            <label class="sig-upload-box">
                                <input type="file" id="fileApproverSig" accept="image/png,image/jpeg,image/webp" style="display: none;" onchange="handleApproverFileUpload(event)">
                                <div style="font-size: 11px; font-weight: 600; color: #0f766e;">+ Pilih File TTD PNG / Gambar</div>
                                <div style="font-size: 10px; color: #94a3b8; margin-top: 2px;">PNG transparan direkomendasikan (maks. 2MB)</div>
                            </label>
                        </div>

                        <!-- Tab Draw Approver -->
                        <div id="tabContentApproverDraw" style="display: none;">
                            <div class="sig-canvas-box">
                                <canvas id="canvasApproverSig" class="sig-canvas-el" style="touch-action: none; width: 100%; height: 120px;"></canvas>
                                <div style="position: absolute; bottom: 4px; left: 6px; font-size: 9px; color: #94a3b8; pointer-events: none;">Goreskan tanda tangan di sini</div>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 6px;">
                                <button type="button" onclick="clearApproverPad()" class="btn btn-secondary" style="font-size: 11px; padding: 4px 8px;">Bersihkan</button>
                                <button type="button" onclick="saveApproverPad()" class="btn btn-primary" style="font-size: 11px; padding: 4px 10px; background: #0f766e;">Terapkan TTD</button>
                            </div>
                        </div>

                        <!-- Status TTD Approver -->
                        <div class="sig-status-badge">
                            <div style="width: 50px; height: 35px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                                <img id="previewApproverSigImg" src="" alt="TTD Mengetahui" style="max-height: 33px; max-width: 48px; object-fit: contain; display: none;">
                                <span id="previewApproverSigEmpty" style="font-size: 8px; color: #94a3b8; text-align: center;">Kosong<br>(Manual)</span>
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div id="previewApproverSigStatus" style="font-size: 11px; font-weight: 700; color: #334155;">Tanda Tangan Manual (Basah)</div>
                                <div style="font-size: 10px; color: #64748b;">Ruang 4 enter disediakan untuk tanda tangan fisik.</div>
                            </div>
                            <button type="button" onclick="removeApproverSig()" id="btnRemoveApproverSig" style="display: none; border: none; background: transparent; color: #e11d48; font-size: 11px; font-weight: 600; cursor: pointer; padding: 4px;">
                                Hapus
                            </button>
                        </div>
                    </div>

                    <div id="modalAlert" style="display: none; padding: 10px 14px; border-radius: 10px; font-size: 12px; margin-top: 10px;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="resetToDefault()" class="btn btn-secondary" style="font-size: 12px; padding: 7px 12px;">Reset Data Asli</button>
                    <button type="button" onclick="applyLocalOnly()" class="btn btn-secondary" style="font-size: 12px; padding: 7px 12px;">Terapkan ke Surat</button>
                    <button type="submit" id="btnSaveSig" class="btn btn-primary" style="font-size: 12px; padding: 7px 14px;">Simpan Permanen</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const defaultSigData = {
            letterNumber: @json($permit->reference_letter_number ?: \App\Models\ActivityPermit::generateReferenceLetterNumber($permit->ukm_id)),
            scheduleDayDate: @json($permit->formatted_schedule_day_date),
            picName: @json($permit->person_in_charge_name),
            picNim: @json($permit->person_in_charge_nim),
            title: @json($permit->approver_title_display),
            name: @json($permit->approver_name_display),
            nim: @json($permit->approver_nim_display),
            picSig: @json($permit->pic_signature_url ?: ''),
            approverSig: @json($permit->approver_signature_url ?: '')
        };

        const storageKey = 'sik_request_sig_{{ $permit->id }}';

        let currentPicSig = defaultSigData.picSig;
        let currentApproverSig = defaultSigData.approverSig;

        let picPadHelper = null;
        let approverPadHelper = null;

        function getTrimmedCanvas(sourceCanvas) {
            const ctx = sourceCanvas.getContext('2d');
            const width = sourceCanvas.width;
            const height = sourceCanvas.height;
            if (width === 0 || height === 0) return sourceCanvas;

            const imgData = ctx.getImageData(0, 0, width, height);
            const data = imgData.data;

            let hasAlpha = false;
            for (let i = 3; i < data.length; i += 4) {
                if (data[i] < 250) {
                    hasAlpha = true;
                    break;
                }
            }

            let minX = width, minY = height, maxX = 0, maxY = 0;
            let found = false;

            for (let y = 0; y < height; y++) {
                for (let x = 0; x < width; x++) {
                    const idx = (y * width + x) * 4;
                    const r = data[idx];
                    const g = data[idx + 1];
                    const b = data[idx + 2];
                    const a = data[idx + 3];

                    const isInk = hasAlpha ? (a > 15) : !(r > 242 && g > 242 && b > 242);

                    if (isInk) {
                        if (x < minX) minX = x;
                        if (x > maxX) maxX = x;
                        if (y < minY) minY = y;
                        if (y > maxY) maxY = y;
                        found = true;
                    }
                }
            }

            if (!found) return sourceCanvas;

            const padding = 10;
            minX = Math.max(0, minX - padding);
            minY = Math.max(0, minY - padding);
            maxX = Math.min(width, maxX + padding);
            maxY = Math.min(height, maxY + padding);

            const trimmedWidth = maxX - minX;
            const trimmedHeight = maxY - minY;

            const trimmedCanvas = document.createElement('canvas');
            trimmedCanvas.width = trimmedWidth;
            trimmedCanvas.height = trimmedHeight;
            const trimmedCtx = trimmedCanvas.getContext('2d');

            trimmedCtx.drawImage(
                sourceCanvas,
                minX, minY, trimmedWidth, trimmedHeight,
                0, 0, trimmedWidth, trimmedHeight
            );

            return trimmedCanvas;
        }

        function createPadHelper(canvasId) {
            const canvasEl = document.getElementById(canvasId);
            if (!canvasEl) return null;
            const ctx = canvasEl.getContext('2d');
            let isDrawing = false;
            let hasDrawn = false;

            let lastX = 0;
            let lastY = 0;

            function resize() {
                const rect = canvasEl.getBoundingClientRect();
                const w = Math.round(rect.width) || canvasEl.offsetWidth || canvasEl.parentElement?.clientWidth || 360;
                const h = Math.round(rect.height) || canvasEl.offsetHeight || 120;

                if (w > 0 && h > 0 && (canvasEl.width !== w || canvasEl.height !== h)) {
                    let tempImg = null;
                    if (hasStrokes && canvasEl.width > 0 && canvasEl.height > 0) {
                        try { tempImg = canvasEl.toDataURL(); } catch (e) {}
                    }

                    canvasEl.width = w;
                    canvasEl.height = h;

                    if (tempImg) {
                        const img = new Image();
                        img.onload = () => {
                            try { ctx.drawImage(img, 0, 0); } catch (e) {}
                        };
                        img.src = tempImg;
                    }
                }
            }

            function getPos(e) {
                const rect = canvasEl.getBoundingClientRect();
                const clientX = (e.touches && e.touches.length > 0) ? e.touches[0].clientX : e.clientX;
                const clientY = (e.touches && e.touches.length > 0) ? e.touches[0].clientY : e.clientY;
                return {
                    x: clientX - rect.left,
                    y: clientY - rect.top
                };
            }

            function startDraw(e) {
                if (e.button && e.button !== 0) return;
                if (isDrawing && e.type === 'mousedown') return;
                resize();
                isDrawing = true;
                hasStrokes = true;

                if (e.pointerId && canvasEl.setPointerCapture) {
                    try { canvasEl.setPointerCapture(e.pointerId); } catch (err) {}
                }

                const pos = getPos(e);
                lastX = pos.x;
                lastY = pos.y;

                ctx.fillStyle = '#000000';
                ctx.beginPath();
                ctx.arc(lastX, lastY, 1.8, 0, Math.PI * 2);
                ctx.fill();
            }

            function moveDraw(e) {
                if (!isDrawing) return;
                if (e.cancelable) e.preventDefault();

                const pos = getPos(e);

                ctx.strokeStyle = '#000000';
                ctx.lineWidth = 3.2;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';

                ctx.beginPath();
                ctx.moveTo(lastX, lastY);
                ctx.lineTo(pos.x, pos.y);
                ctx.stroke();

                lastX = pos.x;
                lastY = pos.y;
            }

            function endDraw(e) {
                if (!isDrawing) return;
                isDrawing = false;
                if (e.pointerId && canvasEl.releasePointerCapture) {
                    try { canvasEl.releasePointerCapture(e.pointerId); } catch (err) {}
                }
            }

            if (window.PointerEvent) {
                canvasEl.addEventListener('pointerdown', startDraw);
                canvasEl.addEventListener('pointermove', moveDraw);
                canvasEl.addEventListener('pointerup', endDraw);
                canvasEl.addEventListener('pointercancel', endDraw);
                window.addEventListener('pointerup', endDraw);
            }
            canvasEl.addEventListener('mousedown', startDraw);
            canvasEl.addEventListener('mousemove', moveDraw);
            window.addEventListener('mouseup', endDraw);

            canvasEl.addEventListener('touchstart', startDraw, { passive: false });
            canvasEl.addEventListener('touchmove', moveDraw, { passive: false });
            window.addEventListener('touchend', endDraw);

            resize();

            return {
                clear() {
                    ctx.clearRect(0, 0, canvasEl.width, canvasEl.height);
                    hasStrokes = false;
                },
                hasDrawn() {
                    return hasStrokes;
                },
                toDataURL() {
                    const trimmed = getTrimmedCanvas(canvasEl);
                    return trimmed.toDataURL('image/png');
                },
                initSize: resize
            };
        }

        function switchPicTab(tab) {
            const btnUpload = document.getElementById('tabBtnPicUpload');
            const btnDraw = document.getElementById('tabBtnPicDraw');
            const boxUpload = document.getElementById('tabContentPicUpload');
            const boxDraw = document.getElementById('tabContentPicDraw');

            if (tab === 'upload') {
                btnUpload.classList.add('active');
                btnDraw.classList.remove('active');
                boxUpload.style.display = 'block';
                boxDraw.style.display = 'none';
            } else {
                btnDraw.classList.add('active');
                btnUpload.classList.remove('active');
                boxDraw.style.display = 'block';
                boxUpload.style.display = 'none';
                setTimeout(() => {
                    if (!picPadHelper) picPadHelper = createPadHelper('canvasPicSig');
                    else picPadHelper.initSize();
                }, 50);
            }
        }

        function switchApproverTab(tab) {
            const btnUpload = document.getElementById('tabBtnApproverUpload');
            const btnDraw = document.getElementById('tabBtnApproverDraw');
            const boxUpload = document.getElementById('tabContentApproverUpload');
            const boxDraw = document.getElementById('tabContentApproverDraw');

            if (tab === 'upload') {
                btnUpload.classList.add('active');
                btnDraw.classList.remove('active');
                boxUpload.style.display = 'block';
                boxDraw.style.display = 'none';
            } else {
                btnDraw.classList.add('active');
                btnUpload.classList.remove('active');
                boxDraw.style.display = 'block';
                boxUpload.style.display = 'none';
                setTimeout(() => {
                    if (!approverPadHelper) approverPadHelper = createPadHelper('canvasApproverSig');
                    else approverPadHelper.initSize();
                }, 50);
            }
        }

        function handlePicFileUpload(e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file tanda tangan maksimal 2MB.');
                return;
            }
            const reader = new FileReader();
            reader.onload = (evt) => {
                const img = new Image();
                img.onload = () => {
                    const tempCanvas = document.createElement('canvas');
                    tempCanvas.width = img.width;
                    tempCanvas.height = img.height;
                    const tempCtx = tempCanvas.getContext('2d');
                    tempCtx.drawImage(img, 0, 0);
                    const trimmed = getTrimmedCanvas(tempCanvas);
                    currentPicSig = trimmed.toDataURL('image/png');
                    updatePicPreview();
                };
                img.src = evt.target.result;
            };
            reader.readAsDataURL(file);
        }

        function clearPicPad() {
            if (picPadHelper) picPadHelper.clear();
        }

        function savePicPad() {
            if (!picPadHelper || !picPadHelper.hasDrawn()) {
                alert('Silakan goreskan tanda tangan pada bidang terlebih dahulu.');
                return;
            }
            currentPicSig = picPadHelper.toDataURL();
            updatePicPreview();
        }

        function removePicSig() {
            currentPicSig = '';
            const f = document.getElementById('filePicSig');
            if (f) f.value = '';
            if (picPadHelper) picPadHelper.clear();
            updatePicPreview();
        }

        function updatePicPreview() {
            const img = document.getElementById('previewPicSigImg');
            const empty = document.getElementById('previewPicSigEmpty');
            const status = document.getElementById('previewPicSigStatus');
            const btnRemove = document.getElementById('btnRemovePicSig');

            if (currentPicSig) {
                img.src = currentPicSig;
                img.style.display = 'block';
                empty.style.display = 'none';
                status.innerText = 'Tanda Tangan Digital Terpasang';
                btnRemove.style.display = 'inline-block';
            } else {
                img.style.display = 'none';
                empty.style.display = 'block';
                status.innerText = 'Tanda Tangan Manual (Basah)';
                btnRemove.style.display = 'none';
            }
        }

        function handleApproverFileUpload(e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file tanda tangan maksimal 2MB.');
                return;
            }
            const reader = new FileReader();
            reader.onload = (evt) => {
                const img = new Image();
                img.onload = () => {
                    const tempCanvas = document.createElement('canvas');
                    tempCanvas.width = img.width;
                    tempCanvas.height = img.height;
                    const tempCtx = tempCanvas.getContext('2d');
                    tempCtx.drawImage(img, 0, 0);
                    const trimmed = getTrimmedCanvas(tempCanvas);
                    currentApproverSig = trimmed.toDataURL('image/png');
                    updateApproverPreview();
                };
                img.src = evt.target.result;
            };
            reader.readAsDataURL(file);
        }

        function clearApproverPad() {
            if (approverPadHelper) approverPadHelper.clear();
        }

        function saveApproverPad() {
            if (!approverPadHelper || !approverPadHelper.hasDrawn()) {
                alert('Silakan goreskan tanda tangan pada bidang terlebih dahulu.');
                return;
            }
            currentApproverSig = approverPadHelper.toDataURL();
            updateApproverPreview();
        }

        function removeApproverSig() {
            currentApproverSig = '';
            const f = document.getElementById('fileApproverSig');
            if (f) f.value = '';
            if (approverPadHelper) approverPadHelper.clear();
            updateApproverPreview();
        }

        function updateApproverPreview() {
            const img = document.getElementById('previewApproverSigImg');
            const empty = document.getElementById('previewApproverSigEmpty');
            const status = document.getElementById('previewApproverSigStatus');
            const btnRemove = document.getElementById('btnRemoveApproverSig');

            if (currentApproverSig) {
                img.src = currentApproverSig;
                img.style.display = 'block';
                empty.style.display = 'none';
                status.innerText = 'Tanda Tangan Digital Terpasang';
                btnRemove.style.display = 'inline-block';
            } else {
                img.style.display = 'none';
                empty.style.display = 'block';
                status.innerText = 'Tanda Tangan Manual (Basah)';
                btnRemove.style.display = 'none';
            }
        }

        function renderSheetSignatures() {
            const dispPic = document.getElementById('dispPicSig');
            const placeholderPic = document.getElementById('dispPicPlaceholder');
            if (currentPicSig) {
                dispPic.src = currentPicSig;
                dispPic.style.display = 'block';
                placeholderPic.style.display = 'none';
            } else {
                dispPic.style.display = 'none';
                placeholderPic.style.display = 'inline';
            }

            const dispApprover = document.getElementById('dispApproverSig');
            const placeholderApprover = document.getElementById('dispApproverPlaceholder');
            if (currentApproverSig) {
                dispApprover.src = currentApproverSig;
                dispApprover.style.display = 'block';
                placeholderApprover.style.display = 'none';
            } else {
                dispApprover.style.display = 'none';
                placeholderApprover.style.display = 'inline';
            }
        }

        function loadStoredSig() {
            try {
                const stored = localStorage.getItem(storageKey);
                if (stored) {
                    const data = JSON.parse(stored);
                    if (data.letterNumber) document.getElementById('dispLetterNumber').innerText = data.letterNumber;
                    if (data.scheduleDayDate) document.getElementById('dispScheduleDayDate').innerText = data.scheduleDayDate;
                    if (data.picName) document.getElementById('dispPicName').innerText = data.picName;
                    if (data.picNim) {
                        const cleanPicNim = data.picNim.replace(/^NIM\.\s*/i, '');
                        document.getElementById('dispPicNim').innerText = 'NIM. ' + cleanPicNim;
                    }
                    if (data.title) document.getElementById('dispApproverTitle').innerText = data.title.endsWith(',') ? data.title : (data.title + ',');
                    if (data.name) document.getElementById('dispApproverName').innerText = data.name;
                    if (data.nim) {
                        const cleanNim = data.nim.replace(/^NIM\.\s*/i, '');
                        document.getElementById('dispApproverNim').innerText = 'NIM. ' + cleanNim;
                    }
                    if (typeof data.picSig !== 'undefined') currentPicSig = data.picSig;
                    if (typeof data.approverSig !== 'undefined') currentApproverSig = data.approverSig;
                }
            } catch (e) {}

            renderSheetSignatures();
        }

        function openSigModal() {
            const rawLetterNumber = document.getElementById('dispLetterNumber').innerText.trim();
            const rawScheduleDayDate = document.getElementById('dispScheduleDayDate').innerText.trim();
            const rawPicName = document.getElementById('dispPicName').innerText.trim();
            const rawPicNim = document.getElementById('dispPicNim').innerText.replace(/^NIM\.\s*/i, '').trim();
            const rawTitle = document.getElementById('dispApproverTitle').innerText.replace(/,\s*$/, '').trim();
            const rawName = document.getElementById('dispApproverName').innerText.trim();
            const rawNim = document.getElementById('dispApproverNim').innerText.replace(/^NIM\.\s*/i, '').trim();

            document.getElementById('inputLetterNumber').value = rawLetterNumber;
            document.getElementById('inputScheduleDayDate').value = rawScheduleDayDate;
            document.getElementById('inputPicName').value = rawPicName;
            document.getElementById('inputPicNim').value = rawPicNim;
            document.getElementById('inputApproverTitle').value = rawTitle;
            document.getElementById('inputApproverName').value = rawName;
            document.getElementById('inputApproverNim').value = rawNim;

            updatePicPreview();
            updateApproverPreview();

            document.getElementById('modalAlert').style.display = 'none';
            document.getElementById('sigModal').style.display = 'flex';
        }

        function closeSigModal() {
            document.getElementById('sigModal').style.display = 'none';
        }

        function applyLocalOnly() {
            const letterNumber = document.getElementById('inputLetterNumber').value.trim();
            const scheduleDayDate = document.getElementById('inputScheduleDayDate').value.trim();
            const picName = document.getElementById('inputPicName').value.trim();
            const picNim = document.getElementById('inputPicNim').value.trim();
            const title = document.getElementById('inputApproverTitle').value.trim();
            const name = document.getElementById('inputApproverName').value.trim();
            const nim = document.getElementById('inputApproverNim').value.trim();

            if (letterNumber) document.getElementById('dispLetterNumber').innerText = letterNumber;
            if (scheduleDayDate) document.getElementById('dispScheduleDayDate').innerText = scheduleDayDate;
            if (picName) document.getElementById('dispPicName').innerText = picName;
            if (picNim) document.getElementById('dispPicNim').innerText = 'NIM. ' + picNim.replace(/^NIM\.\s*/i, '');
            if (title) document.getElementById('dispApproverTitle').innerText = title.endsWith(',') ? title : (title + ',');
            if (name) document.getElementById('dispApproverName').innerText = name;
            if (nim) document.getElementById('dispApproverNim').innerText = 'NIM. ' + nim.replace(/^NIM\.\s*/i, '');

            renderSheetSignatures();

            try {
                localStorage.setItem(storageKey, JSON.stringify({
                    letterNumber,
                    scheduleDayDate,
                    picName,
                    picNim,
                    title,
                    name,
                    nim,
                    picSig: currentPicSig,
                    approverSig: currentApproverSig
                }));
            } catch (e) {}

            closeSigModal();
        }

        function resetToDefault() {
            document.getElementById('inputLetterNumber').value = defaultSigData.letterNumber;
            document.getElementById('inputScheduleDayDate').value = defaultSigData.scheduleDayDate;
            document.getElementById('inputPicName').value = defaultSigData.picName;
            document.getElementById('inputPicNim').value = defaultSigData.picNim;
            document.getElementById('inputApproverTitle').value = defaultSigData.title;
            document.getElementById('inputApproverName').value = defaultSigData.name;
            document.getElementById('inputApproverNim').value = defaultSigData.nim;

            document.getElementById('dispLetterNumber').innerText = defaultSigData.letterNumber;
            document.getElementById('dispScheduleDayDate').innerText = defaultSigData.scheduleDayDate;
            document.getElementById('dispPicName').innerText = defaultSigData.picName;
            document.getElementById('dispPicNim').innerText = 'NIM. ' + (defaultSigData.picNim || '').replace(/^NIM\.\s*/i, '');
            document.getElementById('dispApproverTitle').innerText = defaultSigData.title + ',';
            document.getElementById('dispApproverName').innerText = defaultSigData.name;
            document.getElementById('dispApproverNim').innerText = 'NIM. ' + (defaultSigData.nim || '').replace(/^NIM\.\s*/i, '');

            currentPicSig = defaultSigData.picSig;
            currentApproverSig = defaultSigData.approverSig;

            updatePicPreview();
            updateApproverPreview();
            renderSheetSignatures();

            try {
                localStorage.removeItem(storageKey);
            } catch (e) {}

            closeSigModal();
        }

        function syncSigFromSheet() {
            const letterNumber = document.getElementById('dispLetterNumber').innerText.trim();
            const scheduleDayDate = document.getElementById('dispScheduleDayDate').innerText.trim();
            const picName = document.getElementById('dispPicName').innerText.trim();
            const picNim = document.getElementById('dispPicNim').innerText.replace(/^NIM\.\s*/i, '').trim();
            const title = document.getElementById('dispApproverTitle').innerText.replace(/,\s*$/, '').trim();
            const name = document.getElementById('dispApproverName').innerText.trim();
            const nim = document.getElementById('dispApproverNim').innerText.replace(/^NIM\.\s*/i, '').trim();
            try {
                localStorage.setItem(storageKey, JSON.stringify({
                    letterNumber,
                    scheduleDayDate,
                    picName,
                    picNim,
                    title,
                    name,
                    nim,
                    picSig: currentPicSig,
                    approverSig: currentApproverSig
                }));
            } catch (e) {}
        }

        async function submitSigForm(event) {
            event.preventDefault();
            const btn = document.getElementById('btnSaveSig');
            const alertBox = document.getElementById('modalAlert');
            const letterNumber = document.getElementById('inputLetterNumber').value.trim();
            const scheduleDayDate = document.getElementById('inputScheduleDayDate').value.trim();
            const picName = document.getElementById('inputPicName').value.trim();
            const picNim = document.getElementById('inputPicNim').value.trim();
            const title = document.getElementById('inputApproverTitle').value.trim();
            const name = document.getElementById('inputApproverName').value.trim();
            const nim = document.getElementById('inputApproverNim').value.trim();

            btn.disabled = true;
            btn.innerText = 'Menyimpan...';

            try {
                const response = await fetch('{{ route('mahasiswa.permits.request.update', $permit->id) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        reference_letter_number: letterNumber,
                        letter_schedule_day_date: scheduleDayDate,
                        person_in_charge_name: picName,
                        person_in_charge_nim: picNim,
                        approver_title: title,
                        approver_name: name,
                        approver_nim: nim,
                        pic_signature: currentPicSig,
                        approver_signature: currentApproverSig
                    })
                });

                const result = await response.json();
                if (result.success) {
                    applyLocalOnly();
                    alertBox.style.display = 'block';
                    alertBox.style.background = '#d1fae5';
                    alertBox.style.color = '#065f46';
                    alertBox.innerText = 'Berhasil disimpan permanen ke sistem!';
                    setTimeout(() => closeSigModal(), 1200);
                } else {
                    throw new Error(result.message || 'Gagal menyimpan');
                }
            } catch (err) {
                alertBox.style.display = 'block';
                alertBox.style.background = '#fee2e2';
                alertBox.style.color = '#991b1b';
                alertBox.innerText = 'Tersimpan lokal di lembar cetak: ' + err.message;
                applyLocalOnly();
                setTimeout(() => closeSigModal(), 1500);
            } finally {
                btn.disabled = false;
                btn.innerText = 'Simpan Permanen';
            }
        }

        document.addEventListener('DOMContentLoaded', loadStoredSig);
    </script>

</body>
</html>
