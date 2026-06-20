<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Penawaran - {{ $quotation_number }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #1e293b;
            font-size: 13px;
            line-height: 1.5;
            margin: 20px 40px;
        }
        .header-table {
            width: 100%;
            border-bottom: 3px double #1e293b;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .logo-cell {
            width: 70px;
            vertical-align: middle;
        }
        .logo-icon {
            width: 50px;
            height: 50px;
            background-color: #4f46e5;
            color: #ffffff;
            border-radius: 10px;
            text-align: center;
            line-height: 50px;
            font-size: 24px;
            font-weight: bold;
        }
        .company-cell {
            vertical-align: middle;
            padding-left: 10px;
        }
        .company-name {
            font-size: 20px;
            font-weight: bold;
            color: #1e293b;
            letter-spacing: 1px;
        }
        .company-tagline {
            font-size: 11px;
            color: #64748b;
        }
        .company-contact {
            text-align: right;
            font-size: 10px;
            color: #64748b;
            vertical-align: middle;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 25px;
        }
        .meta-label {
            width: 100px;
            font-weight: bold;
            color: #475569;
        }
        .recipient-section {
            margin-bottom: 25px;
        }
        .recipient-title {
            font-weight: bold;
            margin-bottom: 5px;
            color: #475569;
        }
        .recipient-details {
            border-left: 3px solid #6366f1;
            padding-left: 10px;
            margin-left: 5px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #1e293b;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 5px;
            margin-top: 25px;
            margin-bottom: 10px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th {
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            padding: 8px 10px;
            text-align: left;
            font-weight: bold;
            color: #475569;
        }
        .items-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 10px;
            vertical-align: top;
        }
        .total-row td {
            font-weight: bold;
            border-top: 2px solid #cbd5e1;
            background-color: #f8fafc;
        }
        .payment-info {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 30px;
        }
        .payment-info h4 {
            margin-top: 0;
            margin-bottom: 8px;
            color: #1e293b;
        }
        .footer-section {
            width: 100%;
            margin-top: 50px;
        }
        .signature-box {
            width: 200px;
            text-align: center;
            float: right;
            position: relative;
        }
        .signature-space {
            height: 80px;
        }
        .stamp-placeholder {
            position: absolute;
            top: 20px;
            left: 30px;
            width: 100px;
            height: 100px;
            border: 2px dashed #a855f7;
            border-radius: 50%;
            color: #a855f7;
            font-size: 9px;
            font-weight: bold;
            line-height: 100px;
            text-align: center;
            opacity: 0.3;
        }
    </style>
</head>
<body>
    <!-- Kop Surat -->
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                <div class="logo-icon">JL</div>
            </td>
            <td class="company-cell">
                <div class="company-name">{{ $company['name'] }}</div>
                <div class="company-tagline">{{ $company['tagline'] }}</div>
            </td>
            <td class="company-contact">
                {{ $company['address'] }}<br>
                Web: {{ $company['website'] }}<br>
                Email: {{ $company['email'] }} | Telp: {{ $company['phone'] }}
            </td>
        </tr>
    </table>

    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="margin: 0; color: #1e293b; letter-spacing: 0.5px;">SURAT PENAWARAN (QUOTATION)</h2>
    </div>

    <!-- Meta Info -->
    <table class="meta-table">
        <tr>
            <td class="meta-label">Nomor Surat</td>
            <td>: {{ $quotation_number }}</td>
            <td class="meta-label" style="text-align: right; width: 150px;">Tanggal Terbit</td>
            <td style="text-align: right;">: {{ now()->timezone(config('jurilingua.timezone'))->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="meta-label">Perihal</td>
            <td>: Penawaran Jasa Penyuntingan Akademik</td>
            <td class="meta-label" style="text-align: right;">Berlaku S/D</td>
            <td style="text-align: right;">: {{ \Carbon\Carbon::parse($valid_until)->format('d F Y') }}</td>
        </tr>
    </table>

    <!-- Recipient Info -->
    <div class="recipient-section">
        <div class="recipient-title">Kepada Yth.</div>
        <div class="recipient-details">
            <strong>{{ $order->user->name }}</strong><br>
            @if($order->user->faculty)
                {{ $order->user->faculty }},
            @endif
            {{ $order->user->university ?? '-' }}<br>
            Email: {{ $order->user->email }} | Telp: {{ $order->user->phone ?? '-' }}
        </div>
    </div>

    <p>Dengan hormat,</p>
    <p>Sehubungan dengan permohonan penawaran harga penyuntingan naskah akademis, kami dari <strong>{{ $company['name'] }}</strong> dengan senang hati mengajukan penawaran harga untuk pengerjaan naskah sebagai berikut:</p>

    <!-- Details -->
    <div class="section-title">Rincian Dokumen & Layanan</div>
    <table class="items-table">
        <thead>
            <tr>
                <th>Layanan</th>
                <th>Detail Spesifikasi</th>
                <th>Jumlah Kata</th>
                <th>Tarif / Kata</th>
                <th style="text-align: right;">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>{{ $order->service_label }}</strong>
                </td>
                <td>
                    Kecepatan: {{ ucfirst($order->speed_tier) }}<br>
                    Gaya Bahasa: {{ ucfirst($order->language_style) }} Style<br>
                    Format: Word Document (.docx)<br>
                    Tenggat Waktu: {{ \Carbon\Carbon::parse($order->deadline_at)->timezone(config('jurilingua.timezone'))->format('d F Y H:i') }} WITA
                </td>
                <td>{{ number_format($order->word_count) }} kata</td>
                <td>Rp {{ number_format($order->price_per_word) }}</td>
                <td style="text-align: right;">{{ $order->formatted_price }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="4" style="text-align: right;">Total Pembayaran:</td>
                <td style="text-align: right; color: #4f46e5;">{{ $order->formatted_price }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Info Pembayaran -->
    <div class="payment-info">
        <h4>Ketentuan & Metode Pembayaran:</h4>
        <p style="margin: 0; font-size: 12px; color: #475569;">
            Pembayaran dapat dilakukan melalui gerbang pembayaran instan di platform kami (QRIS, Mandiri VA, BNI VA, dll) setelah menyetujui penawaran ini, atau melalui transfer bank manual ke rekening resmi lembaga kami:<br><br>
            <strong>Bank Syariah Indonesia (BSI)</strong><br>
            No. Rekening: <strong>777-111-222-3</strong><br>
            Atas Nama: <strong>Juri Lingua Indonesia</strong><br><br>
            *Mohon cantumkan nomor pesanan <strong>{{ $order->order_number }}</strong> pada berita acara transfer jika membayar manual.
        </p>
    </div>

    <p>Demikian surat penawaran ini kami sampaikan. Atas perhatian dan kerjasamanya, kami ucapkan terima kasih.</p>

    <!-- Signature -->
    <div class="footer-section">
        <div class="signature-box">
            <p style="margin-bottom: 5px;">Hormat kami,</p>
            <p style="font-weight: bold; margin-top: 0; color: #475569;">JURI LINGUA TEAM</p>
            
            <div class="signature-space">
                @if($stamp_image)
                    <!-- Jika ada stempel digital -->
                    <img src="{{ public_path($stamp_image) }}" style="width: 100px; height: 100px; position: absolute; top: 10px; left: 50px;">
                @else
                    <!-- Placeholder Stempel -->
                    <div class="stamp-placeholder">JURI LINGUA</div>
                @endif
            </div>
            
            <p style="text-decoration: underline; font-weight: bold; margin-bottom: 0;">Juri Lingua Admin</p>
            <p style="color: #64748b; font-size: 11px; margin-top: 2px;">Manajemen Akademis</p>
        </div>
    </div>
</body>
</html>
