<x-public-layout
    :pageTitle="'Kebijakan Privasi'"
    :metaDescription="'Kebijakan Privasi Juri Lingua Academica — Perlindungan kerahasiaan naskah ilmiah dan data pribadi akademisi.'"
    :breadcrumbs="[['label' => 'Kebijakan Privasi', 'url' => route('kebijakan-privasi')]]"
>

@push('styles')
<style>
    .privacy-hero-wrap {
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 80% 20%, rgba(83, 122, 122, 0.06) 0%, transparent 40%),
                    radial-gradient(circle at 10% 80%, rgba(11, 19, 48, 0.04) 0%, transparent 45%);
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        padding: 40px 0 20px;
    }

    .privacy-content-wrap {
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

    .privacy-body h2 {
        font-size: 20px;
        color: var(--navy);
        margin: 32px 0 16px;
        font-weight: 700;
        border-bottom: 1px solid var(--gray-100);
        padding-bottom: 8px;
    }

    .privacy-body p {
        font-size: 14.5px;
        line-height: 1.8;
        color: var(--gray-600);
        margin-bottom: 16px;
    }

    .privacy-body ul {
        list-style-type: none;
        padding-left: 0;
        margin-bottom: 20px;
    }

    .privacy-body ul li {
        position: relative;
        padding-left: 24px;
        font-size: 14px;
        line-height: 1.7;
        color: var(--gray-600);
        margin-bottom: 10px;
    }

    .privacy-body ul li::before {
        content: "•";
        color: var(--teal);
        font-size: 18px;
        position: absolute;
        left: 8px;
        top: -1px;
    }

    .privacy-last-update {
        font-size: 13px;
        color: var(--gray-400);
        margin-bottom: 24px;
        font-style: italic;
    }
</style>
@endpush

<div class="privacy-hero-wrap">
    <div class="page-hero" style="padding-bottom: 80px;">
        <div class="page-hero-eyebrow">Legalitas</div>
        <h1>Kebijakan Privasi</h1>
        <p>Bagaimana Juri Lingua melindungi kerahasiaan naskah ilmiah, kekayaan intelektual, dan informasi pribadi Anda.</p>
    </div>
</div>

<section class="pub-section" style="padding-top: 0;">
    <div class="privacy-content-wrap">
        <div class="privacy-last-update">Terakhir Diperbarui: 15 Juni 2026</div>
        
        <div class="privacy-body">
            <p>Di Juri Lingua Academica, kami sangat menyadari bahwa naskah akademik, draf riset, dan data pribadi Anda merupakan aset intelektual berharga yang sangat rahasia. Kebijakan Privasi ini menjelaskan komitmen kami dalam mengumpulkan, mengelola, menyimpannya, serta melindungi dokumen Anda dari akses yang tidak sah.</p>

            <h2>1. Kerahasiaan Manuskrip & Kekayaan Intelektual</h2>
            <p>Kami menjamin keamanan naskah Anda dengan standar perlindungan data tertinggi:</p>
            <ul>
                <li><strong>Kepemilikan Penuh:</strong> Anda tetap memegang 100% hak kekayaan intelektual atas seluruh naskah yang dikirim ke Juri Lingua. Kami tidak memiliki klaim apa pun atas ide, hasil riset, maupun teks dokumen Anda.</li>
                <li><strong>Non-Disclosure Agreement (NDA):</strong> Seluruh editor kami diikat oleh perjanjian kerahasiaan hukum yang ketat. Naskah Anda tidak akan dibagikan, dipublikasikan, atau dibahas di luar tim penyuntingan resmi yang ditunjuk.</li>
                <li><strong>Enkripsi Dokumen:</strong> Seluruh dokumen yang Anda unggah melalui formulir pemesanan dikodekan menggunakan protokol enkripsi AES-256 saat transit dan penyimpanan.</li>
            </ul>

            <h2>2. Informasi yang Kami Kumpulkan</h2>
            <p>Untuk melayani proses pesanan dan kebutuhan birokrasi institusi Anda, kami mengumpulkan data-data berikut:</p>
            <ul>
                <li><strong>Data Profil:</strong> Nama lengkap, alamat email, nomor telepon/WhatsApp, universitas afiliasi, serta fakultas.</li>
                <li><strong>Dokumen Pesanan:</strong> File dokumen naskah (.docx), bukti transaksi pembayaran, serta catatan penyuntingan tambahan.</li>
                <li><strong>Data Transaksi:</strong> Rincian paket layanan yang dipilih, jumlah kata, riwayat penawaran (quotation), serta status pembayaran.</li>
            </ul>

            <h2>3. Penggunaan Informasi</h2>
            <p>Data yang dikumpulkan hanya digunakan untuk keperluan layanan operasional Juri Lingua:</p>
            <ul>
                <li>Memproses pesanan pengeditan, parafrase, penerbitan sertifikat keaslian, dan surat penawaran resmi.</li>
                <li>Mengirim notifikasi progres naskah via email dan WhatsApp.</li>
                <li>Memverifikasi keabsahan pembayaran manual maupun gateway.</li>
                <li>Meningkatkan kualitas antarmuka pengguna platform kami.</li>
            </ul>

            <h2>4. Penyimpanan & Penghapusan Dokumen</h2>
            <p>Kami memiliki kebijakan retensi dokumen yang aman untuk melindungi privasi riset Anda:</p>
            <ul>
                <li>Dokumen naskah asli dan hasil suntingan disimpan di server lokal kami yang aman selama maksimal 90 hari setelah status pesanan selesai (completed) untuk memfasilitasi kebutuhan klaim revisi.</li>
                <li>Setelah 90 hari, file manuskrip akan dihapus secara permanen dari server aktif kami secara otomatis.</li>
                <li>Anda juga dapat mengajukan penghapusan dokumen secara instan kapan saja setelah pesanan selesai dengan menghubungi tim dukungan pelanggan kami.</li>
            </ul>

            <h2>5. Kontak Kami</h2>
            <p>Jika Anda memiliki pertanyaan, kekhawatiran, atau keluhan mengenai perlindungan data pribadi dan naskah riset Anda di Juri Lingua, silakan hubungi tim legal kami melalui:</p>
            <p>Email: <strong>legal@jurilingua.com</strong><br>WhatsApp Support: <strong>+62 812-3456-7890</strong></p>
        </div>
    </div>
</section>
</x-public-layout>
