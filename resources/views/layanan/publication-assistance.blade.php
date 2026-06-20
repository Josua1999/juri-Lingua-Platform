<x-public-layout
    :pageTitle="'Publication Assistance'"
    :metaDescription="'Layanan Publication Assistance — bantuan end-to-end publikasi jurnal ilmiah dari formatting hingga cover letter dan rekomendasi jurnal target.'"
    :breadcrumbs="[['label' => 'Layanan', 'url' => '#'], ['label' => 'Publication Assistance', 'url' => route('layanan.detail', 'publication-assistance')]]"
>

@push('styles')
<style>
    /* Service Hero Wrap & Background */
    .svc-hero-wrap {
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 80% 20%, rgba(83, 122, 122, 0.08) 0%, transparent 45%),
                    radial-gradient(circle at 20% 80%, rgba(11, 19, 48, 0.05) 0%, transparent 50%);
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        padding: 40px 0 24px;
    }
    .svc-hero {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 32px 56px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .svc-hero-eyebrow {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--teal);
        margin-bottom: 16px;
    }
    .svc-hero h1 {
        font-size: 48px;
        line-height: 1.12;
        margin-bottom: 20px;
        color: var(--navy);
        max-width: 800px;
    }
    .svc-hero-subtitle {
        font-size: 16px;
        line-height: 1.7;
        color: var(--gray-600);
        max-width: 700px;
        margin: 0 auto 32px;
    }
    .svc-hero-cta {
        display: flex;
        gap: 12px;
        margin-bottom: 36px;
        flex-wrap: wrap;
        justify-content: center;
    }
    .svc-hero-stats {
        display: flex;
        gap: 32px;
        flex-wrap: wrap;
        justify-content: center;
    }
    .svc-hero-stat {
        font-size: 13.5px;
        color: var(--gray-600);
        display: flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.5);
        padding: 6px 14px;
        border-radius: 100px;
        border: 1px solid rgba(0,0,0,0.03);
        backdrop-filter: blur(8px);
    }
    .svc-hero-stat svg {
        width: 16px;
        height: 16px;
    }
    .svc-hero-stat strong {
        color: var(--navy);
    }

    /* Deliverables */
    .deliverable-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }
    .deliverable-card {
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 24px;
        padding: 40px 28px;
        text-align: center;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 12px 32px rgba(11, 19, 48, 0.02);
    }
    .deliverable-card:hover {
        border-color: rgba(83, 122, 122, 0.2);
        background: rgba(255, 255, 255, 0.85);
        transform: translateY(-4px);
        box-shadow: 0 20px 48px rgba(11, 19, 48, 0.06);
    }
    .deliverable-icon {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: rgba(83, 122, 122, 0.06);
        border: 1px solid rgba(83, 122, 122, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: var(--teal);
    }
    .deliverable-icon svg {
        width: 24px;
        height: 24px;
        stroke-width: 1.5;
    }
    .deliverable-card h3 {
        font-size: 18px;
        margin-bottom: 12px;
        color: var(--navy);
        font-weight: 700;
    }
    .deliverable-card p {
        font-size: 13.5px;
        line-height: 1.6;
        color: var(--gray-600);
    }

    /* Scope Checklist */
    .scope-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
    .scope-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 20px;
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 16px;
        font-size: 14px;
        color: var(--dark);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 8px 24px rgba(11, 19, 48, 0.01);
    }
    .scope-item:hover {
        border-color: rgba(83, 122, 122, 0.2);
        background: rgba(255, 255, 255, 0.85);
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(11, 19, 48, 0.04);
    }
    .scope-check {
        width: 24px;
        height: 24px;
        border-radius: 8px;
        background: rgba(83, 122, 122, 0.08);
        color: var(--teal);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Custom Pricing Card */
    .custom-pricing {
        text-align: center;
        max-width: 600px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 28px;
        padding: 48px 40px;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 12px 32px rgba(11, 19, 48, 0.02);
    }
    .custom-pricing:hover {
        border-color: rgba(83, 122, 122, 0.25);
        background: rgba(255, 255, 255, 0.85);
        box-shadow: 0 20px 48px rgba(11, 19, 48, 0.06);
        transform: translateY(-4px);
    }
    .custom-pricing h3 {
        font-size: 24px;
        margin-bottom: 12px;
        color: var(--navy);
        font-weight: 700;
    }
    .custom-pricing .price-from {
        font-size: 40px;
        font-weight: 700;
        color: var(--navy);
        margin: 20px 0;
    }
    .custom-pricing .price-from small {
        font-size: 15px;
        color: var(--gray-400);
        font-weight: 500;
    }
    .custom-pricing p {
        font-size: 14px;
        color: var(--gray-600);
        line-height: 1.6;
        margin-bottom: 32px;
    }
    .custom-pricing-features {
        max-width: 380px;
        margin: 0 auto 32px;
        list-style: none;
        text-align: left;
        padding: 0;
    }
    .custom-pricing-features li {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        font-size: 13.5px;
        color: var(--gray-600);
        border-bottom: 1px solid rgba(0,0,0,0.03);
    }
    .custom-pricing-features li:last-child {
        border-bottom: none;
    }
    .custom-pricing-features li .check {
        width: 18px;
        height: 18px;
        border-radius: 5px;
        background: rgba(83, 122, 122, 0.08);
        color: var(--teal);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        flex-shrink: 0;
    }

    /* Process Timeline */
    .process-timeline {
        max-width: 600px;
        margin: 40px auto 0;
        position: relative;
        padding-left: 56px;
    }
    .process-timeline::before {
        content: '';
        position: absolute;
        left: 19px;
        top: 12px;
        bottom: 12px;
        width: 2px;
        background: var(--gray-200);
    }
    .process-step {
        position: relative;
        margin-bottom: 36px;
    }
    .process-step:last-child {
        margin-bottom: 0;
    }
    .process-num {
        position: absolute;
        left: -56px;
        top: 0;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--white);
        border: 2px solid var(--navy);
        color: var(--navy);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
        z-index: 1;
        box-shadow: 0 4px 12px rgba(11, 19, 48, 0.05);
        transition: all 0.25s ease;
    }
    .process-step:hover .process-num {
        background: var(--navy);
        color: var(--white);
        transform: scale(1.05);
    }
    .process-step h4 {
        font-size: 16px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 6px;
    }
    .process-step p {
        font-size: 13.5px;
        line-height: 1.6;
        color: var(--gray-500);
    }

    /* Before/After Example */
    .ba-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        max-width: 900px;
        margin: 0 auto;
    }
    .ba-card {
        border-radius: 24px;
        padding: 32px 28px;
        backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
        box-shadow: 0 8px 32px rgba(11,19,48,0.02);
    }
    .ba-card.before {
        background: rgba(220, 38, 38, 0.02);
        border: 1px solid rgba(220, 38, 38, 0.08);
    }
    .ba-card.after {
        background: rgba(5, 150, 105, 0.02);
        border: 1px solid rgba(5, 150, 105, 0.08);
    }
    .ba-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 14px;
    }
    .ba-card.before .ba-label {
        color: var(--error);
    }
    .ba-card.after .ba-label {
        color: var(--success);
    }
    .ba-card p {
        font-size: 14px;
        line-height: 1.8;
        color: var(--dark);
    }
    .ba-card .strike {
        text-decoration: line-through;
        color: rgba(220, 38, 38, 0.55);
        background: rgba(220, 38, 38, 0.05);
        padding: 1px 3px;
        border-radius: 3px;
    }
    .ba-card .highlight {
        background: rgba(5, 150, 105, 0.08);
        color: var(--success);
        padding: 2px 4px;
        border-radius: 4px;
        font-weight: 600;
    }

    /* FAQ */
    .faq-item {
        border-bottom: 1px solid var(--gray-100);
    }
    .faq-question {
        width: 100%;
        padding: 20px 0;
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
        gap: 16px;
        transition: color 0.2s;
    }
    .faq-question:hover {
        color: var(--teal);
    }
    .faq-question svg {
        width: 20px;
        height: 20px;
        color: var(--gray-400);
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), color 0.2s;
        flex-shrink: 0;
    }
    .faq-item.open .faq-question {
        color: var(--teal);
    }
    .faq-item.open .faq-question svg {
        transform: rotate(180deg);
        color: var(--teal);
    }
    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .faq-item.open .faq-answer {
        max-height: 400px;
    }
    .faq-answer p {
        padding: 0 0 20px;
        font-size: 14px;
        line-height: 1.7;
        color: var(--gray-600);
    }

    @media (max-width: 1024px) {
        .svc-hero h1 { font-size: 32px; }
        .deliverable-grid { grid-template-columns: 1fr; max-width: 400px; margin-left: auto; margin-right: auto; }
        .scope-grid { grid-template-columns: 1fr; }
        .ba-grid { grid-template-columns: 1fr; }
        .custom-pricing { padding: 32px 24px; }
    }
</style>
@endpush

<!-- Hero Wrap -->
<div class="svc-hero-wrap">
    <div class="svc-hero">
        <div class="svc-hero-eyebrow">Layanan</div>
        <h1>Publication Assistance</h1>
        <p class="svc-hero-subtitle">Bantuan end-to-end untuk mempublikasikan naskah Anda di jurnal bereputasi internasional — dari formatting, cover letter, hingga rekomendasi jurnal target yang tepat.</p>
        <div class="svc-hero-cta">
            <a href="{{ route('konsultasi') }}" class="btn-primary">Konsultasi Gratis <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg></a>
            <a href="{{ route('kontak') }}" class="btn-secondary">Hubungi Kami</a>
        </div>
        <div class="svc-hero-stats">
            <span class="svc-hero-stat">
                <svg class="text-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                Scopus, WoS, <strong>SINTA</strong>
            </span>
            <span class="svc-hero-stat">
                <svg class="text-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Incl. <strong>Cover letter</strong>
            </span>
            <span class="svc-hero-stat">
                <svg class="text-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Target: <strong>Journal matching</strong>
            </span>
        </div>
    </div>
</div>

<!-- Deliverables -->
<section class="pub-section-alt">
    <div class="pub-section">
        <div class="section-header">
            <div class="section-eyebrow">Hasil Yang Anda Terima</div>
            <h2 class="section-title">Apa yang Anda Dapatkan</h2>
        </div>
        <div class="deliverable-grid">
            <div class="deliverable-card">
                <div class="deliverable-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3>Naskah Terformat</h3>
                <p>Naskah yang sudah disesuaikan formatnya (margin, font, referensi) sesuai template jurnal target Anda.</p>
            </div>
            <div class="deliverable-card">
                <div class="deliverable-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h3>Cover Letter</h3>
                <p>Surat pengantar profesional untuk submission ke jurnal, ditulis sesuai etika dan standar editorial.</p>
            </div>
            <div class="deliverable-card">
                <div class="deliverable-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10" stroke-width="1.5"/><circle cx="12" cy="12" r="6" stroke-width="1.5"/><circle cx="12" cy="12" r="2" stroke-width="1.5"/></svg>
                </div>
                <h3>Rekomendasi Jurnal</h3>
                <p>Daftar 3–5 jurnal yang cocok berdasarkan topik, scope, impact factor, dan level (Q1–Q4).</p>
            </div>
        </div>
    </div>
</section>

<!-- Scope -->
<section class="pub-section">
    <div class="section-header">
        <div class="section-eyebrow">Cakupan</div>
        <h2 class="section-title">Yang Kami Kerjakan</h2>
    </div>
    <div class="scope-grid">
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Formatting template jurnal target</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Cover letter profesional</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Journal matching & recommendation</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Abstract restructuring</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Reference formatting (Mendeley/Zotero)</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Author guideline compliance check</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Figure & table formatting</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Supplementary materials preparation</div>
    </div>
</section>

<!-- Pricing -->
<section class="pub-section-alt">
    <div class="pub-section">
        <div class="section-header">
            <div class="section-eyebrow">Harga</div>
            <h2 class="section-title">Tarif Proyek Kustom</h2>
        </div>
        <div class="custom-pricing">
            <h3>Publication Assistance</h3>
            <div class="price-from">Rp 1.500.000<small>/proyek</small></div>
            <p>Harga disesuaikan berdasarkan kompleksitas naskah, jurnal target, dan cakupan layanan yang diperlukan. Konsultasikan kebutuhan Anda untuk mendapatkan estimasi yang tepat.</p>
            <ul class="custom-pricing-features">
                <li><span class="check">✓</span> Template journal formatting</li>
                <li><span class="check">✓</span> Professional cover letter</li>
                <li><span class="check">✓</span> Journal matching & selection (3-5 options)</li>
                <li><span class="check">✓</span> Compliance check with guidelines</li>
                <li><span class="check">✓</span> Free revision for formatting issues</li>
            </ul>
            <a href="{{ route('konsultasi') }}" class="btn-primary" style="width:100%;justify-content:center;">Konsultasi untuk Estimasi Harga <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg></a>
        </div>
    </div>
</section>

<!-- Process -->
<section class="pub-section">
    <div class="section-header">
        <div class="section-eyebrow">Proses Kerja</div>
        <h2 class="section-title">Bagaimana Prosesnya</h2>
    </div>
    <div class="process-timeline">
        <div class="process-step"><div class="process-num">1</div><h4>Konsultasi awal</h4><p>Diskusikan naskah, jurnal target, and kebutuhan Anda dengan tim kami.</p></div>
        <div class="process-step"><div class="process-num">2</div><h4>Kami analisis naskah & jurnal</h4><p>Tim kami menganalisis kesesuaian naskah dengan scope jurnal target yang diinginkan.</p></div>
        <div class="process-step"><div class="process-num">3</div><h4>Rekomendasi jurnal & estimasi</h4><p>Kami berikan daftar jurnal yang cocok beserta estimasi biaya dan timeline.</p></div>
        <div class="process-step"><div class="process-num">4</div><h4>Formatting & preparation</h4><p>Naskah diformatkan sesuai template jurnal, cover letter disusun, referensi derapikan.</p></div>
        <div class="process-step"><div class="process-num">5</div><h4>File siap submit</h4><p>Semua file yang dibutuhkan untuk submission tersedia di dashboard Anda, siap untuk dikirim ke jurnal.</p></div>
    </div>
</section>

<!-- Before/After -->
<section class="pub-section-alt">
    <div class="pub-section">
        <div class="section-header">
            <div class="section-eyebrow">Contoh Hasil</div>
            <h2 class="section-title">Contoh Hasil Formatting</h2>
            <p class="section-desc">Bandingkan bagaimana editor kami memformat draft awal menjadi standar format jurnal internasional target.</p>
        </div>
        <div class="ba-grid">
            <div class="ba-card before">
                <div class="ba-label">Sebelum (Format Acak/Draft)</div>
                <p><span class="strike">References listed as plain text links. Single-spaced text with inconsistent margins and non-standard font sizes.</span></p>
            </div>
            <div class="ba-card after">
                <div class="ba-label">Sesudah (Format Jurnal Standar)</div>
                <p><span class="highlight">References fully converted to IEEE numbered style [1] or APA in-text style. Standardized layout with exact target journal margin parameters, correct headings structure, and formatted tables.</span></p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="pub-section">
    <div class="section-header">
        <div class="section-eyebrow">FAQ</div>
        <h2 class="section-title">Pertanyaan Umum tentang Publication Assistance</h2>
    </div>
    <div style="max-width:720px;margin:0 auto;">
        <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''">
            <button class="faq-question" @click="open = !open">Apakah bisa pilih jurnal target sendiri?<svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg></button>
            <div class="faq-answer"><p>Ya! Anda bisa menyebutkan jurnal target spesifik, atau biarkan tim kami merekomendasikan jurnal yang paling cocok berdasarkan topik, scope, dan impact factor yang diinginkan.</p></div>
        </div>
        <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''">
            <button class="faq-question" @click="open = !open">Apakah termasuk submission ke jurnal?<svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg></button>
            <div class="faq-answer"><p>Layanan standar tidak termasuk submission langsung — kami menyiapkan semua file agar Anda bisa submit sendiri. Namun, kami bisa membantu proses submission sebagai layanan tambahan jika diperlukan.</p></div>
        </div>
        <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''">
            <button class="faq-question" @click="open = !open">Apakah ada jaminan paper diterima?<svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg></button>
            <div class="faq-answer"><p>Penerimaan paper sepenuhnya merupakan keputusan editorial jurnal. Yang kami jamin adalah naskah Anda terformat sempurna dan memenuhi author guidelines. Kami juga membantu merespons reviewer comments jika dibutuhkan (layanan tambahan).</p></div>
        </div>
    </div>
</section>

</x-public-layout>
