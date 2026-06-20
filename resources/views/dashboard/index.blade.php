<x-panel-layout
    :pageTitle="'Pesanan Saya'"
    :greeting="'Halo'"
    :headerSub="'Pantau status seluruh pesanan Anda di sini'"
>
    <x-slot name="headerAction">
        <a href="{{ route('checkout') }}" class="panel-header-btn panel-header-btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Pesanan Baru
        </a>
    </x-slot>

    <style>
        /* ===== ENHANCED DASHBOARD STYLES ===== */
        .dash-welcome {
            background: linear-gradient(135deg, #0B1330 0%, #1a2650 50%, #537A7A 100%);
            border-radius: 20px;
            padding: 28px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }
        .dash-welcome-text h2 {
            color: #fff !important;
            font-size: 22px !important;
            font-weight: 700 !important;
            margin-bottom: 4px;
        }
        .dash-welcome-text p {
            color: rgba(255,255,255,0.6);
            font-size: 14px;
        }
        .dash-welcome-links {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .dash-welcome-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 10px;
            background: rgba(255,255,255,0.1);
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.12);
        }
        .dash-welcome-link:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        /* Payment Banner */
        .dash-payment-banner {
            background: linear-gradient(135deg, #FEF3C7, #FDE68A);
            border: 1px solid #F59E0B;
            border-radius: 16px;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            animation: dashSlideIn 0.6s ease;
        }
        .dash-payment-banner-icon {
            font-size: 28px;
            flex-shrink: 0;
        }
        .dash-payment-banner-content {
            flex: 1;
        }
        .dash-payment-banner-content strong {
            display: block;
            font-size: 14px;
            color: #92400E;
            margin-bottom: 2px;
        }
        .dash-payment-banner-content span {
            font-size: 13px;
            color: #A16207;
        }
        .dash-payment-banner-amount {
            font-size: 18px;
            font-weight: 800;
            color: #92400E;
            white-space: nowrap;
        }

        /* Tab Filters */
        .dash-tabs {
            display: flex;
            gap: 6px;
            padding: 4px;
            background: var(--panel-bg-secondary, #F1F5F9);
            border-radius: 14px;
            margin-bottom: 24px;
            overflow-x: auto;
        }
        .dash-tab {
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: var(--panel-text-muted, #64748B);
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
            border: none;
            background: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .dash-tab:hover {
            color: var(--panel-text, #0F172A);
            background: rgba(255,255,255,0.5);
        }
        .dash-tab.active {
            background: #fff;
            color: var(--panel-text, #0F172A);
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .dark .dash-tab.active {
            background: var(--panel-card-bg, #1E293B);
        }
        .dash-tab-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            border-radius: 7px;
            background: var(--panel-bg-secondary, #E2E8F0);
            font-size: 11px;
            font-weight: 700;
        }
        .dash-tab.active .dash-tab-count {
            background: #537A7A;
            color: #fff;
        }

        /* Order Cards */
        .dash-orders-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .dash-order-card {
            background: var(--panel-card-bg, #fff);
            border: 1px solid var(--panel-border, #E2E8F0);
            border-radius: 16px;
            padding: 0;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .dash-order-card:hover {
            border-color: #537A7A;
            box-shadow: 0 8px 24px rgba(83,122,122,0.08);
            transform: translateY(-2px);
        }
        .dash-order-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid var(--panel-border, #F1F5F9);
            flex-wrap: wrap;
            gap: 8px;
        }
        .dash-order-code {
            font-family: 'SF Mono', 'Fira Code', monospace;
            font-size: 13px;
            font-weight: 700;
            color: var(--panel-text, #0F172A);
        }
        .dash-order-date {
            font-size: 12px;
            color: var(--panel-text-muted, #94A3B8);
        }
        .dash-order-body {
            padding: 20px 24px;
            display: grid;
            grid-template-columns: 1.8fr 1.2fr 1.1fr 1fr auto;
            gap: 20px;
            align-items: center;
        }
        .dash-order-field {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .dash-order-field-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--panel-text-muted, #8A9BA0);
        }
        .dash-order-field-value {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--panel-text, #0B1330);
        }
        .dash-order-field-value.filename {
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 12.5px;
        }
        .dash-order-field-value.price {
            font-weight: 800;
            color: #059669;
        }
        .dash-order-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            background: #537A7A;
            color: #fff;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        .dash-order-action:hover {
            background: #0B1330;
            transform: translateY(-1px);
        }

        @media (max-width: 768px) {
            .dash-order-body {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .dash-welcome { flex-direction: column; align-items: flex-start; }
            .dash-payment-banner { flex-direction: column; align-items: flex-start; }
            .dash-order-action {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 1024px) {
            .dash-layout-grid {
                grid-template-columns: 1fr !important;
            }
        }

        .activity-card {
            background: var(--panel-card-bg, #fff);
            border: 1px solid var(--panel-border, #E2E8F0);
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
            height: fit-content;
        }
        .activity-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--panel-text, #0F172A);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            border-bottom: 1px solid var(--panel-border, #F1F5F9);
            padding-bottom: 10px;
        }
        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .activity-item {
            display: flex;
            gap: 12px;
            position: relative;
        }
        .activity-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #537A7A;
            margin-top: 6px;
            flex-shrink: 0;
        }
        .activity-content {
            font-size: 12.5px;
            color: var(--panel-text, #334155);
            line-height: 1.5;
        }
        .activity-time {
            font-size: 10.5px;
            color: var(--panel-text-muted, #94A3B8);
            margin-top: 4px;
        }

        @keyframes dashSlideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    {{-- Welcome Section --}}
    <div class="dash-welcome panel-animate">
        <div class="dash-welcome-text">
            <h2>Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
            <p>Kelola semua pesanan penyuntingan akademik Anda di satu tempat.</p>
        </div>
        <div class="dash-welcome-links">
            <a href="{{ route('checkout') }}" class="dash-welcome-link">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                Submit Pesanan
            </a>
            <a href="{{ route('konsultasi') }}" class="dash-welcome-link">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                Konsultasi Gratis
            </a>
        </div>
    </div>

    {{-- Payment Banner --}}
    @if($unpaidTotal > 0)
    <div class="dash-payment-banner panel-animate">
        <div class="dash-payment-banner-icon">💳</div>
        <div class="dash-payment-banner-content">
            <strong>Anda memiliki pesanan yang belum dibayar</strong>
            <span>Selesaikan pembayaran agar proses penyuntingan dapat segera dimulai.</span>
        </div>
        <div class="dash-payment-banner-amount">Rp {{ number_format($unpaidTotal, 0, ',', '.') }}</div>
    </div>
    @endif

    {{-- Quick Stats --}}
    <div class="panel-stats-grid panel-animate">
        <div class="panel-stat-card accent">
            <div class="panel-stat-icon green">📋</div>
            <div class="panel-stat-label">Total Pesanan</div>
            <div class="panel-stat-value">{{ $allOrders->count() }}</div>
        </div>
        <div class="panel-stat-card panel-animate panel-animate-delay-1">
            <div class="panel-stat-icon blue">🔄</div>
            <div class="panel-stat-label">Sedang Proses</div>
            <div class="panel-stat-value">{{ $ongoingOrders->count() }}</div>
        </div>
        <div class="panel-stat-card panel-animate panel-animate-delay-2">
            <div class="panel-stat-icon amber">💳</div>
            <div class="panel-stat-label">Menunggu Bayar</div>
            <div class="panel-stat-value">{{ $pendingOrders->count() }}</div>
        </div>
        <div class="panel-stat-card panel-animate panel-animate-delay-3">
            <div class="panel-stat-icon green">✅</div>
            <div class="panel-stat-label">Selesai</div>
            <div class="panel-stat-value">{{ $completedOrders->count() }}</div>
        </div>
    </div>

    {{-- Tab Filters --}}
    <div class="dash-tabs panel-animate" id="dash-tabs">
        <button class="dash-tab active" data-tab="all" onclick="filterOrders('all', this)">
            Semua <span class="dash-tab-count">{{ $allOrders->count() }}</span>
        </button>
        <button class="dash-tab" data-tab="ongoing" onclick="filterOrders('ongoing', this)">
            Sedang Berjalan <span class="dash-tab-count">{{ $ongoingOrders->count() }}</span>
        </button>
        <button class="dash-tab" data-tab="pending" onclick="filterOrders('pending', this)">
            Menunggu <span class="dash-tab-count">{{ $pendingOrders->count() }}</span>
        </button>
        <button class="dash-tab" data-tab="completed" onclick="filterOrders('completed', this)">
            Selesai <span class="dash-tab-count">{{ $completedOrders->count() }}</span>
        </button>
    </div>

    {{-- Orders List --}}
    @if($allOrders->isEmpty())
        <div class="panel-card panel-animate">
            <div class="panel-empty">
                <div class="panel-empty-icon">📝</div>
                <div class="panel-empty-title">Belum ada pesanan</div>
                <div class="panel-empty-desc">Mulai unggah naskah pertama Anda untuk proofreading, editing, atau layanan lainnya.</div>
                <div style="margin-top:20px;">
                    <a href="{{ route('checkout') }}" class="panel-btn panel-btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Buat Pesanan Baru
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="dash-layout-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
            {{-- Left column: Orders list --}}
            <div>
                <div class="dash-orders-list panel-animate panel-animate-delay-2" id="dash-orders-list">
                    @foreach($allOrders as $order)
                        <div class="dash-order-card"
                             data-status="{{ in_array($order->status, ['finding_editor','editing','quality_review']) ? 'ongoing' : (in_array($order->status, ['draft','pending_payment']) ? 'pending' : ($order->status === 'completed' ? 'completed' : 'other')) }}">
                            <div class="dash-order-top">
                                <div>
                                    <span class="dash-order-code">{{ $order->order_number }}</span>
                                    <span class="dash-order-date" style="margin-left:12px;">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                </div>
                                <span class="panel-badge {{ $order->status }}">
                                    <span class="panel-badge-dot"></span>
                                    {{ $order->status_label }}
                                </span>
                            </div>
                            <div class="dash-order-body">
                                <div class="dash-order-field">
                                    <div class="dash-order-field-label">Layanan</div>
                                    <div class="dash-order-field-value" style="font-size: 13px; line-height: 1.4; font-weight: 700; color: var(--panel-text);">
                                        {{ $order->service_label }}
                                    </div>
                                </div>
                                <div class="dash-order-field">
                                    <div class="dash-order-field-label">Dokumen</div>
                                    <div class="dash-order-field-value" style="display: flex; align-items: center; gap: 8px; margin-top: 4px; background: var(--panel-accent-surface); padding: 6px 12px; border-radius: 8px; border: 1px solid var(--panel-border); width: fit-content; max-width: 100%;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--panel-accent)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                        <span class="filename" style="font-size: 12px; color: var(--panel-text-secondary); font-weight: 600; margin: 0; max-width: 180px;" title="{{ $order->document->original_filename ?? '-' }}">
                                            {{ $order->document->original_filename ?? '-' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="dash-order-field">
                                    <div class="dash-order-field-label">Kata / Deadline</div>
                                    <div class="dash-order-field-value" style="font-size: 13px; font-weight: 600; color: var(--panel-text);">
                                        {{ number_format($order->word_count) }} kata
                                        <div style="font-size: 11.5px; font-weight: 600; color: var(--panel-text-secondary); margin-top: 4px; display: flex; align-items: center; gap: 4px;">
                                            📅 {{ $order->deadline_at ? $order->deadline_at->format('d M Y') : '-' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="dash-order-field">
                                    <div class="dash-order-field-label">Total Harga</div>
                                    <div class="dash-order-field-value price" style="font-size: 14.5px; font-weight: 800; color: #059669; white-space: nowrap;">
                                        {{ $order->formatted_price }}
                                    </div>
                                </div>
                                <a href="{{ route('dashboard.order', $order) }}" class="dash-order-action" style="padding: 10px 20px; font-size: 12.5px; border-radius: 100px; justify-content: center; box-shadow: 0 2px 6px rgba(83,122,122,0.15);">
                                    Detail
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($orders->hasPages())
                    <div style="padding:20px 0; display:flex; justify-content:center;">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>

            {{-- Right column: Activity timeline --}}
            <div>
                <div class="activity-card panel-animate panel-animate-delay-2">
                    <h3 class="activity-title">
                        <span>🔔</span>
                        Aktivitas Terbaru
                    </h3>
                    <div class="activity-list">
                        @forelse($recentActivities as $activity)
                            <div class="activity-item">
                                <div class="activity-dot"></div>
                                <div class="activity-content">
                                    Status pesanan <a href="{{ route('dashboard.order', $activity->order) }}" style="font-family: monospace; font-weight:700; color:#537A7A; text-decoration:none;">{{ $activity->order->order_number }}</a> 
                                    diperbarui menjadi <strong>{{ \App\Models\Order::STATUS_LABELS[$activity->to_status] ?? $activity->to_status }}</strong>.
                                    @if($activity->note)
                                        <div style="font-size:11px; color:var(--panel-text-muted); font-style:italic; margin-top:2px;">"{{ $activity->note }}"</div>
                                    @endif
                                    <div class="activity-time">
                                        {{ $activity->created_at->timezone('Asia/Makassar')->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div style="font-size:12.5px; color:var(--panel-text-muted); text-align:center; padding:20px 0;">
                                Belum ada aktivitas terbaru.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        function filterOrders(tab, btn) {
            // Update active tab
            document.querySelectorAll('.dash-tab').forEach(function(t) { t.classList.remove('active'); });
            btn.classList.add('active');

            // Filter order cards
            document.querySelectorAll('.dash-order-card').forEach(function(card) {
                var status = card.getAttribute('data-status');
                if (tab === 'all') {
                    card.style.display = '';
                } else if (status === tab) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</x-panel-layout>
