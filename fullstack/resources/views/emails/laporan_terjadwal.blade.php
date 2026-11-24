<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Analitik Pemasaran Terjadwal</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #F8FAFC; color: #0F172A; margin: 0; padding: 24px 12px; }
        .container { max-width: 680px; margin: 0 auto; background: #FFFFFF; border-radius: 12px; border: 1px solid #E2E8F0; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .header { background: #1D2F8C; padding: 24px; color: #FFFFFF; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 700; }
        .header p { margin: 6px 0 0; font-size: 13px; opacity: 0.9; }
        .content { padding: 24px; }
        .grid-kpi { display: table; width: 100%; margin: 16px 0; border-collapse: separate; border-spacing: 8px 0; }
        .kpi-cell { display: table-cell; width: 25%; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; vertical-align: top; }
        .kpi-title { font-size: 11px; font-weight: 600; color: #64748B; text-transform: uppercase; margin-bottom: 4px; }
        .kpi-value { font-size: 18px; font-weight: 700; color: #0F172A; }
        .section-title { font-size: 14px; font-weight: 700; color: #0F172A; margin: 24px 0 8px; border-bottom: 2px solid #E2E8F0; padding-bottom: 6px; }
        table.data-table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 8px; }
        table.data-table th { background: #F1F5F9; color: #475569; text-align: left; padding: 8px; font-weight: 600; border-bottom: 1px solid #CBD5E1; }
        table.data-table td { padding: 8px; border-bottom: 1px solid #E2E8F0; color: #1E293B; }
        .footer { background: #F8FAFC; padding: 16px 24px; font-size: 11px; color: #64748B; text-align: center; border-top: 1px solid #E2E8F0; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 10px; font-weight: 600; background: #EAF0FF; color: #1D2F8C; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="badge" style="background: rgba(255,255,255,0.2); color: #FFFFFF;">Laporan Terjadwal (DB-07)</span>
            <h1>Ringkasan Kinerja Bisnis & Pemasaran</h1>
            <p>Periode: <strong>{{ ucfirst($periode) }}</strong> | Tanggal: {{ $tanggalCetak }}</p>
        </div>

        <div class="content">
            <p style="font-size: 13px; line-height: 1.5; margin-top: 0;">
                Halo <strong>{{ $recipient->name }}</strong>,<br>
                Berikut adalah rangkuman performa operasional pemasaran otomatis, akuisisi prospek, dan realisasi omzet bisnis:
            </p>

            <div class="grid-kpi">
                <div class="kpi-cell">
                    <div class="kpi-title">Total Prospek</div>
                    <div class="kpi-value">{{ number_format($ringkasan['total_prospek'] ?? 0) }}</div>
                </div>
                <div class="kpi-cell">
                    <div class="kpi-title">Prospek Menang</div>
                    <div class="kpi-value" style="color: #059669;">{{ number_format($ringkasan['prospek_menang'] ?? 0) }}</div>
                </div>
                <div class="kpi-cell">
                    <div class="kpi-title">Realisasi Omzet</div>
                    <div class="kpi-value" style="color: #1D2F8C; font-size: 15px;">Rp {{ number_format($ringkasan['pendapatan_riil'] ?? 0, 0, ',', '.') }}</div>
                </div>
                <div class="kpi-cell">
                    <div class="kpi-title">Efisiensi ROAS</div>
                    <div class="kpi-value">{{ !empty($ringkasan['roas']) ? $ringkasan['roas'] . 'x' : '—' }}</div>
                </div>
            </div>

            {{-- Rekap Biaya Layanan AI & WhatsApp --}}
            <div class="section-title">Biaya Penggunaan Layanan (AI & WhatsApp)</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Volume Penggunaan</th>
                        <th>Estimasi Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>WhatsApp Outbound (Gateway)</strong></td>
                        <td>{{ number_format($biayaLayanan['whatsapp']['total_pesan_terkirim'] ?? 0) }} pesan</td>
                        <td>{{ $biayaLayanan['whatsapp']['estimasi_biaya_format'] ?? 'Rp 0' }}</td>
                    </tr>
                    <tr>
                        <td><strong>AI Microservice (LLM & RAG)</strong></td>
                        <td>{{ number_format($biayaLayanan['ai']['total_token'] ?? 0) }} tokens ({{ number_format($biayaLayanan['ai']['total_permintaan'] ?? 0) }} request)</td>
                        <td>{{ $biayaLayanan['ai']['biaya_idr_format'] ?? 'Rp 0' }}</td>
                    </tr>
                    <tr style="background: #F8FAFC; font-weight: bold;">
                        <td colspan="2">Total Biaya Operasional</td>
                        <td style="color: #1D2F8C;">{{ $biayaLayanan['total_biaya_operasional_format'] ?? 'Rp 0' }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- Model Atribusi Multi-Touch --}}
            @if(!empty($atribusi['komparasi']))
                <div class="section-title">Model Atribusi Penjualan Multi-Touch (DB-08)</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kanal Pemasaran</th>
                            <th>First-Touch</th>
                            <th>Last-Touch</th>
                            <th>Linear (Rata)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(array_slice($atribusi['komparasi'], 0, 5) as $item)
                            <tr>
                                <td><strong>{{ $item['kanal'] }}</strong></td>
                                <td>{{ $item['first_touch']['konversi'] }} lead ({{ $item['first_touch']['nilai_format'] }})</td>
                                <td>{{ $item['last_touch']['konversi'] }} lead ({{ $item['last_touch']['nilai_format'] }})</td>
                                <td>{{ $item['linear']['konversi'] }} lead ({{ $item['linear']['nilai_format'] }})</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            {{-- Kinerja CS & Sales --}}
            @if($kinerjaCS->isNotEmpty())
                <div class="section-title">Ringkasan Kinerja Staf CS & Sales</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Staf</th>
                            <th>Ditangani</th>
                            <th>Rata Respons</th>
                            <th>Kepatuhan SLA</th>
                            <th>Menang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kinerjaCS->take(5) as $staf)
                            <tr>
                                <td>{{ data_get($staf, 'nama') }}</td>
                                <td>{{ data_get($staf, 'total_ditangani') }}</td>
                                <td>{{ data_get($staf, 'rata_respons_menit') }} mnt</td>
                                <td>{{ data_get($staf, 'kepatuhan_sla_persen') }}%</td>
                                <td style="font-weight: bold; color: #059669;">{{ data_get($staf, 'prospek_menang') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <p style="font-size: 12px; color: #64748B; margin-top: 20px;">
                <em>Berkas CSV laporan terlampir pada email ini untuk rincian data mentah lengkap.</em>
            </p>
        </div>

        <div class="footer">
            Email ini dikirim otomatis oleh <strong>Sistem Pemasaran Otomatis Terpadu (SPOT)</strong> — PT. Razen Smart Service.<br>
            Untuk menyesuaikan preferensi jadwal laporan, silakan hubungi administrator sistem.
        </div>
    </div>
</body>
</html>
