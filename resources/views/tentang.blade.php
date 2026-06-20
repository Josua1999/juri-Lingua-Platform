<x-public-layout
    :pageTitle="'Tentang Kami'"
    :metaDescription="'Juri Lingua Academica — platform penyuntingan akademik yang memahami birokrasi kampus dan kebutuhan dosen, peneliti, dan mahasiswa Indonesia.'"
    :breadcrumbs="[['label' => 'Tentang Kami', 'url' => route('tentang')]]"
>

@push('styles')
<style>
    /* Stunning animated background for page-hero */
    .about-hero-wrap {
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 80% 20%, rgba(83, 122, 122, 0.06) 0%, transparent 40%),
                    radial-gradient(circle at 10% 80%, rgba(11, 19, 48, 0.04) 0%, transparent 45%);
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        padding: 40px 0 20px;
    }

    /* Mission Cards */
    .mission-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 64px;
    }

    .mission-card {
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        box-shadow: 0 16px 40px rgba(11, 19, 48, 0.03);
        border-radius: 24px;
        padding: 40px;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .mission-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 48px rgba(11, 19, 48, 0.06);
        border-color: rgba(83, 122, 122, 0.2);
        background: rgba(255, 255, 255, 0.75);
    }

    .mission-card-icon {
        width: 48px; height: 48px; border-radius: 14px;
        background: var(--gray-50); border: 1px solid var(--gray-100);
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 24px;
        color: var(--gray-500);
    }
    .mission-card-icon svg { width: 22px; height: 22px; color: currentColor; stroke-width: 1.5; }

    .mission-card h3 { font-size: 22px; font-weight: 700; color: var(--navy); margin-bottom: 12px; }
    .mission-card p { font-size: 14px; line-height: 1.7; color: var(--gray-600); }

    /* Timeline Interactive */
    .timeline-container {
        display: grid;
        grid-template-columns: 240px 1fr;
        gap: 48px;
        align-items: start;
        margin: 40px auto 0;
    }
    
    .timeline-nav {
        display: flex;
        flex-direction: column;
        gap: 8px;
        position: relative;
        padding-left: 20px;
        border-left: 2px solid var(--gray-100);
    }
    
    .timeline-nav-btn {
        background: transparent;
        border: none;
        outline: none;
        text-align: left;
        padding: 12px 16px;
        font-size: 14px;
        font-weight: 600;
        color: var(--gray-400);
        cursor: pointer;
        transition: all 0.25s ease;
        position: relative;
        border-radius: 12px;
    }
    
    .timeline-nav-btn::before {
        content: '';
        position: absolute;
        left: -26px;
        top: 50%;
        transform: translateY(-50%);
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--gray-300);
        border: 2px solid var(--white);
        transition: all 0.25s ease;
        z-index: 2;
    }
    
    .timeline-nav-btn.active {
        color: var(--navy);
        background: rgba(11, 19, 48, 0.03);
    }
    
    .timeline-nav-btn.active::before {
        background: var(--teal);
        width: 12px;
        height: 12px;
        left: -28px;
        box-shadow: 0 0 0 4px rgba(83, 122, 122, 0.15);
    }
    
    .timeline-display-card {
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 20px 48px rgba(11, 19, 48, 0.04);
        min-height: 220px;
        display: flex;
        align-items: center;
    }
    
    .timeline-detail h3 {
        font-size: 24px;
        color: var(--navy);
        margin: 12px 0 16px;
        font-weight: 700;
    }
    
    .timeline-detail p {
        font-size: 14.5px;
        line-height: 1.8;
        color: var(--gray-600);
        margin: 0;
    }
    
    .timeline-card-year-badge {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--teal);
        background: rgba(83, 122, 122, 0.08);
        padding: 4px 12px;
        border-radius: 100px;
        display: inline-block;
    }

    /* Stats */
    .about-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    
    .about-stat-item {
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 20px;
        padding: 32px 20px;
        text-align: center;
        box-shadow: 0 12px 32px rgba(11, 19, 48, 0.02);
        transition: all 0.3s ease;
    }
    
    .about-stat-item:hover {
        transform: translateY(-4px);
        border-color: rgba(83, 122, 122, 0.18);
        box-shadow: 0 16px 36px rgba(11, 19, 48, 0.05);
        background: rgba(255, 255, 255, 0.7);
    }
    
    .about-stat-number {
        font-size: 42px;
        font-weight: 800;
        color: var(--navy);
        margin-bottom: 8px;
        display: flex;
        align-items: baseline;
        justify-content: center;
    }
    
    .about-stat-number sup {
        font-size: 20px;
        color: var(--teal);
        margin-left: 2px;
        position: relative;
        top: -10px;
    }
    .about-stat-label { font-size: 13px; font-weight: 600; color: var(--gray-500); }

    /* Values */
    .values-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    
    .value-card {
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 20px;
        padding: 32px 24px;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 8px 32px rgba(11, 19, 48, 0.02);
    }
    
    .value-card:hover {
        transform: translateY(-4px);
        background: rgba(255, 255, 255, 0.8);
        border-color: rgba(83, 122, 122, 0.2);
        box-shadow: 0 16px 40px rgba(11, 19, 48, 0.05);
    }
    
    .value-card-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: var(--gray-50);
        border: 1px solid var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        color: var(--gray-500);
        transition: all 0.3s ease;
    }
    
    .value-card:hover .value-card-icon {
        background: var(--navy);
        border-color: var(--navy);
        color: var(--white);
    }
    .value-card-icon svg { width: 20px; height: 20px; color: currentColor; stroke-width: 1.5; }
    .value-card h4 { font-size: 16px; font-weight: 700; color: var(--navy); margin-bottom: 10px; }
    .value-card p { font-size: 12.5px; line-height: 1.6; color: var(--gray-500); }

    /* Team */
    .team-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        max-width: 900px;
        margin: 40px auto 0;
    }
    
    .team-card {
        text-align: center;
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 24px;
        padding: 40px 28px;
        box-shadow: 0 12px 32px rgba(11, 19, 48, 0.02);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    
    .team-card:hover {
        transform: translateY(-4px);
        background: rgba(255, 255, 255, 0.75);
        border-color: rgba(83, 122, 122, 0.2);
        box-shadow: 0 20px 48px rgba(11, 19, 48, 0.06);
    }
    
    .team-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--navy) 0%, var(--teal) 100%);
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: var(--white);
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(11, 19, 48, 0.12);
        transition: all 0.3s ease;
    }
    
    .team-card:hover .team-avatar {
        transform: scale(1.05) rotate(3deg);
        box-shadow: 0 12px 28px rgba(11, 19, 48, 0.2);
    }
    
    .team-card h4 {
        font-size: 18px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 6px;
    }
    
    .team-card .role {
        font-size: 13px;
        color: var(--teal);
        font-weight: 600;
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }
    
    .team-card p {
        font-size: 13px;
        line-height: 1.6;
        color: var(--gray-500);
        margin: 0;
    }

    @media (max-width: 1024px) {
        .mission-grid { grid-template-columns: 1fr; }
        .about-stats { grid-template-columns: 1fr 1fr; }
        .values-grid { grid-template-columns: 1fr 1fr; }
        .team-grid { grid-template-columns: 1fr; max-width: 360px; }
    }
    @media (max-width: 768px) {
        .timeline-container {
            grid-template-columns: 1fr;
            gap: 24px;
        }
        .timeline-nav {
            flex-direction: row;
            border-left: none;
            border-bottom: 2px solid var(--gray-100);
            padding-left: 0;
            padding-bottom: 8px;
            overflow-x: auto;
            white-space: nowrap;
        }
        .timeline-nav-btn {
            padding: 8px 12px;
        }
        .timeline-nav-btn::before {
            display: none;
        }
    }
    @media (max-width: 640px) {
        .about-stats { grid-template-columns: 1fr 1fr; }
        .values-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

<!-- Hero -->
<div class="about-hero-wrap">
    <div class="page-hero">
        <div class="page-hero-eyebrow">Tentang Kami</div>
        <h1>Membantu Akademisi Indonesia Mewujudkan Publikasi Berkualitas Internasional</h1>
        <p>Juri Lingua Academica adalah platform penyuntingan akademik yang dirancang khusus untuk memahami kebutuhan dosen, peneliti, dan mahasiswa Indonesia — termasuk birokrasi kampus.</p>
    </div>
</div>

<!-- Misi & Visi -->
<section class="pub-section">
    <div class="mission-grid">
        <div class="mission-card">
            <div class="mission-card-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
            </div>
            <h3>Misi Kami</h3>
            <p>Menjadi jembatan bagi akademisi Indonesia untuk mempublikasikan karya ilmiah mereka di jurnal bereputasi internasional, dengan menghilangkan hambatan bahasa, keamanan dokumen, dan kompleksitas administratif.</p>
        </div>
        <div class="mission-card">
            <div class="mission-card-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3>Visi Kami</h3>
            <p>Menjadi platform penyuntingan akademik terpercaya #1 di Indonesia yang dikenal karena kualitas, keamanan, dan pemahaman mendalam terhadap ekosistem akademik lokal pada tahun 2028.</p>
        </div>
    </div>
</section>

<!-- Timeline -->
<section class="pub-section-alt" style="padding: 80px 0;">
    <div class="pub-section" style="padding-top: 0; padding-bottom: 0;">
        <div class="section-header">
            <div class="section-eyebrow">Perjalanan Kami</div>
            <h2 class="section-title">Milestone Juri Lingua</h2>
        </div>

        <div class="timeline-container" x-data="{ activeYear: 2026 }">
            <div class="timeline-nav">
                <button class="timeline-nav-btn" :class="activeYear === 2026 ? 'active' : ''" @click="activeYear = 2026">
                    2026 — Sekarang
                </button>
                <button class="timeline-nav-btn" :class="activeYear === 2025 ? 'active' : ''" @click="activeYear = 2025">
                    2025
                </button>
                <button class="timeline-nav-btn" :class="activeYear === 2024 ? 'active' : ''" @click="activeYear = 2024">
                    2024
                </button>
                <button class="timeline-nav-btn" :class="activeYear === 2023 ? 'active' : ''" @click="activeYear = 2023">
                    2023
                </button>
            </div>
            
            <div class="timeline-display-card">
                <!-- 2026 -->
                <div class="timeline-detail" x-show="activeYear === 2026" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-98" x-transition:enter-end="opacity-100 scale-100">
                    <span class="timeline-card-year-badge">2026 — SEKARANG</span>
                    <h3>Peluncuran Platform Digital</h3>
                    <p>Migrasi penuh ke platform berbasis web terintegrasi. Dilengkapi dengan dashboard real-time tracking untuk memantau kemajuan suntingan secara live, proteksi enkripsi AES-256 untuk keamanan dokumen naskah ilmiah, serta sistem penerbitan Sertifikat Keaslian dengan verifikasi QR Code.</p>
                </div>
                <!-- 2025 -->
                <div class="timeline-detail" x-show="activeYear === 2025" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-98" x-transition:enter-end="opacity-100 scale-100" x-cloak>
                    <span class="timeline-card-year-badge">2025</span>
                    <h3>200+ Naskah Disunting</h3>
                    <p>Melayani secara profesional dosen, peneliti, dan mahasiswa pascasarjana dari 20+ universitas negeri dan swasta di Indonesia. Tingkat kepuasan klien mencapai 98% dengan tingkat kelolosan peer-review jurnal yang sangat memuaskan.</p>
                </div>
                <!-- 2024 -->
                <div class="timeline-detail" x-show="activeYear === 2024" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-98" x-transition:enter-end="opacity-100 scale-100" x-cloak>
                    <span class="timeline-card-year-badge">2024</span>
                    <h3>Ekspansi Layanan</h3>
                    <p>Menjawab tantangan tren kecerdasan buatan dan pengetatan syarat similarity index, Juri Lingua meluncurkan layanan inovatif: AI Humanization dan Similarity Check. Mengedepankan penyusunan bahasa manual oleh pakar, bukan software otomatis spin-bot.</p>
                </div>
                <!-- 2023 -->
                <div class="timeline-detail" x-show="activeYear === 2023" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-98" x-transition:enter-end="opacity-100 scale-100" x-cloak>
                    <span class="timeline-card-year-badge">2023</span>
                    <h3>Awal Mula Juri Lingua</h3>
                    <p>Berdiri dari inisiatif freelance English editing berskala kecil untuk membantu rekan-rekan peneliti dan dosen di Universitas Mulawarman. Fokus utama kala itu adalah menjembatani kendala naskah akademik agar tembus di Scopus Q1/Q2.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Angka Kunci -->
<section class="pub-section">
    <div class="section-header">
        <div class="section-eyebrow">Pencapaian</div>
        <h2 class="section-title">Angka yang Berbicara</h2>
    </div>

    <div class="about-stats">
        <div class="about-stat-item">
            <div class="about-stat-number">200<sup>+</sup></div>
            <div class="about-stat-label">Naskah Disunting</div>
        </div>
        <div class="about-stat-item">
            <div class="about-stat-number">20<sup>+</sup></div>
            <div class="about-stat-label">Universitas Dilayani</div>
        </div>
        <div class="about-stat-item">
            <div class="about-stat-number">98<sup>%</sup></div>
            <div class="about-stat-label">Tingkat Kepuasan</div>
        </div>
        <div class="about-stat-item">
            <div class="about-stat-number">4<sup>Jenis</sup></div>
            <div class="about-stat-label">Layanan Tersedia</div>
        </div>
    </div>
</section>

<!-- Nilai-Nilai -->
<section class="pub-section-alt">
    <div class="pub-section">
        <div class="section-header">
            <div class="section-eyebrow">Nilai Kami</div>
            <h2 class="section-title">Pilar yang Mendasari Setiap Layanan Kami</h2>
        </div>

        <div class="values-grid">
            <div class="value-card">
                <div class="value-card-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <h4>Keamanan</h4>
                <p>Setiap dokumen dienkripsi AES-256 dan disimpan di server terproteksi dengan akses terbatas.</p>
            </div>
            <div class="value-card">
                <div class="value-card-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h4>Kualitas</h4>
                <p>Setiap naskah melalui proses quality review sebelum dikembalikan ke klien — tidak ada kompromi.</p>
            </div>
            <div class="value-card">
                <div class="value-card-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h4>Transparansi</h4>
                <p>Harga jelas di depan, tracking real-time, dan setiap perubahan pada naskah tercatat dalam Track Changes.</p>
            </div>
            <div class="value-card">
                <div class="value-card-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h4>Lokal</h4>
                <p>Kami paham birokrasi kampus Indonesia — dari Surat Penawaran Resmi hingga mekanisme dana hibah.</p>
            </div>
        </div>
    </div>
</section>

<!-- Tim -->
<section class="pub-section">
    <div class="section-header">
        <div class="section-eyebrow">Tim Kami</div>
        <h2 class="section-title">Orang-Orang di Balik Juri Lingua</h2>
        <p class="section-desc">Tim kecil yang berdedikasi untuk membantu akademisi Indonesia berprestasi di kancah internasional.</p>
    </div>

    <div class="team-grid">
        <div class="team-card">
            <div class="team-avatar">J</div>
            <h4>Josua</h4>
            <div class="role">Founder & CEO</div>
            <p>Berpengalaman di dunia akademik dan teknologi, membangun Juri Lingua dari nol.</p>
        </div>
        <div class="team-card">
            <div class="team-avatar">R</div>
            <h4>Tim Editor</h4>
            <div class="role">Head of Editing</div>
            <p>Editor berpengalaman dengan keahlian menyunting naskah untuk jurnal Scopus dan WoS.</p>
        </div>
        <div class="team-card">
            <div class="team-avatar">S</div>
            <h4>Tim Support</h4>
            <div class="role">Customer Success</div>
            <p>Siap membantu klien dari awal pemesanan hingga naskah selesai dan sertifikat terbit.</p>
        </div>
    </div>
</section>

</x-public-layout>
