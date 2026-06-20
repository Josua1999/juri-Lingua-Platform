<x-panel-layout
    :pageTitle="'Workbench Editor'"
    :greeting="'Halo Editor'"
    :headerSub="'Kelola tugas penyuntingan, ambil job baru, dan pantau penghasilan Anda'"
>
    {{-- Tab Navigation --}}
    <div style="display:flex; border-bottom:1px solid var(--panel-border); margin-bottom:24px; gap:16px;">
        <button onclick="switchTab('workbench')" id="tab-btn-workbench" class="panel-btn" style="border-radius:0; border:none; border-bottom:3px solid var(--panel-accent); background:transparent; font-weight:700; color:var(--panel-accent); padding:12px 16px; font-size:14px; cursor:pointer;">
            💻 Meja Kerja Aktif
        </button>
        <button onclick="switchTab('jobboard')" id="tab-btn-jobboard" class="panel-btn" style="border-radius:0; border:none; border-bottom:3px solid transparent; background:transparent; font-weight:500; color:var(--panel-text-secondary); padding:12px 16px; font-size:14px; cursor:pointer; display:flex; align-items:center; gap:8px;">
            💼 Kolam Pekerjaan Terbuka
            @if(count($openJobs) > 0)
                <span style="background:var(--panel-accent); color:#fff; font-size:10px; padding:2px 6px; border-radius:10px;">{{ count($openJobs) }}</span>
            @endif
        </button>
    </div>

    {{-- TAB 1: MEJA KERJA AKTIF --}}
    <div id="tab-content-workbench" class="tab-content">
        
        {{-- Editor Workload Banner --}}
        <div class="panel-card panel-animate" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px; background:#fafafa; border-left:4px solid var(--panel-accent); padding:16px 24px;">
            <div>
                <div style="font-weight:700; color:var(--panel-text); font-size:14px;">Status Beban Kerja Aktif</div>
                <div style="font-size:12px; color:var(--panel-text-secondary); margin-top:4px;">
                    Bidang keahlian Anda: <strong>{{ implode(', ', array_map('ucfirst', $editor->fields_of_study ?? [])) }}</strong>
                </div>
            </div>
            <div style="display:flex; align-items:center; gap:24px;">
                <div style="text-align:center;">
                    <div style="font-size:20px; font-weight:800; color:var(--panel-text);">{{ $editor->current_order_count }}</div>
                    <div style="font-size:10px; color:var(--panel-text-muted);">Sedang Dikerjakan</div>
                </div>
                <div style="width:1px; height:24px; background:var(--panel-border);"></div>
                <div style="text-align:center;">
                    <div style="font-size:20px; font-weight:800; color:var(--panel-text);">{{ $editor->max_concurrent_orders }}</div>
                    <div style="font-size:10px; color:var(--panel-text-muted);">Kapasitas Maks</div>
                </div>
            </div>
        </div>

        {{-- Active Jobs List --}}
        @if($orders->isEmpty())
            <div class="panel-card panel-animate panel-animate-delay-1" style="margin-top: 16px;">
                <div class="panel-empty">
                    <div class="panel-empty-icon">📭</div>
                    <div class="panel-empty-title">Belum ada tugas aktif</div>
                    <div class="panel-empty-desc">Silakan periksa menu <strong>"Kolam Pekerjaan Terbuka"</strong> untuk mengklaim tugas baru secara mandiri.</div>
                </div>
            </div>
        @else
            <div style="display:flex; flex-direction:column; gap:16px; margin-top:16px;">
                @foreach($orders as $index => $order)
                    <div class="panel-card panel-animate panel-animate-delay-{{ min($index + 1, 4) }}">
                        
                        {{-- Job Header --}}
                        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; padding-bottom:12px; border-bottom:1px solid var(--panel-border); margin-bottom:16px;">
                            <div>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <span style="font-weight:700; font-family:'SF Mono',monospace; font-size:13px; color:var(--panel-text);">{{ $order->order_number }}</span>
                                    <span style="display:inline-block; padding: 2px 6px; border-radius: 4px; font-size: 10px; font-weight: 700; background: #eef2f6; color: #475569;">
                                        📚 {{ $order->field_of_study ?? 'Umum' }}
                                    </span>
                                </div>
                                <div style="font-size:11px; color:var(--panel-text-muted); margin-top:4px;">
                                    Klien: <strong style="color:var(--panel-text-secondary);">{{ $order->user->name }} ({{ $order->user->university }})</strong>
                                </div>
                            </div>
                            <span class="panel-badge {{ $order->status }}">
                                <span class="panel-badge-dot"></span>
                                @if($order->status === 'finding_editor')
                                    Menunggu Penerimaan
                                @else
                                    {{ $order->status_label }}
                                @endif
                            </span>
                        </div>

                        {{-- Details Grid --}}
                        <div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:16px; margin-bottom:16px;">
                            <div>
                                <div style="font-size:10px; color:var(--panel-text-muted); text-transform:uppercase; font-weight:600; margin-bottom:4px;">Layanan</div>
                                <div style="font-size:13px; font-weight:600; color:var(--panel-text);">{{ $order->service_label }}</div>
                            </div>
                            <div>
                                <div style="font-size:10px; color:var(--panel-text-muted); text-transform:uppercase; font-weight:600; margin-bottom:4px;">Volume</div>
                                <div style="font-size:13px; font-weight:700; color:var(--panel-text);">{{ number_format($order->word_count) }} kata</div>
                            </div>
                            <div>
                                <div style="font-size:10px; color:var(--panel-text-muted); text-transform:uppercase; font-weight:600; margin-bottom:4px;">Komisi (45%)</div>
                                <div style="font-size:13px; font-weight:700; color:#059669;">Rp {{ number_format($order->total_price * 0.45, 0, ',', '.') }}</div>
                            </div>
                            <div>
                                <div style="font-size:10px; color:var(--panel-text-muted); text-transform:uppercase; font-weight:600; margin-bottom:4px;">Deadline</div>
                                <div style="font-size:13px; font-weight:700; color:var(--panel-danger);">
                                    {{ $order->deadline_at ? $order->deadline_at->format('d M Y, H:i') : '-' }} WITA
                                </div>
                            </div>
                        </div>

                        {{-- Service Specific Info --}}
                        @if(($order->service_type === 'plagiarism' || (is_array($order->additional_services) && in_array('plagiarism', $order->additional_services))) && $order->initial_similarity_score !== null)
                            <div style="background:#faf5ff; border:1px solid #e9d5ff; border-radius:10px; padding:10px 14px; font-size:12px; color:#6b21a8; margin-bottom:16px;">
                                📊 <strong>Plagiarisme:</strong> Skor Kemiripan Awal dari Klien: <strong>{{ $order->initial_similarity_score }}%</strong>
                            </div>
                        @endif
                        @if(($order->service_type === 'humbot' || (is_array($order->additional_services) && in_array('humbot', $order->additional_services))) && $order->client_ai_screenshot_path)
                            <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:10px; padding:10px 14px; font-size:12px; color:#1e40af; margin-bottom:16px; display:flex; justify-content:between; align-items:center;">
                                <span>🤖 <strong>Humbot AI:</strong> Klien mengunggah bukti deteksi AI.</span>
                                <a href="{{ route('screenshot.view', basename($order->client_ai_screenshot_path)) }}" target="_blank" class="panel-btn panel-btn-sm" style="background:#3b82f6; color:#fff; font-size:10px; padding:2px 8px;">Lihat Screenshot</a>
                            </div>
                        @endif

                        {{-- Client Special Notes --}}
                        @if($order->notes)
                            <div style="background:#f8faf8; border-radius:10px; padding:12px; border:1px solid var(--panel-border); font-size:12px; color:var(--panel-text-secondary); margin-bottom:16px;">
                                <strong style="color:var(--panel-text);">Catatan Tambahan Klien:</strong> {{ $order->notes }}
                            </div>
                        @endif

                        {{-- Actions Workbench --}}
                        <div style="display:flex; gap:16px; flex-wrap:wrap; padding-top:16px; border-top:1px solid var(--panel-border); align-items:flex-start;">
                            
                            {{-- Case 1: Finding Editor (needs acceptance first) --}}
                            @if($order->status === 'finding_editor')
                                <form method="POST" action="{{ route('editor.accept', $order) }}">
                                    @csrf
                                    <button type="submit" class="panel-btn panel-btn-primary">
                                        ✓ Konfirmasi Terima Job ini
                                    </button>
                                </form>
                            @endif

                            {{-- Case 2: In process (Active Workspace) --}}
                            @if($order->status === 'editing')
                                <div style="display:flex; flex-direction:column; gap:12px; width:100%;">
                                    <div style="display:flex; gap:12px;">
                                        <a href="{{ route('editor.download', $order) }}" class="panel-btn panel-btn-outline" style="font-size:12px;">
                                            📥 Unduh Dokumen Asli (.docx)
                                        </a>
                                    </div>
                                    
                                    {{-- Dynamic Submission Panel based on Service Type --}}
                                    <div style="background:#f3fbf7; border:1px solid #a7f3d0; border-radius:12px; padding:20px; margin-top:8px;">
                                        <div style="font-size:14px; font-weight:700; color:#065f46; margin-bottom:6px;">📤 Meja Unggah Hasil Pekerjaan</div>
                                        <div style="font-size:11px; color:#047857; margin-bottom:16px;">
                                            Formulir unggah otomatis disesuaikan dengan jenis layanan (<strong>{{ $order->service_label }}</strong>).
                                        </div>

                                        <form method="POST" action="{{ route('editor.submit', $order) }}" enctype="multipart/form-data">
                                            @csrf
                                            
                                            @php
                                                $hasPlagiarism = $order->service_type === 'plagiarism' || (is_array($order->additional_services) && in_array('plagiarism', $order->additional_services));
                                                $hasHumbot = $order->service_type === 'humbot' || (is_array($order->additional_services) && in_array('humbot', $order->additional_services));
                                                $hasEditing = in_array($order->service_type, ['proofreading', 'english_editing']) || (is_array($order->additional_services) && (in_array('proofreading', $order->additional_services) || in_array('english_editing', $order->additional_services)));
                                            @endphp

                                            <div style="display:flex; flex-direction:column; gap:16px; margin-bottom:12px;">
                                                @if($hasEditing)
                                                    <div>
                                                        <label class="panel-label" style="color:#047857; font-size:10px;">1. File Versi Track Changes (.docx)</label>
                                                        <input type="file" name="track_changes_document" accept=".docx" required class="panel-input" style="font-size:12px; padding:6px 10px;">
                                                    </div>
                                                @endif

                                                @if($hasEditing || $hasHumbot)
                                                    <div>
                                                        <label class="panel-label" style="color:#047857; font-size:10px;">2. File Versi Clean (Bebas Corat-Coret) (.docx)</label>
                                                        <input type="file" name="clean_version_document" accept=".docx" required class="panel-input" style="font-size:12px; padding:6px 10px;">
                                                    </div>
                                                @endif

                                                @if($hasPlagiarism)
                                                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
                                                        <div>
                                                            <label class="panel-label" style="color:#047857; font-size:10px;">3. Laporan Plagiarisme (PDF)</label>
                                                            <input type="file" name="plagiarism_report_document" accept=".pdf" required class="panel-input" style="font-size:12px; padding:6px 10px;">
                                                        </div>
                                                        <div>
                                                            <label class="panel-label" style="color:#047857; font-size:10px;">4. Skor Kemiripan Akhir (%)</label>
                                                            <input type="number" name="final_similarity_score" min="0" max="100" required placeholder="Contoh: 15" class="panel-input" style="font-size:12px; padding:6px 10px;">
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($hasHumbot)
                                                    <div>
                                                        <label class="panel-label" style="color:#047857; font-size:10px;">5. Sertifikat Bebas AI (AI Score Certificate - PDF)</label>
                                                        <input type="file" name="ai_certificate_document" accept=".pdf" required class="panel-input" style="font-size:12px; padding:6px 10px;">
                                                    </div>
                                                @endif
                                            </div>

                                            <div style="margin-bottom:16px;">
                                                <label class="panel-label" style="color:#047857; font-size:10px;">Catatan Editor / Ringkasan Pekerjaan</label>
                                                <textarea name="editor_notes" required rows="4" placeholder="Tuliskan catatan perbaikan, ulasan tata bahasa, dan arahan revisi untuk klien di sini..." class="panel-input" style="font-size:12px;"></textarea>
                                            </div>

                                            <div style="display:flex; justify-content:flex-end;">
                                                <button type="submit" class="panel-btn panel-btn-primary" style="background:#059669;">
                                                    Kirim Hasil Suntingan Ke Klien
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif

                            {{-- Case 3: Quality Review --}}
                            @if($order->status === 'quality_review')
                                <div class="panel-alert panel-alert-info" style="margin-bottom:0; flex:1; font-size:12.5px;">
                                    ℹ️ Naskah hasil suntingan Anda telah dikirim dan sedang dalam proses <strong>Review Kualitas</strong> oleh Administrator.
                                </div>
                            @endif

                            {{-- Case 4: Completed --}}
                            @if($order->status === 'completed')
                                <div class="panel-alert panel-alert-success" style="margin-bottom:0; flex:1; font-size:12.5px;">
                                    ✓ <strong>Status Selesai:</strong> Hasil pekerjaan disetujui dan naskah berhasil dikirim ke klien.
                                </div>
                            @endif

                        </div>

                    </div>
                @endforeach

                @if($orders->hasPages())
                    <div style="display:flex; justify-content:center;">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        @endif

    </div>

    {{-- TAB 2: KOLAM PEKERJAAN TERBUKA --}}
    <div id="tab-content-jobboard" class="tab-content" style="display:none;">
        <div class="panel-card">
            <div style="font-size:14px; font-weight:700; color:var(--panel-text); margin-bottom:4px;">Kolam Lowongan Pekerjaan (Job Pool)</div>
            <div style="font-size:11.5px; color:var(--panel-text-muted);">
                Klaim pekerjaan di bawah ini secara mandiri sesuai dengan kecocokan keahlian bidang studi Anda.
            </div>
        </div>

        @if($openJobs->isEmpty())
            <div class="panel-card" style="margin-top:16px;">
                <div class="panel-empty">
                    <div class="panel-empty-icon">🏖️</div>
                    <div class="panel-empty-title">Kolam pekerjaan kosong</div>
                    <div class="panel-empty-desc">Saat ini tidak ada naskah masuk yang membutuhkan keahlian spesialisasi atau bidang studi Anda. Silakan cek berkala.</div>
                </div>
            </div>
        @else
            <div style="display:flex; flex-direction:column; gap:16px; margin-top:16px;">
                @foreach($openJobs as $job)
                    <div class="panel-card" style="border: 1px solid var(--panel-border); border-left: 4px solid var(--panel-accent);">
                        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                            <div>
                                <span style="font-weight:700; font-family:'SF Mono',monospace; font-size:13px; color:var(--panel-text);">#{{ $job->order_number }}</span>
                                <span style="display:inline-block; padding: 2px 6px; border-radius: 4px; font-size: 10px; font-weight: 700; background: #edf5f0; color: var(--panel-accent); margin-left:8px;">
                                    📚 {{ $job->field_of_study ?? 'Umum' }}
                                </span>
                            </div>
                        </div>

                        <div style="display:grid; grid-template-columns: repeat(5, 1fr); gap:12px; font-size:12px; color:var(--panel-text-secondary); margin-bottom:14px;">
                            <div>Layanan: <strong>{{ $job->service_label }}</strong></div>
                            <div>Jumlah Kata: <strong>{{ number_format($job->word_count) }} kata</strong></div>
                            <div>Komisi (45%): <strong style="color:#059669;">Rp {{ number_format($job->total_price * 0.45, 0, ',', '.') }}</strong></div>
                            <div>Durasi Paket: <strong>{{ ucfirst($job->speed_tier) }}</strong></div>
                            <div>Aksen: <strong>{{ ucfirst($job->language_style) }}</strong></div>
                        </div>

                        @if($job->notes)
                            <div style="background:#fafafa; padding:10px; border-radius:8px; font-size:11px; margin-bottom:14px; border:1px solid #f0f0f0;">
                                <strong>Catatan Klien:</strong> {{ $job->notes }}
                            </div>
                        @endif

                        <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--panel-border); padding-top:12px;">
                            <span style="font-size:11px; color:var(--panel-text-muted);">
                                Batas Waktu Penyelesaian: <strong>{{ $job->deadline_at->format('d M Y, H:i') }} WITA</strong>
                            </span>
                            <form method="POST" action="{{ route('editor.accept', $job) }}">
                                @csrf
                                <button type="submit" class="panel-btn panel-btn-primary panel-btn-sm">
                                    ✍️ Ambil & Kerjakan Job ini
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>



    {{-- Script for tab switching --}}
    <script>
        function switchTab(tabId) {
            // Hide all tab contents
            const contents = document.querySelectorAll('.tab-content');
            contents.forEach(c => c.style.display = 'none');

            // Reset tab button styles
            const buttons = document.querySelectorAll('[id^="tab-btn-"]');
            buttons.forEach(btn => {
                btn.style.color = 'var(--panel-text-secondary)';
                btn.style.fontWeight = '500';
                btn.style.borderBottomColor = 'transparent';
            });

            // Show current tab content
            document.getElementById('tab-content-' + tabId).style.display = 'block';

            // Active button styles
            const activeBtn = document.getElementById('tab-btn-' + tabId);
            activeBtn.style.color = 'var(--panel-accent)';
            activeBtn.style.fontWeight = '700';
            activeBtn.style.borderBottomColor = 'var(--panel-accent)';
        }
    </script>
</x-panel-layout>
