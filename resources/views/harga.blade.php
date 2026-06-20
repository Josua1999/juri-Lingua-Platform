<x-public-layout
    :pageTitle="'Harga'"
    :metaDescription="'Harga transparan layanan penyuntingan akademik Juri Lingua — dalam Rupiah, bayar per kata, tanpa biaya tersembunyi.'"
    :breadcrumbs="[['label' => 'Harga', 'url' => route('harga')]]"
>

@push('styles')
<style>
    /* Pricing Tabs */
    .pricing-tabs {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-bottom: 40px;
        flex-wrap: wrap;
    }

    .pricing-tab {
        padding: 10px 24px;
        border-radius: 100px;
        font-size: 14px;
        font-weight: 600;
        border: 1.5px solid var(--gray-200);
        background: var(--white);
        color: var(--gray-600);
        cursor: pointer;
        transition: all 0.2s;
    }

    .pricing-tab.active {
        background: var(--navy);
        color: var(--white);
        border-color: var(--navy);
    }

    .pricing-tab:hover:not(.active) {
        border-color: var(--teal);
        color: var(--teal);
    }

    /* Pricing Cards Grid */
    .pricing-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 32px;
    }

    .pricing-card {
        background: var(--white);
        border: 1.5px solid var(--gray-100);
        border-radius: 24px;
        padding: 36px 28px;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .pricing-card:hover {
        border-color: var(--sage);
        box-shadow: 0 8px 32px rgba(11,19,48,0.06);
        transform: translateY(-4px);
    }

    .pricing-card.popular {
        border-color: var(--navy);
        box-shadow: 0 8px 32px rgba(11,19,48,0.08);
    }

    .pricing-card-badge {
        position: absolute;
        top: -12px;
        left: 50%;
        transform: translateX(-50%);
        padding: 5px 16px;
        background: var(--navy);
        color: var(--white);
        font-size: 11px;
        font-weight: 700;
        border-radius: 100px;
        white-space: nowrap;
    }

    .pricing-card-tier {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--gray-400);
        margin-bottom: 8px;
    }

    .pricing-card-duration {
        font-size: 14px;
        color: var(--gray-600);
        margin-bottom: 20px;
    }

    .pricing-card-price {
        font-family: 'DM Serif Display', serif;
        font-size: 42px;
        color: var(--navy);
        margin-bottom: 4px;
    }

    .pricing-card-price small {
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        font-weight: 500;
        color: var(--gray-400);
    }

    .pricing-card-desc {
        font-size: 13px;
        color: var(--gray-400);
        margin-bottom: 28px;
        line-height: 1.5;
    }

    .pricing-card-features {
        list-style: none;
        text-align: left;
        margin: 0 auto 28px;
        max-width: 240px;
        display: inline-block;
        width: 100%;
    }

    .pricing-card-features li {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        font-size: 13px;
        color: var(--dark);
    }

    .pricing-card-features li .check {
        width: 20px;
        height: 20px;
        border-radius: 6px;
        background: rgba(46,125,91,0.1);
        color: var(--success);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
    }

    .pricing-card .btn-primary {
        width: 100%;
        justify-content: center;
    }

    .pricing-card .btn-secondary {
        width: 100%;
        justify-content: center;
    }

    .pricing-estimate {
        text-align: center;
        padding: 20px 24px;
        background: var(--gray-50);
        border: 1px solid var(--gray-100);
        border-radius: 16px;
        font-size: 14px;
        color: var(--gray-600);
    }

    .pricing-estimate strong {
        color: var(--navy);
    }

    /* Calculator */
    .calc-card {
        background: var(--white);
        border: 1px solid var(--gray-200);
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.04);
    }

    .calc-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        align-items: start;
    }

    .calc-field {
        margin-bottom: 20px;
    }

    .calc-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 8px;
    }

    .calc-input, .calc-select {
        width: 100%;
        padding: 13px 16px;
        border: 1.5px solid var(--gray-200);
        border-radius: 14px;
        font-size: 14px;
        font-family: inherit;
        color: var(--dark);
        background: var(--white);
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .calc-input:focus, .calc-select:focus {
        border-color: var(--teal);
        box-shadow: 0 0 0 4px rgba(83,122,122,0.1);
    }

    .calc-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238A9BA0' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        padding-right: 40px;
    }

    .calc-result {
        background: var(--navy);
        border-radius: 20px;
        padding: 32px;
        color: var(--white);
        text-align: center;
    }

    .calc-result-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: rgba(255,255,255,0.5);
        margin-bottom: 8px;
    }

    .calc-result-price {
        font-family: 'DM Serif Display', serif;
        font-size: 40px;
        margin-bottom: 16px;
    }

    .calc-result-details {
        list-style: none;
    }

    .calc-result-details li {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        font-size: 13px;
        border-bottom: 1px solid rgba(255,255,255,0.08);
    }

    .calc-result-details li:last-child {
        border-bottom: none;
    }

    .calc-result-details .label {
        color: rgba(255,255,255,0.5);
    }

    .calc-result-details .value {
        font-weight: 600;
    }

    .calc-result .btn-white {
        width: 100%;
        justify-content: center;
        margin-top: 24px;
    }

    /* Comparison Table */
    .compare-table-wrap {
        overflow-x: auto;
        border-radius: 20px;
        border: 1px solid var(--gray-100);
    }

    .compare-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .compare-table thead th {
        padding: 16px 20px;
        font-size: 13px;
        font-weight: 700;
        text-align: center;
        border-bottom: 1px solid var(--gray-100);
        background: var(--gray-50);
        color: var(--navy);
    }

    .compare-table thead th:first-child {
        text-align: left;
    }

    .compare-table thead th.highlight {
        background: rgba(83,122,122,0.08);
        color: var(--teal);
    }

    .compare-table tbody td {
        padding: 14px 20px;
        font-size: 13px;
        text-align: center;
        border-bottom: 1px solid var(--gray-100);
        color: var(--dark);
    }

    .compare-table tbody td:first-child {
        text-align: left;
        font-weight: 500;
        color: var(--gray-600);
    }

    .compare-table tbody td.highlight {
        background: rgba(83,122,122,0.03);
        font-weight: 600;
    }

    .compare-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* FAQ Accordion */
    .faq-item {
        border-bottom: 1px solid var(--gray-100);
    }

    .faq-question {
        width: 100%;
        padding: 18px 0;
        background: none;
        border: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 15px;
        font-weight: 600;
        color: var(--dark);
        cursor: pointer;
        text-align: left;
        font-family: inherit;
    }

    .faq-question:hover {
        color: var(--teal);
    }

    .faq-question svg {
        width: 20px;
        height: 20px;
        color: var(--gray-400);
        transition: transform 0.3s;
        flex-shrink: 0;
    }

    .faq-item.open .faq-question svg {
        transform: rotate(180deg);
    }

    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }

    .faq-item.open .faq-answer {
        max-height: 300px;
    }

    .faq-answer p {
        padding: 0 0 18px;
        font-size: 14px;
        line-height: 1.7;
        color: var(--gray-600);
    }

    @media (max-width: 1024px) {
        .pricing-grid { grid-template-columns: 1fr; max-width: 400px; margin-left: auto; margin-right: auto; }
        .calc-grid { grid-template-columns: 1fr; }
    }

    /* Bundling Cards Grid */
    .bundling-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
        margin-top: 40px;
    }

    .bundling-card {
        background: var(--white);
        border: 1.5px solid var(--gray-200);
        border-radius: 24px;
        padding: 40px 32px;
        position: relative;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .bundling-card:hover {
        border-color: var(--teal);
        box-shadow: 0 10px 30px rgba(11,19,48,0.06);
        transform: translateY(-2px);
    }

    .bundling-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        padding: 6px 14px;
        background: var(--success);
        color: var(--white);
        font-size: 11px;
        font-weight: 700;
        border-radius: 100px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .bundling-title {
        font-family: 'DM Serif Display', serif;
        font-size: 24px;
        color: var(--navy);
        margin-bottom: 8px;
    }

    .bundling-services {
        font-size: 13px;
        font-weight: 700;
        color: var(--teal);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 16px;
    }

    .bundling-desc {
        font-size: 14px;
        color: var(--gray-600);
        margin-bottom: 24px;
        line-height: 1.6;
    }

    .bundling-features {
        list-style: none;
        margin-bottom: 30px;
        padding: 0;
    }

    .bundling-features li {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px 0;
        font-size: 13.5px;
        color: var(--dark);
    }

    .bundling-features li .check {
        width: 18px;
        height: 18px;
        border-radius: 5px;
        background: rgba(46,125,91,0.1);
        color: var(--success);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        flex-shrink: 0;
    }

    /* Institution CTA */
    .inst-card {
        background: linear-gradient(135deg, var(--navy) 0%, #152252 100%);
        border-radius: 24px;
        padding: 56px;
        color: var(--white);
        position: relative;
        overflow: hidden;
        margin-top: 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 40px;
        text-align: left;
    }

    .inst-card::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 250px;
        height: 250px;
        border-radius: 50%;
        background: var(--teal);
        opacity: 0.15;
    }

    .inst-card-content {
        max-width: 600px;
        position: relative;
        z-index: 1;
    }

    .inst-card h3 {
        font-family: 'DM Serif Display', serif;
        font-size: 32px;
        color: var(--white);
        margin-bottom: 16px;
    }

    .inst-card p {
        font-size: 15px;
        line-height: 1.7;
        color: rgba(255,255,255,0.7);
    }

    .inst-card-action {
        position: relative;
        z-index: 1;
        flex-shrink: 0;
    }

    @media (max-width: 768px) {
        .bundling-grid { grid-template-columns: 1fr; }
        .inst-card { flex-direction: column; text-align: center; padding: 40px 24px; }
        .inst-card-action { width: 100%; }
        .inst-card-action .btn-white { width: 100%; justify-content: center; }
    }
</style>
@endpush

<!-- Hero -->
<div class="page-hero">
    <div class="page-hero-eyebrow">Harga</div>
    <h1>Harga Transparan, Tanpa Biaya Tersembunyi</h1>
    <p>Semua harga dalam Rupiah. Bayar sesuai jumlah kata naskah Anda. Tidak ada biaya registrasi, langganan, atau hidden fee.</p>
</div>

<!-- Pricing Cards -->
<section class="pub-section" style="padding-top:0;" x-data="{ activeService: 'proofreading' }">
    <div class="section-header">
        <div class="section-eyebrow">Pilih Paket Durasi</div>
        <h2 class="section-title" x-text="activeService === 'proofreading' ? 'Proofreading' : (activeService === 'english_editing' ? 'English Editing' : (activeService === 'similarity_check' ? 'Similarity Check' : 'AI Humanization'))"></h2>
        <p class="section-desc" x-text="activeService === 'proofreading' ? 'Koreksi ejaan, grammar, tanda baca, dan typo naskah akademik.' : (activeService === 'english_editing' ? 'Penyuntingan grammar, struktur kalimat, tone akademik, dan gaya penulisan naskah.' : (activeService === 'similarity_check' ? 'Parafrase profesional untuk menurunkan similarity indeks Turnitin.' : 'Memanusiakan tulisan akademik hasil AI agar lolos deteksi AI.'))"></p>
    </div>

    <!-- Pricing Tabs -->
    <div class="pricing-tabs">
        <button class="pricing-tab" :class="activeService === 'proofreading' ? 'active' : ''" @click="activeService = 'proofreading'">Proofreading</button>
        <button class="pricing-tab" :class="activeService === 'english_editing' ? 'active' : ''" @click="activeService = 'english_editing'">English Editing</button>
        <button class="pricing-tab" :class="activeService === 'similarity_check' ? 'active' : ''" @click="activeService = 'similarity_check'">Similarity Check</button>
        <button class="pricing-tab" :class="activeService === 'ai_humanization' ? 'active' : ''" @click="activeService = 'ai_humanization'">AI Humanization</button>
    </div>

    <div class="pricing-grid">
        <!-- Standar -->
        <div class="pricing-card">
            <div>
                <div class="pricing-card-tier">Standar</div>
                <div class="pricing-card-duration">2 – 3 Minggu</div>
                <div class="pricing-card-price" x-text="'Rp ' + (activeService === 'proofreading' ? '200' : (activeService === 'english_editing' ? '250' : (activeService === 'similarity_check' ? '250' : '300'))) + '/kata'"></div>
                <div class="pricing-card-desc">Cocok untuk naskah yang tidak terburu-buru deadline.</div>
                <ul class="pricing-card-features">
                    <!-- Proofreading & English Editing features -->
                    <li x-show="activeService === 'proofreading' || activeService === 'english_editing'"><span class="check">✓</span> File Track Changes</li>
                    <li x-show="activeService === 'proofreading' || activeService === 'english_editing'"><span class="check">✓</span> File Clean Version</li>
                    
                    <!-- Similarity check features -->
                    <li x-show="activeService === 'similarity_check'"><span class="check">✓</span> Laporan Similarity Turnitin</li>
                    <li x-show="activeService === 'similarity_check'"><span class="check">✓</span> File Hasil Parafrase</li>
                    
                    <!-- AI Humanization features -->
                    <li x-show="activeService === 'ai_humanization'"><span class="check">✓</span> File Sebelum & Sesudah</li>
                    <li x-show="activeService === 'ai_humanization'"><span class="check">✓</span> Bukti Skor AI &lt; 10%</li>
                    
                    <!-- Common features -->
                    <li><span class="check">✓</span> Sertifikat Keaslian + QR</li>
                    <li>
                        <span class="check">✓</span> 
                        <span x-text="activeService === 'proofreading' ? 'Editor berpengalaman' : 'Editor sesuai bidang studi'"></span>
                    </li>
                    <li><span class="check">✓</span> Surat Penawaran Resmi</li>
                </ul>
            </div>
            <a :href="'{{ route('checkout') }}?service=' + activeService + '&speed=standard'" class="btn-secondary">Pesan Paket Ini</a>
        </div>

        <!-- Cepat (Popular) -->
        <div class="pricing-card popular">
            <div class="pricing-card-badge">Populer</div>
            <div>
                <div class="pricing-card-tier">Cepat</div>
                <div class="pricing-card-duration">1 – 2 Minggu</div>
                <div class="pricing-card-price" x-text="'Rp ' + (activeService === 'proofreading' ? '300' : (activeService === 'english_editing' ? '350' : (activeService === 'similarity_check' ? '350' : '400'))) + '/kata'"></div>
                <div class="pricing-card-desc">Untuk naskah dengan deadline mendekati.</div>
                <ul class="pricing-card-features">
                    <li><span class="check">✓</span> Semua fitur Standar</li>
                    <li><span class="check">✓</span> Prioritas antrian editor</li>
                    <li><span class="check">✓</span> Notifikasi WhatsApp real-time</li>
                    <li><span class="check">✓</span> Quality check tambahan</li>
                    <li><span class="check">✓</span> Garansi selesai tepat waktu</li>
                </ul>
            </div>
            <a :href="'{{ route('checkout') }}?service=' + activeService + '&speed=fast'" class="btn-primary">Pesan Paket Ini <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg></a>
        </div>

        <!-- Super Cepat -->
        <div class="pricing-card">
            <div>
                <div class="pricing-card-tier">Super Cepat</div>
                <div class="pricing-card-duration">< 1 Minggu</div>
                <div class="pricing-card-price" x-text="'Rp ' + (activeService === 'proofreading' ? '400' : (activeService === 'english_editing' ? '450' : (activeService === 'similarity_check' ? '450' : '500'))) + '/kata'"></div>
                <div class="pricing-card-desc">Untuk naskah urgent yang butuh paling cepat.</div>
                <ul class="pricing-card-features">
                    <li><span class="check">✓</span> Semua fitur Cepat</li>
                    <li><span class="check">✓</span> Editor senior dedicated</li>
                    <li><span class="check">✓</span> Progress update harian</li>
                    <li><span class="check">✓</span> Express quality review</li>
                    <li><span class="check">✓</span> Support prioritas 24/7</li>
                </ul>
            </div>
            <a :href="'{{ route('checkout') }}?service=' + activeService + '&speed=super_fast'" class="btn-secondary">Pesan Paket Ini</a>
        </div>
    </div>

    <div class="pricing-estimate">
        <strong>Estimasi:</strong> Paper 3.000 kata = <strong x-text="'Rp ' + (activeService === 'proofreading' ? '600.000' : (activeService === 'english_editing' ? '750.000' : (activeService === 'similarity_check' ? '750.000' : '900.000')))"></strong> (Standar) — <strong x-text="'Rp ' + (activeService === 'proofreading' ? '1.200.000' : (activeService === 'english_editing' ? '1.350.000' : (activeService === 'similarity_check' ? '1.350.000' : '1.500.000')))"></strong> (Super Cepat)
    </div>
</section>

<!-- Full Price Matrix -->
<section class="pub-section-alt">
    <div class="pub-section">
        <div class="section-header">
            <div class="section-eyebrow">Matriks Harga Lengkap</div>
            <h2 class="section-title">Semua Layanan & Tarif</h2>
            <p class="section-desc">Perbandingan harga per kata untuk semua layanan dan durasi pengerjaan.</p>
        </div>

        <div class="compare-table-wrap">
            <table class="compare-table">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Standar<br><small style="font-weight:400;color:var(--gray-400)">2–3 Minggu</small></th>
                        <th>Cepat<br><small style="font-weight:400;color:var(--gray-400)">1–2 Minggu</small></th>
                        <th>Super Cepat<br><small style="font-weight:400;color:var(--gray-400)">< 1 Minggu</small></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Proofreading</td>
                        <td>Rp 200/kata</td>
                        <td>Rp 300/kata</td>
                        <td>Rp 400/kata</td>
                    </tr>
                    <tr>
                        <td>English Editing</td>
                        <td>Rp 250/kata</td>
                        <td>Rp 350/kata</td>
                        <td>Rp 450/kata</td>
                    </tr>
                    <tr>
                        <td>Similarity Check</td>
                        <td>Rp 250/kata</td>
                        <td>Rp 350/kata</td>
                        <td>Rp 450/kata</td>
                    </tr>
                    <tr>
                        <td>AI Humanization</td>
                        <td>Rp 300/kata</td>
                        <td>Rp 400/kata</td>
                        <td>Rp 500/kata</td>
                    </tr>
                    <tr>
                        <td>Publication Assistance</td>
                        <td colspan="3" style="text-align:center;color:var(--teal);font-weight:600">Mulai dari Rp 1.500.000/proyek — <a href="{{ route('konsultasi') }}" style="color:var(--teal);text-decoration:underline">Konsultasi dulu</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Paket Bundling -->
<section class="pub-section">
    <div class="section-header">
        <div class="section-eyebrow">Paket Bundling</div>
        <h2 class="section-title">Hemat Lebih Banyak dengan Paket Bundling</h2>
        <p class="section-desc">Dapatkan perlindungan penuh untuk naskah akademik Anda dengan menggabungkan beberapa layanan terbaik kami.</p>
    </div>

    <div class="bundling-grid">
        <!-- Publish Ready -->
        <div class="bundling-card">
            <div>
                <div class="bundling-badge">Hemat 10%</div>
                <h3 class="bundling-title">Publish Ready</h3>
                <div class="bundling-services">English Editing + Similarity Check</div>
                <p class="bundling-desc">Cocok untuk naskah yang siap diserahkan ke jurnal internasional bereputasi tinggi dengan jaminan bebas plagiarisme.</p>
                <ul class="bundling-features">
                    <li><span class="check">✓</span> English Editing Terpadu</li>
                    <li><span class="check">✓</span> Similarity Check Turnitin / iThenticate</li>
                    <li><span class="check">✓</span> File Track Changes + Clean Version</li>
                    <li><span class="check">✓</span> Sertifikat Keaslian + QR Code</li>
                    <li><span class="check">✓</span> Surat Penawaran Resmi</li>
                </ul>
            </div>
            <a href="{{ route('checkout') }}?service=english_editing&addons=plagiarism" class="btn-primary" style="justify-content:center;">Pesan Paket Bundling <svg viewBox="0 0 20 20" fill="currentColor" width="16" height="16" style="margin-left:4px;"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg></a>
        </div>

        <!-- Full Shield -->
        <div class="bundling-card">
            <div>
                <div class="bundling-badge" style="background:var(--navy);">Hemat 15%</div>
                <h3 class="bundling-title">Full Shield</h3>
                <div class="bundling-services">English Editing + Similarity Check + AI Humanization</div>
                <p class="bundling-desc">Perlindungan maksimal untuk naskah Anda. Menghilangkan kesalahan tata bahasa, menurunkan similarity, dan memanusiakan tulisan AI.</p>
                <ul class="bundling-features">
                    <li><span class="check">✓</span> English Editing Terpadu</li>
                    <li><span class="check">✓</span> Similarity Check Turnitin / iThenticate</li>
                    <li><span class="check">✓</span> AI Humanization (Bypass AI Detector)</li>
                    <li><span class="check">✓</span> Sertifikat Keaslian Lengkap + QR Code</li>
                    <li><span class="check">✓</span> Surat Penawaran Resmi</li>
                </ul>
            </div>
            <a href="{{ route('checkout') }}?service=english_editing&addons=plagiarism,humbot" class="btn-primary" style="justify-content:center;">Pesan Paket Bundling <svg viewBox="0 0 20 20" fill="currentColor" width="16" height="16" style="margin-left:4px;"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg></a>
        </div>
    </div>
</section>

<!-- Harga Institusi -->
<section class="pub-section-alt">
    <div class="pub-section" style="padding-top:40px;padding-bottom:40px;">
        <div class="inst-card">
            <div class="inst-card-content">
                <h3>Harga Khusus untuk Institusi</h3>
                <p>Universitas, LPPM, fakultas, dan kelompok peneliti dapat menikmati harga volume khusus, opsi billing terpadu (MoU/PKS), serta dashboard pemantauan terpusat untuk seluruh dosen dan akademisi Anda.</p>
            </div>
            <div class="inst-card-action">
                <a href="{{ route('konsultasi') }}" class="btn-white">Hubungi Tim Bisnis</a>
            </div>
        </div>
    </div>
</section>

<!-- Calculator -->
<section class="pub-section">
    <div class="section-header">
        <div class="section-eyebrow">Kalkulator Harga</div>
        <h2 class="section-title">Hitung Estimasi Biaya Anda</h2>
        <p class="section-desc">Masukkan jumlah kata naskah dan pilih layanan untuk melihat estimasi harga secara instan.</p>
    </div>

    <div class="calc-card" x-data="priceCalc()">
        <div class="calc-grid">
            <div>
                <div class="calc-field">
                    <label class="calc-label">Jumlah Kata</label>
                    <input type="number" class="calc-input" x-model.number="wordCount" placeholder="Contoh: 3000" min="100">
                </div>
                <div class="calc-field">
                    <label class="calc-label">Layanan</label>
                    <select class="calc-select" x-model="service">
                        <option value="proofreading">Proofreading</option>
                        <option value="english_editing">English Editing</option>
                        <option value="similarity_check">Similarity Check</option>
                        <option value="ai_humanization">AI Humanization</option>
                    </select>
                </div>
                <div class="calc-field">
                    <label class="calc-label">Durasi Pengerjaan</label>
                    <select class="calc-select" x-model="speed">
                        <option value="standard">Standar (2–3 Minggu)</option>
                        <option value="fast">Cepat (1–2 Minggu)</option>
                        <option value="super_fast">Super Cepat (< 1 Minggu)</option>
                    </select>
                </div>
            </div>

            <div class="calc-result">
                <div class="calc-result-label">Estimasi Total</div>
                <div class="calc-result-price" x-text="'Rp ' + totalPrice.toLocaleString('id-ID')"></div>
                <ul class="calc-result-details">
                    <li><span class="label">Jumlah Kata</span><span class="value" x-text="(wordCount || 0).toLocaleString('id-ID') + ' kata'"></span></li>
                    <li><span class="label">Tarif per Kata</span><span class="value" x-text="'Rp ' + pricePerWord.toLocaleString('id-ID')"></span></li>
                    <li><span class="label">Layanan</span><span class="value" x-text="serviceLabel"></span></li>
                    <li><span class="label">Durasi</span><span class="value" x-text="speedLabel"></span></li>
                </ul>
                <a href="{{ route('checkout') }}" class="btn-white" style="margin-top:24px;">
                    Pesan Sekarang
                    <svg viewBox="0 0 20 20" fill="currentColor" width="18" height="18"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Competitor Comparison -->
<section class="pub-section-alt">
    <div class="pub-section">
        <div class="section-header">
            <div class="section-eyebrow">Perbandingan</div>
            <h2 class="section-title">Mengapa Akademisi Indonesia Memilih Kami</h2>
            <p class="section-desc">Bandingkan fitur dan keunggulan Juri Lingua dengan platform editing global.</p>
        </div>

        <div class="compare-table-wrap">
            <table class="compare-table">
                <thead>
                    <tr>
                        <th>Fitur</th>
                        <th class="highlight">Juri Lingua</th>
                        <th>Editage</th>
                        <th>Enago</th>
                        <th>Scribbr</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Harga dalam Rupiah</td>
                        <td class="highlight" style="color:var(--success);font-weight:600">Ya</td>
                        <td style="color:var(--gray-400)">USD</td>
                        <td style="color:var(--gray-400)">USD</td>
                        <td style="color:var(--gray-400)">EUR</td>
                    </tr>
                    <tr>
                        <td>Surat Penawaran Resmi (Dana Hibah)</td>
                        <td class="highlight" style="color:var(--success);font-weight:600">Ya</td>
                        <td style="color:var(--gray-400)">—</td>
                        <td style="color:var(--gray-400)">—</td>
                        <td style="color:var(--gray-400)">—</td>
                    </tr>
                    <tr>
                        <td>Sertifikat Keaslian + QR Code</td>
                        <td class="highlight" style="color:var(--success);font-weight:600">Ya</td>
                        <td style="color:var(--success)">Ya</td>
                        <td style="color:var(--success)">Ya</td>
                        <td style="color:var(--gray-400)">—</td>
                    </tr>
                    <tr>
                        <td>Enkripsi Dokumen AES-256</td>
                        <td class="highlight" style="color:var(--success);font-weight:600">Ya</td>
                        <td style="color:var(--gray-400)">—</td>
                        <td style="color:var(--gray-400)">—</td>
                        <td style="color:var(--gray-400)">—</td>
                    </tr>
                    <tr>
                        <td>Layanan Bahasa Indonesia</td>
                        <td class="highlight" style="color:var(--success);font-weight:600">Penuh</td>
                        <td style="color:var(--gray-400)">—</td>
                        <td style="color:var(--gray-400)">—</td>
                        <td style="color:var(--gray-400)">—</td>
                    </tr>
                    <tr>
                        <td>Notifikasi WhatsApp</td>
                        <td class="highlight" style="color:var(--success);font-weight:600">Ya</td>
                        <td style="color:var(--gray-400)">—</td>
                        <td style="color:var(--gray-400)">—</td>
                        <td style="color:var(--gray-400)">—</td>
                    </tr>
                    <tr>
                        <td>AI Humanization</td>
                        <td class="highlight" style="color:var(--success);font-weight:600">Ya</td>
                        <td style="color:var(--gray-400)">—</td>
                        <td style="color:var(--gray-400)">—</td>
                        <td style="color:var(--gray-400)">—</td>
                    </tr>
                    <tr>
                        <td>Real-time Progress Tracking</td>
                        <td class="highlight" style="color:var(--success);font-weight:600">Ya</td>
                        <td style="color:var(--success)">Ya</td>
                        <td style="color:var(--success)">Ya</td>
                        <td style="color:var(--success)">Ya</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- FAQ Pricing -->
<section class="pub-section">
    <div class="section-header">
        <div class="section-eyebrow">FAQ</div>
        <h2 class="section-title">Pertanyaan Umum tentang Harga</h2>
    </div>

    <div style="max-width:720px;margin:0 auto;">
        <div class="faq-item" onclick="this.classList.toggle('open')">
            <button class="faq-question">
                Bagaimana cara menghitung biaya?
                <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
            </button>
            <div class="faq-answer"><p>Harga dihitung berdasarkan jumlah kata naskah Anda × tarif per kata sesuai layanan dan durasi yang dipilih. Sistem kami menghitung jumlah kata secara otomatis saat Anda mengunggah file .docx.</p></div>
        </div>
        <div class="faq-item" onclick="this.classList.toggle('open')">
            <button class="faq-question">
                Apakah ada biaya tambahan selain yang tertera?
                <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
            </button>
            <div class="faq-answer"><p>Tidak ada biaya tersembunyi. Harga yang ditampilkan di checkout sudah mencakup seluruh biaya layanan termasuk Sertifikat Keaslian dan Surat Penawaran Resmi (jika diperlukan).</p></div>
        </div>
        <div class="faq-item" onclick="this.classList.toggle('open')">
            <button class="faq-question">
                Apakah bisa membayar menggunakan dana hibah kampus?
                <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
            </button>
            <div class="faq-answer"><p>Ya! Kami menyediakan opsi "Ajukan Penawaran" di halaman checkout. Anda akan mendapatkan Surat Penawaran Resmi dan Faktur Proforma dalam format PDF berstempel digital yang bisa dilampirkan ke proposal pencairan dana hibah.</p></div>
        </div>
        <div class="faq-item" onclick="this.classList.toggle('open')">
            <button class="faq-question">
                Metode pembayaran apa yang tersedia?
                <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
            </button>
            <div class="faq-answer"><p>Kami menerima transfer bank (BCA, Mandiri, BNI, BRI), Virtual Account, QRIS, dan e-wallet. Untuk institusi, kami juga menerima pembayaran via Purchase Order (PO).</p></div>
        </div>
        <div class="faq-item" onclick="this.classList.toggle('open')">
            <button class="faq-question">
                Apakah ada diskon untuk volume besar atau institusi?
                <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
            </button>
            <div class="faq-answer"><p>Ya, kami menawarkan harga khusus untuk institusi dan pesanan volume besar. Silakan <a href="{{ route('konsultasi') }}" style="color:var(--teal);font-weight:600">ajukan konsultasi gratis</a> untuk mendiskusikan paket terbaik.</p></div>
        </div>
    </div>
</section>

@push('scripts')
<script>
function priceCalc() {
    return {
        wordCount: 3000,
        service: 'proofreading',
        speed: 'fast',
        get priceMatrix() {
            return {
                proofreading: { standard: 200, fast: 300, super_fast: 400 },
                english_editing: { standard: 250, fast: 350, super_fast: 450 },
                similarity_check: { standard: 250, fast: 350, super_fast: 450 },
                ai_humanization: { standard: 300, fast: 400, super_fast: 500 },
            };
        },
        get pricePerWord() {
            return this.priceMatrix[this.service]?.[this.speed] || 0;
        },
        get totalPrice() {
            return (this.wordCount || 0) * this.pricePerWord;
        },
        get serviceLabel() {
            const labels = {
                proofreading: 'Proofreading',
                english_editing: 'English Editing',
                similarity_check: 'Similarity Check',
                ai_humanization: 'AI Humanization'
            };
            return labels[this.service] || '';
        },
        get speedLabel() {
            const labels = { standard: '2–3 Minggu', fast: '1–2 Minggu', super_fast: '< 1 Minggu' };
            return labels[this.speed] || '';
        }
    };
}
</script>
@endpush

</x-public-layout>
