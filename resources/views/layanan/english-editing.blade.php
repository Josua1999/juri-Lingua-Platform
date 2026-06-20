<x-public-layout
    :pageTitle="'English Editing'"
    :metaDescription="'Layanan English Editing profesional untuk naskah akademik — penyuntingan grammar, struktur kalimat, dan gaya bahasa sesuai standar jurnal internasional.'"
    :breadcrumbs="[['label' => 'Layanan', 'url' => '#'], ['label' => 'English Editing', 'url' => route('layanan.detail', 'english-editing')]]"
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

    /* Pricing Section */
    .svc-pricing-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }
    .svc-pricing-card {
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 28px;
        padding: 40px 28px;
        text-align: center;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        box-shadow: 0 12px 32px rgba(11, 19, 48, 0.02);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .svc-pricing-card:hover {
        border-color: rgba(83, 122, 122, 0.25);
        background: rgba(255, 255, 255, 0.85);
        box-shadow: 0 20px 48px rgba(11, 19, 48, 0.06);
        transform: translateY(-4px);
    }
    .svc-pricing-card.popular {
        border-color: var(--navy);
        background: rgba(255, 255, 255, 0.7);
        box-shadow: 0 20px 48px rgba(11, 19, 48, 0.08);
    }
    .svc-pricing-card.popular:hover {
        background: rgba(255, 255, 255, 0.9);
    }
    .svc-pricing-badge {
        position: absolute;
        top: -12px;
        left: 50%;
        transform: translateX(-50%);
        padding: 6px 20px;
        background: var(--navy);
        color: var(--white);
        font-size: 11px;
        font-weight: 700;
        border-radius: 100px;
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .svc-pricing-tier {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--gray-400);
        margin-bottom: 8px;
    }
    .svc-pricing-duration {
        font-size: 14px;
        font-weight: 600;
        color: var(--teal);
        margin-bottom: 20px;
    }
    .svc-pricing-price {
        font-size: 40px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 24px;
    }
    .svc-pricing-price small {
        font-size: 15px;
        color: var(--gray-400);
        font-weight: 500;
    }
    .svc-pricing-features {
        list-style: none;
        text-align: left;
        margin-bottom: 28px;
        padding: 0;
    }
    .svc-pricing-features li {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        font-size: 13px;
        color: var(--gray-600);
        border-bottom: 1px solid rgba(0,0,0,0.03);
    }
    .svc-pricing-features li:last-child {
        border-bottom: none;
    }
    .svc-pricing-features li .check {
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
        .deliverable-grid, .svc-pricing-grid { grid-template-columns: 1fr; max-width: 400px; margin-left: auto; margin-right: auto; }
        .scope-grid { grid-template-columns: 1fr; }
        .ba-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

<!-- Hero Wrap -->
<div class="svc-hero-wrap">
    <div class="svc-hero">
        <div class="svc-hero-eyebrow">Layanan</div>
        <h1>English Editing</h1>
        <p class="svc-hero-subtitle">Penyuntingan bahasa Inggris profesional oleh editor berpengalaman untuk meningkatkan kualitas naskah akademik Anda dan memenuhi standar jurnal internasional bereputasi.</p>
        <div class="svc-hero-cta">
            <a href="{{ route('checkout') }}?service=english_editing" class="btn-primary">Pesan English Editing <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg></a>
            <a href="{{ route('konsultasi') }}" class="btn-secondary">Konsultasi Gratis</a>
        </div>
        <div class="svc-hero-stats">
            <span class="svc-hero-stat">
                <svg class="text-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                <strong>4.9/5</strong> rating
            </span>
            <span class="svc-hero-stat">
                <svg class="text-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <strong>200+</strong> naskah
            </span>
            <span class="svc-hero-stat">
                <svg class="text-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <strong>2–14</strong> hari pengerjaan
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
                <h3>File Track Changes</h3>
                <p>Semua perubahan editor terlihat jelas menggunakan fitur Track Changes pada Microsoft Word.</p>
            </div>
            <div class="deliverable-card">
                <div class="deliverable-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h3>File Clean Version</h3>
                <p>Versi bersih naskah yang sudah disunting, siap untuk di-submit ke jurnal target Anda.</p>
            </div>
            <div class="deliverable-card">
                <div class="deliverable-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3>Sertifikat Keaslian + QR</h3>
                <p>Bukti resmi bahwa naskah telah diedit secara profesional. QR Code dapat diverifikasi publik.</p>
            </div>
        </div>
    </div>
</section>

<!-- Scope -->
<section class="pub-section">
    <div class="section-header">
        <div class="section-eyebrow">Cakupan Penyuntingan</div>
        <h2 class="section-title">Yang Kami Periksa & Perbaiki</h2>
        <p class="section-desc">12 aspek penulisan bahasa Inggris yang disunting secara menyeluruh oleh editor profesional kami.</p>
    </div>
    <div class="scope-grid">
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Grammar & Spelling</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Sentence Structure</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Punctuation</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Academic Tone</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Word Choice</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Style Consistency</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Verb Tense</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Format (APA/MLA/IEEE)</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Subject-Verb Agreement</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Reference Formatting</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Article Usage</div>
        <div class="scope-item"><span class="scope-check"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span> Paragraph Flow</div>
    </div>
</section>

<!-- Pricing -->
<section class="pub-section-alt">
    <div class="pub-section">
        <div class="section-header">
            <div class="section-eyebrow">Harga</div>
            <h2 class="section-title">Pilih Paket Durasi Anda</h2>
        </div>
        <div class="svc-pricing-grid">
            <!-- Standar -->
            <div class="svc-pricing-card">
                <div>
                    <div class="svc-pricing-tier">Standar</div>
                    <div class="svc-pricing-duration">2 – 3 Minggu</div>
                    <div class="svc-pricing-price">Rp 250<small>/kata</small></div>
                    <ul class="svc-pricing-features">
                        <li><span class="check">✓</span> File Track Changes</li>
                        <li><span class="check">✓</span> File Clean Version</li>
                        <li><span class="check">✓</span> Sertifikat Keaslian + QR</li>
                        <li><span class="check">✓</span> Editor sesuai bidang studi</li>
                        <li><span class="check">✓</span> Surat Penawaran Resmi</li>
                    </ul>
                </div>
                <a href="{{ route('checkout') }}?service=english_editing&speed=standard" class="btn-secondary" style="width:100%;justify-content:center;margin-top:20px;">Pesan Paket Ini</a>
            </div>

            <!-- Cepat (Popular) -->
            <div class="svc-pricing-card popular">
                <div class="svc-pricing-badge">Populer</div>
                <div>
                    <div class="svc-pricing-tier">Cepat</div>
                    <div class="svc-pricing-duration">1 – 2 Minggu</div>
                    <div class="svc-pricing-price">Rp 350<small>/kata</small></div>
                    <ul class="svc-pricing-features">
                        <li><span class="check">✓</span> Semua fitur Standar</li>
                        <li><span class="check">✓</span> Prioritas antrian editor</li>
                        <li><span class="check">✓</span> Notifikasi WhatsApp real-time</li>
                        <li><span class="check">✓</span> Quality check tambahan</li>
                        <li><span class="check">✓</span> Garansi selesai tepat waktu</li>
                    </ul>
                </div>
                <a href="{{ route('checkout') }}?service=english_editing&speed=fast" class="btn-primary" style="width:100%;justify-content:center;margin-top:20px;">Pesan Paket Ini <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg></a>
            </div>

            <!-- Super Cepat -->
            <div class="svc-pricing-card">
                <div>
                    <div class="svc-pricing-tier">Super Cepat</div>
                    <div class="svc-pricing-duration">< 1 Minggu</div>
                    <div class="svc-pricing-price">Rp 450<small>/kata</small></div>
                    <ul class="svc-pricing-features">
                        <li><span class="check">✓</span> Semua fitur Cepat</li>
                        <li><span class="check">✓</span> Editor senior dedicated</li>
                        <li><span class="check">✓</span> Progress update harian</li>
                        <li><span class="check">✓</span> Express quality review</li>
                        <li><span class="check">✓</span> Support prioritas 24/7</li>
                    </ul>
                </div>
                <a href="{{ route('checkout') }}?service=english_editing&speed=super_fast" class="btn-secondary" style="width:100%;justify-content:center;margin-top:20px;">Pesan Paket Ini</a>
            </div>
        </div>
        <div style="text-align:center;margin-top:32px;font-size:14.5px;color:var(--gray-600);">
            <strong style="color:var(--navy)">Estimasi:</strong> Paper 3.000 kata = Rp 750.000 – Rp 1.350.000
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
        <div class="process-step"><div class="process-num">1</div><h4>Unggah naskah .docx</h4><p>Upload file naskah Anda — jumlah kata dihitung otomatis dalam 2 detik.</p></div>
        <div class="process-step"><div class="process-num">2</div><h4>Kami assign editor sesuai bidang</h4><p>Naskah Anda di-assign ke editor yang memiliki keahlian di bidang studi Anda.</p></div>
        <div class="process-step"><div class="process-num">3</div><h4>Editor menyunting dengan Track Changes</h4><p>Setiap perubahan tercatat transparan menggunakan fitur Track Changes MS Word.</p></div>
        <div class="process-step"><div class="process-num">4</div><h4>Quality check oleh supervisor</h4><p>Naskah diperiksa ulang oleh supervisor untuk memastikan kualitas terjaga.</p></div>
        <div class="process-step"><div class="process-num">5</div><h4>Hasil tersedia di dashboard</h4><p>Download file hasil editing + Sertifikat Keaslian dengan QR Code langsung dari dasbor Anda.</p></div>
    </div>
</section>

<!-- Before/After -->
<section class="pub-section-alt">
    <div class="pub-section">
        <div class="section-header">
            <div class="section-eyebrow">Contoh Hasil</div>
            <h2 class="section-title">Contoh Hasil Editing</h2>
            <p class="section-desc">Lihat bagaimana editor kami menyempurnakan naskah akademik.</p>
        </div>
        <div class="ba-grid">
            <div class="ba-card before">
                <div class="ba-label">Sebelum</div>
                <p><span class="strike">The result of this study shows</span> that the treatment group <span class="strike">have</span> significantly higher scores <span class="strike">then</span> the control group. <span class="strike">This finding is consistent with</span> <span class="strike">the previous research which was conducted by</span> Smith et al. (2020).</p>
            </div>
            <div class="ba-card after">
                <div class="ba-label">Sesudah</div>
                <p><span class="highlight">The results of this study demonstrate</span> that the treatment group <span class="highlight">exhibited</span> significantly higher scores <span class="highlight">than</span> the control group. <span class="highlight">This finding aligns with</span> <span class="highlight">prior work by</span> Smith et al. (2020).</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="pub-section">
    <div class="section-header">
        <div class="section-eyebrow">FAQ</div>
        <h2 class="section-title">Pertanyaan Umum tentang English Editing</h2>
    </div>
    <div style="max-width:720px;margin:0 auto;">
        <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''">
            <button class="faq-question" @click="open = !open">Apakah editor Anda native English speaker?<svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg></button>
            <div class="faq-answer"><p>Editor kami adalah profesional berpengalaman yang telah menyunting ratusan naskah untuk jurnal bereputasi internasional. Mereka memiliki pemahaman mendalam tentang academic writing dan standar penulisan bahasa Inggris ilmiah.</p></div>
        </div>
        <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''">
            <button class="faq-question" @click="open = !open">Apakah bisa format APA, MLA, atau IEEE?<svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg></button>
            <div class="faq-answer"><p>Ya! Silakan cantumkan jurnal target atau style guide (APA 7th, MLA, IEEE, Vancouver, dll.) di kolom catatan saat checkout, dan editor kami akan menyesuaikan format sesuai ketentuan.</p></div>
        </div>
        <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''">
            <button class="faq-question" @click="open = !open">Apakah konten naskah akan diubah?<svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg></button>
            <div class="faq-answer"><p>Tidak. English Editing hanya memperbaiki aspek bahasa (grammar, word choice, sentence structure, dll.) tanpa mengubah substansi ilmiah, argumen, atau data penelitian Anda. Semua perubahan tercatat di Track Changes.</p></div>
        </div>
        <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''">
            <button class="faq-question" @click="open = !open">Bagaimana jika saya tidak puas dengan hasilnya?<svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg></button>
            <div class="faq-answer"><p>Anda dapat mengajukan re-editing melalui dashboard. Tim kami akan meninjau catatan Anda dan melakukan perbaikan tambahan tanpa biaya tambahan (untuk revisi minor).</p></div>
        </div>
        <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''">
            <button class="faq-question" @click="open = !open">Format file apa yang didukung?<svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg></button>
            <div class="faq-answer"><p>Saat ini kami mendukung format .docx (Microsoft Word). Ini memungkinkan kami menggunakan fitur Track Changes untuk transparansi editing. Jika naskah Anda dalam format lain, silakan konversi terlebih dahulu atau hubungi kami untuk bantuan.</p></div>
        </div>
    </div>
</section>

</x-public-layout>
