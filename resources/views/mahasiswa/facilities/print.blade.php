<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Bukti Peminjaman Fasilitas - {{ $booking->booking_code }}</title>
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
        .doc-title span { font-size: 11px; font-weight: 700; color: #064e3b; font-family: monospace; }

        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 11px; }
        .meta-table td { padding: 6px 8px; vertical-align: top; border-bottom: 1px solid #f1f5f9; }
        .meta-table td.label { width: 200px; font-weight: 600; color: #475569; }
        .meta-table td.colon { width: 12px; text-align: center; font-weight: 600; }
        .meta-table td.value { font-weight: 700; color: #0f172a; }

        .rules-box { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 12px 16px; margin: 20px 0; font-size: 10.5px; }
        .rules-box h4 { font-size: 11px; font-weight: 800; color: #0f172a; margin-bottom: 4px; text-transform: uppercase; }
        .rules-box ol { padding-left: 18px; color: #334155; line-height: 1.6; }

        .signatures { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 40px; text-align: center; font-size: 11px; }
        .sign-box { display: flex; flex-direction: column; justify-content: space-between; height: 125px; }
        .sign-box .role { font-weight: 600; color: #475569; line-height: 1.3; }
        .sign-box .name { font-weight: 800; text-decoration: underline; color: #0f172a; }
        .sign-box .id-num { font-size: 10px; color: #64748b; font-family: monospace; }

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
        <a href="javascript:history.back()" class="btn-back">&larr; Kembali</a>
        <button onclick="window.print()" class="btn-print">
            <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    <div class="page">
        <!-- Kop Surat -->
        <div class="kop-surat">
            <img src="{{ asset('images/logo-unsil.png') }}" alt="Logo Universitas Siliwangi">
            <div class="kop-text">
                <h2>Kementerian Pendidikan Tinggi, Sains, dan Teknologi</h2>
                <h1>Universitas Siliwangi</h1>
                <h2>Biro Kemahasiswaan dan Alumni</h2>
                <p>Jl. Siliwangi No. 24, Kota Tasikmalaya, Jawa Barat 46115 | Laman: unsil.ac.id | Email: kemahasiswaan@unsil.ac.id</p>
            </div>
        </div>

        <!-- Document Title -->
        <div class="doc-title">
            <h3>Surat Pengesahan Izin Peminjaman Sarana & Prasarana Kampus</h3>
            <span>KODE REGISTRASI: {{ $booking->booking_code }}</span>
        </div>

        <p style="margin-bottom: 14px; text-align: justify;">
            Berdasarkan permohonan yang diajukan oleh Pengurus Organisasi Kemahasiswaan dan hasil verifikasi ketersediaan jadwal pada Sistem Informasi Manajemen UKM, Biro Kemahasiswaan Universitas Siliwangi memberikan izin peminjaman fasilitas dengan rincian sebagai berikut:
        </p>

        <!-- Meta Table -->
        <table class="meta-table">
            <tr>
                <td class="label">Nama Organisasi / UKM</td>
                <td class="colon">:</td>
                <td class="value">{{ $booking->ukm->name }}</td>
            </tr>
            <tr>
                <td class="label">Nama Fasilitas / Ruangan</td>
                <td class="colon">:</td>
                <td class="value">{{ $booking->facility->name }} ({{ $booking->facility->isRoom() ? 'Ruangan / Gedung' : 'Inventaris / Sarana' }})</td>
            </tr>
            <tr>
                <td class="label">Lokasi Fasilitas</td>
                <td class="colon">:</td>
                <td class="value">{{ $booking->facility->location ?? 'Kampus Universitas Siliwangi' }}</td>
            </tr>
            <tr>
                <td class="label">Agenda / Nama Kegiatan</td>
                <td class="colon">:</td>
                <td class="value">{{ $booking->purpose }}</td>
            </tr>
            <tr>
                <td class="label">Jadwal Mulai Penggunaan</td>
                <td class="colon">:</td>
                <td class="value">{{ $booking->start_time->isoFormat('dddd, D MMMM Y • HH:mm') }} WIB</td>
            </tr>
            <tr>
                <td class="label">Jadwal Selesai Penggunaan</td>
                <td class="colon">:</td>
                <td class="value">{{ $booking->end_time->isoFormat('dddd, D MMMM Y • HH:mm') }} WIB</td>
            </tr>
            <tr>
                <td class="label">Penanggung Jawab Lapangan</td>
                <td class="colon">:</td>
                <td class="value">{{ $booking->borrower_name }} (Kontak: {{ $booking->borrower_phone }})</td>
            </tr>
            <tr>
                <td class="label">Status Pengesahan</td>
                <td class="colon">:</td>
                <td class="value" style="color: #065f46;">DISETUJUI & TERCATAT RESMI</td>
            </tr>
            <tr>
                <td class="label">Catatan Khusus Verifikator</td>
                <td class="colon">:</td>
                <td class="value">{{ $booking->admin_notes ?? 'Harap mematuhi tata tertib sarana dan prasarana kampus.' }}</td>
            </tr>
        </table>

        <!-- Rules Box -->
        <div class="rules-box">
            <h4>Ketentuan & Kewajiban Peminjam:</h4>
            <ol>
                <li>Surat bukti ini wajib ditunjukkan kepada petugas keamanan kampus / pengelola gedung sebelum pemakaian.</li>
                <li>Peminjam bertanggung jawab penuh atas keamanan, kebersihan, ketertiban, dan keutuhan fasilitas selama kegiatan berlangsung.</li>
                <li>Dilarang merokok, membuang sampah sembarangan, atau memindahkan aset/inventaris tanpa izin pengelola.</li>
                <li>Segala bentuk kerusakan yang timbul akibat kelalaian panitia menjadi tanggung jawab penuh organisasi peminjam.</li>
            </ol>
        </div>

        <p style="margin-top: 14px; text-align: right; font-size: 11px;">
            Tasikmalaya, {{ ($booking->approved_at ?? now())->isoFormat('D MMMM Y') }}
        </p>

        <!-- Signatures -->
        <div class="signatures">
            <div class="sign-box">
                <span class="role">Penanggung Jawab / Ketua UKM,<br>{{ $booking->ukm->name }}</span>
                <div>
                    <p class="name">{{ $booking->borrower_name }}</p>
                    <p class="id-num">KTM / Penanggung Jawab</p>
                </div>
            </div>
            <div class="sign-box">
                <span class="role">Mengetahui & Mengesahkan,<br>Pengelola Sarpras / Kemahasiswaan</span>
                <div>
                    <p class="name">{{ $booking->approver->name ?? 'Biro Kemahasiswaan' }}</p>
                    <p class="id-num">NIP: {{ $booking->approver->nip_nim ?? '198501012010121001' }}</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

