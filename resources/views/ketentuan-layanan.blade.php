<x-public-layout
    :pageTitle="'Ketentuan Layanan'"
    :metaDescription="'Ketentuan Layanan Juri Lingua Academica — Ketentuan penggunaan platform jasa editing, proofreading, parafrase, dan penerbitan sertifikat akademik.'"
    :breadcrumbs="[['label' => 'Ketentuan Layanan', 'url' => route('ketentuan-layanan')]]"
>

@push('styles')
<style>
    .terms-hero-wrap {
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 80% 20%, rgba(83, 122, 122, 0.06) 0%, transparent 40%),
                    radial-gradient(circle at 10% 80%, rgba(11, 19, 48, 0.04) 0%, transparent 45%);
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        padding: 40px 0 20px;
    }

    .terms-content-wrap {
        max-width: 800px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.8);
        border-radius: 24px;
        padding: 48px;
        box-shadow: 0 20px 48px rgba(11, 19, 48, 0.04);
        margin-top: -32px;
        position: relative;
        z-index: 10;
    }

    .terms-body h2 {
        font-size: 20px;
        color: var(--navy);
        margin: 32px 0 16px;
        font-weight: 700;
        border-bottom: 1px solid var(--gray-100);
        padding-bottom: 8px;
    }

    .terms-body p {
        font-size: 14.5px;
        line-height: 1.8;
        color: var(--gray-600);
        margin-bottom: 16px;
    }

    .terms-body ul {
        list-style-type: none;
        padding-left: 0;
        margin-bottom: 20px;
    }

    .terms-body ul li {
        position: relative;
        padding-left: 24px;
        font-size: 14px;
        line-height: 1.7;
        color: var(--gray-600);
        margin-bottom: 10px;
    }

    .terms-body ul li::before {
        content: "✓";
        color: var(--teal);
        font-weight: bold;
        position: absolute;
        left: 8px;
        top: -1px;
    }

    .terms-last-update {
        font-size: 13px;
        color: var(--gray-400);
        margin-bottom: 24px;
        font-style: italic;
    }
</style>
@endpush

<div class="terms-hero-wrap">
    <div class="page-hero" style="padding-bottom: 80px;">
        <div class="page-hero-eyebrow">Legalitas</div>
        <h1>Ketentuan Layanan</h1>
        <p>Aturan main, hak, tanggung jawab, dan kesepakatan hukum antara Anda sebagai pengguna jasa dan Juri Lingua.</p>
    </div>
</div>

<section class="pub-section" style="padding-top: 0;">
    <div class="terms-content-wrap">
        <div class="terms-last-update">Terakhir Diperbarui: 15 Juni 2026</div>
        
        <div class="terms-body">
            <p>Selamat datang di Juri Lingua Academica. Dengan menggunakan platform ini, baik sebagai tamu maupun sebagai pengguna terdaftar, Anda dianggap setuju untuk mematuhi dan terikat oleh Ketentuan Layanan berikut ini. Harap membacanya secara cermat sebelum melakukan pemesanan.</p>

            <h2>1. Definisi Layanan</h2>
            <p>Juri Lingua menyediakan jasa akademik berupa:</p>
            <ul>
                <li><strong>English Editing:</strong> Penyuntingan bahasa Inggris manuskrip ilmiah untuk menyelaraskan ejaan, tata bahasa, dan gaya akademis.</li>
                <li><strong>Similarity Check & Paraphrasing:</strong> Pemeriksaan kesamaan teks serta penulisan ulang manual oleh editor untuk menurunkan skor similarity Turnitin.</li>
                <li><strong>AI Humanization:</strong> Pengubahan struktur kalimat secara manual agar teks tidak terdeteksi oleh Turnitin AI / detektor AI lainnya tanpa merusak substansi naskah.</li>
                <li><strong>Sertifikat Keaslian:</strong> Penerbitan sertifikat resmi yang membuktikan bahwa manuskrip telah diperiksa oleh editor profesional bersertifikat.</li>
            </ul>

            <h2>2. Kewajiban & Tanggung Jawab Pengguna</h2>
            <p>Sebagai pengguna, Anda menyatakan dan menjamin bahwa:</p>
            <ul>
                <li>Dokumen yang diunggah adalah karya asli Anda sendiri, atau Anda memiliki izin resmi untuk mengirimkannya. Dokumen tidak melanggar hak kekayaan intelektual pihak ketiga.</li>
                <li>Anda tidak menyalahgunakan platform ini untuk melakukan plagiarisme berat atau aktivitas penipuan akademik.</li>
                <li>Informasi pribadi yang Anda daftarkan (termasuk afiliasi universitas untuk Surat Penawaran resmi) adalah benar dan valid.</li>
            </ul>

            <h2>3. Alur Pembayaran & Pembatalan</h2>
            <p>Aturan pembayaran diatur sebagai berikut:</p>
            <ul>
                <li>Proses pengerjaan dokumen baru akan dimulai setelah pembayaran diverifikasi oleh Admin Juri Lingua, atau setelah Surat Penawaran/MoU disetujui (khusus skema penagihan dana hibah institusi).</li>
                <li>Pesanan yang sudah mulai dikerjakan (status: In Progress atau Quality Review) tidak dapat dibatalkan atau dikembalikan dananya (*non-refundable*).</li>
                <li>Bila pembatalan dilakukan saat status order masih *pending_payment* atau *finding_editor*, dana dapat dikembalikan penuh setelah dikurangi biaya operasional administrasi.</li>
            </ul>

            <h2>4. Garansi & Klaim Pengeditan Ulang (Re-editing)</h2>
            <p>Kami menjamin hasil kerja kami dengan ketentuan garansi berikut:</p>
            <ul>
                <li>Kami berkomitmen memberikan kualitas penyuntingan terbaik. Jika manuskrip Anda ditolak oleh jurnal internasional semata-mata karena kendala kualitas bahasa Inggris (poor English), kami akan melakukan pengeditan ulang secara gratis.</li>
                <li>Klaim re-editing gratis harus diajukan dalam waktu maksimal 30 hari sejak naskah selesai diserahkan ke klien dengan melampirkan bukti penolakan (*rejection letter*) beserta komentar editor jurnal secara tertulis.</li>
                <li>Garansi tidak berlaku jika Anda melakukan perubahan besar/modifikasi teks secara mandiri pada manuskrip pasca-serah terima hasil suntingan Juri Lingua.</li>
            </ul>

            <h2>5. Batasan Tanggung Jawab</h2>
            <p>Juri Lingua berfokus membantu menyempurnakan kualitas presentasi bahasa dan format manuskrip. Kami tidak menjamin kelolosan publikasi naskah di jurnal Scopus, WoS, maupun SINTA karena keputusan akhir penerimaan paper sepenuhnya berada di tangan dewan editor dan peer-reviewer jurnal yang bersangkutan.</p>

            <h2>6. Perubahan Ketentuan Layanan</h2>
            <p>Juri Lingua berhak memperbarui Ketentuan Layanan ini sewaktu-waktu. Perubahan akan berlaku segera setelah dipublikasikan pada halaman ini.</p>
        </div>
    </div>
</section>
</x-public-layout>
