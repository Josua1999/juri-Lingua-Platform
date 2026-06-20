# Product Blueprint — Juri Lingua Academica

**Versi Dokumen:** 2.0
**Tanggal:** 14 Juni 2026
**Disusun oleh:** Tim Produk Juri Lingua Academica
**Klasifikasi:** Dokumen Internal — Blueprint Pengembangan Produk

---

## Daftar Isi

1. [Visi Produk](#1-visi-produk)
2. [Positioning Produk](#2-positioning-produk)
3. [Unique Value Proposition (UVP)](#3-unique-value-proposition-uvp)
4. [Analisis Kompetitor](#4-analisis-kompetitor)
5. [Analisis Kebutuhan Pengguna](#5-analisis-kebutuhan-pengguna)
6. [User Persona](#6-user-persona)
7. [Customer Journey](#7-customer-journey)
8. [Struktur Layanan](#8-struktur-layanan)
9. [Alur Pemesanan](#9-alur-pemesanan)
10. [Struktur Dashboard](#10-struktur-dashboard)
11. [Fitur MVP](#11-fitur-mvp)
12. [Fitur Jangka Panjang](#12-fitur-jangka-panjang)
13. [Strategi Monetisasi](#13-strategi-monetisasi)
14. [Strategi Akuisisi Pelanggan](#14-strategi-akuisisi-pelanggan)
15. [Sitemap Website](#15-sitemap-website)

---

## 1. Visi Produk

### Pernyataan Visi

> **"Menjadi platform penyuntingan akademik terpercaya #1 di Indonesia yang membantu setiap akademisi — dari mahasiswa S2 hingga profesor — menerbitkan karya ilmiah berkualitas internasional dengan mudah, transparan, dan aman."**

### Misi

1. **Aksesibilitas** — Menjadikan layanan penyuntingan akademik profesional terjangkau bagi seluruh kalangan akademisi Indonesia.
2. **Kualitas** — Memastikan setiap naskah yang melewati Juri Lingua memenuhi standar publikasi jurnal internasional (Scopus, WoS, SINTA).
3. **Transparansi** — Memberikan informasi harga, progres, dan estimasi yang jelas dan real-time kepada klien tanpa biaya tersembunyi.
4. **Keamanan** — Melindungi kerahasiaan intelektual akademisi melalui enkripsi dokumen end-to-end dan kebijakan kerahasiaan yang ketat.
5. **Dukungan Birokrasi** — Memahami kebutuhan administrasi keuangan kampus Indonesia (Surat Penawaran, Proforma Invoice, Kuitansi).

### Tujuan Strategis (3 Tahun)

| Tahun | Target | KPI |
|-------|--------|-----|
| Tahun 1 | Validasi pasar & product-market fit | 500+ pesanan, NPS > 40, 50+ klien aktif |
| Tahun 2 | Pertumbuhan & skala | 3.000+ pesanan, 15+ editor aktif, ekspansi 3 kota |
| Tahun 3 | Pemimpin pasar domestik | 10.000+ pesanan, kemitraan 20+ universitas, fitur AI |

---

## 2. Positioning Produk

### Pernyataan Positioning

> **Untuk** dosen, peneliti, dan mahasiswa pascasarjana Indonesia
> **yang membutuhkan** layanan penyuntingan naskah akademik berkualitas internasional,
> **Juri Lingua Academica adalah** platform penyuntingan akademik all-in-one
> **yang menyediakan** English Editing, Similarity Check, AI Humanization, dan Publication Assistance
> **berbeda dari** Editage, Enago, dan Scribbr
> **karena** Juri Lingua memahami konteks birokrasi keuangan kampus Indonesia (Surat Penawaran, dana hibah), menyediakan harga dalam Rupiah tanpa fluktuasi kurs, dan menawarkan komunikasi langsung dalam bahasa Indonesia dengan editor bersertifikat.

### Peta Positioning

```
                    HARGA TERJANGKAU
                          ↑
                          |
         Scribbr          |       ★ JURI LINGUA
       (Belanda)          |       (Indonesia)
                          |
    ←—————————————————————+—————————————————————→
    LAYANAN TERBATAS      |       LAYANAN LENGKAP
                          |
         Freelancer       |       Editage / Enago
         Lokal            |       (Global)
                          |
                    HARGA PREMIUM
```

### Diferensiasi Utama

| Dimensi | Kompetitor Global | Juri Lingua |
|---------|-------------------|-------------|
| Bahasa Komunikasi | Inggris | Indonesia & Inggris |
| Mata Uang | USD (fluktuatif) | IDR (stabil) |
| Administrasi Kampus | Tidak tersedia | Surat Penawaran, Proforma Invoice, Kuitansi |
| Pemahaman Konteks | Umum/global | Spesifik akademisi Indonesia |
| Turnaround | 3–10 hari kerja | 3 paket: Standar (2–3 minggu), Cepat (1–2 minggu), Super Cepat (<1 minggu) |
| Sertifikat | Editing Certificate | Sertifikat Keaslian + QR Code Verifikasi |
| Pembayaran | Kartu Kredit / PayPal | Transfer Bank, QRIS, Midtrans (sesuai kebiasaan Indonesia) |

---

## 3. Unique Value Proposition (UVP)

### Tagline Utama

> **"Dari Manuskrip ke Publikasi — Lebih Cepat, Lebih Percaya Diri."**

### 5 Pilar UVP

#### 🏛️ Pilar 1: Paham Birokrasi Kampus Indonesia
- Surat Penawaran Resmi bertandatangan & berstempel digital untuk pencairan dana hibah/DIPA.
- Proforma Invoice dan Kuitansi resmi sesuai format bendahara kampus.
- Nomor surat otomatis sesuai standar kesekretariatan.

#### 💰 Pilar 2: Harga Transparan dalam Rupiah
- Harga per kata dalam IDR — tidak terpengaruh fluktuasi kurs USD.
- Kalkulasi otomatis setelah unggah dokumen (word count real-time dalam 2 detik).
- Tidak ada biaya tersembunyi — harga final ditampilkan sebelum bayar.

#### 🔒 Pilar 3: Keamanan Dokumen Mutakhir
- Enkripsi dokumen AES-256 saat transit dan penyimpanan.
- Kebijakan kerahasiaan tertulis — dokumen tidak pernah digunakan untuk kepentingan lain.
- Sertifikat Keaslian dengan QR Code yang bisa diverifikasi publik.

#### 🇮🇩 Pilar 4: Komunikasi Bahasa Indonesia
- Customer service & editor berkomunikasi dalam bahasa Indonesia.
- Dashboard, email notifikasi, dan semua antarmuka dalam bahasa Indonesia.
- Dukungan WhatsApp langsung (bukan chatbot asing).

#### 🎓 Pilar 5: Spesialisasi 4 Layanan Kritis
- **English Editing**: Penyuntingan bahasa Inggris oleh editor bersertifikat.
- **Similarity Check**: Cek plagiasi + parafrase profesional.
- **AI Humanization**: Memanusiakan tulisan AI agar lolos detektor.
- **Publication Assistance**: Pendampingan dari formatting hingga submission.

---

## 4. Analisis Kompetitor

### 4.1 Matriks Perbandingan Kompetitor

| Kriteria | Editage | Enago | Scribbr | Juri Lingua |
|----------|---------|-------|---------|-------------|
| **Negara Asal** | India/Global | India/Global | Belanda | Indonesia |
| **Berdiri Sejak** | 2002 | 2005 | 2012 | 2026 |
| **Bahasa UI** | Inggris (multi-language) | Inggris (multi-language) | Inggris, Belanda | Indonesia, Inggris |
| **Mata Uang** | USD, multi | USD, multi | USD, EUR | IDR |
| **English Editing** | ✅ 4 paket (Digital → Scientific) | ✅ 3 paket (Copy → Scientific) | ✅ 1 paket + add-ons | ✅ 3 paket durasi |
| **Plagiarism Check** | ✅ iThenticate | ✅ iThenticate | ✅ Turnitin | ✅ Turnitin/iThenticate |
| **AI Humanization** | ❌ | ❌ | ✅ (tool gratis) | ✅ (layanan utama) |
| **Publication Support** | ✅ Lengkap (Journal Selection, Formatting, Submission) | ✅ Lengkap | ❌ | ✅ (Fase 2) |
| **Surat Penawaran Kampus** | ❌ | ❌ | ❌ | ✅ |
| **Harga Mulai** | $0.04/kata (Digital) | $0.07/kata (Copy) | $0.02/kata + $25 setup | Rp 200/kata (~$0.012) |
| **Turnaround Tercepat** | < 5 menit (AI Digital) | 24 jam | 24 jam | < 1 minggu |
| **Sertifikat** | ✅ Editing Certificate | ✅ Editing Certificate | ❌ | ✅ Sertifikat + QR Code |
| **Payment Lokal ID** | ❌ | ❌ | ❌ | ✅ (Transfer, QRIS, Midtrans) |
| **Re-editing** | ✅ Gratis 12 bulan (Premium) | ✅ Gratis (Scientific) | ✅ Satisfaction guarantee | ✅ 1x gratis (Super Cepat) |
| **Editor Pool** | 2.000+ global | 3.000+ global | 800+ global | 5–15 lokal (awal) |
| **Rating** | 4.8/5 (212 reviews) | 4.9/5 (3.969 reviews) | 4.6/5 | Baru |

### 4.2 Analisis SWOT Kompetitor

#### Editage
| Strengths | Weaknesses |
|-----------|------------|
| Brand trust 20+ tahun, 500K+ researchers served | Harga premium dalam USD, tidak paham birokrasi ID |
| 4 tier editing + AI Digital Editing | UI kompleks, overwhelming untuk pemula |
| Bundled packs (Platinum, Gold, Silver) | Tidak ada AI Humanization |
| Re-editing gratis 12 bulan | Customer service dalam bahasa Inggris |

#### Enago
| Strengths | Weaknesses |
|-----------|------------|
| ISO-certified, 3.000+ native editors | Harga tertinggi di kategori |
| 1.600+ subject areas | Fokus pasar global, bukan lokal Indonesia |
| After-sales support komprehensif | Tidak ada layanan AI Humanization |
| Kemitraan dengan universitas & publishers | Website berat, loading lambat |

#### Scribbr
| Strengths | Weaknesses |
|-----------|------------|
| Tools gratis (plagiarism, citation, AI humanizer) | Tidak ada publication support |
| Pricing transparan, model pay-per-use | Setup fee $25 per order |
| Happiness guarantee | Fokus mahasiswa, kurang untuk researcher senior |
| Turnitin partnership untuk plagiarism check | Hanya 1 paket editing (tidak ada tier) |

### 4.3 Peluang Juri Lingua (Competitive Gap)

1. **Gap Administrasi** — Tidak ada kompetitor yang menyediakan Surat Penawaran & Proforma Invoice untuk birokrasi kampus Indonesia.
2. **Gap AI Humanization** — Editage dan Enago tidak menawarkan layanan ini; Scribbr hanya punya tool gratis (bukan layanan editing manual oleh manusia).
3. **Gap Pembayaran Lokal** — Semua kompetitor mengharuskan pembayaran USD/EUR via kartu kredit.
4. **Gap Bahasa** — Tidak ada kompetitor dengan UI dan CS penuh bahasa Indonesia.
5. **Gap Harga** — Dengan harga mulai Rp 200/kata (~$0.012), Juri Lingua 3-6x lebih murah dari kompetitor global.

---

## 5. Analisis Kebutuhan Pengguna

### 5.1 Pain Points Utama

| No | Pain Point | Segmen Terpengaruh | Tingkat Urgensi |
|----|-----------|-------------------|-----------------|
| 1 | Bahasa Inggris kurang baik menyebabkan desk rejection | Dosen, Peneliti | 🔴 Kritis |
| 2 | Similarity index terlalu tinggi (>20%) | Mahasiswa S2/S3 | 🔴 Kritis |
| 3 | Tulisan AI terdeteksi oleh Turnitin | Mahasiswa S2/S3, Peneliti muda | 🔴 Kritis |
| 4 | Tidak tahu cara submit ke jurnal Scopus/WoS | Dosen junior, Peneliti | 🟡 Tinggi |
| 5 | Sulit mencairkan dana hibah untuk jasa editing | Dosen | 🟡 Tinggi |
| 6 | Tidak menemukan jasa editing yang bisa dipercaya | Semua segmen | 🟡 Tinggi |
| 7 | Harga jasa editing global terlalu mahal (USD) | Mahasiswa, Dosen | 🟡 Tinggi |
| 8 | Proses pemesanan ribet, harus email bolak-balik | Semua segmen | 🟢 Sedang |
| 9 | Tidak ada progres tracking — harus tanya via email | Semua segmen | 🟢 Sedang |
| 10 | Khawatir keamanan & kerahasiaan naskah | Peneliti senior | 🟢 Sedang |

### 5.2 Kebutuhan Fungsional

| Kebutuhan | Deskripsi | Prioritas |
|-----------|-----------|-----------|
| Unggah dokumen & hitung kata otomatis | Klien unggah .docx, sistem hitung word count dalam 2 detik | P0 |
| Kalkulasi harga real-time | Harga ditampilkan transparan berdasarkan layanan × durasi × kata | P0 |
| Pembayaran online | Transfer bank, QRIS, virtual account via Midtrans | P0 |
| Dashboard tracking | Pantau status order real-time (Menunggu → Editing → Selesai) | P0 |
| Unduh hasil & sertifikat | Download file Track Changes, Clean version, dan Sertifikat | P0 |
| Ajukan Surat Penawaran | Generate PDF Surat Penawaran resmi untuk dana kampus | P1 |
| Notifikasi progres | Email/WhatsApp otomatis saat status berubah | P1 |
| Re-editing request | Ajukan revisi ulang jika tidak puas | P1 |
| Similarity report viewer | Lihat laporan similarity langsung di dashboard | P2 |
| Komunikasi dengan editor | Chat/notes langsung dengan editor yang menangani | P2 |

### 5.3 Kebutuhan Non-Fungsional

| Kebutuhan | Standar |
|-----------|---------|
| Keamanan dokumen | Enkripsi AES-256, HTTPS, akses berbasis role |
| Kecepatan halaman | Time to Interactive < 3 detik |
| Uptime | 99.5% availability |
| Responsif | Desktop, tablet, mobile |
| Skalabilitas | Mendukung 100+ concurrent uploads |

---

## 6. User Persona

### Persona 1: Dr. Rina — Dosen Lektor Kepala

| Atribut | Detail |
|---------|--------|
| **Usia** | 45 tahun |
| **Jabatan** | Lektor Kepala, Fakultas Kedokteran, Universitas Negeri |
| **Latar Belakang** | S3 dari Jepang, sudah 12 publikasi Scopus Q2–Q3 |
| **Tujuan** | Meningkatkan jumlah publikasi Scopus Q1 untuk kenaikan pangkat ke Guru Besar |
| **Pain Points** | (1) Bahasa Inggrisnya cukup baik tapi butuh native-level polishing, (2) Dana hibah penelitian tersedia tapi pencairannya butuh Surat Penawaran resmi dari vendor, (3) Tidak mau ribet dengan proses yang lama |
| **Motivasi** | Kenaikan jabatan akademik membutuhkan minimal 3 publikasi Scopus Q1 tambahan |
| **Perilaku Digital** | Cukup tech-savvy, aktif email & WhatsApp, jarang pakai social media |
| **Budget** | Rp 2–5 juta per paper (dari dana hibah DIPA) |
| **Layanan Dibutuhkan** | English Editing (prioritas), Publication Assistance |
| **Kutipan** | *"Saya butuh penyedia jasa yang bisa memberikan Surat Penawaran resmi supaya saya bisa cairkan dana hibah."* |

### Persona 2: Ahmad — Mahasiswa S3 Teknik

| Atribut | Detail |
|---------|--------|
| **Usia** | 29 tahun |
| **Jabatan** | Mahasiswa S3 Teknik Informatika, PTN |
| **Latar Belakang** | Sedang menulis disertasi, harus publish 2 paper Scopus sebagai syarat lulus |
| **Tujuan** | Mendapatkan 2 publikasi Scopus Q2+ sebelum sidang promosi |
| **Pain Points** | (1) Bahasa Inggris lemah, sering ditolak karena "poor English quality", (2) Similarity index draft awal >35%, (3) Beberapa bagian ditulis dengan bantuan AI — takut terdeteksi, (4) Budget terbatas |
| **Motivasi** | Lulus tepat waktu dan mendapatkan gelar doktor |
| **Perilaku Digital** | Sangat tech-savvy, aktif di grup Telegram akademisi, googling aktif |
| **Budget** | Rp 500rb–1.5 juta per paper (dana pribadi + bantuan beasiswa) |
| **Layanan Dibutuhkan** | English Editing, Similarity Check, AI Humanization |
| **Kutipan** | *"Dosen saya bilang paper saya masih 'terlalu AI'. Saya butuh jasa yang bisa memanusiakan tulisan saya tanpa mengubah substansi."* |

### Persona 3: Prof. Widodo — Ketua Lembaga Penelitian Universitas

| Atribut | Detail |
|---------|--------|
| **Usia** | 55 tahun |
| **Jabatan** | Guru Besar & Ketua LPPM Universitas Swasta |
| **Latar Belakang** | 50+ publikasi, mengawasi 200+ dosen |
| **Tujuan** | Menaikkan peringkat SINTA universitas dengan meningkatkan output publikasi dosen-dosennya |
| **Pain Points** | (1) Sulit menemukan vendor editing yang bisa di-MoU-kan dengan universitas, (2) Butuh harga paket volume untuk banyak dosen, (3) Ingin reporting & tracking terpusat |
| **Motivasi** | KPI universitas dan akreditasi internasional |
| **Perilaku Digital** | Delegasi ke staf administrasi, membutuhkan laporan ringkas |
| **Budget** | Rp 50–200 juta per tahun (anggaran universitas) |
| **Layanan Dibutuhkan** | Semua layanan, paket institusi |
| **Kutipan** | *"Saya butuh satu vendor yang bisa handle semua kebutuhan editing dosen-dosen saya, dengan harga volume dan pelaporan terpusat."* |

### Persona 4: Dian — Mahasiswa S2 Manajemen

| Atribut | Detail |
|---------|--------|
| **Usia** | 24 tahun |
| **Jabatan** | Mahasiswa S2 Magister Manajemen |
| **Latar Belakang** | Baru pertama kali menulis paper untuk jurnal internasional |
| **Tujuan** | Publish 1 paper di jurnal SINTA 2 sebagai syarat kelulusan tesis |
| **Pain Points** | (1) Tidak tahu cara format paper untuk jurnal, (2) Bahasa Inggris sangat lemah, (3) Tidak tahu bedanya SINTA, Scopus, WoS, (4) Budget sangat terbatas |
| **Motivasi** | Syarat kelulusan tesis |
| **Perilaku Digital** | Aktif Instagram, TikTok, dan grup WhatsApp mahasiswa |
| **Budget** | Rp 300rb–800rb (dana pribadi) |
| **Layanan Dibutuhkan** | English Editing (Paket Standar), Similarity Check |
| **Kutipan** | *"Saya bingung harus mulai dari mana. Butuh jasa yang harganya jelas dan prosesnya gampang."* |

---

## 7. Customer Journey

### 7.1 Journey Map — Individual (Persona: Ahmad, Mahasiswa S3)

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                        CUSTOMER JOURNEY MAP                                │
├──────────┬──────────┬───────────┬───────────┬──────────┬─────────┬─────────┤
│ AWARENESS│ CONSIDER │  DECISION │  ONBOARD  │   USE    │ RETAIN  │ ADVOCATE│
├──────────┼──────────┼───────────┼───────────┼──────────┼─────────┼─────────┤
│ Google   │ Bandingkan│ Lihat    │ Daftar    │ Unggah   │ Terima  │ Share   │
│ "jasa    │ harga &  │ testimoni │ akun,     │ naskah,  │ hasil,  │ ke grup │
│ editing  │ fitur    │ & contoh │ verifikasi│ pilih    │ unduh   │ Telegram│
│ jurnal"  │ kompetitor│ hasil   │ email     │ layanan, │ sertifi-│ & rekan │
│          │          │          │           │ bayar    │ kat     │ dosen   │
├──────────┼──────────┼───────────┼───────────┼──────────┼─────────┼─────────┤
│ Touchpt: │ Touchpt: │ Touchpt:  │ Touchpt:  │ Touchpt: │ Touchpt:│ Touchpt:│
│ SEO,     │ Landing  │ Pricing   │ Register  │ Checkout │ Dasbor  │ Email   │
│ Sosmed,  │ page,    │ table,    │ page,     │ page,    │ klien,  │ referal,│
│ Referral │ Blog     │ FAQ       │ Email     │ Midtrans │ WhatsApp│ Sosmed  │
├──────────┼──────────┼───────────┼───────────┼──────────┼─────────┼─────────┤
│ Emosi:   │ Emosi:   │ Emosi:    │ Emosi:    │ Emosi:   │ Emosi:  │ Emosi:  │
│ Frustasi,│ Skeptis, │ Yakin,    │ Antusias  │ Percaya, │ Puas,   │ Bangga, │
│ Bingung  │ Penasaran│ Siap beli │           │ Lega     │ Lega    │ Loyal   │
└──────────┴──────────┴───────────┴───────────┴──────────┴─────────┴─────────┘
```

### 7.2 Journey Map — Institusi (Persona: Prof. Widodo)

| Fase | Aktivitas | Touchpoint | Tim Juri Lingua |
|------|-----------|------------|-----------------|
| **Awareness** | Dengar dari kolega, cari vendor editing | Website, LinkedIn | Marketing |
| **Inquiry** | Hubungi tim bisnis, minta presentasi | WhatsApp, Email, Zoom | Business Dev |
| **Negotiation** | Diskusi harga volume, scope MoU | Proposal PDF, Meeting | Business Dev |
| **Agreement** | Tanda tangan MoU/PKS | Dokumen legal | Legal + Business Dev |
| **Onboarding** | Setup akun institusi, training admin | Admin dashboard, Zoom training | Customer Success |
| **Ongoing** | Dosen-dosen order via platform | Dashboard institusi | Operations |
| **Reporting** | Laporan bulanan penggunaan | Dashboard analytics, PDF report | Customer Success |
| **Renewal** | Evaluasi & perpanjangan kontrak | Review meeting | Business Dev |

---

## 8. Struktur Layanan

### 8.1 Matriks Layanan × Durasi × Harga

| Layanan | Deskripsi Output | Paket Standar (2–3 Minggu) | Paket Cepat (1–2 Minggu) | Paket Super Cepat (<1 Minggu) |
|---------|-----------------|---------------------------|--------------------------|-------------------------------|
| **English Editing** | File Track Changes + Clean Version + Sertifikat | Rp 200/kata | Rp 300/kata | Rp 400/kata |
| **Similarity Check** | Laporan Similarity + File Parafrase + Sertifikat | Tarif Dasar + Aksen | Tarif Dasar + Aksen | Tarif Dasar + Aksen |
| **AI Humanization** | File Before/After + Skor AI Sebelum & Sesudah + Sertifikat | Tarif Dasar + Aksen | Tarif Dasar + Aksen | Tarif Dasar + Aksen |
| **Publication Assistance** | Manuscript Formatting + Cover Letter + Journal Recommendation | Tarif Custom (per proyek) | Tarif Custom (per proyek) | Tarif Custom (per proyek) |

> **Catatan Aksen:**
> - Aksen = persentase tambahan di atas tarif dasar untuk layanan Similarity Check dan AI Humanization.
> - Tarif aksen bersifat dinamis dan ditetapkan berdasarkan kompleksitas naskah.

### 8.2 Detail Per Layanan

#### 📝 English Editing

| Aspek | Detail |
|-------|--------|
| **Input** | File .docx naskah akademik |
| **Proses** | Editor melakukan penyuntingan bahasa Inggris: grammar, punctuation, sentence structure, academic tone, style consistency (APA/MLA/IEEE), dan formatting dasar |
| **Output** | (1) File Track Changes (.docx) — menunjukkan semua perubahan, (2) File Clean Version (.docx) — versi bersih siap submit, (3) Sertifikat Keaslian (.pdf) dengan QR Code |
| **Kualifikasi Editor** | Minimal S2, pengalaman 3+ tahun editing akademik, lulus tes editorial |
| **Garansi** | 1x revisi gratis jika ada ketidakpuasan (syarat berlaku) |

#### 🔍 Similarity Check

| Aspek | Detail |
|-------|--------|
| **Input** | File .docx naskah akademik |
| **Proses** | (1) Cek similarity via Turnitin/iThenticate, (2) Identifikasi paragraf bermasalah, (3) Parafrase profesional oleh editor ahli — bukan sekadar sinonim acak |
| **Output** | (1) Laporan Similarity (.pdf) — before & after, (2) File Parafrase (.docx) dengan Track Changes, (3) Sertifikat Keaslian (.pdf) dengan QR Code |
| **Target** | Menurunkan similarity index ke ≤15% (atau sesuai threshold jurnal target) |

#### 🤖 AI Humanization

| Aspek | Detail |
|-------|--------|
| **Input** | File .docx naskah yang mengandung konten AI-generated |
| **Proses** | (1) Deteksi skor AI menggunakan tools AI detector, (2) Rewriting manual oleh editor — mengubah pola kalimat, menambah variasi leksikal, menyesuaikan tone akademis, (3) Verifikasi ulang skor AI pasca-editing |
| **Output** | (1) File Before/After (.docx) dengan Track Changes, (2) Screenshot skor AI sebelum & sesudah, (3) Sertifikat Keaslian (.pdf) dengan QR Code |
| **Target** | Skor AI turun ke <10% (lolos screening Turnitin AI Detector) |

#### 📚 Publication Assistance

| Aspek | Detail |
|-------|--------|
| **Input** | Naskah final + informasi jurnal target |
| **Proses** | (1) Formatting sesuai template jurnal target, (2) Penulisan Cover Letter, (3) Rekomendasi 3–5 jurnal yang sesuai, (4) Panduan submission step-by-step |
| **Output** | (1) Naskah terformat (.docx), (2) Cover Letter (.docx), (3) Daftar rekomendasi jurnal (.pdf), (4) Checklist submission |
| **Ketersediaan** | Fase 2 (setelah MVP stabil) |

### 8.3 Paket Bundling

| Nama Paket | Layanan Termasuk | Diskon |
|------------|-----------------|--------|
| **Paket Publish Ready** | English Editing + Similarity Check | 10% |
| **Paket Full Shield** | English Editing + Similarity Check + AI Humanization | 15% |
| **Paket Institusi** | Semua layanan × volume dosen | Custom (negosiasi) |

---

## 9. Alur Pemesanan

### 9.1 Alur Pemesanan Individual (Happy Path)

```
┌──────────────┐     ┌──────────────┐     ┌──────────────┐     ┌──────────────┐
│   1. UNGGAH  │ ──→ │  2. PILIH    │ ──→ │  3. BAYAR    │ ──→ │  4. TERIMA   │
│   NASKAH     │     │  LAYANAN     │     │  atau QUOTATION│    │  HASIL       │
└──────────────┘     └──────────────┘     └──────────────┘     └──────────────┘
       │                     │                     │                     │
  • Upload .docx        • Pilih layanan       • Bayar langsung      • Download
  • Word count            (EE/SC/AH/PA)        via Midtrans          Track Changes
    dihitung otomatis   • Pilih durasi        • ATAU ajukan         • Download
    dalam 2 detik         (Standar/Cepat/       Surat Penawaran       Clean version
  • Preview harga         Super Cepat)          (PDF generated)     • Download
    estimasi            • Lihat harga final   • Upload bukti          Sertifikat
                        • Isi detail order      transfer (opsional) • Verifikasi
                          (judul, jurnal                               QR Code
                           target, catatan)
```

### 9.2 Alur Pemesanan dengan Quotation (Dana Kampus)

```
┌──────────┐    ┌──────────┐    ┌──────────┐    ┌──────────┐    ┌──────────┐    ┌──────────┐
│ 1. Order │──→ │ 2. Pilih │──→ │ 3. PDF   │──→ │ 4. Dana  │──→ │ 5. Bayar │──→ │ 6. Proses│
│ Normal   │    │ "Ajukan  │    │ Surat    │    │ Kampus   │    │ & Konfir-│    │ & Terima │
│          │    │ Quotation│    │ Penawaran│    │ Cair     │    │ masi     │    │ Hasil    │
│          │    │ "        │    │ Generated│    │          │    │          │    │          │
└──────────┘    └──────────┘    └──────────┘    └──────────┘    └──────────┘    └──────────┘
                                     │
                               Download PDF:
                               • Surat Penawaran
                               • Proforma Invoice
                               • (Kuitansi setelah bayar)
```

### 9.3 Status Order Flow

```
    ┌──────────────┐
    │   SUBMITTED  │  Klien sudah order, menunggu pembayaran
    └──────┬───────┘
           │ (pembayaran terverifikasi)
    ┌──────▼───────┐
    │   CONFIRMED  │  Pembayaran masuk, order masuk antrian
    └──────┬───────┘
           │ (editor di-assign)
    ┌──────▼───────┐
    │  ASSIGNED    │  Editor sudah ditunjuk, mulai kerja
    └──────┬───────┘
           │ (editor mulai editing)
    ┌──────▼───────┐
    │  IN PROGRESS │  Editor sedang mengerjakan
    └──────┬───────┘
           │ (editor submit hasil)
    ┌──────▼───────┐
    │  IN REVIEW   │  Quality check oleh supervisor
    └──────┬───────┘
           │ (QC approved)
    ┌──────▼───────┐
    │  COMPLETED   │  Hasil tersedia di dashboard klien
    └──────┬───────┘
           │ (klien minta revisi)
    ┌──────▼───────┐
    │  RE-EDITING  │  (opsional) Proses revisi ulang
    └──────┬───────┘
           │
    ┌──────▼───────┐
    │  DELIVERED   │  Final — semua file sudah diunduh klien
    └──────────────┘
```

---

## 10. Struktur Dashboard

### 10.1 Dashboard Klien (Client Panel)

```
┌─────────────────────────────────────────────────────────┐
│ SIDEBAR                           MAIN CONTENT          │
├───────────────┬─────────────────────────────────────────┤
│               │                                         │
│ 🏠 Beranda    │  ┌─────────────────────────────────┐    │
│               │  │ Ringkasan: Order Aktif, Total   │    │
│ 📋 Pesanan    │  │ Pesanan, Total Pengeluaran      │    │
│   └ Semua     │  └─────────────────────────────────┘    │
│   └ Aktif     │                                         │
│   └ Selesai   │  ┌─────────────────────────────────┐    │
│               │  │ Pesanan Terbaru (Tabel)         │    │
│ 📄 Dokumen    │  │ ID | Layanan | Status | Tanggal │    │
│   └ Unggahan  │  └─────────────────────────────────┘    │
│   └ Hasil     │                                         │
│   └ Sertifikat│  ┌─────────────────────────────────┐    │
│               │  │ Notifikasi & Timeline           │    │
│ 💰 Keuangan   │  └─────────────────────────────────┘    │
│   └ Riwayat   │                                         │
│   └ Quotation │                                         │
│               │                                         │
│ ⚙️ Pengaturan │                                         │
│   └ Profil    │                                         │
│   └ Keamanan  │                                         │
│               │                                         │
└───────────────┴─────────────────────────────────────────┘
```

**Halaman Detail Pesanan:**
- Info order (ID, tanggal, layanan, durasi, jumlah kata, harga)
- Status timeline visual (Submitted → ... → Delivered)
- Dual-File Download Zone: Track Changes + Clean Version
- Sertifikat Keaslian dengan QR Code
- Tombol "Ajukan Re-editing" (jika eligible)
- Chat/Notes dengan editor (Fase 2)

### 10.2 Dashboard Admin

```
┌─────────────────────────────────────────────────────────┐
│ SIDEBAR                           MAIN CONTENT          │
├───────────────┬─────────────────────────────────────────┤
│               │                                         │
│ 📊 Overview   │  ┌─────────────────────────────────┐    │
│               │  │ KPI Cards:                      │    │
│ 📋 Pesanan    │  │ Total Pesanan | Revenue | Klien  │    │
│   └ Semua     │  │ Aktif | Selesai Bulan Ini       │    │
│   └ Baru      │  └─────────────────────────────────┘    │
│   └ Aktif     │                                         │
│   └ Selesai   │  ┌─────────────────────────────────┐    │
│               │  │ Tabel Pesanan (sortable, filter) │    │
│ 👥 Klien      │  │ + Assign Editor                  │    │
│               │  │ + Update Status                  │    │
│ ✏️ Editor     │  │ + Upload Hasil                   │    │
│   └ Daftar    │  └─────────────────────────────────┘    │
│   └ Performa  │                                         │
│               │  ┌─────────────────────────────────┐    │
│ 💰 Keuangan   │  │ Grafik Revenue (Line Chart)      │    │
│   └ Revenue   │  │ Top Layanan (Pie Chart)           │    │
│   └ Payouts   │  └─────────────────────────────────┘    │
│               │                                         │
│ ⚙️ Settings   │                                         │
│   └ Harga     │                                         │
│   └ Layanan   │                                         │
│   └ Users     │                                         │
└───────────────┴─────────────────────────────────────────┘
```

**Fitur Admin Kritis:**
- Assign editor ke order secara manual
- Update status order dengan satu klik
- Upload file hasil editing
- Lihat revenue real-time & filter per periode
- Kelola daftar editor & lihat performa
- Set/ubah harga layanan secara dinamis

### 10.3 Dashboard Editor

```
┌─────────────────────────────────────────────────────────┐
│ SIDEBAR                           MAIN CONTENT          │
├───────────────┬─────────────────────────────────────────┤
│               │                                         │
│ 🏠 Beranda    │  ┌─────────────────────────────────┐    │
│               │  │ Tugas Aktif | Selesai Bulan Ini  │    │
│ 📋 Tugas Saya │  │ Penghasilan Bulan Ini            │    │
│   └ Baru      │  └─────────────────────────────────┘    │
│   └ Aktif     │                                         │
│   └ Selesai   │  ┌─────────────────────────────────┐    │
│               │  │ Daftar Tugas (sortable)          │    │
│ 📤 Upload     │  │ + Download naskah klien           │    │
│   Hasil       │  │ + Upload hasil editing            │    │
│               │  │ + Update status                   │    │
│ 💰 Penghasilan│  └─────────────────────────────────┘    │
│   └ Riwayat   │                                         │
│   └ Pending   │                                         │
│               │                                         │
│ ⚙️ Profil     │                                         │
└───────────────┴─────────────────────────────────────────┘
```

---

## 11. Fitur MVP

### 11.1 Definisi MVP

> MVP Juri Lingua adalah versi platform yang cukup untuk melayani **Persona Ahmad** (Mahasiswa S3) melakukan pemesanan **English Editing** dari unggah naskah hingga unduh hasil, dengan pembayaran online dan tracking status real-time.

### 11.2 Daftar Fitur MVP (Prioritas P0)

| No | Fitur | Deskripsi | Status |
|----|-------|-----------|--------|
| 1 | **Landing Page** | Halaman publik dengan layanan, harga, alur kerja, CTA | ✅ Selesai |
| 2 | **Autentikasi** | Register, Login, Logout (Laravel Breeze) | ✅ Selesai |
| 3 | **Halaman Checkout** | Unggah .docx → hitung kata → pilih layanan & durasi → lihat harga → bayar | ✅ Selesai (Perlu Polish) |
| 4 | **Pembayaran (Midtrans)** | Integrasi Midtrans Snap (Transfer Bank, QRIS, VA) | 🔧 Placeholder — Perlu API Key |
| 5 | **Dashboard Klien** | Lihat pesanan, status, unduh file hasil & sertifikat | ✅ Selesai (Perlu Polish) |
| 6 | **Dashboard Admin** | Lihat semua pesanan, assign editor, update status, upload hasil | ✅ Selesai (Perlu Polish) |
| 7 | **Dashboard Editor** | Lihat tugas, download naskah klien, upload hasil editing | ✅ Selesai (Perlu Polish) |
| 8 | **Status Tracking** | Status order real-time dengan timeline visual | ✅ Selesai |
| 9 | **Notifikasi Email** | Email otomatis saat status berubah (ke klien & editor) | ✅ Selesai |
| 10 | **Surat Penawaran PDF** | Generate PDF Surat Penawaran resmi | ✅ Selesai |
| 11 | **Sertifikat Keaslian** | Generate PDF sertifikat dengan QR Code | ✅ Selesai |

### 11.3 Tech Stack MVP

| Layer | Teknologi |
|-------|-----------|
| Frontend | Blade Templates + Vanilla CSS + Alpine.js |
| Backend | Laravel 11 (PHP 8.3) |
| Database | MySQL 8 |
| File Storage | Laravel Storage (lokal) → S3 (produksi) |
| Payment | Midtrans Snap API |
| PDF Generation | DomPDF / Snappy |
| Word Count | PhpWord library |
| Hosting | Laravel Herd (dev) → VPS/AWS (prod) |
| CI/CD | GitHub Actions |

---

## 12. Fitur Jangka Panjang

### 12.1 Roadmap Fase

```
┌─────────────────────────────────────────────────────────────────────────────┐
│  FASE 1 (Bulan 1–3)     │  FASE 2 (Bulan 4–6)      │  FASE 3 (Bulan 7–12)│
│  MVP + Launch            │  Growth Features          │  Scale Features      │
├──────────────────────────┼──────────────────────────┼──────────────────────┤
│  ✅ Landing Page          │  📄 Publication Assist.  │  🏛️ Akun Institusi   │
│  ✅ Auth                  │  💬 Chat Editor-Klien    │  📊 Analytics Panel  │
│  ✅ Checkout              │  📧 WhatsApp Notifikasi  │  🤖 AI Word Count    │
│  ✅ Dashboard (3 role)    │  📊 Similarity Viewer    │     Enhancement      │
│  ✅ Status Tracking       │  ⭐ Rating & Review      │  🎓 Kemitraan Univ.  │
│  🔧 Midtrans Integration │  🔄 Re-editing Flow      │  📱 Mobile App (PWA) │
│  🔲 Email Notifikasi     │  📋 Kuitansi PDF         │  🌏 Multi-language   │
│  🔲 Surat Penawaran      │  👥 Referral Program     │  📈 A/B Testing      │
│  🔲 Sertifikat PDF       │  📈 Admin Analytics      │  🔗 API Publik       │
└──────────────────────────┴──────────────────────────┴──────────────────────┘
```

### 12.2 Fitur Jangka Panjang Detail

| Fitur | Deskripsi | Target Fase |
|-------|-----------|-------------|
| **Publication Assistance** | Formatting + Cover Letter + Journal Recommendation | Fase 2 |
| **Chat Editor-Klien** | Komunikasi real-time antara editor dan klien dalam konteks order | Fase 2 |
| **WhatsApp Notifikasi** | Kirim notifikasi status via WhatsApp API (Fonnte/Wablas) | Fase 2 |
| **Similarity Report Viewer** | Lihat laporan similarity interaktif langsung di dashboard | Fase 2 |
| **Rating & Review** | Klien bisa rate editor setelah order selesai (1–5 bintang + komentar) | Fase 2 |
| **Re-editing Workflow** | Alur re-editing terstruktur dengan form feedback | Fase 2 |
| **Kuitansi PDF** | Generate kuitansi pembayaran resmi | Fase 2 |
| **Referral Program** | Klien dapatkan diskon/kredit saat mereferensikan teman | Fase 2 |
| **Akun Institusi** | Dashboard terpusat untuk universitas/lembaga + harga volume | Fase 3 |
| **Admin Analytics** | Revenue chart, conversion funnel, editor performance metrics | Fase 3 |
| **Mobile App (PWA)** | Progressive Web App untuk akses mobile tanpa install | Fase 3 |
| **API Publik** | API untuk integrasi dengan sistem kampus (SIAKAD, LMS) | Fase 3 |
| **AI-Assisted Editing** | Pre-editing otomatis oleh AI sebelum human editor review | Fase 3 |

---

## 13. Strategi Monetisasi

### 13.1 Model Revenue Utama

| Revenue Stream | Deskripsi | Kontribusi Target (Tahun 1) |
|----------------|-----------|----------------------------|
| **Per-Order Fee** | Harga per kata × jumlah kata — model utama | 85% |
| **Bundling Markup** | Paket bundling (Publish Ready, Full Shield) dengan margin lebih tinggi | 10% |
| **Institusi Contract** | Kontrak tahunan dengan universitas/lembaga (harga volume) | 5% |

### 13.2 Struktur Harga Detail

| Layanan | Standar (2–3 Minggu) | Cepat (1–2 Minggu) | Super Cepat (<1 Minggu) |
|---------|---------------------|--------------------|-----------------------|
| English Editing | Rp 200/kata | Rp 300/kata | Rp 400/kata |
| Similarity Check | Rp 250/kata | Rp 375/kata | Rp 500/kata |
| AI Humanization | Rp 300/kata | Rp 450/kata | Rp 600/kata |
| Publication Assistance | Rp 1.500.000/proyek | Rp 2.000.000/proyek | Rp 2.500.000/proyek |

### 13.3 Unit Economics (Estimasi)

| Metrik | Nilai | Asumsi |
|--------|-------|--------|
| Average Order Value (AOV) | Rp 800.000 | Paper rata-rata 3.000 kata × Rp 267/kata (rata-rata layanan) |
| Editor Cost per Order | Rp 400.000 | 50% dari AOV — fee editor |
| Gross Margin | 50% | AOV - Editor Cost |
| Platform Overhead | 15% | Server, payment gateway fee, operational |
| Net Margin | 35% | Gross Margin - Overhead |
| Monthly Target (Tahun 1) | 42 pesanan | 500 pesanan ÷ 12 bulan |
| Monthly Revenue Target | Rp 33.600.000 | 42 × Rp 800.000 |
| Monthly Gross Profit | Rp 16.800.000 | 50% × Revenue |

### 13.4 Pricing Strategy

1. **Penetration Pricing** — Tahun 1: harga 3-6x lebih murah dari kompetitor global untuk akuisisi market share.
2. **Value-Based Upselling** — Dorong klien dari Paket Standar ke Paket Cepat melalui urgency messaging ("Deadline jurnal dekat?").
3. **Bundle Incentive** — Diskon 10-15% untuk pembelian bundling (mendorong AOV lebih tinggi).
4. **Volume Discount** — Harga khusus untuk institusi (Rp 150–175/kata untuk volume >50.000 kata/tahun).
5. **Seasonal Promotion** — Diskon di awal semester (September, Februari) saat submission paper paling tinggi.

---

## 14. Strategi Akuisisi Pelanggan

### 14.1 Channel Akuisisi (Prioritas)

| No | Channel | Target Persona | Estimasi Biaya | Estimasi Conversion |
|----|---------|---------------|----------------|--------------------:|
| 1 | **SEO + Blog Content** | Ahmad, Dian (organik) | Rp 2–5 juta/bulan | 3–5% |
| 2 | **WhatsApp Group Akademisi** | Semua persona | Rp 0 (organik) | 5–10% |
| 3 | **Kemitraan Universitas** | Prof. Widodo | Rp 0 (relationship) | 20–30% |
| 4 | **Google Ads (SEM)** | Ahmad, Dr. Rina | Rp 5–10 juta/bulan | 2–4% |
| 5 | **Instagram/TikTok Ads** | Dian, Ahmad | Rp 3–7 juta/bulan | 1–3% |
| 6 | **Referral Program** | Existing clients | Rp 50–100rb/referral | 10–15% |
| 7 | **Webinar/Workshop** | Dr. Rina, Prof. Widodo | Rp 1–3 juta/event | 5–8% |

### 14.2 Content Marketing Strategy

| Jenis Konten | Tujuan | Platform | Frekuensi |
|--------------|--------|----------|-----------|
| Blog artikel SEO | Organik traffic | Website blog | 2x/minggu |
| Tutorial video | Edukasi & trust | YouTube, TikTok | 1x/minggu |
| Infografis tips | Viral & shareability | Instagram, LinkedIn | 3x/minggu |
| Webinar gratis | Lead generation | Zoom + YouTube Live | 1x/bulan |
| Studi kasus klien | Social proof | Blog + LinkedIn | 2x/bulan |
| Email newsletter | Nurturing | Email list | 1x/minggu |

**Contoh Topik Artikel SEO (High Intent):**
1. "Cara Menurunkan Similarity Index Turnitin di Bawah 15%"
2. "5 Alasan Paper Anda Di-Desk Reject dan Cara Mengatasinya"
3. "Panduan Lengkap Submit Paper ke Jurnal Scopus Q1"
4. "Apakah Tulisan AI Bisa Terdeteksi Turnitin? Ini Faktanya"
5. "Cara Mencairkan Dana Hibah Penelitian untuk Jasa Editing"
6. "Perbedaan Proofreading, Copy Editing, dan Substantive Editing"
7. "Daftar Jurnal SINTA 1–2 yang Menerima Artikel Bahasa Inggris"
8. "Template Surat Penawaran Jasa Editing untuk Dana Kampus"

### 14.3 Activation & Retention Strategy

| Strategi | Deskripsi |
|----------|-----------|
| **First-Order Discount** | Diskon 20% untuk pesanan pertama (kode: PERTAMA20) |
| **Loyalty Reward** | Setiap 5 pesanan → gratis 1x Similarity Check (Paket Standar) |
| **Referral Program** | Refer teman → keduanya dapat Rp 100.000 kredit |
| **Re-order Reminder** | Email/WhatsApp otomatis 30 hari setelah order selesai: "Punya paper baru?" |
| **Feedback Loop** | Survey NPS setelah setiap order → perbaikan berkelanjutan |
| **Community Building** | Grup WhatsApp eksklusif "Juri Lingua Writers Club" untuk tips & networking |

---

## 15. Sitemap Website

### 15.1 Sitemap Visual

```
jurilinguaacademica.com
│
├── / (Landing Page)
│   ├── Hero Section
│   ├── Trust Bar (Scopus, SINTA, WoS, Turnitin)
│   ├── Statistik
│   ├── 4 Layanan Utama
│   ├── Alur Kerja
│   ├── Keunggulan
│   ├── Pricing Table
│   ├── Testimoni
│   ├── FAQ
│   └── CTA + Footer
│
├── /layanan (Halaman Layanan)
│   ├── /layanan/english-editing
│   ├── /layanan/similarity-check
│   ├── /layanan/ai-humanization
│   └── /layanan/publication-assistance
│
├── /harga (Pricing Page)
│   ├── Tabel Harga Lengkap
│   ├── Kalkulator Harga Interaktif
│   └── FAQ Harga
│
├── /pesan (Checkout Flow)
│   ├── Step 1: Upload Naskah
│   ├── Step 2: Pilih Layanan & Durasi
│   ├── Step 3: Review & Bayar / Ajukan Quotation
│   └── Step 4: Konfirmasi
│
├── /login
├── /register
├── /lupa-password
│
├── /dashboard (Client Dashboard — Auth Required)
│   ├── /dashboard (Beranda — ringkasan)
│   ├── /dashboard/pesanan (Daftar Pesanan)
│   ├── /dashboard/pesanan/{id} (Detail Pesanan)
│   ├── /dashboard/dokumen (File Manager)
│   ├── /dashboard/keuangan (Riwayat Pembayaran)
│   ├── /dashboard/keuangan/quotation (Surat Penawaran)
│   └── /dashboard/pengaturan (Profil & Keamanan)
│
├── /editor (Editor Dashboard — Auth Required, Role: Editor)
│   ├── /editor (Beranda — tugas aktif)
│   ├── /editor/tugas (Daftar Tugas)
│   ├── /editor/tugas/{id} (Detail Tugas + Upload Hasil)
│   ├── /editor/penghasilan (Riwayat Penghasilan)
│   └── /editor/profil (Profil Editor)
│
├── /admin (Admin Dashboard — Auth Required, Role: Admin)
│   ├── /admin (Overview — KPI & Charts)
│   ├── /admin/pesanan (Manajemen Pesanan)
│   ├── /admin/pesanan/{id} (Detail + Assign Editor + Update Status)
│   ├── /admin/klien (Daftar Klien)
│   ├── /admin/editor (Manajemen Editor)
│   ├── /admin/keuangan (Revenue & Payouts)
│   └── /admin/pengaturan (Harga, Layanan, Users)
│
├── /blog (Content Marketing)
│   ├── /blog (Daftar Artikel)
│   └── /blog/{slug} (Detail Artikel)
│
├── /tentang (About Us)
├── /faq (FAQ Lengkap)
├── /ketentuan-layanan (Terms of Service)
├── /kebijakan-privasi (Privacy Policy)
└── /kontak (Contact Page + WhatsApp Link)
```

### 15.2 URL Structure Convention

| Pattern | Contoh | Tujuan |
|---------|--------|--------|
| `/` | `jurilinguaacademica.com/` | Landing page |
| `/layanan/{slug}` | `/layanan/english-editing` | Detail layanan (SEO) |
| `/blog/{slug}` | `/blog/cara-menurunkan-similarity-turnitin` | Artikel blog (SEO) |
| `/dashboard/{section}` | `/dashboard/pesanan` | Client area |
| `/admin/{section}` | `/admin/pesanan` | Admin area |
| `/editor/{section}` | `/editor/tugas` | Editor area |
| `/pesan` | `/pesan` | Checkout flow |

---

## Lampiran

### A. Glossarium

| Istilah | Definisi |
|---------|---------|
| **Desk Rejection** | Penolakan paper oleh editor jurnal sebelum peer review karena tidak memenuhi standar dasar (bahasa, format, dll) |
| **Similarity Index** | Persentase kesamaan teks dalam dokumen terhadap sumber lain, diukur oleh tools seperti Turnitin |
| **AI Detector** | Tools yang mendeteksi apakah teks ditulis oleh AI (seperti GPTZero, Turnitin AI) |
| **Track Changes** | Fitur Microsoft Word yang menampilkan semua perubahan yang dilakukan editor |
| **DIPA** | Daftar Isian Pelaksanaan Anggaran — dokumen anggaran universitas negeri |
| **Surat Penawaran** | Dokumen resmi berisi rincian harga dan layanan yang ditawarkan vendor — dibutuhkan untuk pencairan dana kampus |
| **Proforma Invoice** | Invoice sementara yang diterbitkan sebelum pembayaran dilakukan |
| **QR Code Verifikasi** | Kode QR pada sertifikat yang bisa di-scan untuk memverifikasi keaslian sertifikat |
| **NPS** | Net Promoter Score — metrik kepuasan pelanggan (skala -100 s/d +100) |

### B. Referensi Kompetitor

| Kompetitor | Website | Keterangan |
|-----------|---------|------------|
| Editage | [editage.com](https://www.editage.com) | Referensi utama — layanan terlengkap |
| Enago | [enago.com](https://www.enago.com) | ISO-certified, 3.000+ editor |
| Scribbr | [scribbr.com](https://www.scribbr.com) | Tools gratis, fokus mahasiswa |

---

*Dokumen ini bersifat living document dan akan terus diperbarui seiring perkembangan produk.*

**© 2026 Juri Lingua Academica. Hak Cipta Dilindungi.**