<x-panel-layout
    :pageTitle="'Detail Pesanan #' . $order->order_number"
    :greeting="'Detail Pesanan'"
    :headerSub="'Pesanan #' . $order->order_number"
>
    <x-slot name="headerAction">
        <a href="{{ route('client.dashboard') }}" class="panel-btn panel-btn-outline" style="display: inline-flex; align-items: center; gap: 6px; font-weight: 600;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Kembali
        </a>
    </x-slot>

    <!-- Google Font for Premium Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* Base Overrides for Premium Academic Aesthetic */
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .show-grid {
            display: grid;
            grid-template-columns: 1.3fr 0.7fr;
            gap: 24px;
        }
        @media (max-width: 1024px) {
            .show-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        /* Stepper Tracker Container */
        .premium-tracker {
            background: var(--panel-card-bg, #fff);
            border: 1px solid var(--panel-border, #E2E8F0);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }
        
        /* Stepper Styles */
        .stepper-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            position: relative;
            width: 100%;
            margin: 16px 0 8px;
        }
        .stepper-progress-line {
            position: absolute;
            top: 16px; /* Half of circle size (32px) */
            left: 8%;
            right: 8%;
            height: 2px;
            background: var(--panel-border, #E2E8F0);
            z-index: 0;
        }
        .stepper-progress-fill {
            height: 100%;
            background: #537A7A;
            transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .stepper-item {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            z-index: 1;
            text-align: center;
        }
        .step-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid var(--panel-border, #E2E8F0);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: var(--panel-text-muted, #8A9BA0);
            transition: all 0.3s ease;
        }
        .step-circle svg {
            width: 14px;
            height: 14px;
        }
        .stepper-item.completed .step-circle {
            background: #537A7A;
            border-color: #537A7A;
            color: #fff;
        }
        .stepper-item.active .step-circle {
            background: #0B1330;
            border-color: #0B1330;
            color: #fff;
            box-shadow: 0 0 0 4px rgba(11, 19, 48, 0.1);
        }
        .step-label {
            font-size: 10.5px;
            font-weight: 600;
            color: var(--panel-text-muted, #8A9BA0);
            margin-top: 8px;
            max-width: 90px;
            line-height: 1.3;
            transition: color 0.3s ease;
        }
        .stepper-item.active .step-label {
            color: #0B1330;
            font-weight: 700;
        }
        .stepper-item.completed .step-label {
            color: var(--panel-text, #0B1330);
        }

        /* Glass Card Refinement */
        .glass-card {
            background: var(--panel-card-bg, #fff);
            border: 1px solid var(--panel-border, #E2E8F0);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }
        .panel-card-title {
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
        .panel-card-title svg {
            color: #537A7A;
            flex-shrink: 0;
        }

        /* Specification Grid */
        .spec-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        @media (max-width: 640px) {
            .spec-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }
        .spec-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding-bottom: 12px;
            border-bottom: 1px dashed var(--panel-border, #EEF2F3);
        }
        .spec-label {
            font-size: 10.5px;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--panel-text-muted, #8A9BA0);
            letter-spacing: 0.5px;
        }
        .spec-val {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--panel-text, #0B1330);
        }

        /* Billing download buttons */
        .billing-doc-download-btn {
            font-size: 11.5px;
            font-weight: 600;
            color: #537A7A;
            background: #fff;
            border: 1px solid var(--panel-border, #E2E8F0);
            padding: 6px 12px;
            border-radius: 8px;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .billing-doc-download-btn:hover {
            background: #537A7A;
            color: #fff !important;
            border-color: #537A7A;
        }

        /* Timeline Audit Trail */
        .timeline-container {
            display: flex;
            flex-direction: column;
            position: relative;
            padding-left: 4px;
        }
        .timeline-item {
            display: flex;
            gap: 16px;
            position: relative;
            padding-bottom: 20px;
        }
        .timeline-item:last-child {
            padding-bottom: 0;
        }
        .timeline-line {
            position: absolute;
            left: 5px;
            top: 14px;
            bottom: 0;
            width: 2px;
            background: var(--panel-border, #E2E8F0);
            z-index: 0;
        }
        .timeline-item:last-child .timeline-line {
            display: none;
        }
        .timeline-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #FFF;
            border: 2px solid #537A7A;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            z-index: 1;
            margin-top: 6px;
            margin-left: 2px;
        }
        .timeline-content {
            flex: 1;
        }
        .timeline-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .timeline-status-label {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--panel-text, #0B1330);
        }
        .timeline-time {
            font-size: 11px;
            color: var(--panel-text-muted, #8A9BA0);
            font-weight: 500;
        }
        .timeline-note {
            font-size: 12px;
            color: var(--panel-text-secondary, #556468);
            font-style: italic;
            margin-top: 4px;
            background: var(--panel-bg-secondary, #F8FAFC);
            padding: 6px 12px;
            border-radius: 8px;
            display: inline-block;
            border: 1px solid var(--panel-border, #E2E8F0);
        }

        /* Right Pricing List */
        .show-pricing-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            font-size: 13px;
        }
        .show-pricing-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }
        .show-pricing-label {
            color: var(--panel-text-muted, #8A9BA0);
            font-weight: 500;
        }
        .show-pricing-value {
            font-weight: 600;
            color: var(--panel-text, #0B1330);
            text-align: right;
        }
    </style>

    {{-- Status Progress Tracker --}}
    @php
        $steps = [
            ['status' => 'draft', 'label' => 'Pengajuan'],
            ['status' => 'pending_payment', 'label' => 'Pembayaran'],
            ['status' => 'finding_editor', 'label' => 'Alokasi Editor'],
            ['status' => 'editing', 'label' => 'Penyuntingan'],
            ['status' => 'quality_review', 'label' => 'Quality Review'],
            ['status' => 'completed', 'label' => 'Selesai']
        ];
        $currentStepIdx = 0;
        foreach ($steps as $idx => $step) {
            if ($order->status === $step['status']) {
                $currentStepIdx = $idx;
                break;
            }
        }
        if ($order->status === 'cancelled') $currentStepIdx = -1;
        
        // Calculate progress line percentage width
        $progressPercent = $order->status === 'cancelled' ? 0 : ($currentStepIdx / (count($steps) - 1)) * 100;
    @endphp

    <div class="premium-tracker panel-animate">
        <div style="font-size: 12.5px; font-weight: 700; color: var(--panel-text); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Status Pengerjaan</div>

        @if($order->status === 'cancelled')
            <div class="panel-alert panel-alert-error" style="margin-bottom: 0; font-weight: 600;">
                Pesanan ini telah dibatalkan. Hubungi dukungan pelanggan jika terjadi kekeliruan.
            </div>
        @else
            <div class="stepper-wrapper">
                <div class="stepper-progress-line">
                    <div class="stepper-progress-fill" style="width: {{ $progressPercent }}%;"></div>
                </div>
                @foreach($steps as $idx => $step)
                    <div class="stepper-item {{ $currentStepIdx > $idx ? 'completed' : '' }} {{ $currentStepIdx === $idx ? 'active' : '' }}">
                        <div class="step-circle">
                            @if($currentStepIdx > $idx)
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                            @else
                                {{ $idx + 1 }}
                            @endif
                        </div>
                        <span class="step-label">{{ $step['label'] }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Main Content Grid --}}
    <div class="show-grid">
        {{-- Left Column: Document & Workspace --}}
        <div style="display: flex; flex-direction: column; gap: 0;">

            {{-- Service Details Card --}}
            <div class="glass-card panel-animate panel-animate-delay-1">
                <div class="panel-card-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Informasi Manuskrip & Layanan
                </div>

                {{-- Manuskrip File Badge --}}
                <div style="display: flex; align-items: center; gap: 12px; background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px 16px; border-radius: 12px; margin-bottom: 20px;">
                    <div style="width: 36px; height: 36px; border-radius: 8px; background: #FFF; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; color: #64748B; flex-shrink: 0;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <div style="display: flex; flex-direction: column; overflow: hidden;">
                        <span style="font-size: 10px; font-weight: 600; text-transform: uppercase; color: #64748B; letter-spacing: 0.5px;">Nama Berkas Unggahan</span>
                        <span style="font-size: 13.5px; font-weight: 600; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 450px;" title="{{ $order->document->original_filename }}">{{ $order->document->original_filename }}</span>
                    </div>
                </div>

                <div class="spec-grid">
                    <div class="spec-item">
                        <span class="spec-label">Total Kata</span>
                        <span class="spec-val">{{ number_format($order->word_count) }} kata</span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Jenis Layanan</span>
                        <span class="spec-val">{{ $order->service_label }}</span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Paket Durasi</span>
                        <span class="spec-val">{{ $order->speed_label }}</span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Gaya Bahasa</span>
                        <span class="spec-val">{{ ucfirst($order->language_style) }} English</span>
                    </div>
                    <div class="spec-item" style="border-bottom: none;">
                        <span class="spec-label">Estimasi Selesai</span>
                        <span class="spec-val" style="color: #C53030;">{{ $order->deadline_at ? $order->deadline_at->format('d F Y') : '-' }}</span>
                    </div>
                    @if(($order->service_type === 'plagiarism' || (is_array($order->additional_services) && in_array('plagiarism', $order->additional_services))) && $order->initial_similarity_score !== null)
                        <div class="spec-item" style="border-bottom: none;">
                            <span class="spec-label">Similarity Index</span>
                            <span class="spec-val">
                                Awal: {{ $order->initial_similarity_score }}% 
                                @if($order->final_similarity_score !== null)
                                    | Akhir: {{ $order->final_similarity_score }}% 
                                @endif
                            </span>
                        </div>
                    @endif
                </div>

                @if(($order->service_type === 'humbot' || (is_array($order->additional_services) && in_array('humbot', $order->additional_services))) && $order->client_ai_screenshot_path)
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px; margin-top: 16px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="display: block; font-size: 10px; font-weight: 600; text-transform: uppercase; color: #64748B; letter-spacing: 0.5px;">Bukti Deteksi AI Klien</span>
                            <span style="font-size: 12.5px; font-weight: 500; color: #0F172A;">Tangkapan Layar AI Detector</span>
                        </div>
                        <a href="{{ route('screenshot.view', basename($order->client_ai_screenshot_path)) }}" target="_blank" class="billing-doc-download-btn">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px;"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            Lihat
                        </a>
                    </div>
                @endif

                @if($order->notes)
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px; margin-top: 16px; border-left: 3px solid #537A7A;">
                        <span style="display: block; font-size: 10px; font-weight: 600; text-transform: uppercase; color: #64748B; letter-spacing: 0.5px; margin-bottom: 4px;">Catatan Klien</span>
                        <p style="font-size: 13px; color: #556468; margin: 0; line-height: 1.4;">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>

            {{-- Payment & Checkout Options --}}
            @if($order->status === 'draft' || ($order->status === 'pending_payment' && (!$order->payment || !in_array($order->payment->status, ['pending', 'success']))))
                <div class="glass-card panel-animate panel-animate-delay-2" style="border: 1px solid #537A7A; background: #F8FAFC;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 40px; height: 40px; border-radius: 10px; background: #FFF; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; color: #537A7A; flex-shrink: 0;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                            </div>
                            <div>
                                <h4 style="font-size: 14.5px; font-weight: 700; color: #0F172A; margin: 0 0 2px 0;">Selesaikan Pembayaran Pesanan</h4>
                                <p style="font-size: 12px; color: #556468; margin: 0;">Silakan lakukan pembayaran sebesar <strong>{{ $order->formatted_price }}</strong> untuk memulai proses penyuntingan.</p>
                            </div>
                        </div>
                        <a href="{{ route('payment.show', $order) }}" class="panel-btn panel-btn-primary" style="padding: 10px 20px; font-weight: 600; font-size: 13px;">Lanjutkan ke Pembayaran</a>
                    </div>
                </div>
            @endif

            {{-- Secure Delivery Gate --}}
            @if($order->status === 'completed')
                <div class="glass-card panel-animate panel-animate-delay-2" style="border: 1px solid #E2E8F0;">
                    <div class="panel-card-title">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Berkas Hasil Penyuntingan (Secure Delivery)
                    </div>

                    <p style="font-size: 12.5px; color: var(--panel-text-muted, #8A9BA0); margin-bottom: 20px; line-height: 1.5;">
                        Dokumen Anda telah selesai disunting dan divalidasi oleh Quality Assurance. Silakan unduh hasil pekerjaan di bawah ini:
                    </p>

                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        @if($order->service_type === 'proofreading' || $order->service_type === 'english_editing' || (is_array($order->additional_services) && (in_array('proofreading', $order->additional_services) || in_array('english_editing', $order->additional_services))))
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; gap: 16px;">
                                <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                                    <div style="width: 36px; height: 36px; border-radius: 8px; background: #FFF; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; color: #64748B; flex-shrink: 0;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                    </div>
                                    <div style="min-width: 0;">
                                        <h4 style="font-size: 13.5px; font-weight: 600; color: #0F172A; margin: 0 0 2px 0;">Dokumen Versi Bersih (Clean)</h4>
                                        <p style="font-size: 11px; color: #64748B; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Versi tanpa coretan revisi, siap kirim ke jurnal.</p>
                                    </div>
                                </div>
                                <a href="{{ route('dashboard.download', $order) }}" class="panel-btn panel-btn-outline panel-btn-sm" style="font-weight: 600;">Unduh</a>
                            </div>

                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; gap: 16px;">
                                <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                                    <div style="width: 36px; height: 36px; border-radius: 8px; background: #FFF; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; color: #64748B; flex-shrink: 0;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                    </div>
                                    <div style="min-width: 0;">
                                        <h4 style="font-size: 13.5px; font-weight: 600; color: #0F172A; margin: 0 0 2px 0;">Dokumen Versi Koreksi (Track Changes)</h4>
                                        <p style="font-size: 11px; color: #64748B; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Menampilkan semua coretan, perubahan kalimat, dan catatan editor.</p>
                                    </div>
                                </div>
                                <a href="{{ route('dashboard.download-track-changes', $order) }}" class="panel-btn panel-btn-outline panel-btn-sm" style="font-weight: 600;">Unduh</a>
                            </div>
                        @endif

                        @if($order->service_type === 'humbot' || (is_array($order->additional_services) && in_array('humbot', $order->additional_services)))
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; gap: 16px;">
                                <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                                    <div style="width: 36px; height: 36px; border-radius: 8px; background: #FFF; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; color: #64748B; flex-shrink: 0;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                    </div>
                                    <div style="min-width: 0;">
                                        <h4 style="font-size: 13.5px; font-weight: 600; color: #0F172A; margin: 0 0 2px 0;">Hasil Parafrase AI Humanization</h4>
                                        <p style="font-size: 11px; color: #64748B; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Naskah hasil parafrase manual tanpa coretan, bebas deteksi AI.</p>
                                    </div>
                                </div>
                                <a href="{{ route('dashboard.download', $order) }}" class="panel-btn panel-btn-outline panel-btn-sm" style="font-weight: 600;">Unduh</a>
                            </div>

                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; gap: 16px;">
                                <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                                    <div style="width: 36px; height: 36px; border-radius: 8px; background: #FFF; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; color: #64748B; flex-shrink: 0;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                                    </div>
                                    <div style="min-width: 0;">
                                        <h4 style="font-size: 13.5px; font-weight: 600; color: #0F172A; margin: 0 0 2px 0;">Sertifikat Bebas AI (AI-Free Certificate)</h4>
                                        <p style="font-size: 11px; color: #64748B; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Sertifikat kelayakan naskah bebas deteksi AI.</p>
                                    </div>
                                </div>
                                <a href="{{ route('dashboard.download-ai-certificate', $order) }}" class="panel-btn panel-btn-outline panel-btn-sm" style="font-weight: 600;">Unduh</a>
                            </div>
                        @endif

                        @if($order->service_type === 'plagiarism' || (is_array($order->additional_services) && in_array('plagiarism', $order->additional_services)))
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; gap: 16px;">
                                <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                                    <div style="width: 36px; height: 36px; border-radius: 8px; background: #FFF; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; color: #64748B; flex-shrink: 0;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                    </div>
                                    <div style="min-width: 0;">
                                        <h4 style="font-size: 13.5px; font-weight: 600; color: #0F172A; margin: 0 0 2px 0;">Laporan Plagiarisme Turnitin / iThenticate</h4>
                                        <p style="font-size: 11px; color: #64748B; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Laporan pembandingan kemiripan detail naskah.</p>
                                    </div>
                                </div>
                                <a href="{{ route('dashboard.download-plagiarism', $order) }}" class="panel-btn panel-btn-outline panel-btn-sm" style="font-weight: 600;">Unduh</a>
                            </div>
                        @endif

                        @if($order->certificate)
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; background: #FAF5FF; border: 1px solid #E9D5FF; border-radius: 12px; gap: 16px;">
                                <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                                    <div style="width: 36px; height: 36px; border-radius: 8px; background: #FFF; border: 1px solid #E9D5FF; display: flex; align-items: center; justify-content: center; color: #7C3AED; flex-shrink: 0;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    </div>
                                    <div style="min-width: 0;">
                                        <h4 style="font-size: 13.5px; font-weight: 600; color: #7C3AED; margin: 0 0 2px 0;">Sertifikat Editorial Internasional</h4>
                                        <p style="font-size: 11px; color: #7C3AED; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; opacity: 0.8;">Sertifikat resmi kelayakan publikasi jurnal (dengan QR Code verifikasi).</p>
                                    </div>
                                </div>
                                <a href="{{ route('dashboard.certificate', $order) }}" class="panel-btn panel-btn-sm" style="background: #7C3AED; color: #FFF; font-weight: 600;">Unduh</a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Editor Notes Preview --}}
            @if($order->editor_notes)
                <div class="glass-card panel-animate panel-animate-delay-2">
                    <div class="panel-card-title">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        Catatan Review & Ulasan Editor
                    </div>
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; font-size: 13px; color: var(--panel-text-secondary, #556468); line-height: 1.6; white-space: pre-line;">
                        {{ $order->editor_notes }}
                    </div>
                </div>
            @endif

            {{-- Audit Trail (Riwayat Status) --}}
            @if($order->statusLogs && $order->statusLogs->count() > 0)
                <div class="glass-card panel-animate panel-animate-delay-3">
                    <div class="panel-card-title">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Riwayat Progres Status
                    </div>

                    <div class="timeline-container">
                        @foreach($order->statusLogs as $logIdx => $log)
                            <div class="timeline-item">
                                <div class="timeline-line"></div>
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <div class="timeline-header">
                                        <span class="timeline-status-label">{{ \App\Models\Order::STATUS_LABELS[$log->to_status] ?? ucfirst(str_replace('_', ' ', $log->to_status)) }}</span>
                                        <span class="timeline-time">{{ \Carbon\Carbon::parse($log->created_at)->timezone('Asia/Makassar')->format('d M Y, H:i') }} WITA</span>
                                    </div>
                                    @if($log->note)
                                        <div class="timeline-note">"{{ $log->note }}"</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Right Column: Price Summary & Administrative Documents --}}
        <div>
            <div style="display: flex; flex-direction: column; gap: 20px; position: sticky; top: 90px;">
                {{-- Pricing Card --}}
                <div class="glass-card panel-animate panel-animate-delay-2" style="margin-bottom: 0;">
                    <div class="panel-card-title" style="margin-bottom: 16px; padding-bottom: 8px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        Ringkasan Biaya
                    </div>

                    <div class="show-pricing-list">
                        <div class="show-pricing-item" style="border-bottom: 1px dashed var(--panel-border, #EEF2F3); padding-bottom: 10px;">
                            <span class="show-pricing-label">Jumlah Kata</span>
                            <span class="show-pricing-value">{{ number_format($order->word_count) }} kata</span>
                        </div>
                        <div class="show-pricing-item" style="border-bottom: 1px dashed var(--panel-border, #EEF2F3); padding-bottom: 10px;">
                            <span class="show-pricing-label">Tarif / Kata</span>
                            <span class="show-pricing-value">Rp {{ number_format($order->price_per_word) }}</span>
                        </div>
                        <div class="show-pricing-item" style="flex-direction: column; align-items: flex-start; gap: 6px; border-bottom: 1px dashed var(--panel-border, #EEF2F3); padding-bottom: 10px; width: 100%;">
                            <span class="show-pricing-label">Layanan</span>
                            @php
                                $services = array_map('trim', explode('+', $order->service_label));
                            @endphp
                            <div style="display: flex; flex-wrap: wrap; gap: 6px; width: 100%; margin-top: 2px;">
                                @foreach($services as $srv)
                                    <span style="display: inline-block; font-size: 11px; font-weight: 600; color: #537A7A; background: #EEF4F3; border: 1px solid rgba(83, 122, 122, 0.15); padding: 4px 8px; border-radius: 6px; line-height: 1.2;">
                                        {{ $srv }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div class="show-pricing-item">
                            <span class="show-pricing-label">Paket Durasi</span>
                            <span class="show-pricing-value">{{ ucfirst($order->speed_tier) }}</span>
                        </div>

                        <div style="border-top: 1.5px solid var(--panel-border, #EEF2F3); padding-top: 12px; margin-top: 4px; display: flex; justify-content: space-between; align-items: baseline;">
                            <span style="font-weight: 700; color: var(--panel-text, #0B1330); font-size: 13px;">Total Harga</span>
                            <span style="font-size: 20px; font-weight: 800; color: #537A7A;">{{ $order->formatted_price }}</span>
                        </div>
                    </div>

                    {{-- Payment Status Indicator --}}
                    <div style="margin-top: 16px; padding: 10px; border-radius: 8px; display: flex; align-items: center; justify-content: center; gap: 6px; font-size: 12px; font-weight: 700; text-align: center;
                        @if($order->payment && $order->payment->status === 'success')
                            background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0;
                        @elseif($order->status === 'pending_payment' && $order->payment && $order->payment->status === 'pending')
                            background: #FFFBEB; color: #B45309; border: 1px solid #FDE68A;
                        @elseif($order->status === 'pending_payment')
                            background: #FEF2F2; color: #B91C1C; border: 1px solid #FCA5A5;
                        @elseif($order->status === 'draft')
                            background: #F8FAFC; color: #64748B; border: 1px solid #E2E8F0;
                        @else
                            background: #F0F9FF; color: #0369A1; border: 1px solid #B9E6FE;
                        @endif"
                    >
                        @if($order->payment && $order->payment->status === 'success')
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Pembayaran Lunas</span>
                        @elseif($order->status === 'pending_payment' && $order->payment && $order->payment->status === 'pending')
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>Menunggu Verifikasi</span>
                        @elseif($order->status === 'pending_payment')
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                            <span>Menunggu Pembayaran</span>
                        @elseif($order->status === 'draft')
                            <span>Belum Checkout</span>
                        @else
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Pembayaran Terverifikasi</span>
                        @endif
                    </div>
                </div>

                {{-- Administrative & Finance Hub --}}
                @if($order->status !== 'draft')
                    <div class="glass-card panel-animate panel-animate-delay-3" style="margin-bottom: 0;">
                        <div class="panel-card-title" style="margin-bottom: 16px; padding-bottom: 8px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            Dokumen Keuangan
                        </div>
                        
                        <p style="font-size: 11.5px; color: var(--panel-text-muted, #8A9BA0); margin-bottom: 16px; line-height: 1.4;">
                            Unduh dokumen administrasi kampus resmi (dengan stempel digital CV Juri Lingua Academica):
                        </p>

                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            @if($order->quotation)
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 10px 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; gap: 8px;">
                                    <div style="display: flex; align-items: center; gap: 8px; min-width: 0;">
                                        <div style="color: #64748B; flex-shrink: 0;">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                        </div>
                                        <div style="display: flex; flex-direction: column; overflow: hidden;">
                                            <span style="font-size: 12px; font-weight: 600; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Surat Penawaran</span>
                                            <span style="font-size: 9px; color: #8A9BA0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">No: {{ $order->quotation->quotation_number }}</span>
                                        </div>
                                    </div>
                                    <a href="{{ route('dashboard.download-quotation', $order) }}" class="billing-doc-download-btn" style="padding: 5px 8px; font-size: 11px;">PDF</a>
                                </div>
                            @endif

                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 10px 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; gap: 8px;">
                                <div style="display: flex; align-items: center; gap: 8px; min-width: 0;">
                                    <div style="color: #64748B; flex-shrink: 0;">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                    </div>
                                    <div style="display: flex; flex-direction: column; overflow: hidden;">
                                        @if($order->payment && $order->payment->status === 'success')
                                            <span style="font-size: 12px; font-weight: 600; color: #047857;">Kwitansi Pembayaran</span>
                                            <span style="font-size: 9px; color: #047857; font-weight: 600;">Status: LUNAS</span>
                                        @else
                                            <span style="font-size: 12px; font-weight: 600; color: #0F172A;">Faktur Proforma</span>
                                            <span style="font-size: 9px; color: #8A9BA0;">Status: Tagihan Aktif</span>
                                        @endif
                                    </div>
                                </div>
                                <a href="{{ route('dashboard.download-invoice', $order) }}" class="billing-doc-download-btn" style="padding: 5px 8px; font-size: 11px;">PDF</a>
                            </div>
                        </div>

                        {{-- Pending Payment status within right column --}}
                        @if($order->status === 'pending_payment' && $order->payment && $order->payment->status === 'pending')
                            <div style="margin-top: 14px; background: #FFFBEB; border: 1px solid #FDE68A; padding: 12px; border-radius: 10px; color: #92400E; display: flex; flex-direction: column; gap: 4px;">
                                <div style="display: flex; align-items: center; gap: 6px; font-weight: 700; font-size: 12px;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                                    <span>Bukti Pembayaran Diunggah</span>
                                </div>
                                <p style="font-size: 11px; margin: 0; line-height: 1.3; opacity: 0.9;">
                                    Verifikasi sedang berlangsung. Butuh unggah ulang?
                                </p>
                                <a href="{{ route('payment.show', $order) }}" style="font-size: 11px; font-weight: 700; color: #B45309; text-decoration: underline; margin-top: 2px;">
                                    Unggah Ulang di Sini &rarr;
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Editor Info --}}
                @if($order->editor)
                    <div class="glass-card panel-animate panel-animate-delay-4" style="margin-bottom: 0;">
                        <div style="font-size: 10.5px; color: var(--panel-text-muted, #8A9BA0); font-weight: 700; margin-bottom: 12px; letter-spacing: 0.5px;">EDITOR PENANGGUNG JAWAB</div>
                        <div style="display: flex; align-items: center; gap: 10px; background: var(--panel-bg-secondary, #F8FAFC); padding: 10px 12px; border-radius: 10px; border: 1px solid var(--panel-border, #E2E8F0);">
                            <div style="width: 32px; height: 32px; border-radius: 6px; background: #537A7A; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; flex-shrink: 0;">
                                {{ strtoupper(substr($order->editor->user->name, 0, 1)) }}
                            </div>
                            <div style="min-width: 0;">
                                <div style="font-size: 13px; font-weight: 600; color: var(--panel-text, #0B1330); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $order->editor->user->name }}</div>
                                <div style="font-size: 10.5px; color: var(--panel-text-muted, #8A9BA0); font-weight: 500;">Editor Spesialis Juri Lingua</div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-panel-layout>
