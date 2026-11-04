<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Permohonan Izin Kegiatan - {{ $permit->reference_letter_number ?: $permit->title }}</title>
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
            line-height: 1.5;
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

        .page {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            padding: 40px 60px 50px 60px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        /* Kop Surat Ormawa / UKM */
        .kop {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            padding-bottom: 12px;
            border-bottom: 3px double #000000;
            margin-bottom: 22px;
            text-align: center;
        }

        .kop-logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .kop-text h3 {
            font-size: 11pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .kop-text h2 {
            font-size: 13pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
            margin-bottom: 2px;
        }

        .kop-text h1 {
            font-size: 12pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .kop-text p {
            font-size: 9pt;
            line-height: 1.35;
        }

        /* Meta Header Surat */
        .letter-meta-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 12pt;
        }

        .meta-left table {
            border-collapse: collapse;
        }

        .meta-left td {
            padding: 1.5px 0;
            vertical-align: top;
        }

        .meta-right {
            text-align: right;
            white-space: nowrap;
        }

        /* Yth */
        .letter-recipient {
            margin-bottom: 20px;
            line-height: 1.4;
        }

        /* Isi */
        .letter-body {
            text-align: justify;
            margin-bottom: 25px;
        }

        .letter-body p {
            margin-bottom: 12px;
            text-indent: 36px;
        }

        .letter-body p.no-indent {
            text-indent: 0;
        }

        .schedule-table {
            width: 100%;
            margin: 12px 0 16px 0;
            padding-left: 36px;
            border-collapse: collapse;
        }

        .schedule-table td {
            padding: 3px 0;
            vertical-align: top;
            font-size: 11.5pt;
        }

        .schedule-table td.colon {
            width: 15px;
            text-align: center;
        }

        /* Tanda Tangan */
        .signature-grid {
            margin-top: 35px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            font-size: 11.5pt;
            text-align: center;
        }

        .sig-block {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .sig-space {
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sig-name {
            font-weight: 700;
            text-decoration: underline;
        }

        .qr-section {
            margin-top: 35px;
            padding-top: 15px;
            border-top: 1px dashed #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 9px;
            color: #64748b;
        }

        .qr-badge {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }

            .page {
                border: none;
                box-shadow: none;
                padding: 20mm 20mm 20mm 20mm;
                max-width: 100%;
                width: 100%;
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
                🖨️ Cetak Surat Permohonan (PDF)
            </button>
        </div>
    </div>

    <div class="page">
        <!-- Kop Surat Ormawa / Panitia Pelaksana -->
        <div class="kop">
            @if($permit->ukm && $permit->ukm->logo_url)
                <img src="{{ $permit->ukm->logo_url }}" alt="Logo {{ $permit->organizer_display }}" class="kop-logo"
                     onerror="this.src='{{ asset('images/logo-unsil.png') }}'">
            @else
                <img src="{{ asset('images/logo-unsil.png') }}" alt="Logo Universitas Siliwangi" class="kop-logo"
                     onerror="this.style.display='none'">
            @endif
            <div class="kop-text">
                <h3>KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</h3>
                <h1>UNIVERSITAS SILIWANGI</h1>
                <h2>{{ $permit->organizer_display }}</h2>
                <p>Kampus Universitas Siliwangi, Jalan Siliwangi Nomor 24 Kota Tasikmalaya 46115</p>
                <p>Surel / Kontak: {{ $permit->person_in_charge_phone }} | Sistem Informasi Mahasiswa (SIM UKM)</p>
            </div>
        </div>

        <!-- Meta Header Surat Permohonan -->
        <div class="letter-meta-header">
            <div class="meta-left">
                <table>
                    <tr>
                        <td style="width: 85px;">Nomor</td>
                        <td style="width: 15px; text-align: center;">:</td>
                        <td><strong>{{ $permit->reference_letter_number ?: \App\Models\ActivityPermit::generateReferenceLetterNumber($permit->ukm_id) }}</strong></td>
                    </tr>
                    <tr>
                        <td>Lampiran</td>
                        <td style="text-align: center;">:</td>
                        <td>1 (satu) Berkas Proposal Kegiatan</td>
                    </tr>
                    <tr>
                        <td>Hal</td>
                        <td style="text-align: center;">:</td>
                        <td><strong>Permohonan Izin Kegiatan (SIK)</strong></td>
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
                Yth. <strong>Wakil Rektor Bidang Kemahasiswaan dan Alumni</strong><br>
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
                Sehubungan dengan program kerja dan agenda kegiatan mahasiswa pada <strong>{{ $permit->organizer_display }}</strong>, bersama ini kami mengajukan permohonan izin penyelenggaraan kegiatan resmi kampus <strong>"{{ $permit->title }}"</strong> yang insya Allah akan dilaksanakan pada:
            </p>

            <table class="schedule-table">
                <tr>
                    <td style="width: 130px;">Hari, Tanggal</td>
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
                    <td>Tempat / Lokasi</td>
                    <td class="colon">:</td>
                    <td><strong>{{ $permit->location }}</strong></td>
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
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data={{ urlencode(route('sik.verify', $permit->permit_number ?: $permit->id)) }}"
                         alt="QR Validasi" style="width: 60px; height: 60px; border: 1px solid #e2e8f0; padding: 2px;">
                </div>
                <p class="sig-name">{{ $permit->person_in_charge_name }}</p>
                <p>NIM. {{ $permit->person_in_charge_nim ?: '-' }}</p>
            </div>

            <div class="sig-block">
                <p>Mengetahui,</p>
                <p>Ketua Umum {{ $permit->organizer_display }},</p>
                <div class="sig-space">
                    <span style="color: #64748b; font-size: 10pt; font-style: italic;">[Tanda Tangan Digital]</span>
                </div>
                <p class="sig-name">{{ $permit->ukm?->leader?->name ?: $permit->user->name }}</p>
                <p>NIM. {{ $permit->ukm?->leader?->nip_nim ?: $permit->user->nip_nim ?? '-' }}</p>
            </div>
        </div>

        <!-- Footer Audit Verification -->
        <div class="qr-section">
            <div class="qr-badge">
                <span>🛡️ Dokumen Pengajuan Permohonan Izin Kegiatan Resmi (SIM UKM Universitas Siliwangi)</span>
            </div>
            <div>
                <span>ID Pengajuan: #{{ $permit->id }} &bull; Tanggal: {{ $permit->created_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>
    </div>

</body>
</html>

