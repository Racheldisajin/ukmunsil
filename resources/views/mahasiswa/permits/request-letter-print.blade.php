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
            max-width: 460px;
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
        }

        .modal-body {
            padding: 18px 20px;
        }

        .modal-footer {
            padding: 14px 20px;
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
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
                <div class="sig-space">
                    <br><br><br><br>
                </div>
                <p class="sig-name editable-field" id="dispPicName" contenteditable="true" title="Klik langsung untuk mengedit nama Ketua Pelaksana" onblur="syncSigFromSheet()">{{ $permit->person_in_charge_name }}</p>
                <p class="sig-nim editable-field" id="dispPicNim" contenteditable="true" title="Klik langsung untuk mengedit NIM Ketua Pelaksana" onblur="syncSigFromSheet()">{{ str_starts_with($permit->person_in_charge_nim ?? '', 'NIM.') ? $permit->person_in_charge_nim : ('NIM. ' . ($permit->person_in_charge_nim ?: '-')) }}</p>
            </div>

            <div class="sig-block">
                <p>Mengetahui,</p>
                <p id="dispApproverTitle" class="editable-field" contenteditable="true" title="Klik langsung untuk mengedit jabatan manual" onblur="syncSigFromSheet()">{{ $permit->approver_title_display }},</p>
                <div class="sig-space">
                    <br><br><br><br>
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
                    <h3 style="margin: 0; font-size: 15px; font-weight: 700; color: #0f172a;">Isi Manual Nomor Surat & TTD</h3>
                    <p style="margin: 3px 0 0 0; font-size: 11px; color: #64748b;">Sesuaikan nomor surat, nama, jabatan, atau NIM penandatangan.</p>
                </div>
                <button type="button" onclick="closeSigModal()" style="border: none; background: transparent; cursor: pointer; color: #94a3b8; padding: 4px;">
                    <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="sigForm" onsubmit="submitSigForm(event)">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="inputLetterNumber">Nomor Surat Permohonan</label>
                        <input type="text" id="inputLetterNumber" class="form-input" placeholder="Contoh: 020/KM/UN58.33.4/2026">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="inputScheduleDayDate">Hari, Tanggal Pelaksanaan</label>
                        <input type="text" id="inputScheduleDayDate" class="form-input" placeholder="Contoh: Kamis - Senin, 5 - 9 November 2026">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="inputApproverTitle">Jabatan Penandatangan (Mengetahui)</label>
                        <input type="text" id="inputApproverTitle" class="form-input" placeholder="Contoh: Ketua Umum UKM Taekwondo Siliwangi">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="inputApproverName">Nama Lengkap Penandatangan (Mengetahui)</label>
                        <input type="text" id="inputApproverName" class="form-input" placeholder="Contoh: Ahmad Farhan">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="inputApproverNim">NIM Penandatangan (Mengetahui)</label>
                        <input type="text" id="inputApproverNim" class="form-input" placeholder="Contoh: 220102001">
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
            title: @json($permit->approver_title_display),
            name: @json($permit->approver_name_display),
            nim: @json($permit->approver_nim_display)
        };

        const storageKey = 'sik_request_sig_{{ $permit->id }}';

        function loadStoredSig() {
            try {
                const stored = localStorage.getItem(storageKey);
                if (stored) {
                    const data = JSON.parse(stored);
                    if (data.letterNumber) document.getElementById('dispLetterNumber').innerText = data.letterNumber;
                    if (data.scheduleDayDate) document.getElementById('dispScheduleDayDate').innerText = data.scheduleDayDate;
                    if (data.title) document.getElementById('dispApproverTitle').innerText = data.title.endsWith(',') ? data.title : (data.title + ',');
                    if (data.name) document.getElementById('dispApproverName').innerText = data.name;
                    if (data.nim) {
                        const cleanNim = data.nim.replace(/^NIM\.\s*/i, '');
                        document.getElementById('dispApproverNim').innerText = 'NIM. ' + cleanNim;
                    }
                }
            } catch (e) {}
        }

        function openSigModal() {
            const rawLetterNumber = document.getElementById('dispLetterNumber').innerText.trim();
            const rawScheduleDayDate = document.getElementById('dispScheduleDayDate').innerText.trim();
            const rawTitle = document.getElementById('dispApproverTitle').innerText.replace(/,\s*$/, '').trim();
            const rawName = document.getElementById('dispApproverName').innerText.trim();
            const rawNim = document.getElementById('dispApproverNim').innerText.replace(/^NIM\.\s*/i, '').trim();

            document.getElementById('inputLetterNumber').value = rawLetterNumber;
            document.getElementById('inputScheduleDayDate').value = rawScheduleDayDate;
            document.getElementById('inputApproverTitle').value = rawTitle;
            document.getElementById('inputApproverName').value = rawName;
            document.getElementById('inputApproverNim').value = rawNim;
            document.getElementById('modalAlert').style.display = 'none';
            document.getElementById('sigModal').style.display = 'flex';
        }

        function closeSigModal() {
            document.getElementById('sigModal').style.display = 'none';
        }

        function applyLocalOnly() {
            const letterNumber = document.getElementById('inputLetterNumber').value.trim();
            const scheduleDayDate = document.getElementById('inputScheduleDayDate').value.trim();
            const title = document.getElementById('inputApproverTitle').value.trim();
            const name = document.getElementById('inputApproverName').value.trim();
            const nim = document.getElementById('inputApproverNim').value.trim();

            if (letterNumber) document.getElementById('dispLetterNumber').innerText = letterNumber;
            if (scheduleDayDate) document.getElementById('dispScheduleDayDate').innerText = scheduleDayDate;
            if (title) document.getElementById('dispApproverTitle').innerText = title.endsWith(',') ? title : (title + ',');
            if (name) document.getElementById('dispApproverName').innerText = name;
            if (nim) document.getElementById('dispApproverNim').innerText = 'NIM. ' + nim;

            try {
                localStorage.setItem(storageKey, JSON.stringify({ letterNumber, scheduleDayDate, title, name, nim }));
            } catch (e) {}

            closeSigModal();
        }

        function resetToDefault() {
            document.getElementById('inputLetterNumber').value = defaultSigData.letterNumber;
            document.getElementById('inputScheduleDayDate').value = defaultSigData.scheduleDayDate;
            document.getElementById('inputApproverTitle').value = defaultSigData.title;
            document.getElementById('inputApproverName').value = defaultSigData.name;
            document.getElementById('inputApproverNim').value = defaultSigData.nim;

            document.getElementById('dispLetterNumber').innerText = defaultSigData.letterNumber;
            document.getElementById('dispScheduleDayDate').innerText = defaultSigData.scheduleDayDate;
            document.getElementById('dispApproverTitle').innerText = defaultSigData.title + ',';
            document.getElementById('dispApproverName').innerText = defaultSigData.name;
            document.getElementById('dispApproverNim').innerText = 'NIM. ' + defaultSigData.nim;

            try {
                localStorage.removeItem(storageKey);
            } catch (e) {}

            closeSigModal();
        }

        function syncSigFromSheet() {
            const letterNumber = document.getElementById('dispLetterNumber').innerText.trim();
            const scheduleDayDate = document.getElementById('dispScheduleDayDate').innerText.trim();
            const title = document.getElementById('dispApproverTitle').innerText.replace(/,\s*$/, '').trim();
            const name = document.getElementById('dispApproverName').innerText.trim();
            const nim = document.getElementById('dispApproverNim').innerText.replace(/^NIM\.\s*/i, '').trim();
            try {
                localStorage.setItem(storageKey, JSON.stringify({ letterNumber, scheduleDayDate, title, name, nim }));
            } catch (e) {}
        }

        async function submitSigForm(event) {
            event.preventDefault();
            const btn = document.getElementById('btnSaveSig');
            const alertBox = document.getElementById('modalAlert');
            const letterNumber = document.getElementById('inputLetterNumber').value.trim();
            const scheduleDayDate = document.getElementById('inputScheduleDayDate').value.trim();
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
                        approver_title: title,
                        approver_name: name,
                        approver_nim: nim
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
