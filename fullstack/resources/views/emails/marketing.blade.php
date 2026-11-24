<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectLine }}</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #F8FAFC;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #1E293B;
            -webkit-font-smoothing: antialiased;
        }
        .wrapper {
            width: 100%;
            background-color: #F8FAFC;
            padding: 30px 15px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #FFFFFF;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid #E2E8F0;
        }
        .header {
            background-color: #1D2F8C;
            padding: 24px 30px;
            text-align: left;
        }
        .header h1 {
            color: #FFFFFF;
            font-size: 18px;
            margin: 0;
            font-weight: 700;
            letter-spacing: -0.01em;
        }
        .content {
            padding: 32px 30px;
            font-size: 14px;
            line-height: 1.7;
            color: #334155;
        }
        .footer {
            background-color: #F1F5F9;
            padding: 24px 30px;
            text-align: center;
            font-size: 11px;
            color: #64748B;
            line-height: 1.6;
            border-top: 1px solid #E2E8F0;
        }
        .footer a {
            color: #1D2F8C;
            text-decoration: underline;
            font-weight: 600;
        }
        .unsubscribe-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 16px;
            background-color: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            color: #475569 !important;
            text-decoration: none !important;
            font-size: 11px;
            font-weight: 600;
        }
        .unsubscribe-btn:hover {
            background-color: #F8FAFC;
            color: #0F172A !important;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            {{-- Header --}}
            <div class="header" style="background-color: {{ $brand?->warna_utama ?: '#1D2F8C' }};">
                <h1>{{ $brand?->nama ?: 'Razen Smart Service' }}</h1>
            </div>

            {{-- Badan Pesan --}}
            <div class="content">
                @if(strip_tags($contentBody) !== $contentBody)
                    {!! $contentBody !!}
                @else
                    {!! nl2br(e($contentBody)) !!}
                @endif
            </div>

            {{-- Footer Kepatuhan Email Standar (BC-04) --}}
            <div class="footer">
                <div>
                    Email ini dikirimkan ke <strong>{{ $lead->email }}</strong> atas nama <strong>{{ $brand?->nama_perusahaan ?: ($brand?->nama ?: 'Razen Smart Service') }}</strong>.
                </div>
                <div style="margin-top: 6px;">
                    Anda menerima email ini karena terdaftar pada basis kontak solusi dan layanan kami. Jika Anda tidak ingin lagi menerima pesan pemasaran melalui email ini, Anda dapat berhenti berlangganan kapan saja.
                </div>
                <div style="margin-top: 12px;">
                    <a href="{{ $unsubscribeUrl }}" class="unsubscribe-btn">
                        Berhenti Berlangganan (1-Klik Unsubscribe) &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
