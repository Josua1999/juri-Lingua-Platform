<x-public-layout
    :pageTitle="'FAQ'"
    :metaDescription="'Pusat bantuan dan pertanyaan umum Juri Lingua Academica — jawaban untuk semua pertanyaan Anda tentang layanan penyuntingan akademik.'"
    :breadcrumbs="[['label' => 'FAQ', 'url' => route('faq')]]"
>

@push('styles')
<style>
    /* Stunning animated background for page-hero */
    .faq-hero-wrap {
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 80% 20%, rgba(83, 122, 122, 0.06) 0%, transparent 40%),
                    radial-gradient(circle at 10% 80%, rgba(11, 19, 48, 0.04) 0%, transparent 45%);
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        padding: 40px 0 20px;
    }

    /* Search Bar */
    .faq-search {
        max-width: 560px;
        margin: -20px auto 48px;
        position: relative;
        z-index: 10;
    }

    .faq-search input {
        width: 100%;
        padding: 16px 20px 16px 52px;
        border: 1px solid rgba(0, 0, 0, 0.06);
        border-radius: 16px;
        font-size: 15px;
        font-weight: 500;
        color: var(--dark);
        background: rgba(255, 255, 255, 0.65);
        backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
        outline: none;
        transition: all 0.3s ease;
        box-shadow: 0 8px 32px rgba(11, 19, 48, 0.03);
    }

    .faq-search input:focus {
        border-color: var(--teal);
        background: rgba(255, 255, 255, 0.85);
        box-shadow: 0 12px 36px rgba(11, 19, 48, 0.08);
    }

    .faq-search svg {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        width: 20px;
        height: 20px;
        color: var(--gray-400);
        transition: color 0.3s ease;
    }
    
    .faq-search input:focus ~ svg {
        color: var(--teal);
    }

    /* Category Pills */
    .faq-categories {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 48px;
    }

    .faq-cat-pill {
        padding: 10px 24px;
        border-radius: 100px;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid rgba(0, 0, 0, 0.04);
        background: rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
        color: var(--gray-500);
        cursor: pointer;
        transition: all 0.25s ease;
        outline: none;
    }

    .faq-cat-pill:hover {
        background: rgba(255, 255, 255, 0.95);
        color: var(--navy);
        border-color: rgba(83, 122, 122, 0.15);
    }

    .faq-cat-pill.active {
        background: var(--navy);
        color: var(--white);
        border-color: var(--navy);
        box-shadow: 0 8px 20px rgba(11, 19, 48, 0.15);
    }

    /* FAQ Group */
    .faq-group {
        max-width: 720px;
        margin: 0 auto 40px;
    }

    .faq-group-title {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--teal);
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--gray-100);
    }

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
        gap: 16px;
    }

    .faq-question:hover { color: var(--teal); }

    .faq-question svg {
        width: 20px;
        height: 20px;
        color: var(--gray-400);
        transition: transform 0.3s;
        flex-shrink: 0;
    }

    .faq-item.open .faq-question svg { transform: rotate(180deg); }

    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s ease;
        opacity: 0;
    }

    .faq-item.open .faq-answer {
        max-height: 500px;
        opacity: 1;
    }

    .faq-answer p {
        padding: 0 0 18px;
        font-size: 14px;
        line-height: 1.7;
        color: var(--gray-600);
    }

    .faq-answer a {
        color: var(--teal);
        font-weight: 600;
        text-decoration: none;
    }
    .faq-answer a:hover {
        text-decoration: underline;
    }

    /* Contact Cards */
    .faq-contact-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        max-width: 760px;
        margin: 40px auto 0;
    }

    .faq-contact-card {
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 24px;
        padding: 36px 24px;
        text-align: center;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        text-decoration: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        box-shadow: 0 10px 30px rgba(11, 19, 48, 0.02);
    }

    .faq-contact-card:hover {
        transform: translateY(-4px);
        border-color: rgba(83, 122, 122, 0.2);
        box-shadow: 0 20px 48px rgba(11, 19, 48, 0.06);
        background: rgba(255, 255, 255, 0.75);
    }

    .faq-contact-card .icon {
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

    .faq-contact-card:hover .icon {
        background: var(--navy);
        border-color: var(--navy);
        color: var(--white);
    }
    .faq-contact-card .icon svg { width: 22px; height: 22px; color: currentColor; stroke-width: 1.5; }
    .faq-contact-card h4 { font-size: 15px; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
    .faq-contact-card p { font-size: 12px; color: var(--gray-400); margin-bottom: 20px; }

    @media (max-width: 768px) {
        .faq-contact-grid { grid-template-columns: 1fr; max-width: 360px; }
    }
</style>
@endpush

<!-- Hero -->
<div class="faq-hero-wrap">
    <div class="page-hero">
        <div class="page-hero-eyebrow">Pusat Bantuan</div>
        <h1>Pertanyaan Umum (FAQ)</h1>
        <p>Temukan jawaban untuk pertanyaan Anda tentang layanan, harga, pembayaran, dan keamanan dokumen.</p>
    </div>
</div>

<div x-data="{
    query: '',
    activeCategory: 'all',
    matches(category, textContent) {
        const q = this.query.toLowerCase().trim();
        const matchesQuery = q === '' || textContent.toLowerCase().includes(q);
        const matchesCat = this.activeCategory === 'all' || category === this.activeCategory;
        return matchesQuery && matchesCat;
    },
    groupVisible(category) {
        const q = this.query.toLowerCase().trim();
        const matchesCat = this.activeCategory === 'all' || category === this.activeCategory;
        if (!matchesCat) return false;
        if (q === '') return true;
        
        // Count items matching query in this specific group
        const groupEl = $refs[category + 'Group'];
        if (!groupEl) return false;
        return Array.from(groupEl.querySelectorAll('.faq-item')).some(item => {
            return item.textContent.toLowerCase().includes(q);
        });
    },
    anyVisible() {
        const q = this.query.toLowerCase().trim();
        if (this.activeCategory !== 'all') {
            return this.groupVisible(this.activeCategory);
        }
        if (q === '') return true;
        return Array.from($refs.faqWrapper.querySelectorAll('.faq-item')).some(item => {
            return item.textContent.toLowerCase().includes(q);
        });
    }
}" x-ref="faqWrapper">
    <!-- Search Bar -->
    <div class="faq-search">
        <input type="text" placeholder="Cari pertanyaan..." x-model="query">
        <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd"/></svg>
    </div>

    <!-- FAQ Category Filters -->
    <div class="faq-categories">
        <button class="faq-cat-pill" :class="activeCategory === 'all' ? 'active' : ''" @click="activeCategory = 'all'">
            Semua
        </button>
        <button class="faq-cat-pill" :class="activeCategory === 'umum' ? 'active' : ''" @click="activeCategory = 'umum'">
            Umum
        </button>
        <button class="faq-cat-pill" :class="activeCategory === 'layanan' ? 'active' : ''" @click="activeCategory = 'layanan'">
            Layanan
        </button>
        <button class="faq-cat-pill" :class="activeCategory === 'harga' ? 'active' : ''" @click="activeCategory = 'harga'">
            Harga & Pembayaran
        </button>
        <button class="faq-cat-pill" :class="activeCategory === 'keamanan' ? 'active' : ''" @click="activeCategory = 'keamanan'">
            Keamanan & Privasi
        </button>
    </div>

    <!-- FAQ Accordions Content -->
    <section class="pub-section" style="padding-top:0;">
        <!-- Group: Umum -->
        <div class="faq-group" x-ref="umumGroup" x-show="groupVisible('umum')">
            <div class="faq-group-title">Umum</div>
            
            <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''" x-show="matches('umum', $el.textContent)">
                <button class="faq-question" @click="open = !open">
                    <span>Apa itu Juri Lingua Academica?</span>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </button>
                <div class="faq-answer">
                    <p>Juri Lingua Academica adalah platform penyuntingan akademik berbasis web yang dirancang khusus untuk membantu dosen, peneliti, dan mahasiswa Indonesia meningkatkan kualitas naskah ilmiah mereka. Kami menyediakan layanan English Editing, Similarity Check, AI Humanization, dan Publication Assistance.</p>
                </div>
            </div>

            <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''" x-show="matches('umum', $el.textContent)">
                <button class="faq-question" @click="open = !open">
                    <span>Siapa yang menggunakan layanan ini?</span>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </button>
                <div class="faq-answer">
                    <p>Klien kami terdiri dari dosen, peneliti, mahasiswa S2 dan S3, serta institusi pendidikan dari berbagai universitas di Indonesia yang ingin mempublikasikan karya ilmiah mereka di jurnal bereputasi internasional (Scopus, WoS, SINTA).</p>
                </div>
            </div>

            <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''" x-show="matches('umum', $el.textContent)">
                <button class="faq-question" @click="open = !open">
                    <span>Apakah naskah saya aman?</span>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </button>
                <div class="faq-answer">
                    <p>Sangat aman! Setiap dokumen yang diunggah dienkripsi dengan standar AES-256-CBC sebelum disimpan di server. Hanya Anda dan editor yang ditugaskan yang dapat mengakses naskah Anda. Kami juga menyediakan Sertifikat Keaslian dengan QR Code yang dapat diverifikasi publik.</p>
                </div>
            </div>

            <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''" x-show="matches('umum', $el.textContent)">
                <button class="faq-question" @click="open = !open">
                    <span>Berapa lama proses pengerjaan?</span>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </button>
                <div class="faq-answer">
                    <p>Tergantung paket durasi yang dipilih: Standar (2–3 minggu), Cepat (1–2 minggu), atau Super Cepat (&lt; 1 minggu). Anda dapat melihat estimasi tanggal selesai secara real-time di dashboard setelah pemesanan. Lihat detail di <a href="{{ route('harga') }}">halaman harga</a>.</p>
                </div>
            </div>
        </div>

        <!-- Group: Layanan -->
        <div class="faq-group" x-ref="layananGroup" x-show="groupVisible('layanan')">
            <div class="faq-group-title">Layanan</div>
            
            <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''" x-show="matches('layanan', $el.textContent)">
                <button class="faq-question" @click="open = !open">
                    <span>Apa saja layanan yang tersedia?</span>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </button>
                <div class="faq-answer">
                    <p>Kami menyediakan 4 layanan utama: <strong>English Editing</strong> (penyuntingan bahasa Inggris), <strong>Similarity Check</strong> (parafrase profesional untuk turunkan plagiarisme), <strong>AI Humanization</strong> (bypass detektor AI), dan <strong>Publication Assistance</strong> (bantuan end-to-end publikasi jurnal).</p>
                </div>
            </div>

            <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''" x-show="matches('layanan', $el.textContent)">
                <button class="faq-question" @click="open = !open">
                    <span>Apakah editor kalian native speaker?</span>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </button>
                <div class="faq-answer">
                    <p>Editor kami adalah profesional bersertifikat yang berpengalaman menyunting naskah untuk publikasi di jurnal bereputasi internasional. Mereka memiliki pemahaman mendalam tentang academic writing style dan standar jurnal Scopus/WoS.</p>
                </div>
            </div>

            <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''" x-show="matches('layanan', $el.textContent)">
                <button class="faq-question" @click="open = !open">
                    <span>Apakah AI Humanization 100% lolos detektor AI?</span>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </button>
                <div class="faq-answer">
                    <p>Proses humanization kami dilakukan secara manual oleh editor profesional (bukan software otomatis), sehingga memiliki tingkat keberhasilan yang sangat tinggi. Namun, perlu diingat bahwa detektor AI terus berkembang. Kami merekomendasikan penggunaan layanan ini secara bijak dan etis.</p>
                </div>
            </div>
        </div>

        <!-- Group: Harga & Pembayaran -->
        <div class="faq-group" x-ref="hargaGroup" x-show="groupVisible('harga')">
            <div class="faq-group-title">Harga & Pembayaran</div>
            
            <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''" x-show="matches('harga', $el.textContent)">
                <button class="faq-question" @click="open = !open">
                    <span>Bagaimana cara menghitung biaya?</span>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </button>
                <div class="faq-answer">
                    <p>Harga dihitung berdasarkan jumlah kata × tarif per kata sesuai layanan dan durasi yang Anda pilih. Sistem kami menghitung jumlah kata otomatis saat Anda mengunggah file .docx. Gunakan <a href="{{ route('harga') }}">kalkulator harga</a> kami untuk estimasi instan.</p>
                </div>
            </div>

            <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''" x-show="matches('harga', $el.textContent)">
                <button class="faq-question" @click="open = !open">
                    <span>Apakah bisa bayar pakai dana hibah kampus?</span>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </button>
                <div class="faq-answer">
                    <p>Ya! Pilih opsi "Ajukan Penawaran" saat checkout. Kami akan menerbitkan Surat Penawaran Resmi dan Faktur Proforma dalam PDF berstempel digital yang bisa Anda lampirkan ke proposal pencairan dana hibah.</p>
                </div>
            </div>

            <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''" x-show="matches('harga', $el.textContent)">
                <button class="faq-question" @click="open = !open">
                    <span>Metode pembayaran apa yang diterima?</span>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </button>
                <div class="faq-answer">
                    <p>Kami menerima transfer bank (BCA, Mandiri, BNI, BRI), Virtual Account, QRIS, e-wallet, dan Purchase Order (PO) untuk institusi.</p>
                </div>
            </div>
        </div>

        <!-- Group: Keamanan & Privasi -->
        <div class="faq-group" x-ref="keamananGroup" x-show="groupVisible('keamanan')">
            <div class="faq-group-title">Keamanan & Privasi</div>
            
            <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''" x-show="matches('keamanan', $el.textContent)">
                <button class="faq-question" @click="open = !open">
                    <span>Bagaimana dokumen saya dilindungi?</span>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </button>
                <div class="faq-answer">
                    <p>Setiap file dienkripsi dengan standar AES-256-CBC sebelum disimpan di server. File disimpan di vault terenkripsi dengan nama file yang di-hash sehingga tidak bisa diidentifikasi dari nama file asli. Hanya pengguna yang berwenang yang dapat mendekripsi dan mengunduh dokumen.</p>
                </div>
            </div>

            <div class="faq-item" x-data="{ open: false }" :class="open ? 'open' : ''" x-show="matches('keamanan', $el.textContent)">
                <button class="faq-question" @click="open = !open">
                    <span>Apa itu Sertifikat Keaslian?</span>
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </button>
                <div class="faq-answer">
                    <p>Sertifikat Keaslian adalah dokumen PDF resmi yang membuktikan bahwa naskah Anda telah disunting oleh editor profesional Juri Lingua. Sertifikat ini dilengkapi QR Code yang bisa di-scan oleh siapa saja (misalnya reviewer jurnal) untuk memverifikasi keasliannya secara publik.</p>
                </div>
            </div>
        </div>

        <!-- Empty State Placeholder -->
        <div class="faq-empty-state" x-show="!anyVisible()" style="display: none; text-align: center; padding: 48px 24px; background: rgba(255,255,255,0.45); border-radius: 24px; border: 1px dashed rgba(0,0,0,0.06); max-width: 600px; margin: 0 auto;">
            <div style="font-size: 32px; margin-bottom: 12px; color: var(--gray-400);">🔍</div>
            <h3 style="font-size: 16px; font-weight: 700; color: var(--navy); margin-bottom: 6px;">Pertanyaan tidak ditemukan</h3>
            <p style="font-size: 13px; color: var(--gray-500); max-width: 320px; margin: 0 auto;">Maaf, kami tidak dapat menemukan jawaban untuk kata kunci tersebut. Coba gunakan kata kunci lainnya.</p>
        </div>
    </section>
</div>

<!-- Still Have Questions? -->
<section class="pub-section-alt">
    <div class="pub-section">
        <div class="section-header">
            <h2 class="section-title">Masih Ada Pertanyaan?</h2>
            <p class="section-desc">Tim kami siap membantu Anda melalui berbagai channel.</p>
        </div>

        <div class="faq-contact-grid">
            <a href="https://wa.me/6281234567890" target="_blank" class="faq-contact-card">
                <div class="icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <h4>WhatsApp</h4>
                <p>Respon &lt; 1 jam</p>
                <span class="btn-primary" style="font-size:13px;padding:10px 20px;border-radius:12px;">Chat Sekarang</span>
            </a>
            <a href="mailto:hello@jurilingua.id" class="faq-contact-card">
                <div class="icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h4>Email</h4>
                <p>Respon &lt; 2 jam</p>
                <span class="btn-secondary" style="font-size:13px;padding:10px 20px;border-radius:12px;">Kirim Email</span>
            </a>
            <a href="{{ route('konsultasi') }}" class="faq-contact-card">
                <div class="icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h4>Konsultasi Gratis</h4>
                <p>Analisis naskah gratis</p>
                <span class="btn-secondary" style="font-size:13px;padding:10px 20px;border-radius:12px;">Ajukan Konsultasi</span>
            </a>
        </div>
    </div>
</section>

</x-public-layout>
