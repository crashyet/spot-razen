<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Proposal Resmi - {{ $proposal->nomor_proposal }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; color: #334155; line-height: 1.5; margin: 0; padding: 30px; }
        .header { border-bottom: 2px solid #0d9488; padding-bottom: 15px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: flex-start; }
        .brand-title { font-size: 20px; font-weight: bold; color: #0f172a; margin: 0 0 4px 0; }
        .doc-title { font-size: 16px; font-weight: bold; color: #0d9488; text-transform: uppercase; margin: 0; }
        .meta-table { width: 100%; margin-bottom: 25px; border-collapse: collapse; }
        .meta-table td { padding: 4px 0; vertical-align: top; }
        .section-title { font-size: 13px; font-weight: bold; color: #0f172a; border-bottom: 1px solid #cbd5e1; padding-bottom: 5px; margin: 20px 0 10px 0; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .items-table th { background-color: #f1f5f9; color: #1e293b; text-align: left; padding: 8px 10px; font-size: 11px; text-transform: uppercase; border-bottom: 1px solid #cbd5e1; }
        .items-table td { padding: 8px 10px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
        .text-right { text-align: right; }
        .total-box { float: right; width: 280px; margin-top: 10px; margin-bottom: 25px; }
        .total-row { display: flex; justify-content: space-between; padding: 4px 0; font-size: 11px; }
        .total-grand { font-size: 14px; font-weight: bold; color: #0d9488; border-top: 2px solid #0f172a; padding-top: 6px; margin-top: 4px; }
        .clear { clear: both; }
        .footer-note { font-size: 10px; color: #64748b; margin-top: 40px; border-top: 1px solid #e2e8f0; padding-top: 10px; }
        .signature-box { margin-top: 30px; display: flex; justify-content: space-between; }
        .signature-col { width: 40%; text-align: center; }
        .sign-space { height: 60px; }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 16px; background-color: #0d9488; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
            Cetak / Simpan PDF
        </button>
    </div>

    <!-- Kop Dokumen -->
    <table style="width: 100%; border-bottom: 2px solid #0d9488; padding-bottom: 15px; margin-bottom: 20px;">
        <tr>
            <td style="vertical-align: top;">
                <h1 class="brand-title">{{ $proposal->brand?->nama ?? 'Razen Solusi Terpadu' }}</h1>
                <p style="margin: 0; color: #64748b; font-size: 11px;">Penyedia Solusi Teknologi & Pemasaran Terpadu</p>
            </td>
            <td style="text-align: right; vertical-align: top;">
                <h2 class="doc-title">SURAT PENAWARAN RESMI</h2>
                <p style="margin: 3px 0 0 0; font-weight: bold; color: #334155;">No: {{ $proposal->nomor_proposal }}</p>
                <p style="margin: 2px 0 0 0; color: #64748b; font-size: 11px;">Tanggal: {{ $proposal->tanggal_proposal ? $proposal->tanggal_proposal->format('d/m/Y') : date('d/m/Y') }}</p>
            </td>
        </tr>
    </table>

    <!-- Info Prospek & PIC -->
    <table class="meta-table">
        <tr>
            <td style="width: 50%;">
                <strong style="color: #64748b; font-size: 10px; text-transform: uppercase;">Ditujukan Kepada:</strong><br>
                <strong style="font-size: 13px; color: #0f172a;">{{ $proposal->lead?->nama }}</strong><br>
                @if($proposal->lead?->business?->name)
                    <span>Perusahaan: {{ $proposal->lead->business->name }}</span><br>
                @endif
                <span>Telepon: {{ $proposal->lead?->telepon ?? '-' }}</span><br>
                <span>Email: {{ $proposal->lead?->email ?? '-' }}</span>
            </td>
            <td style="width: 50%; text-align: right;">
                <strong style="color: #64748b; font-size: 10px; text-transform: uppercase;">Disusun Oleh:</strong><br>
                <strong style="font-size: 13px; color: #0f172a;">{{ $proposal->assignedUser?->name ?? 'Tim Konsultan Bisnis' }}</strong><br>
                <span>Email: {{ $proposal->assignedUser?->email ?? config('smartservice.company.email') }}</span><br>
                <span>Masa Berlaku: {{ $proposal->berlaku_hingga ? $proposal->berlaku_hingga->format('d/m/Y') : '-' }}</span>
            </td>
        </tr>
    </table>

    <div class="section-title">JUDUL PENAWARAN: {{ strtoupper($proposal->judul) }}</div>

    @if($proposal->ringkasan_eksekutif)
        <div style="margin-bottom: 20px; font-size: 11px; text-align: justify;">
            <strong>Rangkuman Kebutuhan & Solusi:</strong><br>
            {{ $proposal->ringkasan_eksekutif }}
        </div>
    @endif

    <!-- Tabel Rincian Biaya -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Deskripsi Produk / Layanan</th>
                <th style="width: 50px; text-align: center;">Qty</th>
                <th style="width: 110px; text-align: right;">Harga Satuan</th>
                <th style="width: 60px; text-align: center;">Diskon</th>
                <th style="width: 120px; text-align: right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proposal->items as $idx => $item)
                <tr>
                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                    <td>
                        <strong>{{ $item->product?->nama }}</strong>
                        @if($item->variant) ({{ $item->variant->nama }}) @endif
                        <br>
                        <span style="font-size: 10px; color: #64748b;">{{ $item->solution_description }}</span>
                    </td>
                    <td style="text-align: center;">{{ $item->quantity }}</td>
                    <td style="text-align: right;">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td style="text-align: center;">{{ $item->discount_percentage > 0 ? $item->discount_percentage . '%' : '-' }}</td>
                    <td style="text-align: right; font-weight: bold;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Ringkasan Total -->
    <table style="width: 300px; margin-left: auto; margin-bottom: 25px; border-collapse: collapse;">
        <tr>
            <td style="padding: 3px 0; color: #64748b;">Subtotal:</td>
            <td style="padding: 3px 0; text-align: right;">Rp {{ number_format($proposal->subtotal, 0, ',', '.') }}</td>
        </tr>
        @if($proposal->jumlah_diskon > 0)
            <tr>
                <td style="padding: 3px 0; color: #059669;">Diskon Khusus:</td>
                <td style="padding: 3px 0; text-align: right; color: #059669;">- Rp {{ number_format($proposal->jumlah_diskon, 0, ',', '.') }}</td>
            </tr>
        @endif
        <tr>
            <td style="padding: 3px 0; color: #64748b;">Pajak / PPN ({{ rtrim(rtrim(number_format($proposal->tax_percentage, 2, '.', ''), '0'), '.') }}%):</td>
            <td style="padding: 3px 0; text-align: right;">+ Rp {{ number_format($proposal->jumlah_pajak, 0, ',', '.') }}</td>
        </tr>
        <tr style="border-top: 2px solid #0f172a;">
            <td style="padding: 6px 0; font-weight: bold; font-size: 13px;">TOTAL INVESTASI:</td>
            <td style="padding: 6px 0; text-align: right; font-weight: bold; font-size: 13px; color: #0d9488;">
                Rp {{ number_format($proposal->total_harga, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td style="padding: 3px 0; font-size: 10px; color: #64748b;">Opsi Uang Muka (DP {{ $proposal->persentase_dp ?: 30 }}%):</td>
            <td style="padding: 3px 0; text-align: right; font-size: 10px; font-weight: bold; color: #0f172a;">
                Rp {{ number_format($proposal->hitungNominalDp(), 0, ',', '.') }}
            </td>
        </tr>
    </table>
    <div class="clear"></div>

    @if($proposal->syarat_dan_ketentuan)
        <div style="font-size: 10px; color: #475569; margin-top: 15px;">
            <strong>Syarat & Ketentuan Pengerjaan:</strong><br>
            {{ $proposal->syarat_dan_ketentuan }}
        </div>
    @endif

    <div class="footer-note">
        Dokumen ini diterbitkan secara elektronik oleh sistem {{ $proposal->brand?->nama ?? 'Razen' }}. Pembayaran resmi dapat dilakukan via transfer Bank atau portal pembayaran online terverifikasi Duitku pada tautan: <strong>{{ $proposal->getPublicUrl() }}</strong>.
    </div>
</body>
</html>
