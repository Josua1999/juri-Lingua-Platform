<x-public-layout
    :pageTitle="$found ? 'Lacak Pesanan — ' . $order->order_number : 'Pesanan Tidak Ditemukan'"
    :metaDescription="'Lacak status pesanan penyuntingan akademik Anda di Juri Lingua Academica.'"
>

<style>
/* ===== TRACKING PAGE STYLES ===== */
.track-hero {
    background: linear-gradient(135deg, var(--navy) 0%, #1a2650 50%, var(--teal) 100%);
    padding: 60px 0 80px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.track-hero::before {
    content: '';
    position: absolute;
    top: -120px; right: -120px;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(83,122,122,0.15) 0%, transparent 70%);
    border-radius: 50%;
}
.track-hero h1 {
    color: #fff;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 8px;
}
.track-hero p {
    color: rgba(255,255,255,0.65);
    font-size: 15px;
}

.track-container {
    max-width: 900px;
    margin: -48px auto 60px;
    padding: 0 20px;
    position: relative;
    z-index: 2;
}

/* Progress Tracker */
.track-progress {
    background: #fff;
    border-radius: 20px;
    padding: 32px 28px;
    box-shadow: 0 12px 48px rgba(11,19,48,0.07);
    margin-bottom: 24px;
}
.track-progress-title {
    font-size: 14px;
    font-weight: 600;
    color: var(--gray-500);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 28px;
}
.track-steps {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    position: relative;
}
.track-steps::before {
    content: '';
    position: absolute;
    top: 18px;
    left: 28px;
    right: 28px;
    height: 3px;
    background: var(--gray-200);
    border-radius: 2px;
    z-index: 0;
}
.track-steps-progress {
    position: absolute;
    top: 18px;
    left: 28px;
    height: 3px;
    background: linear-gradient(90deg, var(--teal), #6BA5A3);
    border-radius: 2px;
    z-index: 1;
    transition: width 0.8s cubic-bezier(0.4,0,0.2,1);
}
.track-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 2;
    flex: 1;
    text-align: center;
}
.track-step-dot {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #fff;
    border: 3px solid var(--gray-200);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    transition: all 0.4s ease;
    font-size: 14px;
    color: var(--gray-400);
}
.track-step.active .track-step-dot {
    border-color: var(--teal);
    background: var(--teal);
    color: #fff;
    box-shadow: 0 0 0 6px rgba(83,122,122,0.15);
    animation: pulseStep 2s ease-in-out infinite;
}
.track-step.completed .track-step-dot {
    border-color: var(--teal);
    background: var(--teal);
    color: #fff;
}
@keyframes pulseStep {
    0%, 100% { box-shadow: 0 0 0 6px rgba(83,122,122,0.15); }
    50% { box-shadow: 0 0 0 12px rgba(83,122,122,0.08); }
}
.track-step-label {
    font-size: 11px;
    font-weight: 600;
    color: var(--gray-400);
    max-width: 100px;
    line-height: 1.3;
}
.track-step.active .track-step-label,
.track-step.completed .track-step-label {
    color: var(--teal);
}

/* Order Card */
.track-card {
    background: #fff;
    border-radius: 20px;
    padding: 0;
    box-shadow: 0 12px 48px rgba(11,19,48,0.07);
    overflow: hidden;
    margin-bottom: 24px;
}
.track-card-header {
    background: linear-gradient(135deg, var(--navy) 0%, #1a2650 100%);
    padding: 24px 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}
.track-card-title {
    color: #fff;
    font-size: 18px;
    font-weight: 700;
}
.track-card-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.track-card-badge.draft { background: rgba(148,163,184,0.2); color: #94A3B8; }
.track-card-badge.pending_payment { background: rgba(217,119,6,0.2); color: #F59E0B; }
.track-card-badge.finding_editor { background: rgba(59,130,246,0.2); color: #60A5FA; }
.track-card-badge.editing { background: rgba(99,102,241,0.2); color: #818CF8; }
.track-card-badge.quality_review { background: rgba(168,85,247,0.2); color: #C084FC; }
.track-card-badge.completed { background: rgba(5,150,105,0.2); color: #34D399; }
.track-card-badge.cancelled { background: rgba(220,38,38,0.2); color: #F87171; }
.track-card-badge-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: currentColor;
}
.track-card-body {
    padding: 28px;
}

/* Detail Grid */
.track-detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}
.track-detail-item {
    padding: 16px;
    background: var(--gray-50);
    border-radius: 14px;
    transition: all 0.3s ease;
}
.track-detail-item:hover {
    background: rgba(83,122,122,0.05);
    transform: translateY(-2px);
}
.track-detail-label {
    font-size: 11px;
    font-weight: 600;
    color: var(--gray-400);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
}
.track-detail-value {
    font-size: 16px;
    font-weight: 700;
    color: var(--navy);
    line-height: 1.3;
}
.track-detail-value small {
    font-size: 12px;
    font-weight: 500;
    color: var(--gray-500);
}

/* Payment Banner */
.track-banner {
    padding: 20px 28px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    gap: 16px;
    margin-top: 24px;
}
.track-banner.warning {
    background: linear-gradient(135deg, #FEF3C7, #FDE68A);
    border: 1px solid #F59E0B;
}
.track-banner.success {
    background: linear-gradient(135deg, #D1FAE5, #A7F3D0);
    border: 1px solid #059669;
}
.track-banner-icon {
    font-size: 28px;
    flex-shrink: 0;
}
.track-banner-text {
    flex: 1;
}
.track-banner-text strong {
    display: block;
    font-size: 14px;
    color: var(--navy);
    margin-bottom: 2px;
}
.track-banner-text span {
    font-size: 13px;
    color: var(--gray-600);
}

/* CTA Button */
.track-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 28px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s ease;
}
.track-cta-primary {
    background: var(--teal);
    color: #fff;
}
.track-cta-primary:hover {
    background: var(--navy);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(11,19,48,0.15);
}

/* Not Found */
.track-not-found {
    text-align: center;
    padding: 80px 20px;
}
.track-not-found-icon {
    font-size: 64px;
    margin-bottom: 20px;
}
.track-not-found h2 {
    font-size: 24px;
    color: var(--navy);
    margin-bottom: 12px;
}
.track-not-found p {
    color: var(--gray-500);
    font-size: 15px;
    max-width: 460px;
    margin: 0 auto 28px;
}

/* Responsive */
@media (max-width: 640px) {
    .track-hero { padding: 40px 0 60px; }
    .track-hero h1 { font-size: 22px; }
    .track-container { margin-top: -32px; }
    .track-steps { flex-direction: column; align-items: flex-start; gap: 16px; padding-left: 20px; }
    .track-steps::before { top: 0; bottom: 0; left: 38px; width: 3px; height: auto; right: auto; }
    .track-steps-progress { top: 0; left: 38px; width: 3px !important; right: auto; }
    .track-step { flex-direction: row; gap: 14px; text-align: left; }
    .track-step-dot { margin-bottom: 0; flex-shrink: 0; }
    .track-step-label { max-width: none; }
    .track-detail-grid { grid-template-columns: 1fr; }
    .track-card-header { flex-direction: column; align-items: flex-start; }
}

/* Animations */
.track-fade-in {
    animation: trackFadeIn 0.7s ease both;
}
.track-fade-in-delay-1 { animation-delay: 0.1s; }
.track-fade-in-delay-2 { animation-delay: 0.2s; }
.track-fade-in-delay-3 { animation-delay: 0.3s; }
@keyframes trackFadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

@if($found)
    {{-- Hero Section --}}
    <section class="track-hero">
        <h1>Lacak Pesanan Anda</h1>
        <p>Pantau status pesanan penyuntingan akademik secara real-time</p>
    </section>

    <div class="track-container">
        {{-- Progress Tracker --}}
        <div class="track-progress track-fade-in">
            <div class="track-progress-title">Progress Pesanan</div>
            @php
                $steps = [
                    ['label' => 'Pesanan Diterima', 'icon' => '📋'],
                    ['label' => 'Pembayaran', 'icon' => '💳'],
                    ['label' => 'Pencarian Editor', 'icon' => '🔍'],
                    ['label' => 'Penyuntingan', 'icon' => '✍️'],
                    ['label' => 'Selesai', 'icon' => '✅'],
                ];
                $cancelled = $order->status === 'cancelled';
                // Progress bar width calculation
                $progressPercent = $cancelled ? 0 : (($progressStep - 1) / 4) * 100;
            @endphp
            <div class="track-steps">
                <div class="track-steps-progress" style="width: {{ $progressPercent }}%;"></div>
                @foreach($steps as $index => $step)
                    @php
                        $stepNum = $index + 1;
                        $cls = '';
                        if (!$cancelled) {
                            if ($stepNum < $progressStep) $cls = 'completed';
                            elseif ($stepNum == $progressStep) $cls = 'active';
                        }
                    @endphp
                    <div class="track-step {{ $cls }}">
                        <div class="track-step-dot">
                            @if($cls === 'completed')
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            @else
                                {{ $step['icon'] }}
                            @endif
                        </div>
                        <div class="track-step-label">{{ $step['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Order Detail Card --}}
        <div class="track-card track-fade-in track-fade-in-delay-1">
            <div class="track-card-header">
                <div class="track-card-title">{{ $order->order_number }}</div>
                <div class="track-card-badge {{ $order->status }}">
                    <span class="track-card-badge-dot"></span>
                    {{ $order->status_label }}
                </div>
            </div>
            <div class="track-card-body">
                <div class="track-detail-grid">
                    <div class="track-detail-item">
                        <div class="track-detail-label">Layanan</div>
                        <div class="track-detail-value">{{ $order->service_label }}</div>
                    </div>
                    <div class="track-detail-item">
                        <div class="track-detail-label">Kecepatan</div>
                        <div class="track-detail-value">{{ $order->speed_label }}</div>
                    </div>
                    <div class="track-detail-item">
                        <div class="track-detail-label">Jumlah Kata</div>
                        <div class="track-detail-value">{{ number_format($order->word_count) }} <small>kata</small></div>
                    </div>
                    <div class="track-detail-item">
                        <div class="track-detail-label">Total Harga</div>
                        <div class="track-detail-value">{{ $order->formatted_price }}</div>
                    </div>
                    <div class="track-detail-item">
                        <div class="track-detail-label">Tanggal Pesan</div>
                        <div class="track-detail-value">{{ $order->created_at->timezone('Asia/Makassar')->translatedFormat('d F Y') }}</div>
                    </div>
                    <div class="track-detail-item">
                        <div class="track-detail-label">Estimasi Selesai</div>
                        <div class="track-detail-value">{{ $order->deadline_formatted }}</div>
                    </div>
                    @if($order->document)
                    <div class="track-detail-item">
                        <div class="track-detail-label">Nama File</div>
                        <div class="track-detail-value" style="font-size:13px; word-break:break-all;">{{ $order->document->original_filename }}</div>
                    </div>
                    @endif
                    @if($order->field_of_study)
                    <div class="track-detail-item">
                        <div class="track-detail-label">Bidang Studi</div>
                        <div class="track-detail-value">{{ $order->field_of_study }}</div>
                    </div>
                    @endif
                </div>

                {{-- Status-based Banner --}}
                @if($order->status === 'pending_payment')
                    <div class="track-banner warning">
                        <div class="track-banner-icon">💳</div>
                        <div class="track-banner-text">
                            <strong>Menunggu Pembayaran</strong>
                            <span>Silakan login untuk menyelesaikan pembayaran agar proses penyuntingan dapat dimulai.</span>
                        </div>
                    </div>
                @elseif($order->status === 'completed')
                    <div class="track-banner success">
                        <div class="track-banner-icon">🎉</div>
                        <div class="track-banner-text">
                            <strong>Dokumen Selesai!</strong>
                            <span>Dokumen Anda telah selesai disunting. Login ke dashboard untuk mengunduh hasil penyuntingan dan sertifikat.</span>
                        </div>
                    </div>
                @elseif($order->status === 'cancelled')
                    <div class="track-banner warning" style="background: linear-gradient(135deg, #FEE2E2, #FECACA); border-color: #EF4444;">
                        <div class="track-banner-icon">❌</div>
                        <div class="track-banner-text">
                            <strong>Pesanan Dibatalkan</strong>
                            <span>Pesanan ini telah dibatalkan. Hubungi kami jika Anda memiliki pertanyaan.</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- CTA --}}
        <div class="track-fade-in track-fade-in-delay-2" style="text-align: center; padding: 16px 0;">
            @if($order->status === 'completed')
                <a href="{{ route('login') }}" class="track-cta track-cta-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    Login & Unduh Hasil
                </a>
            @elseif($order->status === 'pending_payment')
                <a href="{{ route('login') }}" class="track-cta track-cta-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                    Login & Bayar Sekarang
                </a>
            @else
                <a href="{{ route('login') }}" class="track-cta track-cta-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    Login ke Dashboard
                </a>
            @endif
        </div>

        {{-- Footer Info --}}
        <div class="track-fade-in track-fade-in-delay-3" style="text-align: center; padding: 20px 0;">
            <p style="color: var(--gray-400); font-size: 13px;">
                Butuh bantuan? Hubungi kami via
                <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" style="color: var(--teal); text-decoration: underline;">WhatsApp</a>
                atau email ke
                <a href="mailto:support@jurilingua.com" style="color: var(--teal); text-decoration: underline;">support@jurilingua.com</a>
            </p>
        </div>
    </div>

@else
    {{-- Not Found --}}
    <section class="track-hero">
        <h1>Lacak Pesanan</h1>
        <p>Masukkan kode pelacakan untuk melihat status pesanan Anda</p>
    </section>

    <div class="track-container">
        <div class="track-progress track-fade-in" style="text-align: center;">
            <div class="track-not-found">
                <div class="track-not-found-icon">🔍</div>
                <h2>Pesanan Tidak Ditemukan</h2>
                <p>Link pelacakan yang Anda gunakan tidak valid atau pesanan sudah tidak aktif. Pastikan link berasal dari notifikasi WhatsApp atau email resmi dari Juri Lingua.</p>
                <a href="{{ route('kontak') }}" class="track-cta track-cta-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
@endif

</x-public-layout>
