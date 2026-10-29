<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; }
        .wrapper { width: 100%; max-width: 600px; margin: 30px auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }
        .header { background: linear-gradient(135deg, #065f46 0%, #047857 50%, #0f172a 100%); padding: 32px 24px; text-align: center; color: #ffffff; }
        .header h1 { margin: 8px 0 0; font-size: 20px; font-weight: 800; letter-spacing: -0.5px; }
        .header p { margin: 4px 0 0; font-size: 12px; color: #a7f3d0; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; }
        .content { padding: 32px 24px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 9999px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 16px; background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .title { font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 12px; }
        .message { font-size: 14px; line-height: 1.6; color: #475569; margin: 0 0 24px; }
        .button-wrapper { text-align: center; margin: 32px 0 16px; }
        .btn { display: inline-block; padding: 12px 28px; background-color: #047857; color: #ffffff !important; text-decoration: none; font-size: 13px; font-weight: 700; border-radius: 10px; box-shadow: 0 2px 4px rgba(4, 120, 87, 0.2); }
        .footer { padding: 20px 24px; background-color: #f8fafc; border-top: 1px solid #e2e8f0; font-size: 11px; color: #94a3b8; text-align: center; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Header -->
        <div class="header">
            <p>Universitas Siliwangi</p>
            <h1>Sistem Informasi Manajemen UKM</h1>
        </div>

        <!-- Body Content -->
        <div class="content">
            <span class="badge">{{ strtoupper(str_replace('_', ' ', $type)) }}</span>

            <h2 class="title">{{ $title }}</h2>

            <p style="font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 12px;">
                Halo, {{ $recipientName ?: 'Rekan Mahasiswa' }}
            </p>

            <p class="message">
                {{ $messageText }}
            </p>

            @if($url)
                <div class="button-wrapper">
                    <a href="{{ $url }}" class="btn" target="_blank">
                        Buka & Tinjau di Portal UKM &rarr;
                    </a>
                </div>
                <p style="font-size: 11px; color: #94a3b8; text-align: center; margin-top: 8px;">
                    Atau salin tautan berikut ke peramban Anda:<br>
                    <a href="{{ $url }}" style="color: #047857; word-break: break-all;">{{ $url }}</a>
                </p>
            @endif
        </div>

        <!-- Footer -->
        <div class="footer">
            <p style="margin: 0 0 4px;">Pemberitahuan otomatis dari <strong>SIM-UKM Universitas Siliwangi</strong>.</p>
            <p style="margin: 0;">Gedung Pusat Kegiatan Mahasiswa (PKM), Jl. Siliwangi No. 24, Tasikmalaya, Jawa Barat.</p>
        </div>
    </div>
</body>
</html>

