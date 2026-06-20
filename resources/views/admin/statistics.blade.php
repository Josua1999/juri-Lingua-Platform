<x-panel-layout
    :pageTitle="'Statistik & Laporan'"
    :greeting="'Laporan'"
    :headerSub="'Ringkasan performa dan pendapatan Juri Lingua'"
>
    <x-slot name="headerAction">
        <div style="display:flex; align-items:center; gap:12px;">
            <form method="GET" action="{{ route('admin.statistics') }}" style="margin:0;">
                <select name="service" onchange="this.form.submit()" class="panel-input" style="font-size:12px; padding:6px 28px 6px 12px; border-radius:10px; border-color:var(--panel-border); background:#fff; color:var(--panel-text);">
                    <option value="">Semua Layanan</option>
                    <option value="proofreading" {{ $service === 'proofreading' ? 'selected' : '' }}>Proofreading</option>
                    <option value="english_editing" {{ $service === 'english_editing' ? 'selected' : '' }}>English Editing</option>
                    <option value="humbot" {{ $service === 'humbot' ? 'selected' : '' }}>Humbot (AI Bypass)</option>
                    <option value="plagiarism" {{ $service === 'plagiarism' ? 'selected' : '' }}>Plagiarisme</option>
                </select>
            </form>
            <a href="{{ route('admin.orders') }}" class="panel-btn panel-btn-outline">
                ← Kelola Pesanan
            </a>
        </div>
    </x-slot>

    <!-- ChartJS library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .stats-main-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
        }

        .chart-box {
            position: relative;
            height: 260px;
            width: 100%;
        }

        .editor-table th {
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            color: var(--panel-text-muted);
            padding: 12px 16px;
        }
        .editor-table td {
            padding: 14px 16px;
            font-size: 13px;
        }

        @media (max-width: 1024px) {
            .stats-main-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    {{-- Stats Cards Row --}}
    <div class="panel-stats-grid panel-animate">
        <div class="panel-stat-card accent">
            <div class="panel-stat-icon green">💰</div>
            <div class="panel-stat-label">Total Pendapatan</div>
            <div class="panel-stat-value" style="font-size:22px;">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
        </div>
        <div class="panel-stat-card panel-animate panel-animate-delay-1">
            <div class="panel-stat-icon blue">📦</div>
            <div class="panel-stat-label">Total Pesanan</div>
            <div class="panel-stat-value">{{ number_format($stats['total_orders']) }}</div>
        </div>
        <div class="panel-stat-card panel-animate panel-animate-delay-2">
            <div class="panel-stat-icon green">✅</div>
            <div class="panel-stat-label">Selesai</div>
            <div class="panel-stat-value">{{ number_format($stats['completed_orders']) }}</div>
        </div>
        <div class="panel-stat-card panel-animate panel-animate-delay-3">
            <div class="panel-stat-icon amber">📅</div>
            <div class="panel-stat-label">Bulan Ini</div>
            <div class="panel-stat-value">{{ number_format($stats['orders_this_month']) }}</div>
        </div>
    </div>

    {{-- Revenue & Service Details --}}
    <div class="stats-main-grid">

        {{-- Left Column: Trend Chart & Indicators --}}
        <div style="display:flex; flex-direction:column; gap:24px;">
            
            {{-- 1. Daily Revenue Chart Card --}}
            <div class="panel-card panel-animate panel-animate-delay-2">
                <div class="panel-card-header">
                    <div class="panel-card-title">Tren Pendapatan Harian (7 Hari Terakhir)</div>
                </div>
                <div class="chart-box">
                    <canvas id="revenueTrendChart"></canvas>
                </div>
            </div>

            {{-- 2. Indicators Grid --}}
            <div class="panel-card panel-animate panel-animate-delay-3">
                <div class="panel-card-header">
                    <div class="panel-card-title">Indikator Kinerja Keuangan</div>
                </div>

                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:20px;">
                    <div style="background:var(--panel-accent-surface); border-radius:12px; padding:20px;">
                        <div style="font-size:11px; font-weight:600; color:var(--panel-text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">Pesanan Aktif</div>
                        <div style="font-size:28px; font-weight:800; color:var(--panel-accent);">{{ number_format($stats['active_orders']) }}</div>
                        <div style="font-size:11px; color:var(--panel-text-muted); margin-top:4px;">sedang dikerjakan editor</div>
                    </div>
                    <div style="background:#eff6ff; border-radius:12px; padding:20px;">
                        <div style="font-size:11px; font-weight:600; color:var(--panel-text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">Menunggu Bayar</div>
                        <div style="font-size:28px; font-weight:800; color:var(--panel-info);">{{ number_format($stats['pending_payment']) }}</div>
                        <div style="font-size:11px; color:var(--panel-text-muted); margin-top:4px;">belum terkonfirmasi</div>
                    </div>
                    <div style="background:#dcfce7; border-radius:12px; padding:20px;">
                        <div style="font-size:11px; font-weight:600; color:var(--panel-text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">Rata-rata Nilai Pesanan</div>
                        @php $avg = $stats['completed_orders'] > 0 ? ($stats['total_revenue'] / $stats['completed_orders']) : 0; @endphp
                        <div style="font-size:20px; font-weight:800; color:#166534;">Rp {{ number_format($avg, 0, ',', '.') }}</div>
                        <div style="font-size:11px; color:var(--panel-text-muted); margin-top:4px;">per pesanan selesai</div>
                    </div>
                    <div style="background:#fef3c7; border-radius:12px; padding:20px;">
                        <div style="font-size:11px; font-weight:600; color:var(--panel-text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">Tingkat Penyelesaian</div>
                        @php $rate = $stats['total_orders'] > 0 ? round(($stats['completed_orders'] / $stats['total_orders']) * 100, 1) : 0; @endphp
                        <div style="font-size:28px; font-weight:800; color:#92400e;">{{ $rate }}%</div>
                        <div style="font-size:11px; color:var(--panel-text-muted); margin-top:4px;">dari seluruh pesanan</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Service Breakdown (List & Doughnut Chart) --}}
        <div style="display:flex; flex-direction:column; gap:24px;">
            <div class="panel-card panel-animate panel-animate-delay-3">
                <div class="panel-card-header" style="margin-bottom:12px;">
                    <div class="panel-card-title">Proporsi & Distribusi Layanan</div>
                </div>

                {{-- Doughnut Chart --}}
                <div class="chart-box" style="height:200px; margin-bottom:20px;">
                    <canvas id="serviceBreakdownChart"></canvas>
                </div>

                {{-- List details --}}
                <div style="display:flex; flex-direction:column; gap:14px; border-top:1px solid var(--panel-border); padding-top:16px;">
                    @foreach($breakdown as $key => $item)
                        @php
                            $percentage = $stats['total_revenue'] > 0 ? round(($item['revenue'] / $stats['total_revenue']) * 100) : 0;
                        @endphp
                        <div>
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
                                <span style="font-size:12px; font-weight:700; color:var(--panel-text);">{{ $item['name'] }}</span>
                                <span style="font-size:11px; font-weight:600; color:var(--panel-text-muted);">{{ $item['count'] }} order</span>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; font-size:11px;">
                                <span style="color:var(--panel-accent); font-weight:700;">
                                    Rp {{ number_format($item['revenue'], 0, ',', '.') }}
                                </span>
                                <span style="font-weight:700; color:var(--panel-text-muted);">{{ $percentage }}%</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Top Editors Table --}}
    <div class="panel-card panel-animate panel-animate-delay-4" style="padding:0; overflow:hidden; margin-bottom:24px;">
        <div class="panel-card-header" style="padding:20px 24px; margin-bottom:0; border-bottom: 1px solid var(--panel-border);">
            <div class="panel-card-title">Editor Terbaik Bulan Ini</div>
            <div style="font-size:12px; color:var(--panel-text-muted);">Peringkat editor berdasarkan naskah selesai</div>
        </div>

        <div style="overflow-x:auto;">
            <table class="panel-table editor-table" style="width:100%;">
                <thead>
                    <tr style="border-bottom:1px solid var(--panel-border); text-align:left;">
                        <th>Nama Editor</th>
                        <th>Spesialisasi Bidang</th>
                        <th style="text-align:center;">Pesanan Selesai</th>
                        <th style="text-align:right;">Estimasi Komisi (45%)</th>
                        <th style="text-align:center;">Kapasitas Berjalan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topEditors as $ed)
                        <tr style="border-bottom:1px solid var(--panel-border);">
                            <td style="font-weight:700; color:var(--panel-text);">
                                👤 {{ $ed->user->name }}
                            </td>
                            <td style="color:var(--panel-text-secondary); font-size:12px;">
                                @if(is_array($ed->fields_of_study))
                                    {{ implode(', ', $ed->fields_of_study) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td style="text-align:center; font-weight:700; color:var(--panel-accent);">
                                {{ $ed->orders_count }} naskah
                            </td>
                            <td style="text-align:right; font-weight:700; color:#059669;">
                                Rp {{ number_format($ed->total_earnings, 0, ',', '.') }}
                            </td>
                            <td style="text-align:center;">
                                <span style="display:inline-block; padding: 2px 8px; border-radius:6px; font-size:11px; font-weight:700; 
                                    background: {{ $ed->current_order_count >= $ed->max_concurrent_orders ? '#fee2e2; color:#b91c1c;' : '#dcfce7; color:#15803d;' }}">
                                    {{ $ed->current_order_count }} / {{ $ed->max_concurrent_orders }} Aktif
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; color:var(--panel-text-muted); padding:30px;">
                                Belum ada data editor berkinerja.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Color tokens
        const primaryColor = '#537A7A';
        const gridBorderColor = '#EEF2F3';
        
        // 1. Revenue Trend Chart (Line Chart)
        const trendCtx = document.getElementById('revenueTrendChart').getContext('2d');
        const trendLabels = {!! json_encode(array_keys($dailyRevenueTrend)) !!};
        const trendData = {!! json_encode(array_values($dailyRevenueTrend)) !!};

        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: trendLabels,
                datasets: [{
                    label: 'Pendapatan Harian',
                    data: trendData,
                    borderColor: primaryColor,
                    backgroundColor: 'rgba(83, 122, 122, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: primaryColor,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        grid: { display: false }
                    },
                    y: {
                        grid: { color: gridBorderColor },
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        // 2. Service Breakdown Chart (Doughnut Chart)
        const breakdownCtx = document.getElementById('serviceBreakdownChart').getContext('2d');
        const serviceNames = {!! json_encode(array_values(array_column($breakdown, 'name'))) !!};
        const serviceCounts = {!! json_encode(array_values(array_column($breakdown, 'count'))) !!};

        new Chart(breakdownCtx, {
            type: 'doughnut',
            data: {
                labels: serviceNames,
                datasets: [{
                    data: serviceCounts,
                    backgroundColor: [
                        '#537A7A', // Teal primary
                        '#0B1330', // Deep Navy
                        '#3b82f6', // Bright Blue
                        '#8b5cf6', // Violet
                        '#059669', // Emerald
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 12,
                            font: { size: 11 }
                        }
                    }
                },
                cutout: '60%'
            }
        });
    </script>
</x-panel-layout>
