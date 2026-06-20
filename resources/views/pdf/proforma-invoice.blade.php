<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>
        @if(in_array($order->status, ['draft', 'pending_payment']))
            Proforma Invoice - {{ $order->order_number }}
        @else
            Kwitansi Pembayaran - {{ $order->order_number }}
        @endif
    </title>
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
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 15px;
            margin-bottom: 25px;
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
        }
        .company-contact {
            text-align: right;
            font-size: 10px;
            color: #64748b;
            vertical-align: middle;
        }
        .invoice-title-section {
            margin-bottom: 25px;
        }
        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            color: #4f46e5;
            margin: 0;
        }
        .invoice-number {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }
        .bill-details-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .bill-details-cell {
            width: 50%;
            vertical-align: top;
        }
        .section-title {
            font-size: 11px;
            text-transform: uppercase;
            font-weight: bold;
            color: #64748b;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th {
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            color: #475569;
        }
        .items-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 10px;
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
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 5px;
        }
        .status-unpaid {
            background-color: #fef3c7;
            color: #d97706;
            border: 1px solid #fde68a;
        }
        .status-paid {
            background-color: #d1fae5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                <div class="logo-icon">JL</div>
            </td>
            <td class="company-cell">
                <div class="company-name">{{ $company['name'] }}</div>
                <div style="font-size: 11px; color: #64748b;">{{ $company['tagline'] }}</div>
            </td>
            <td class="company-contact">
                {{ $company['address'] }}<br>
                Web: {{ $company['website'] }}<br>
                Email: {{ $company['email'] }}
            </td>
        </tr>
    </table>

    <!-- Title and Invoice details -->
    <div class="invoice-title-section">
        @if(in_array($order->status, ['draft', 'pending_payment']))
            <h1 class="invoice-title">PROFORMA INVOICE</h1>
            <div class="invoice-number">Invoice No: INV-{{ $order->order_number }}</div>
        @else
            <h1 class="invoice-title" style="color: #059669;">KWITANSI PEMBAYARAN</h1>
            <div class="invoice-number">No. Kwitansi: KWI-{{ $order->order_number }}</div>
        @endif
    </div>

    <!-- Bill Details -->
    <table class="bill-details-table">
        <tr>
            <td class="bill-details-cell">
                <div class="section-title">Ditagihkan Kepada:</div>
                <strong>{{ $order->user->name }}</strong><br>
                @if($order->user->faculty)
                    {{ $order->user->faculty }}<br>
                @endif
                {{ $order->user->university ?? '-' }}<br>
                Email: {{ $order->user->email }}<br>
                Telp: {{ $order->user->phone ?? '-' }}
            </td>
            <td class="bill-details-cell" style="padding-left: 50px;">
                <div class="section-title">Detail Invoice:</div>
                Tanggal Invoice: {{ now()->timezone(config('jurilingua.timezone'))->format('d F Y') }}<br>
                ID Order: {{ $order->order_number }}<br>
                Status Pembayaran:
                <div>
                    @if($order->status === 'pending_payment')
                        <span class="status-badge status-unpaid">BELUM DIBAYAR</span>
                    @else
                        <span class="status-badge status-paid">LUNAS</span>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <!-- Items Table -->
    <div class="section-title">Rincian Pembayaran</div>
    <table class="items-table">
        <thead>
            <tr>
                <th>Item / Layanan</th>
                <th>Deskripsi</th>
                <th style="text-align: center;">Jumlah Kata</th>
                <th style="text-align: right;">Tarif / Kata</th>
                <th style="text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>Jasa {{ $order->service_label }}</strong>
                </td>
                <td>
                    Level Kecepatan: {{ ucfirst($order->speed_tier) }}<br>
                    Style: {{ ucfirst($order->language_style) }} Style<br>
                    Scope: {{ $order->scope === 'exclude_references' ? 'Exclude References' : 'Full Document' }}
                </td>
                <td style="text-align: center;">{{ number_format($order->word_count) }} kata</td>
                <td style="text-align: right;">Rp {{ number_format($order->price_per_word) }}</td>
                <td style="text-align: right;">{{ $order->formatted_price }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="4" style="text-align: right;">Total Keseluruhan (IDR):</td>
                <td style="text-align: right; color: #4f46e5;">{{ $order->formatted_price }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Info Rekening -->
    <div class="payment-info">
        <h4>Metode Pembayaran:</h4>
        <p style="margin: 0; font-size: 12px; color: #475569;">
            Silakan selesaikan pembayaran menggunakan salah satu metode di bawah ini:<br><br>
            <strong>1. Gerbang Pembayaran Instan (Midtrans)</strong><br>
            Bayar secara online melalui link pembayaran di dashboard Juri Lingua Anda.<br><br>
            <strong>2. Transfer Bank Manual</strong><br>
            Bank Syariah Indonesia (BSI)<br>
            No. Rekening: <strong>777-111-222-3</strong><br>
            Atas Nama: <strong>Juri Lingua Indonesia</strong><br><br>
            *Harap unggah bukti transfer ke dashboard jika melakukan pembayaran secara manual agar admin kami dapat memproses pesanan Anda.
        </p>
    </div>

    <div style="text-align: center; color: #64748b; font-size: 11px; margin-top: 50px;">
        Terima kasih atas kepercayaan Anda menggunakan layanan Juri Lingua.
    </div>
</body>
</html>
