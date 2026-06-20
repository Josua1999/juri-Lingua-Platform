<x-panel-layout
    :pageTitle="'Pembayaran Pesanan'"
    :greeting="'Satu langkah lagi'"
    :headerSub="'Silakan lakukan pembayaran untuk memulai proses penyuntingan naskah Anda'"
>
    <!-- Google Font for Premium Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* Base Overrides for Premium Academic Aesthetic */
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .pay-container {
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            gap: 24px;
            margin-bottom: 30px;
        }

        @media (max-width: 1024px) {
            .pay-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        /* Countdown Card */
        .pay-countdown-card {
            background: #fff;
            border: 1px solid #FCA5A5;
            border-radius: 12px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            color: #991B1B;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        .pay-countdown-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .pay-countdown-icon-svg {
            color: #EF4444;
            flex-shrink: 0;
        }
        .pay-timer {
            font-family: 'SF Mono', 'Courier New', Courier, monospace;
            font-size: 15px;
            font-weight: 700;
            background: #EF4444;
            color: #fff;
            padding: 4px 10px;
            border-radius: 6px;
            letter-spacing: 0.5px;
        }

        /* Panel Card Styling */
        .pay-card {
            background: var(--panel-card-bg, #fff);
            border: 1px solid var(--panel-border, #E2E8F0);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        .pay-card-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--panel-text, #0B1330);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            border-bottom: 1px solid var(--panel-border, #EEF2F3);
            padding-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .pay-card-title svg {
            color: #537A7A;
            flex-shrink: 0;
        }

        /* Order Summary Items */
        .pay-summary-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .pay-summary-item-stacked {
            display: flex;
            flex-direction: column;
            gap: 4px;
            border-bottom: 1px dashed var(--panel-border, #EEF2F3);
            padding-bottom: 12px;
        }
        .pay-summary-item-split {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px dashed var(--panel-border, #EEF2F3);
            padding-bottom: 12px;
            font-size: 13px;
        }
        .pay-summary-label {
            color: var(--panel-text-muted, #8A9BA0);
            font-weight: 600;
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .pay-summary-item-split .pay-summary-value {
            font-weight: 600;
            color: var(--panel-text, #0B1330);
            font-size: 13px;
        }
        .pay-summary-item-stacked .pay-summary-value {
            font-weight: 600;
            color: var(--panel-text, #0B1330);
            font-size: 13px;
        }
        .pay-summary-item-stacked .pay-summary-value.text-highlight {
            color: #537A7A;
            font-size: 14.5px;
            font-weight: 700;
        }
        .font-mono {
            font-family: 'SF Mono', 'Courier New', Courier, monospace;
            letter-spacing: -0.5px;
        }
        
        .pay-file-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--panel-bg-secondary, #F8FAFC);
            border: 1px solid var(--panel-border, #E2E8F0);
            padding: 8px 12px;
            border-radius: 8px;
            margin-top: 2px;
        }
        .pay-file-icon-svg {
            color: #64748B;
            flex-shrink: 0;
        }
        .pay-file-name {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--panel-text, #0B1330);
            word-break: break-all;
        }

        .pay-summary-total {
            margin-top: 8px;
            padding-top: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .pay-total-label {
            font-size: 14px;
            font-weight: 700;
            color: var(--panel-text, #0B1330);
        }
        .pay-total-val {
            font-size: 20px;
            font-weight: 800;
            color: #537A7A;
        }

        /* Payment Methods Segmented Tabs */
        .pay-method-tabs {
            display: flex;
            background: #F1F5F9;
            padding: 4px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .pay-method-tab {
            flex: 1;
            padding: 8px 12px;
            border-radius: 8px;
            border: none;
            background: transparent;
            cursor: pointer;
            font-weight: 600;
            font-size: 12.5px;
            color: #64748B;
            transition: all 0.15s ease;
            text-align: center;
        }
        .pay-method-tab.active {
            background: #FFF;
            color: #0F172A;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        /* Bank Grid */
        .pay-banks-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        @media (max-width: 768px) {
            .pay-banks-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }
        .pay-bank-box {
            background: var(--panel-bg-secondary, #F8FAFC);
            border-radius: 12px;
            padding: 16px;
            border: 1px solid var(--panel-border, #E2E8F0);
            transition: all 0.2s ease;
        }
        .pay-bank-box:hover {
            border-color: #537A7A;
        }
        .pay-bank-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .pay-bank-logo {
            font-weight: 700;
            font-size: 12px;
            color: #0F172A;
            letter-spacing: 0.5px;
            background: #fff;
            padding: 3px 8px;
            border-radius: 4px;
            border: 1px solid #E2E8F0;
        }
        .pay-bank-branch {
            font-size: 10.5px;
            font-weight: 500;
            color: var(--panel-text-muted, #8A9BA0);
        }
        .pay-bank-number {
            font-family: 'SF Mono', 'Courier New', Courier, monospace;
            font-size: 17px;
            font-weight: 700;
            color: var(--panel-text, #0B1330);
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 4px;
        }
        .pay-bank-owner {
            font-size: 11px;
            margin-top: 8px;
            color: var(--panel-text-muted, #8A9BA0);
        }
        .pay-bank-owner strong {
            color: var(--panel-text, #0B1330);
        }

        .copy-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: #64748B;
            padding: 4px;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            transition: all 0.15s ease;
        }
        .copy-btn:hover {
            background: #E2E8F0;
            color: #0F172A;
        }

        /* QRIS Box */
        .pay-qris-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            border: 1px solid var(--panel-border, #E2E8F0);
            margin: 10px auto;
            max-width: 280px;
        }
        .pay-qris-logo {
            font-weight: 800;
            color: #0B1330;
            font-size: 18px;
            margin-bottom: 12px;
            letter-spacing: 0.5px;
        }
        .pay-qris-qr {
            border: 4px solid #F8FAFC;
            padding: 8px;
            border-radius: 8px;
            background: #fff;
            display: inline-flex;
            justify-content: center;
            align-items: center;
        }

        /* File Upload Zone */
        .upload-zone {
            border: 2px dashed #E2E8F0;
            border-radius: 12px;
            padding: 24px 16px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            background: var(--panel-bg-secondary, #F8FAFC);
        }
        .upload-zone:hover {
            border-color: #537A7A;
            background: #FFF;
        }
        .upload-zone-icon-svg {
            color: #8A9BA0;
            margin-bottom: 8px;
            transition: transform 0.2s ease;
        }
        .upload-zone:hover .upload-zone-icon-svg {
            transform: translateY(-2px);
        }
        .upload-zone-text {
            font-size: 13px;
            font-weight: 600;
            color: var(--panel-text, #0B1330);
            margin-bottom: 4px;
        }
        .upload-zone-desc {
            font-size: 10.5px;
            color: var(--panel-text-muted, #8A9BA0);
        }
        .upload-file-input {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        .selected-file-preview {
            display: none;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            background: #ECFDF5;
            border: 1px solid #10B981;
            border-radius: 10px;
            margin-top: 14px;
            text-align: left;
        }
        .selected-file-icon-svg {
            color: #10B981;
            flex-shrink: 0;
        }
        .selected-file-details {
            flex: 1;
            overflow: hidden;
        }
        .selected-file-name {
            font-size: 12.5px;
            font-weight: 600;
            color: #065F46;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .selected-file-size {
            font-size: 11px;
            color: #047857;
        }
        
        .action-submit-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            padding: 12px;
            border: none;
            background: #537A7A;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 16px;
        }
        .action-submit-btn:hover {
            background: #0B1330;
            transform: translateY(-1px);
        }
        .action-submit-btn:disabled {
            background: #94A3B8;
            cursor: not-allowed;
            transform: none;
        }

        /* Quotation Box & Buttons */
        .pay-quotation-box {
            background: var(--panel-bg-secondary, #F8FAFC);
            border: 1px solid var(--panel-border, #E2E8F0);
            border-radius: 12px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            color: var(--panel-text, #0B1330);
        }
        .pay-quotation-content h4 {
            font-size: 13px;
            font-weight: 700;
            margin: 0 0 2px 0;
            color: var(--panel-text, #0B1330);
        }
        .pay-quotation-content p {
            font-size: 11px;
            color: var(--panel-text-muted, #8A9BA0);
            margin: 0;
        }
        .pay-quotation-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 12px;
            background: #537A7A;
            color: #fff !important;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 12px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .pay-quotation-btn:hover {
            background: #0B1330;
            transform: translateY(-1px);
        }

        /* Loading Spinner */
        .loading-spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 0.8s ease-in-out infinite;
            margin-right: 6px;
            vertical-align: middle;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>

    {{-- Countdown Header --}}
    <div class="pay-countdown-card panel-animate">
        <div class="pay-countdown-info">
            <svg class="pay-countdown-icon-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <div>
                <strong style="display: block; font-size: 13.5px; font-weight: 700; color: #7F1D1D;">Segera Selesaikan Pembayaran Anda</strong>
                <span style="font-size: 11px; opacity: 0.8;">Batas waktu transfer untuk pesanan ini:</span>
            </div>
        </div>
        <div class="pay-timer" id="countdown-timer">23:59:59</div>
    </div>

    <div class="pay-container">
        {{-- Left Panel: Instructions & Form --}}
        <div>
            {{-- Instruction Card --}}
            <div class="pay-card panel-animate">
                <h3 class="pay-card-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                    Metode Pembayaran
                </h3>

                {{-- Tabs --}}
                <div class="pay-method-tabs">
                    <button type="button" class="pay-method-tab active" id="tab-bank" onclick="switchTab('bank')">Bank Transfer</button>
                    <button type="button" class="pay-method-tab" id="tab-qris" onclick="switchTab('qris')">QRIS (E-Wallet/Bank QR)</button>
                </div>

                {{-- Bank Transfer Box --}}
                <div id="method-bank" class="pay-bank-container">
                    <p style="font-size: 12.5px; color: var(--panel-text-muted, #8A9BA0); margin-bottom: 16px; line-height: 1.5;">
                        Silakan transfer nominal pembayaran ke salah satu rekening bank resmi Juri Lingua berikut:
                    </p>

                    <div class="pay-banks-grid">
                        <div class="pay-bank-box">
                            <div class="pay-bank-header">
                                <span class="pay-bank-logo">MANDIRI</span>
                                <span class="pay-bank-branch">Cab. Makassar</span>
                            </div>
                            <div class="pay-bank-number">
                                <span id="bank-number">1520018936009</span>
                                <button type="button" class="copy-btn" onclick="copyText('1520018936009', this)" title="Salin rekening">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                </button>
                            </div>
                            <div class="pay-bank-owner">
                                A/N: <strong>CV JURI LINGUA ACADEMICA</strong>
                            </div>
                        </div>

                        <div class="pay-bank-box">
                            <div class="pay-bank-header">
                                <span class="pay-bank-logo">BCA</span>
                                <span class="pay-bank-branch">Cab. Makassar</span>
                            </div>
                            <div class="pay-bank-number">
                                <span id="bank-number-bca">0292455945</span>
                                <button type="button" class="copy-btn" onclick="copyText('0292455945', this)" title="Salin rekening">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                </button>
                            </div>
                            <div class="pay-bank-owner">
                                A/N: <strong>JOSUA CHRISTOFEL BARANI</strong>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- QRIS Box --}}
                <div id="method-qris" class="pay-qris-container" style="display: none;">
                    <p style="font-size: 12.5px; color: var(--panel-text-muted, #8A9BA0); margin-bottom: 12px; text-align: center; line-height: 1.5;">
                        Pindai QRIS berikut menggunakan GoPay, OVO, Dana, LinkAja, ShopeePay, atau Mobile Banking Anda:
                    </p>
                    <div class="pay-qris-box">
                        <div class="pay-qris-logo">QRIS</div>
                        <div class="pay-qris-qr">
                            {!! QrCode::size(160)->generate("00020101021126570014ID.CO.QRIS.WWW01189360099900222012110200000000000303035100063030005204594553033605407" . $order->total_price . "5802ID5920CV Juri Lingua Academica6015Makassar61059000062070703A0163045E65") !!}
                        </div>
                        <div style="font-size: 10.5px; font-weight: 700; color: #475569; margin-top: 10px; text-transform: uppercase; text-align: center;">
                            CV JURI LINGUA ACADEMICA
                        </div>
                    </div>
                </div>
            </div>

            {{-- Proof Upload Card --}}
            <div class="pay-card panel-animate">
                <h3 class="pay-card-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    Unggah Bukti Transfer
                </h3>

                <form action="{{ route('payment.upload-proof', $order) }}" method="POST" enctype="multipart/form-data" id="upload-proof-form">
                    @csrf
                    
                    <div class="upload-zone" id="upload-zone">
                        <svg class="upload-zone-icon-svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        <div class="upload-zone-text">Klik atau seret file bukti transfer ke sini</div>
                        <div class="upload-zone-desc">Format berkas: JPG, JPEG, PNG, PDF (Maks. 10MB)</div>
                        <input type="file" name="payment_proof" id="payment_proof_input" class="upload-file-input" required onchange="handleFileSelected(this)">
                    </div>

                    <div class="selected-file-preview" id="selected-file-preview">
                        <svg class="selected-file-icon-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <div class="selected-file-details">
                            <div class="selected-file-name" id="file-name-txt">bukti.jpg</div>
                            <div class="selected-file-size" id="file-size-txt">0.0 MB</div>
                        </div>
                    </div>

                    @error('payment_proof')
                        <div style="color: #C53030; font-size: 12px; font-weight: 600; margin-top: 8px;">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="action-submit-btn" id="upload-submit-btn">
                        Konfirmasi Pembayaran Saya
                    </button>
                </form>
            </div>
        </div>

        {{-- Right Panel: Order Summary & Quotation --}}
        <div>
            {{-- Order Summary --}}
            <div class="pay-card panel-animate">
                <h3 class="pay-card-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Ringkasan Pesanan
                </h3>

                <div class="pay-summary-list">
                    <div class="pay-summary-item-stacked">
                        <span class="pay-summary-label">Kode Pesanan</span>
                        <span class="pay-summary-value font-mono">{{ $order->order_number }}</span>
                    </div>
                    
                    <div class="pay-summary-item-stacked">
                        <span class="pay-summary-label">Layanan</span>
                        @php
                            $services = array_map('trim', explode('+', $order->service_label));
                        @endphp
                        <div style="display: flex; flex-wrap: wrap; gap: 6px; width: 100%; margin-top: 4px;">
                            @foreach($services as $srv)
                                <span style="display: inline-block; font-size: 11px; font-weight: 600; color: #537A7A; background: #EEF4F3; border: 1px solid rgba(83, 122, 122, 0.15); padding: 4px 8px; border-radius: 6px; line-height: 1.2;">
                                    {{ $srv }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="pay-summary-item-split">
                        <span class="pay-summary-label">Kecepatan</span>
                        <span class="pay-summary-value">{{ $order->speed_label }}</span>
                    </div>
                    
                    <div class="pay-summary-item-split">
                        <span class="pay-summary-label">Jumlah Kata</span>
                        <span class="pay-summary-value">{{ number_format($order->word_count) }} kata</span>
                    </div>
                    
                    <div class="pay-summary-item-stacked">
                        <span class="pay-summary-label">File Dokumen</span>
                        <div class="pay-file-badge">
                            <svg class="pay-file-icon-svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            <span class="pay-file-name" title="{{ $order->document->original_filename }}">{{ $order->document->original_filename }}</span>
                        </div>
                    </div>
                    
                    <div class="pay-summary-item-split">
                        <span class="pay-summary-label">Estimasi Selesai</span>
                        <span class="pay-summary-value">{{ $order->deadline_at ? $order->deadline_at->format('d M Y') : '-' }}</span>
                    </div>

                    <div class="pay-summary-total">
                        <span class="pay-total-label">Total Tagihan</span>
                        <span class="pay-total-val">{{ $order->formatted_price }}</span>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <script>
        // Tab switching logic
        function switchTab(method) {
            document.getElementById('tab-bank').classList.remove('active');
            document.getElementById('tab-qris').classList.remove('active');
            
            document.getElementById('method-bank').style.display = 'none';
            document.getElementById('method-qris').style.display = 'none';
            
            if (method === 'bank') {
                document.getElementById('tab-bank').classList.add('active');
                document.getElementById('method-bank').style.display = 'block';
            } else {
                document.getElementById('tab-qris').classList.add('active');
                document.getElementById('method-qris').style.display = 'block';
            }
        }

        // Copy text helper
        function copyText(text, btn) {
            navigator.clipboard.writeText(text).then(function() {
                var originalHtml = btn.innerHTML;
                btn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>';
                btn.style.color = '#059669';
                setTimeout(function() {
                    btn.innerHTML = originalHtml;
                    btn.style.color = '';
                }, 2000);
            });
        }

        // File selection preview
        function handleFileSelected(input) {
            var file = input.files[0];
            var preview = document.getElementById('selected-file-preview');
            
            if (file) {
                document.getElementById('file-name-txt').textContent = file.name;
                
                // Format file size
                var sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                document.getElementById('file-size-txt').textContent = sizeMb + ' MB';
                
                preview.style.display = 'flex';
                document.getElementById('upload-zone').style.borderColor = '#10B981';
            } else {
                preview.style.display = 'none';
                document.getElementById('upload-zone').style.borderColor = '';
            }
        }

        // Handle Quotation Submission via AJAX
        function handleQuotationSubmit(form, event) {
            event.preventDefault();
            var btn = document.getElementById('quotation-submit-btn');
            var originalText = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<span class="loading-spinner"></span> Mengajukan...';
            
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert('Gagal mengajukan surat penawaran: ' + (data.message || 'Error tidak diketahui'));
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan jaringan.');
                btn.disabled = false;
                btn.innerHTML = originalText;
            });
        }

        // Loading state on Proof Upload Submit
        document.getElementById('upload-proof-form').addEventListener('submit', function(e) {
            var btn = document.getElementById('upload-submit-btn');
            btn.disabled = true;
            btn.innerHTML = '<span class="loading-spinner"></span> Mengunggah & Memproses...';
        });

        // Countdown Timer Logic (24 hours from creation date)
        (function() {
            var orderCreatedAt = new Date("{{ $order->created_at->toIso8601String() }}");
            var deadlineTime = new Date(orderCreatedAt.getTime() + 24 * 60 * 60 * 1000); // +24 hours
            
            function updateTimer() {
                var now = new Date();
                var diff = deadlineTime - now;
                
                if (diff <= 0) {
                    document.getElementById('countdown-timer').textContent = "EXPIRED";
                    document.getElementById('countdown-timer').style.background = "#DC2626";
                    return;
                }
                
                var hours = Math.floor(diff / (1000 * 60 * 60));
                var minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                var seconds = Math.floor((diff % (1000 * 60)) / 1000);
                
                // Pad with zeros
                hours = hours < 10 ? '0' + hours : hours;
                minutes = minutes < 10 ? '0' + minutes : minutes;
                seconds = seconds < 10 ? '0' + seconds : seconds;
                
                document.getElementById('countdown-timer').textContent = hours + ':' + minutes + ':' + seconds;
            }
            
            updateTimer();
            setInterval(updateTimer, 1000);
        })();
    </script>
</x-panel-layout>
