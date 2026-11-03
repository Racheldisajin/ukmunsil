<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Izin Kegiatan (SIK) - {{ $permit->permit_number ?? $permit->title }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        body {
            background-color: #f8fafc;
            color: #0f172a;
            padding: 30px 15px;
            font-size: 13px;
            line-height: 1.6;
        }
        .page {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            padding: 40px 50px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .no-print {
            max-width: 800px;
            margin: 0 auto 20px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 12px;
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
            background: #f1f5f9;
        }
        /* Kop Surat */
        .kop {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            padding-bottom: 15px;
            border-bottom: 3px double #0f172a;
            margin-bottom: 25px;
            text-align: center;
        }
        .kop-logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
        }
        .kop-text h2 {
            font-size: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #1e293b;
        }
        .kop-text h1 {
            font-size: 18px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #064e3b;
        }
        .kop-text p {
            font-size: 11px;
            color: #475569;
            margin-top: 2px;
        }
        .doc-title {
            text-align: center;
            margin-bottom: 25px;
        }
        .doc-title h3 {
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            text-decoration: underline;
            letter-spacing: 0.5px;
        }
        .doc-title p {
            font-size: 12px;
            font-weight: 700;
            font-family: monospace;
            color: #047857;
            margin-top: 4px;
        }
        table.meta-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        table.meta-table td {
            padding: 5px 8px;
            vertical-align: top;
            font-size: 12px;
        }
        table.meta-table td.label {
            width: 220px;
            font-weight: 600;
            color: #475569;
        }
        table.meta-table td.colon {
            width: 15px;
            font-weight: 700;
            text-align: center;
        }
        table.meta-table td.value {
            font-weight: 600;
            color: #0f172a;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }
        .badge-internal {
            background: #ccfbf1;
            color: #0f766e;
        }
        .badge-external {
            background: #f3e8ff;
            color: #6b21a8;
        }
        .rules-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 15px;
            margin: 20px 0;
            font-size: 11px;
            color: #334155;
        }
        .rules-box ol {
            padding-left: 18px;
            margin-top: 5px;
        }
        .rules-box li {
            margin-bottom: 3px;
        }
        .signatures {
            margin-top: 35px;
            display: flex;
            justify-content: space-between;
        }
        .sig-block {
            width: 45%;
            text-align: center;
        }
        .sig-space {
            height: 65px;
        }
        .qr-seal {
            display: inline-block;
            border: 1px dashed #cbd5e1;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 10px;
            font-family: monospace;
            color: #047857;
            background: #f0fdf4;
            margin-top: 8px;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .page {
                border: none;
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            &larr; Kembali
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            🖨️ Cetak Lembar SIK (PDF)
        </button>
    </div>

    <div class="page">
        <!-- Kop Surat -->
        <div class="kop">
            <div class="kop-text">
                <h2>Kementerian Pendidikan Tinggi, Sains, dan Teknologi</h2>
                <h1>Universitas Siliwangi</h1>
                <h2>Biro Akademik, Kemahasiswaan, dan Alumni</h2>
                <p>Jl. Siliwangi No. 24, Tasikmalaya, Jawa Barat 46115 | Telp: (0265) 330634 | Laman: kemahasiswaan.unsil.ac.id</p>
            </div>
        </div>

        <!-- Title -->
        <div class="doc-title">
            <h3>Surat Izin Kegiatan (SIK) Ormawa</h3>
            <p>Nomor: {{ $permit->permit_number ?? 'SIK/KM-UNSIL/' . date('Y') . '/DRAFT' }}</p>
        </div>

        <p style="margin-bottom: 12px; font-size: 12px;">
            Berdasarkan permohonan yang diajukan oleh Pengurus Organisasi Kemahasiswaan terkait permohonan izin pelaksanaan kegiatan, Bagian Kemahasiswaan Universitas Siliwangi dengan ini menerbitkan izin kepada:
        </p>

        <!-- Meta Table -->
        <table class="meta-table">
            <tr>
                <td class="label">Penyelenggara Kegiatan</td>
                <td class="colon">:</td>
                <td class="value"><strong>{{ $permit->organizer_display }}</strong></td>
            </tr>
            <tr>
                <td class="label">Klasifikasi / Lingkup SIK</td>
                <td class="colon">:</td>
                <td class="value">
                    <span class="badge {{ $permit->isExternal() ? 'badge-external' : 'badge-internal' }}">
                        {{ $permit->isExternal() ? 'SIK Eksternal (Luar Kampus / Instansi Mitra)' : 'SIK Internal (Lingkungan Kampus Unsil)' }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="label">Nama / Judul Kegiatan</td>
                <td class="colon">:</td>
                <td class="value"><strong>{{ $permit->title }}</strong></td>
            </tr>
            <tr>
                <td class="label">Hari &amp; Tanggal Pelaksanaan</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ $permit->start_date->translatedFormat('l, d F Y') }}
                    @if($permit->end_date && $permit->end_date->ne($permit->start_date))
                        s.d. {{ $permit->end_date->translatedFormat('l, d F Y') }}
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label">Waktu Pelaksanaan</td>
                <td class="colon">:</td>
                <td class="value">{{ $permit->start_time ?: '08:00' }} &minus; {{ $permit->end_time ?: 'Selesai' }} WIB</td>
            </tr>
            <tr>
                <td class="label">Lokasi / Tempat Pelaksanaan</td>
                <td class="colon">:</td>
                <td class="value"><strong>{{ $permit->location }}</strong></td>
            </tr>
            <tr>
                <td class="label">Estimasi Jumlah Peserta</td>
                <td class="colon">:</td>
                <td class="value">{{ $permit->participant_count }} Orang (Sasaran: {{ $permit->target_audience ?: 'Mahasiswa / Umum' }})</td>
            </tr>
            <tr>
                <td class="label">Penanggung Jawab / Ketua Pelaksana</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ $permit->person_in_charge_name }}
                    @if($permit->person_in_charge_nim)
                        (NIM. {{ $permit->person_in_charge_nim }})
                    @endif
                    &bull; HP: {{ $permit->person_in_charge_phone }}
                </td>
            </tr>
            <tr>
                <td class="label">Status Verifikasi Sistem</td>
                <td class="colon">:</td>
                <td class="value" style="color: #047857; font-weight: 800;">
                    RESMI DISETUJUI &amp; TERCATAT
                </td>
            </tr>
        </table>

        <!-- Ketentuan Ketertiban & Keamanan -->
        <div class="rules-box">
            <strong>Ketentuan &amp; Kewajiban Penyelenggaraan:</strong>
            <ol>
                <li>Penanggung jawab kegiatan wajib memelihara ketertiban, kebersihan, serta nama baik almamater Universitas Siliwangi selama kegiatan berlangsung.</li>
                <li>Untuk kegiatan eksternal, peserta wajib mematuhi seluruh peraturan lalu lintas dan ketentuan tempat pelaksanaan di luar kampus.</li>
                <li>Wajib berkoordinasi dengan petugas keamanan kampus (Satpam) dan pengelola gedung apabila menggunakan fasilitas internal.</li>
                <li>Surat izin ini wajib ditunjukkan kepada petugas berwenang bila sewaktu-waktu dilakukan pemeriksaan legalitas kegiatan.</li>
            </ol>
        </div>

        <!-- Tanda Tangan -->
        <div class="signatures">
            <div class="sig-block">
                <p>Tasikmalaya, {{ $permit->created_at->translatedFormat('d F Y') }}</p>
                <p><strong>Ketua / Penanggung Jawab,</strong></p>
                <div class="sig-space"></div>
                <p style="text-decoration: underline; font-weight: 700;">{{ $permit->person_in_charge_name }}</p>
                <p style="font-size: 11px; color: #475569;">NIM. {{ $permit->person_in_charge_nim ?? '220101001' }}</p>
            </div>

            <div class="sig-block">
                <p>Disahkan pada: {{ $permit->approved_at ? $permit->approved_at->translatedFormat('d F Y') : date('d F Y') }}</p>
                <p><strong>a.n. Biro Kemahasiswaan &amp; Alumni,</strong></p>
                <div class="sig-space"></div>
                <p style="text-decoration: underline; font-weight: 700;">
                    {{ $permit->reviewer ? $permit->reviewer->name : 'Biro Kemahasiswaan Unsil' }}
                </p>
                <p style="font-size: 11px; color: #475569;">
                    NIP. {{ $permit->reviewer?->nip_nim ?? '198501152010121002' }}
                </p>
                <div class="qr-seal">
                    🛡️ Terverifikasi Digital Kemahasiswaan: {{ $permit->permit_number }}
                </div>
            </div>
        </div>

    </div>

</body>
</html>

