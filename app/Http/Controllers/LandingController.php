<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Display the landing page (Homepage).
     */
    public function index()
    {
        return view('landing');
    }

    /**
     * Display service detail page.
     */
    public function service(string $slug)
    {
        $validServices = [
            'proofreading',
            'english-editing',
            'similarity-check',
            'ai-humanization',
            'publication-assistance',
        ];

        if (!in_array($slug, $validServices)) {
            abort(404);
        }

        return view('layanan.' . $slug);
    }

    /**
     * Display pricing page.
     */
    public function pricing()
    {
        $pricing = config('pricing');
        return view('harga', compact('pricing'));
    }

    /**
     * Display about page.
     */
    public function about()
    {
        return view('tentang');
    }

    /**
     * Display contact page.
     */
    public function contact()
    {
        return view('kontak');
    }

    /**
     * Handle contact form submission.
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        // For now, store as a flash message. In production, this would
        // send an email via Laravel Mail or store to a contacts table.
        return back()->with('success', 'Pesan Anda telah terkirim! Tim kami akan merespons dalam waktu kurang dari 2 jam pada hari kerja.');
    }

    /**
     * Display FAQ page.
     */
    public function faq()
    {
        return view('faq');
    }

    /**
     * Display free consultation page.
     */
    public function consultation()
    {
        return view('konsultasi');
    }

    /**
     * Handle consultation form submission.
     */
    public function submitConsultation(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'status' => 'required|string|max:50',
            'services' => 'nullable|array',
            'services.*' => 'string',
            'message' => 'required|string|max:5000',
            'preference' => 'required|string|max:50',
        ]);

        return back()->with('success', 'Permintaan konsultasi Anda telah diterima! Tim kami akan menghubungi Anda melalui ' . ($validated['preference'] === 'whatsapp' ? 'WhatsApp' : ($validated['preference'] === 'video' ? 'link Zoom' : 'email')) . ' dalam waktu kurang dari 2 jam.');
    }

    /**
     * Display blog list page.
     */
    public function blog()
    {
        $posts = $this->getBlogPosts();
        return view('blog.index', compact('posts'));
    }

    /**
     * Display blog detail page.
     */
    public function blogDetail(string $slug)
    {
        $posts = $this->getBlogPosts();
        $post = collect($posts)->firstWhere('slug', $slug);

        if (!$post) {
            abort(404);
        }

        return view('blog.show', compact('post'));
    }

    /**
     * Display Privacy Policy page.
     */
    public function privacyPolicy()
    {
        return view('kebijakan-privasi');
    }

    /**
     * Display Terms of Service page.
     */
    public function termsOfService()
    {
        return view('ketentuan-layanan');
    }

    /**
     * Get list of dummy blog posts for SEO & marketing.
     */
    private function getBlogPosts()
    {
        return [
            [
                'slug' => 'cara-menurunkan-similarity-turnitin',
                'title' => 'Cara Menurunkan Similarity Index Turnitin di Bawah 15%',
                'excerpt' => 'Panduan taktis bagi peneliti dan mahasiswa pascasarjana untuk mendeteksi paragraf bermasalah dan melakukan parafrase manual berkualitas tinggi guna menghindari desk rejection.',
                'category' => 'Similarity',
                'date' => '12 Juni 2026',
                'author' => 'Dr. Ahmad Fauzi',
                'icon' => '🔍',
                'content' => '<h2>Langkah Menurunkan Kesamaan Teks Tanpa Mengurangi Substansi Ilmiah</h2><p>Turnitin adalah salah satu parameter penting yang digunakan oleh jurnal terakreditasi SINTA maupun bereputasi internasional (Scopus/WoS) untuk melakukan screening awal terhadap orisinalitas naskah. Skor similarity index yang melebihi 20-25% biasanya akan langsung ditolak pada tahap screening awal (desk rejection).</p><h2>1. Pahami Sumber Kesamaan (Similarity Source)</h2><p>Hal pertama yang harus dilakukan adalah melihat detail dari laporan similarity Turnitin. Laporan ini menandai teks yang identik dengan sumber lain. Perhatikan sumbernya: apakah itu berasal dari jurnal lain, repository universitas, atau artikel website umum?</p><blockquote>"Gunakan parafrase substantif dengan mengubah struktur kalimat secara menyeluruh, bukan sekadar mengganti kata per kata menggunakan sinonim otomatis."</blockquote><h2>2. Lakukan Parafrase Manual Secara Profesional</h2><p>Banyak penulis terjebak menggunakan software pemutar kata otomatis (spin-bot). Sayangnya, jurnal bereputasi tinggi memiliki sistem penyunting yang jeli yang dapat mendeteksi gaya bahasa aneh hasil spin-bot. Teknik terbaik adalah:</p><ul><li>Ubah kalimat aktif menjadi kalimat pasif (atau sebaliknya).</li><li>Pecah kalimat panjang menjadi beberapa kalimat pendek yang lebih padat.</li><li>Gunakan struktur leksikal yang berbeda untuk menyampaikan kesimpulan yang sama.</li></ul><h2>3. Kutip dengan Benar (Proper Citation)</h2><p>Pastikan Anda selalu menyertakan rujukan yang kredibel untuk setiap kalimat kutipan langsung maupun tidak langsung. Penggunaan format sitasi yang terstandar (seperti APA, IEEE, atau Harvard) akan memastikan referensi Anda tidak terhitung sebagai plagiarisme.</p>'
            ],
            [
                'slug' => 'alasan-paper-di-desk-reject',
                'title' => '5 Alasan Paper Anda Di-Desk Reject dan Cara Mengatasinya',
                'excerpt' => 'Mengapa banyak naskah akademisi langsung ditolak oleh editor jurnal sebelum masuk ke tahap peer review? Berikut adalah analisis faktor penyebab terbesar dan solusinya.',
                'category' => 'Publikasi',
                'date' => '10 Juni 2026',
                'author' => 'Prof. Hermawan',
                'icon' => '📄',
                'content' => '<h2>Faktor Penyebab Utama Penolakan Cepat oleh Editor Jurnal</h2><p>Desk rejection adalah salah satu pengalaman paling mengecewakan bagi seorang peneliti. Draf yang dikerjakan berbulan-bulan dikembalikan hanya dalam waktu 24 jam dengan email penolakan standar dari editor. Mari pelajari penyebab utamanya:</p><h2>1. Kualitas Bahasa Inggris yang Lemah (Poor English Quality)</h2><p>Ini adalah penyebab nomor satu bagi penulis non-native. Editor jurnal tidak memiliki waktu untuk memperbaiki grammar atau ejaan Anda. Solusinya adalah selalu melakukan proofreading profesional oleh penyunting akademis bersertifikat sebelum naskah dikirim.</p><h2>2. Cakupan Riset Tidak Sesuai (Out of Scope)</h2><p>Setiap jurnal memiliki "Aims and Scope" yang spesifik. Kirimkan manuskrip Anda ke jurnal yang benar-benar relevan dengan fokus riset Anda. Baca edisi-edisi terbaru jurnal tersebut untuk memahami jenis paper yang sering mereka terima.</p><h2>3. Format Tidak Sesuai Petunjuk Penulisan (Author Guidelines)</h2><p>Kegagalan dalam mengikuti petunjuk teknis penulisan (seperti format referensi, layout tabel, dan batas kata) menunjukkan ketidakseriusan penulis. Pastikan Anda melakukan formatting secara teliti.</p>'
            ],
            [
                'slug' => 'apakah-tulisan-ai-bisa-terdeteksi-turnitin',
                'title' => 'Apakah Tulisan AI Bisa Terdeteksi Turnitin? Ini Faktanya',
                'excerpt' => 'Bagaimana detektor AI Turnitin bekerja menyaring draf tulisan yang dihasilkan ChatGPT? Simak analisis detail mekanisme deteksi dan cara memanusiakan naskah ilmiah.',
                'category' => 'AI & Teknologi',
                'date' => '08 Juni 2026',
                'author' => 'Dr. Rina Kartika',
                'icon' => '🤖',
                'content' => '<h2>Mekanisme Kerja Detektor AI pada Turnitin</h2><p>Penggunaan Generative AI seperti ChatGPT untuk menulis draf naskah riset semakin marak. Namun, kini Turnitin telah meluncurkan fitur deteksi tulisan AI dengan klaim tingkat akurasi tinggi. Bagaimana sistem ini bekerja?</p><h2>1. Deteksi Pola Kalimat (Perplexity & Burstiness)</h2><p>AI cenderung menulis dengan pola kalimat yang sangat seragam dan konsisten (perplexity rendah) serta variasi panjang kalimat yang minim (burstiness rendah). Sebaliknya, manusia menulis dengan ritme yang dinamis dan pilihan kosakata yang tidak terduga.</p><h2>2. Cara Menghindari Deteksi AI Negatif</h2><p>Jika Anda menggunakan AI untuk mengumpulkan ide atau menerjemahkan draf awal, Anda wajib melakukan proses penulisan ulang manual (humanization). Mengubah struktur leksikal secara manual akan memecah keseragaman pola AI sehingga draf Anda lolos uji deteksi AI dan terasa alamiah bagi pembaca manusia.</p>'
            ]
        ];
    }
}
