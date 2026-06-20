<x-panel-layout
    :pageTitle="'Kelola Pesanan & Dokumen'"
    :greeting="'Kelola Pesanan'"
    :headerSub="'Pusat Kontrol Tim Manajemen Juri Lingua'"
>

    {{-- Admin-specific inline styles --}}
    <style>
        /* === STAT CARDS MINI === */
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        @media (max-width: 900px) {
            .admin-stats { grid-template-columns: repeat(2, 1fr); }
        }
        .admin-stat {
            background: var(--panel-card-bg);
            border: 1px solid var(--panel-border);
            border-radius: 14px;
            padding: 18px 20px;
            transition: all 0.2s ease;
        }
        .admin-stat:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.05);
            transform: translateY(-2px);
        }
        .admin-stat.revenue {
            background: linear-gradient(135deg, #1b4332, #2d6a4f);
            border-color: transparent;
        }
        .admin-stat.revenue .admin-stat-label,
        .admin-stat.revenue .admin-stat-sub { color: rgba(255,255,255,0.65); }
        .admin-stat.revenue .admin-stat-value { color: #fff; }
        .admin-stat-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--panel-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 8px;
        }
        .admin-stat-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--panel-text);
            letter-spacing: -0.5px;
            line-height: 1;
        }
        .admin-stat-sub {
            font-size: 11px;
            color: var(--panel-text-muted);
            margin-top: 8px;
        }
        .admin-stat-sub strong {
            color: var(--panel-text-secondary);
        }

        /* === PIPELINE DOTS === */
        .pipeline {
            display: flex;
            gap: 16px;
            align-items: center;
            margin-top: 12px;
        }
        .pipeline-step {
            text-align: center;
            flex: 1;
        }
        .pipeline-num {
            font-size: 22px;
            font-weight: 800;
            line-height: 1;
        }
        .pipeline-lbl {
            font-size: 10px;
            color: var(--panel-text-muted);
            margin-top: 4px;
            font-weight: 600;
        }
        .pipeline-divider {
            width: 24px;
            height: 2px;
            background: var(--panel-border);
            border-radius: 2px;
            flex-shrink: 0;
        }

        /* === ORDER ROW CARD === */
        .order-row {
            background: var(--panel-card-bg);
            border: 1px solid var(--panel-border);
            border-radius: 14px;
            margin-bottom: 12px;
            overflow: hidden;
            transition: all 0.2s ease;
        }
        .order-row:hover {
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        }
        .order-row-main {
            display: grid;
            grid-template-columns: 1.2fr 1fr 0.8fr 0.7fr 0.7fr auto;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            cursor: pointer;
            transition: background 0.15s ease;
        }
        .order-row-main:hover {
            background: var(--panel-accent-surface);
        }
        @media (max-width: 1100px) {
            .order-row-main {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }
        }
        .order-id-group {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .order-number {
            font-weight: 700;
            font-size: 13px;
            color: var(--panel-text);
            font-family: 'SF Mono', 'Fira Code', monospace;
            letter-spacing: -0.3px;
        }
        .order-meta {
            font-size: 11px;
            color: var(--panel-text-muted);
        }
        .order-client-name {
            font-weight: 600;
            font-size: 13px;
            color: var(--panel-text);
        }
        .order-price {
            font-weight: 700;
            font-size: 14px;
            color: var(--panel-text);
        }
        .order-expand-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid var(--panel-border);
            background: var(--panel-card-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }
        .order-expand-btn:hover {
            background: var(--panel-accent-surface);
            border-color: var(--panel-accent);
        }
        .order-expand-btn svg {
            width: 14px;
            height: 14px;
            color: var(--panel-text-muted);
            transition: transform 0.25s ease;
        }
        .order-expand-btn.open svg {
            transform: rotate(180deg);
        }

        /* === EXPANDED ACTION PANEL === */
        .order-actions {
            border-top: 1px solid var(--panel-border);
            background: #FAFCFC;
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
        }
        .action-card {
            background: #fff;
            border: 1px solid var(--panel-border);
            border-radius: 12px;
            padding: 16px;
        }
        .action-card-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--panel-text);
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .action-card-desc {
            font-size: 11px;
            color: var(--panel-text-muted);
            margin-bottom: 12px;
            line-height: 1.4;
        }
        .action-card .panel-input,
        .action-card .panel-select {
            font-size: 12px;
            padding: 8px 12px;
            margin-bottom: 8px;
        }
        .action-card .panel-label {
            font-size: 10px;
            margin-bottom: 4px;
        }
        .action-submit-btn {
            display: block;
            width: 100%;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-align: center;
            transition: all 0.15s ease;
        }
        .action-submit-btn.primary {
            background: var(--panel-accent);
            color: #fff;
        }
        .action-submit-btn.primary:hover {
            background: var(--panel-accent-hover);
        }
        .action-submit-btn.outline {
            background: transparent;
            color: var(--panel-text-secondary);
            border: 1px solid var(--panel-border);
        }
        .action-submit-btn.outline:hover {
            border-color: var(--panel-accent);
            color: var(--panel-accent);
            background: var(--panel-accent-surface);
        }
        .action-submit-btn.warning {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }
        .action-submit-btn.warning:hover {
            background: #fef3c7;
        }
        .action-submit-btn.success {
            background: #059669;
            color: #fff;
        }
        .action-submit-btn.success:hover {
            background: #047857;
        }

        /* Finance info box */
        .finance-info {
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .finance-info.paid {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }
        .finance-info.unpaid {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        /* Quotation tag */
        .quotation-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
            background: #f0fdf4;
            color: #059669;
            margin-top: 2px;
        }

        /* Editor chip */
        .editor-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
        }
        .editor-chip.assigned {
            background: var(--panel-accent-light);
            color: var(--panel-accent);
        }
        .editor-chip.none {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        /* Filter bar */
        .admin-filter-bar {
            display: flex;
            gap: 12px;
            align-items: flex-end;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .admin-filter-bar .filter-field {
            flex: 1;
            min-width: 180px;
        }
        .admin-filter-bar .filter-field label {
            display: block;
            font-size: 10px;
            font-weight: 700;
            color: var(--panel-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        /* Action buttons group */
        .action-btn-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-top: 4px;
        }

        /* Animate slide */
        [x-cloak] { display: none !important; }
    </style>

    {{-- ============================================ --}}
    {{-- STAT CARDS ROW --}}
    {{-- ============================================ --}}
    <div class="admin-stats panel-animate">
        {{-- Revenue --}}
        <div class="admin-stat revenue">
            <div class="admin-stat-label">💵 Pendapatan Bulan Ini</div>
            <div class="admin-stat-value">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</div>
            <div class="admin-stat-sub">
                Hari ini <strong>Rp {{ number_format($dailyRevenue, 0, ',', '.') }}</strong>
                &middot; Pekan <strong>Rp {{ number_format($weeklyRevenue, 0, ',', '.') }}</strong>
            </div>
        </div>

        {{-- Pipeline --}}
        <div class="admin-stat" style="grid-column: span 2;">
            <div class="admin-stat-label">📋 Pipeline Dokumen Aktif</div>
            <div class="pipeline">
                <div class="pipeline-step">
                    <div class="pipeline-num" style="color: var(--panel-accent);">{{ $findingEditorCount }}</div>
                    <div class="pipeline-lbl">Cari Editor</div>
                </div>
                <div class="pipeline-divider"></div>
                <div class="pipeline-step">
                    <div class="pipeline-num" style="color: #3b82f6;">{{ $editingCount }}</div>
                    <div class="pipeline-lbl">Disunting</div>
                </div>
                <div class="pipeline-divider"></div>
                <div class="pipeline-step">
                    <div class="pipeline-num" style="color: #8b5cf6;">{{ $qualityReviewCount }}</div>
                    <div class="pipeline-lbl">Review Akhir</div>
                </div>
                <div class="pipeline-divider" style="background: #22c55e;"></div>
                <div class="pipeline-step">
                    <div class="pipeline-num" style="color: #22c55e;">✓</div>
                    <div class="pipeline-lbl">Selesai</div>
                </div>
            </div>
        </div>

        {{-- Quotation Queue --}}
        <div class="admin-stat" style="border-left: 3px solid #d97706;">
            <div class="admin-stat-label">🎓 Antrean Kampus</div>
            <div class="admin-stat-value" style="color: #d97706;">{{ $quotationQueueCount }}</div>
            <div class="admin-stat-sub">
                <a href="{{ route('admin.orders') }}?status=campus_queue" style="color: var(--panel-accent); text-decoration: none; font-weight: 600;">
                    Lihat Antrean &rarr;
                </a>
            </div>
        </div>
    </div>

    {{-- ============================================ --}}
    {{-- FILTER & SEARCH BAR --}}
    {{-- ============================================ --}}
    <form method="GET" action="{{ route('admin.orders') }}" class="admin-filter-bar panel-animate panel-animate-delay-2">
        <div class="filter-field" style="flex: 2;">
            <label>Cari Pesanan</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode pesanan, nama klien, email..." class="panel-input">
        </div>
        <div class="filter-field" style="flex: 1;">
            <label>Status</label>
            <select name="status" class="panel-select">
                <option value="">Semua Status</option>
                <option value="campus_queue" {{ request('status') === 'campus_queue' ? 'selected' : '' }}>🎓 Antrean Quotation</option>
                @foreach(\App\Models\Order::STATUS_LABELS as $key => $lbl)
                    <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="panel-btn panel-btn-primary" style="height: 40px;">🔍 Filter</button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.orders') }}" class="panel-btn panel-btn-outline" style="height: 40px;">Reset</a>
            @endif
        </div>
    </form>

    {{-- ============================================ --}}
    {{-- ORDERS LIST --}}
    {{-- ============================================ --}}
    @if($orders->isEmpty())
        <div class="panel-card panel-animate" style="text-align: center; padding: 48px 24px;">
            <div style="font-size: 36px; margin-bottom: 12px;">🔍</div>
            <div style="font-size: 15px; font-weight: 700; color: var(--panel-text); margin-bottom: 4px;">Tidak ada pesanan yang cocok</div>
            <div style="font-size: 12px; color: var(--panel-text-muted);">Coba ubah filter pencarian atau periksa kembali kata kunci.</div>
        </div>
    @else
        {{-- Result count --}}
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;" class="panel-animate panel-animate-delay-3">
            <div style="font-size: 12px; color: var(--panel-text-muted); font-weight: 600;">
                Menampilkan {{ $orders->firstItem() }}–{{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan
            </div>
        </div>

        {{-- Order rows --}}
        <div class="panel-animate panel-animate-delay-3">
            @foreach($orders as $order)
                <div class="order-row" x-data="{ open: false }">
                    {{-- Main row --}}
                    <div class="order-row-main" @click="open = !open">
                        {{-- Order ID + Service --}}
                        <div class="order-id-group">
                            <div class="order-number">{{ $order->order_number }}</div>
                            <div class="order-meta">
                                {{ $order->created_at->format('d M Y, H:i') }} &middot;
                                <strong>{{ $order->service_label }}</strong>
                            </div>
                        </div>

                        {{-- Client --}}
                        <div>
                            <div class="order-client-name">{{ $order->user->name }}</div>
                            <div class="order-meta" style="display: flex; flex-direction: column; gap: 3px; margin-top: 2px;">
                                <div>{{ $order->user->email }}</div>
                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    @if($order->field_of_study)
                                        <span>📚 {{ $order->field_of_study }}</span>
                                    @endif
                                    @if($order->document)
                                        <a href="{{ route('admin.download-original', $order, false) }}" download target="_blank" @click.stop
                                           style="display: inline-flex; align-items: center; gap: 3px; color: var(--panel-accent); font-weight: 700; text-decoration: none;"
                                           title="Klik untuk langsung mengunduh naskah ({{ $order->document->original_filename }})">
                                            📎 Unduh Naskah
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Price --}}
                        <div>
                            <div class="order-price">{{ $order->formatted_price }}</div>
                            <div class="order-meta">{{ number_format($order->word_count) }} kata &middot; {{ ucfirst(str_replace('_', ' ', $order->speed_tier)) }}</div>
                            @if($order->quotation)
                                <div class="quotation-tag">🎓 Quotation</div>
                            @endif
                        </div>

                        {{-- Editor --}}
                        <div>
                            @if($order->editor)
                                <div class="editor-chip assigned">👤 {{ $order->editor->user->name }}</div>
                            @else
                                <div class="editor-chip none">⚠️ Belum Ada</div>
                            @endif
                        </div>

                        {{-- Status --}}
                        <div>
                            <span class="panel-badge {{ $order->status }}">
                                <span class="panel-badge-dot"></span>
                                {{ $order->status_label }}
                            </span>
                        </div>

                        {{-- Expand button --}}
                        <button type="button" class="order-expand-btn" :class="open && 'open'" @click.stop="open = !open" title="Kelola pesanan">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Expanded Actions --}}
                    <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="order-actions">

                        {{-- Berkas Naskah --}}
                        <div class="action-card" style="border-left: 3px solid var(--panel-accent); display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <div class="action-card-title">📄 Berkas Naskah Klien</div>
                                <div class="action-card-desc" style="word-break: break-all; margin-bottom: 8px;">
                                    File: <strong style="color: var(--panel-text);">{{ $order->document ? $order->document->original_filename : 'Tidak ditemukan' }}</strong>
                                </div>
                            </div>
                            <div>
                                <div style="font-size: 11px; color: var(--panel-text-muted); margin-bottom: 12px;">
                                    Ukuran: {{ $order->document ? number_format($order->document->file_size / 1024, 1) : '0' }} KB &middot; {{ number_format($order->word_count) }} kata
                                </div>
                                @if($order->document)
                                    <a href="{{ route('admin.download-original', $order, false) }}" download target="_blank" class="action-submit-btn primary" style="text-decoration: none; text-align: center; display: inline-flex; align-items: center; justify-content: center; gap: 6px; width: 100%;">
                                        <svg style="width: 14px; height: 14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                                        </svg>
                                        Unduh Naskah (.docx)
                                    </a>
                                @else
                                    <button type="button" class="action-submit-btn outline" disabled style="width: 100%;">Tidak Ada File</button>
                                @endif
                            </div>
                        </div>

                        {{-- 1. Editor Matchmaking --}}
                        <div class="action-card">
                            <div class="action-card-title">🎯 Tugaskan Editor</div>
                            <div class="action-card-desc">
                                Pilih editor berdasarkan bidang studi <strong>{{ $order->field_of_study }}</strong> dan beban kerja.
                            </div>
                            <form method="POST" action="{{ route('admin.assign', $order) }}">
                                @csrf
                                <select name="editor_id" required class="panel-select" style="font-size: 12px; padding: 8px 12px; margin-bottom: 8px;">
                                    <option value="">Pilih Editor...</option>
                                    @php
                                        $sortedEditors = $editors->sortByDesc(function($ed) use ($order) {
                                            $matchesField = is_array($ed->fields_of_study) && in_array($order->field_of_study, $ed->fields_of_study);
                                            $matchesService = is_array($ed->specializations) && in_array($order->service_type, $ed->specializations);
                                            return ($matchesField ? 10 : 0) + ($matchesService ? 5 : 0) - ($ed->current_order_count * 2);
                                        });
                                    @endphp
                                    @foreach($sortedEditors as $ed)
                                        @php
                                            $matchesField = is_array($ed->fields_of_study) && in_array($order->field_of_study, $ed->fields_of_study);
                                            $badge = $matchesField ? '✓ Cocok' : '';
                                            if (!$ed->is_available) $badge = '✗ Penuh';
                                        @endphp
                                        <option value="{{ $ed->id }}" {{ $order->editor_id == $ed->id ? 'selected' : '' }}>
                                            {{ $ed->user->name }} [{{ $ed->current_order_count }}/{{ $ed->max_concurrent_orders }}] {{ $badge }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="action-submit-btn primary">Tugaskan</button>
                            </form>
                            @if($order->editor)
                                <div style="margin-top: 10px; font-size: 11px; color: var(--panel-text-muted); padding-top: 8px; border-top: 1px dashed var(--panel-border);">
                                    Saat ini: <strong>{{ $order->editor->user->name }}</strong>
                                </div>
                            @endif
                        </div>

                        {{-- 2. Pembayaran & Quotation --}}
                        <div class="action-card">
                            <div class="action-card-title">💳 Pembayaran</div>
                            <div class="action-card-desc">Verifikasi pembayaran atau setujui quotation kampus.</div>

                            {{-- Finance status info --}}
                            @if($order->payment && $order->payment->status === 'success')
                                <div class="finance-info paid">✅ Lunas — {{ $order->payment->paid_at ? $order->payment->paid_at->format('d M Y') : '' }}</div>
                            @else
                                <div class="finance-info unpaid">⏳ {{ $order->payment ? strtoupper($order->payment->status) : 'Belum Dibayar' }}</div>
                            @endif

                            <div class="action-btn-group">
                                {{-- Download payment proof --}}
                                @if($order->payment && $order->payment->payment_proof_path)
                                    <a href="{{ route('admin.download-payment-proof', $order) }}" class="action-submit-btn outline" style="text-decoration: none; text-align: center;">
                                        📄 Lihat Bukti Transfer
                                    </a>
                                @endif

                                {{-- Quotation pre-approval --}}
                                @if($order->status === 'pending_payment' && $order->quotation)
                                    <form method="POST" action="{{ route('admin.approve-quotation-start', $order) }}">
                                        @csrf
                                        <button type="submit" class="action-submit-btn warning" style="width: 100%;">
                                            🎓 Setujui Kerjakan Dahulu
                                        </button>
                                    </form>
                                @endif

                                {{-- Verify payment --}}
                                @if($order->status === 'pending_payment')
                                    <form method="POST" action="{{ route('admin.verify-payment', $order) }}">
                                        @csrf
                                        <button type="submit" class="action-submit-btn success" style="width: 100%;">
                                            ✓ Konfirmasi Lunas
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        {{-- 3. Ubah Status --}}
                        <div class="action-card">
                            <div class="action-card-title">🔄 Ubah Status</div>
                            <div class="action-card-desc">Pindahkan ke tahap berikutnya dalam alur kerja.</div>
                            <form method="POST" action="{{ route('admin.status', $order) }}" style="display: flex; flex-direction: column; gap: 8px;">
                                @csrf
                                <select name="status" required class="panel-select" style="font-size: 12px; padding: 8px 12px;">
                                    <option value="">Pilih Status...</option>
                                    @foreach(\App\Models\Order::STATUS_TRANSITIONS[$order->status] ?? [] as $nextSt)
                                        <option value="{{ $nextSt }}">{{ \App\Models\Order::STATUS_LABELS[$nextSt] ?? $nextSt }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="note" placeholder="Catatan (opsional)..." class="panel-input" style="font-size: 12px; padding: 8px 12px;">
                                <button type="submit" class="action-submit-btn outline">Update Status</button>
                            </form>
                        </div>

                        {{-- 4. Override Manual --}}
                        <div class="action-card">
                            <div class="action-card-title">⚙️ Override Manual</div>
                            <div class="action-card-desc">Ubah harga atau deadline secara paksa.</div>
                            <form method="POST" action="{{ route('admin.override', $order) }}" style="display: flex; flex-direction: column; gap: 8px;">
                                @csrf
                                <div>
                                    <label class="panel-label" style="font-size: 10px; margin-bottom: 3px;">Harga Total (Rp)</label>
                                    <input type="number" name="total_price" value="{{ $order->total_price }}" class="panel-input" style="font-size: 12px; padding: 8px 12px;">
                                </div>
                                <div>
                                    <label class="panel-label" style="font-size: 10px; margin-bottom: 3px;">Deadline</label>
                                    <input type="datetime-local" name="deadline_at" value="{{ $order->deadline_at->format('Y-m-d\TH:i') }}" class="panel-input" style="font-size: 12px; padding: 8px 12px;">
                                </div>
                                <button type="submit" class="action-submit-btn outline">Simpan Override</button>
                            </form>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($orders->hasPages())
            <div style="display: flex; justify-content: center; margin-top: 20px;">
                {{ $orders->links() }}
            </div>
        @endif
    @endif

    {{-- Flash Messages --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition
             style="position: fixed; bottom: 24px; right: 24px; background: #059669; color: #fff; padding: 12px 20px; border-radius: 12px; font-size: 13px; font-weight: 600; box-shadow: 0 4px 16px rgba(5, 150, 105, 0.3); z-index: 100; display: flex; align-items: center; gap: 8px;">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition
             style="position: fixed; bottom: 24px; right: 24px; background: #dc2626; color: #fff; padding: 12px 20px; border-radius: 12px; font-size: 13px; font-weight: 600; box-shadow: 0 4px 16px rgba(220, 38, 38, 0.3); z-index: 100; display: flex; align-items: center; gap: 8px;">
            ✗ {{ session('error') }}
        </div>
    @endif

</x-panel-layout>
