<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectText }}</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
            color: #334155;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(11, 19, 48, 0.05);
            border: 1px solid #e2e8f0;
        }
        .header {
            background: linear-gradient(135deg, #0B1330 0%, #1a2650 100%);
            padding: 40px 30px;
            text-align: center;
            color: #ffffff;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .header p {
            margin: 6px 0 0 0;
            font-size: 13px;
            opacity: 0.8;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 16px;
        }
        .intro-text {
            font-size: 15px;
            color: #475569;
            margin-bottom: 24px;
        }
        /* Status Alert box */
        .status-box {
            background-color: #f0fdf4;
            border-left: 4px solid #10b981;
            border-radius: 4px 8px 8px 4px;
            padding: 16px 20px;
            margin-bottom: 28px;
        }
        .status-box.pending_payment {
            background-color: #fef3c7;
            border-left-color: #f59e0b;
        }
        .status-box.cancelled {
            background-color: #fef2f2;
            border-left-color: #ef4444;
        }
        .status-title {
            font-size: 14px;
            font-weight: 700;
            color: #065f46;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-box.pending_payment .status-title {
            color: #92400e;
        }
        .status-box.cancelled .status-title {
            color: #991b1b;
        }
        .status-desc {
            font-size: 13px;
            color: #047857;
            margin: 0;
        }
        .status-box.pending_payment .status-desc {
            color: #b45309;
        }
        .status-box.cancelled .status-desc {
            color: #b91c1c;
        }
        /* Order details card */
        .details-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 30px;
        }
        .details-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin-top: 0;
            margin-bottom: 16px;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 8px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
        }
        .details-row td {
            padding: 8px 0;
            font-size: 14px;
        }
        .details-label {
            color: #64748b;
            font-weight: 500;
        }
        .details-value {
            color: #0f172a;
            font-weight: 600;
            text-align: right;
        }
        .details-total {
            border-top: 2px dashed #e2e8f0;
            margin-top: 10px;
            padding-top: 12px;
        }
        .details-total-label {
            font-weight: 700;
            font-size: 15px;
            color: #0f172a;
        }
        .details-total-value {
            font-weight: 800;
            font-size: 18px;
            color: #059669;
            text-align: right;
        }
        /* CTA Button */
        .cta-container {
            text-align: center;
            margin: 30px 0;
        }
        .cta-button {
            display: inline-block;
            background-color: #537A7A;
            color: #ffffff !important;
            padding: 14px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(83, 122, 122, 0.2);
            transition: all 0.3s ease;
        }
        .footer {
            background-color: #0b1330;
            color: #94a3b8;
            padding: 30px;
            text-align: center;
            font-size: 12px;
            border-top: 1px solid #1e293b;
        }
        .footer a {
            color: #537A7A;
            text-decoration: none;
            font-weight: 600;
        }
        .footer-logo {
            font-weight: 800;
            font-size: 16px;
            color: #ffffff;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <h1>Juri Lingua Academica</h1>
            <p>Professional Academic Editing Services</p>
        </div>

        {{-- Content --}}
        <div class="content">
            <div class="greeting">Halo {{ $order->user->name }},</div>
            <div class="intro-text">
                Status pesanan Anda telah diperbarui. Berikut adalah informasi terbaru mengenai pesanan penyuntingan naskah akademik Anda.
            </div>

            {{-- Status Alert Box --}}
            @php
                $boxClass = $status;
                if (!in_array($status, ['pending_payment', 'cancelled'])) {
                    $boxClass = 'success';
                }
            @endphp
            <div class="status-box {{ $boxClass }}">
                <div class="status-title">{{ $order->status_label }}</div>
                <p class="status-desc">
                    @if($status === 'pending_payment')
                        Menunggu pembayaran dilakukan agar editor kami dapat segera memulai proses penyuntingan.
                    @elseif($status === 'finding_editor')
                        Pembayaran diterima. Kami sedang mencari editor spesialis yang paling sesuai untuk dokumen Anda.
                    @elseif($status === 'editing')
                        Dokumen Anda saat ini sedang disunting secara mendalam oleh editor spesialis kami.
                    @elseif($status === 'quality_review')
                        Dokumen telah selesai disunting dan saat ini sedang masuk ke tahap review kualitas akhir.
                    @elseif($status === 'completed')
                        Selamat! Dokumen Anda telah selesai disunting dan siap untuk diunduh beserta sertifikatnya.
                    @elseif($status === 'cancelled')
                        Pesanan telah dibatalkan. Hubungi Customer Support kami jika ada pertanyaan.
                    @else
                        Pesanan Anda sedang diproses.
                    @endif
                </p>
            </div>

            {{-- Details Card --}}
            <div class="details-card">
                <div class="details-title">Detail Pesanan</div>
                <table class="details-table">
                    <tr class="details-row">
                        <td class="details-label">Kode Pesanan</td>
                        <td class="details-value" style="font-family: monospace;">{{ $order->order_number }}</td>
                    </tr>
                    <tr class="details-row">
                        <td class="details-label">Layanan</td>
                        <td class="details-value">{{ $order->service_label }}</td>
                    </tr>
                    <tr class="details-row">
                        <td class="details-label">Jumlah Kata</td>
                        <td class="details-value">{{ number_format($order->word_count) }} kata</td>
                    </tr>
                    <tr class="details-row">
                        <td class="details-label">Estimasi Selesai</td>
                        <td class="details-value">{{ $order->deadline_at ? $order->deadline_at->format('d M Y') : '-' }}</td>
                    </tr>
                    <tr class="details-row details-total">
                        <td class="details-total-label">Total Harga</td>
                        <td class="details-total-value">{{ $order->formatted_price }}</td>
                    </tr>
                </table>
            </div>

            {{-- CTA Button --}}
            <div class="cta-container">
                @if($status === 'pending_payment')
                    <a href="{{ route('payment.show', $order) }}" class="cta-button">Selesaikan Pembayaran</a>
                @else
                    <a href="{{ route('dashboard.order', $order) }}" class="cta-button">Lacak & Lihat Detail Pesanan</a>
                @endif
            </div>

            <p style="font-size:13px; color:#64748b; margin-top:20px;">
                Jika Anda memiliki pertanyaan lebih lanjut, silakan hubungi tim dukungan kami dengan membalas email ini atau melalui WhatsApp resmi kami.
            </p>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <div class="footer-logo">Juri Lingua Academica</div>
            <p style="margin: 0 0 10px 0;">CV JURI LINGUA ACADEMICA</p>
            <p style="margin: 0 0 20px 0;">Makassar, Sulawesi Selatan, Indonesia</p>
            <p style="margin: 0;">
                Email: <a href="mailto:info@jurilingua.com">info@jurilingua.com</a> &nbsp;|&nbsp; 
                Web: <a href="https://jurilingua.com" target="_blank">jurilingua.com</a>
            </p>
        </div>
    </div>
</body>
</html>
