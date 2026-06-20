# Frontend Blueprint — Juri Lingua Academica

**Versi Dokumen:** 1.0
**Tanggal:** 14 Juni 2026
**Referensi:** Product Blueprint v2.0
**Klasifikasi:** Dokumen Internal — Panduan Desain & Implementasi Frontend

---

## Daftar Isi

1. [Fondasi Desain](#fondasi-desain)
2. [Halaman 1: Homepage](#halaman-1-homepage)
3. [Halaman 2: Detail Layanan](#halaman-2-detail-layanan)
4. [Halaman 3: Harga](#halaman-3-harga)
5. [Halaman 4: Tentang Kami](#halaman-4-tentang-kami)
6. [Halaman 5: Kontak](#halaman-5-kontak)
7. [Halaman 6: FAQ](#halaman-6-faq)
8. [Halaman 7: Konsultasi Gratis](#halaman-7-konsultasi-gratis)
9. [Halaman 8: Login](#halaman-8-login)
10. [Halaman 9: Registrasi](#halaman-9-registrasi)
11. [Halaman 10: Dashboard Klien](#halaman-10-dashboard-klien)

---

## Fondasi Desain

### Design System

| Token | Nilai | Keterangan |
|-------|-------|------------|
| **Primary Navy** | `#0B1330` | Heading, sidebar, elemen utama |
| **Accent Teal** | `#537A7A` | Tombol utama, link aktif, progress bar |
| **Light Sage** | `#82A6A4` | Background aktif, border, highlight |
| **Neutral Dark** | `#1A1A1A` | Body text |
| **Neutral Light** | `#F4F7F7` | Background halaman |
| **White** | `#FFFFFF` | Kartu, area konten |
| **Gray 50** | `#F8FAFB` | Background alternatif |
| **Gray 100** | `#EEF2F3` | Border, divider |
| **Gray 400** | `#8A9BA0` | Teks sekunder, caption |
| **Gray 600** | `#556468` | Teks deskripsi |
| **Success** | `#2E7D5B` | Status selesai, pesan sukses |
| **Warning** | `#D4A017` | Peringatan, status pending |
| **Error** | `#C53030` | Error, status gagal |

### Tipografi

| Elemen | Font | Weight | Size |
|--------|------|--------|------|
| Heading H1 | DM Serif Display | Regular | 48px (desktop) / 32px (mobile) |
| Heading H2 | DM Serif Display | Regular | 36px / 28px |
| Heading H3 | DM Serif Display | Regular | 24px / 22px |
| Body Text | DM Sans | Regular (400) | 15px / 14px |
| Body Bold | DM Sans | SemiBold (600) | 15px / 14px |
| Caption | DM Sans | Medium (500) | 13px / 12px |
| Eyebrow | DM Sans | Bold (700) | 12px uppercase, 1.5px letter-spacing |
| Button | DM Sans | SemiBold (600) | 15px |
| Nav Link | DM Sans | Medium (500) | 14px |

### Komponen Global

#### Navbar (Sticky)

```
┌────────────────────────────────────────────────────────────────────┐
│  [Logo] Juri Lingua    Layanan ▾  Harga  Tentang  FAQ  Blog       │
│                                          [Masuk]  [Daftar Gratis] │
└────────────────────────────────────────────────────────────────────┘
```

- **Posisi:** Sticky top, z-index 100
- **Background:** `rgba(255,255,255,0.92)` + `backdrop-filter: blur(20px)`
- **Tinggi:** 72px
- **Border bawah:** 1px solid `#EEF2F3`
- **Logo:** Gambar logo + teks "Juri Lingua" (DM Serif Display, 20px)
- **Menu "Layanan":** Dropdown mega menu berisi 4 layanan dengan ikon, deskripsi singkat, dan link "Lihat Detail"
- **CTA:** "Daftar Gratis" — pill button teal; "Masuk" — text link
- **Jika logged in:** Menu berubah menjadi avatar + nama → dropdown (Dasbor, Pengaturan, Keluar)
- **Mobile:** Hamburger menu → slide-in sidebar dari kanan

#### Footer

```
┌────────────────────────────────────────────────────────────────────┐
│  [Logo] Juri Lingua                                                │
│  Platform penyuntingan akademik                                    │
│  terpercaya #1 di Indonesia.                                       │
│                                                                    │
│  LAYANAN          PERUSAHAAN       BANTUAN          IKUTI KAMI     │
│  English Editing  Tentang Kami     FAQ              Instagram      │
│  Similarity Check Karir            Kontak           LinkedIn       │
│  AI Humanization  Blog             Kebijakan Privasi YouTube       │
│  Publication Asst Kemitraan        Ketentuan Layanan WhatsApp      │
│                                                                    │
│  ─────────────────────────────────────────────────────────────     │
│  © 2026 Juri Lingua Academica. Hak Cipta Dilindungi.               │
│  PT Juri Lingua Nusantara · SIUP: xxx · NPWP: xxx                  │
└────────────────────────────────────────────────────────────────────┘
```

- **Background:** White, border-top 1px solid `#EEF2F3`
- **Layout:** 4 kolom + bar copyright bawah
- **Kolom 1:** Logo, tagline singkat, badge keamanan (SSL Encrypted, ISO-certified*)
- **Kolom 2–4:** Link navigasi dikelompokkan
- **Copyright bar:** Teks kecil, info legalitas perusahaan

#### Floating WhatsApp Button

- **Posisi:** Fixed, bottom-right (24px dari kanan, 24px dari bawah)
- **Bentuk:** Lingkaran 56px, background hijau WhatsApp `#25D366`
- **Ikon:** WhatsApp icon putih
- **Hover:** Scale 1.1 + shadow
- **Klik:** Buka `wa.me/628xxxxxxxxx` dengan template pesan
- **Tooltip on hover:** "Chat dengan kami"

---

## Halaman 1: Homepage

### Tujuan Halaman

Menjadi pintu masuk utama yang **membangun kepercayaan dalam 5 detik pertama**, menjelaskan value proposition, dan mendorong visitor untuk mendaftar atau langsung memesan layanan. Homepage harus meyakinkan calon klien bahwa Juri Lingua adalah pilihan yang **profesional, terpercaya, dan memahami kebutuhan akademisi Indonesia**.

### Target Pengguna

| Persona | Tujuan Kunjungan | Aksi yang Diharapkan |
|---------|------------------|---------------------|
| Ahmad (Mahasiswa S3) | Cari jasa editing murah & terpercaya | Klik "Pesan Sekarang" atau "Daftar Gratis" |
| Dr. Rina (Dosen) | Evaluasi vendor editing untuk dana hibah | Scroll ke pricing, klik "Ajukan Penawaran" |
| Dian (Mahasiswa S2) | Cari solusi pertama kali, bingung | Baca layanan, klik "Konsultasi Gratis" |
| Prof. Widodo (LPPM) | Cari vendor untuk MoU universitas | Klik "Kontak" atau "Konsultasi Gratis" |

### Struktur Layout

```
┌──────────────────────────────────────────────────────────────────┐
│  [NAVBAR — Sticky]                                               │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 1: HERO                                                 │
│  ┌─────────────────────────────┬─────────────────────────────┐   │
│  │ Badge: "Platform #1 di ID"  │                             │   │
│  │ H1: Publikasi Akademik Jadi │    [Floating Order Card]    │   │
│  │     Lebih Mudah & Terpercaya│    Mockup tracking order    │   │
│  │ P: Deskripsi singkat        │    dengan stats & progress  │   │
│  │ [Pesan Sekarang →]          │                             │   │
│  │ [Pelajari Layanan]          │                             │   │
│  └─────────────────────────────┴─────────────────────────────┘   │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 2: TRUST BAR                                            │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ [Avatars] Dipercaya Akademisi Indonesia                   │    │
│  │                            Mendukung: Scopus SINTA WoS   │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 3: MASALAH → SOLUSI                                     │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ Eyebrow: MENGAPA KAMI ADA                                │    │
│  │ H2: Masalah yang Sering Dihadapi Akademisi Indonesia     │    │
│  │                                                          │    │
│  │ ┌────────────┐ ┌────────────┐ ┌────────────┐            │    │
│  │ │ ❌ Problem  │ │ ❌ Problem  │ │ ❌ Problem  │            │    │
│  │ │ "Desk      │ │ "Similarity│ │ "Tulisan AI│            │    │
│  │ │  Rejection"│ │  terlalu   │ │  terdeteksi│            │    │
│  │ │            │ │  tinggi"   │ │  Turnitin" │            │    │
│  │ └────────────┘ └────────────┘ └────────────┘            │    │
│  │                                                          │    │
│  │             ↓ SOLUSI KAMI ↓                               │    │
│  │                                                          │    │
│  │ ┌────────────┐ ┌────────────┐ ┌────────────┐            │    │
│  │ │ ✅ English  │ │ ✅ Similarity│ │ ✅ AI       │            │    │
│  │ │  Editing   │ │  Check     │ │  Humanization│           │    │
│  │ │ Mulai Rp200│ │ Mulai Rp250│ │ Mulai Rp300│            │    │
│  │ └────────────┘ └────────────┘ └────────────┘            │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 4: STATISTIK (Full-width, bg: gray-50)                  │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │   200+          4 Jenis         100%          <2 Detik   │    │
│  │   Naskah        Layanan         Terenkripsi   Word Count │    │
│  │   Disunting     Penyuntingan    Dokumen       Otomatis   │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 5: LAYANAN UTAMA                                        │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ Eyebrow: LAYANAN UTAMA                                   │    │
│  │ H2: Empat Spesialisasi Penyuntingan Akademik             │    │
│  │ P: Pilih layanan sesuai kebutuhan publikasi Anda.        │    │
│  │                                                          │    │
│  │ ┌─────────────────┐  ┌─────────────────┐                │    │
│  │ │ 01               │  │ 02               │                │    │
│  │ │ English Editing  │  │ Similarity Check │                │    │
│  │ │ Deskripsi...     │  │ Deskripsi...     │                │    │
│  │ │ Mulai Rp 200/kata│  │ Mulai Rp 250/kata│                │    │
│  │ │ [Lihat Detail →] │  │ [Lihat Detail →] │                │    │
│  │ └─────────────────┘  └─────────────────┘                │    │
│  │ ┌─────────────────┐  ┌─────────────────┐                │    │
│  │ │ 03               │  │ 04               │                │    │
│  │ │ AI Humanization  │  │ Publication Asst │                │    │
│  │ │ Deskripsi...     │  │ Deskripsi...     │                │    │
│  │ │ Mulai Rp 300/kata│  │ Tarif Custom     │                │    │
│  │ │ [Lihat Detail →] │  │ [Lihat Detail →] │                │    │
│  │ └─────────────────┘  └─────────────────┘                │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 6: ALUR KERJA                                           │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ Eyebrow: CARA KERJA                                      │    │
│  │ H2: Cepat, Transparan, dan Tanpa Ribet                   │    │
│  │                                                          │    │
│  │ [1] ──→ [2] ──→ [3] ──→ [4]                             │    │
│  │ Unggah    Pilih     Bayar     Terima                     │    │
│  │ Naskah    Layanan   Online    Hasil                      │    │
│  │                                                          │    │
│  │ Di bawah: Mockup Surat Penawaran interaktif              │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 7: KEUNGGULAN                                           │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ Eyebrow: MENGAPA JURI LINGUA                             │    │
│  │ H2: Yang Membedakan Kami dari Kompetitor Global          │    │
│  │                                                          │    │
│  │ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐ │    │
│  │ │ 🏛️     │ │ 💰     │ │ 🔒     │ │ 🇮🇩     │ │ ⚡     │ │    │
│  │ │ Paham   │ │ Harga  │ │ Aman   │ │ Bahasa │ │ Cepat  │ │    │
│  │ │ Birokra-│ │ IDR    │ │ Terenkr│ │ Indo-  │ │ Real-  │ │    │
│  │ │ si      │ │ Trans- │ │ ipsi   │ │ nesia  │ │ time   │ │    │
│  │ │ Kampus  │ │ paran  │ │ AES256 │ │ Penuh  │ │ Track  │ │    │
│  │ └────────┘ └────────┘ └────────┘ └────────┘ └────────┘ │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 8: TESTIMONI                                            │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ Eyebrow: TESTIMONI                                       │    │
│  │ H2: Apa Kata Mereka yang Sudah Mempercayai Kami          │    │
│  │                                                          │    │
│  │ [Carousel: 3 kartu testimoni]                            │    │
│  │ ┌─────────────────────────────────────────────────┐      │    │
│  │ │ ★★★★★                                           │      │    │
│  │ │ "Sangat membantu! Paper saya diterima di jurnal  │      │    │
│  │ │  Scopus Q2 setelah diedit Juri Lingua."          │      │    │
│  │ │                                                  │      │    │
│  │ │ [Avatar] Dr. Rina Kartika                        │      │    │
│  │ │          Dosen FK, Universitas Mulawarman         │      │    │
│  │ └─────────────────────────────────────────────────┘      │    │
│  │                 ● ○ ○                                    │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 9: PERBANDINGAN KOMPETITOR                              │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ Eyebrow: PERBANDINGAN                                    │    │
│  │ H2: Mengapa Akademisi Indonesia Memilih Kami             │    │
│  │                                                          │    │
│  │ Tabel perbandingan: JL vs Editage vs Enago vs Scribbr    │    │
│  │ Kolom JL di-highlight dengan bg teal transparan          │    │
│  │ Centang ✅ dan silang ❌ untuk setiap fitur               │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 10: CTA FINAL                                           │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ (Background: Navy #0B1330, rounded 32px)                  │    │
│  │                                                          │    │
│  │ H2: Siap Meningkatkan Kualitas Publikasi Anda?           │    │
│  │ P: Daftar gratis dan pesan sekarang.                     │    │
│  │                                                          │    │
│  │ [Buat Akun Gratis →]  |  [Konsultasi Gratis]            │    │
│  │                                                          │    │
│  │ "Sudah punya akun? Masuk di sini"                        │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│  [FOOTER]                                                        │
└──────────────────────────────────────────────────────────────────┘
```

### Komponen yang Dibutuhkan

| No | Komponen | Tipe | Keterangan |
|----|----------|------|------------|
| 1 | `HeroBadge` | Inline | Pill badge dengan pulsing dot animasi |
| 2 | `HeroCard` | Card | Floating mockup tracking order (animasi parallax scroll) |
| 3 | `TrustBar` | Bar | Avatar stack + badge Scopus/SINTA/WoS/Turnitin |
| 4 | `ProblemSolutionGrid` | Grid 3+3 | Kartu masalah (merah transparan) → kartu solusi (teal transparan) |
| 5 | `StatCounter` | Animated | Angka besar animasi count-up on scroll |
| 6 | `ServiceCard` | Card | Nomor, judul, deskripsi, harga, link detail |
| 7 | `WorkflowStepper` | Horizontal | 4 langkah dengan ikon, connecting lines, animasi progresif |
| 8 | `AdvantageCard` | Card | Ikon emoji, judul, deskripsi 2 baris |
| 9 | `TestimonialCarousel` | Carousel | Auto-rotate 5 detik, manual navigation dots |
| 10 | `CompetitorTable` | Table | Sticky header, kolom JL highlighted |
| 11 | `CTABox` | Card | Navy background, 2 tombol, floating decorative shapes |

### CTA Utama & Sekunder

| CTA | Teks | Warna | Tujuan |
|-----|------|-------|--------|
| **Utama** | "Pesan Sekarang →" | Teal pill | Redirect ke `/pesan` (checkout) |
| **Sekunder** | "Daftar Gratis" | White pill | Redirect ke `/register` |
| **Tersier** | "Konsultasi Gratis" | Ghost/outline | Redirect ke `/konsultasi` |
| **Navigasi** | "Pelajari Layanan" | Outline | Scroll ke section layanan |
| **Navigasi** | "Lihat Detail →" (per layanan) | Text link teal | Redirect ke `/layanan/{slug}` |

### Alur Pengguna (User Flow)

```
Visitor masuk ke Homepage
        │
        ├── Scroll → Baca Hero → YAKIN → [Pesan Sekarang] → /pesan
        │
        ├── Scroll → Lihat Masalah → "Itu masalah saya!" → Scroll terus
        │       │
        │       └── Lihat Solusi → [Lihat Detail] → /layanan/{slug}
        │
        ├── Scroll → Lihat Harga Mulai → [Lihat Harga Lengkap] → /harga
        │
        ├── Scroll → Baca Testimoni → Confidence ↑ → [Daftar Gratis]
        │
        ├── Scroll → Lihat Perbandingan → "Ini lebih baik" → [Pesan Sekarang]
        │
        ├── Belum Yakin → [Konsultasi Gratis] → /konsultasi
        │
        └── Ingin Tanya → [WhatsApp Float Button] → wa.me/...
```

### Informasi yang Ditampilkan

| Section | Data yang Ditampilkan |
|---------|----------------------|
| Hero | Tagline utama, deskripsi 2 kalimat, mockup order card |
| Trust Bar | Jumlah klien, logo pendukung (Scopus, SINTA, WoS, Turnitin) |
| Masalah | 3 masalah utama akademisi + statistik pendukung |
| Statistik | 4 angka kunci (naskah disunting, layanan, enkripsi, kecepatan) |
| Layanan | 4 kartu layanan dengan deskripsi singkat & harga mulai |
| Alur Kerja | 4 langkah + mockup Surat Penawaran |
| Keunggulan | 5 pilar diferensiasi |
| Testimoni | 3–5 testimoni dari berbagai segmen |
| Perbandingan | Tabel 8+ kriteria vs 3 kompetitor |
| CTA Final | Judul persuasif + 2 CTA |

### Elemen Kepercayaan (Trust Elements)

1. **Avatar Stack** — Menunjukkan ada banyak orang yang sudah menggunakan
2. **Badge Jurnal** — Logo Scopus, SINTA, WoS, Turnitin menunjukkan kredibilitas akademik
3. **Statistik Angka Besar** — "200+ Naskah Disunting" memberikan social proof kuantitatif
4. **Testimoni dengan Identitas** — Nama, jabatan, universitas (bukan anonim)
5. **Tabel Perbandingan** — Transparansi menunjukkan percaya diri
6. **Sertifikat QR Code** — Menunjukkan sistem verifikasi profesional
7. **Mockup Surat Penawaran** — Menunjukkan pemahaman birokrasi kampus
8. **Enkripsi Badge** — "100% Dokumen Terenkripsi" menghilangkan kekhawatiran keamanan

---

## Halaman 2: Detail Layanan

> **Catatan:** Ada 4 halaman detail layanan dengan struktur serupa namun konten berbeda. Berikut template universal dan spesifikasi per layanan.

### Tujuan Halaman

Menjelaskan **secara mendalam** apa yang klien dapatkan dari setiap layanan, **menghilangkan keraguan**, dan mendorong pemesanan langsung. Halaman ini harus menjawab pertanyaan: *"Apa hasilnya? Berapa biayanya? Kenapa harus di sini?"*

### Target Pengguna

| Layanan | Target Primer | Intent |
|---------|---------------|--------|
| English Editing | Dr. Rina, Ahmad | Paper ditolak karena bahasa → butuh editing profesional |
| Similarity Check | Ahmad, Dian | Similarity tinggi → butuh parafrase profesional |
| AI Humanization | Ahmad | Tulisan AI terdeteksi → butuh humanizing |
| Publication Assistance | Dr. Rina, Prof. Widodo | Butuh bantuan end-to-end submission |

### Struktur Layout (Template Universal)

```
┌──────────────────────────────────────────────────────────────────┐
│  [NAVBAR]                                                        │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 1: HERO LAYANAN                                         │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ Breadcrumb: Beranda > Layanan > English Editing          │    │
│  │                                                          │    │
│  │ Eyebrow: LAYANAN                                         │    │
│  │ H1: English Editing                                      │    │
│  │ Subtitle: Penyuntingan bahasa Inggris profesional oleh   │    │
│  │           editor bersertifikat untuk publikasi ilmiah.    │    │
│  │                                                          │    │
│  │ [Pesan Sekarang →]    [Konsultasi Gratis]                │    │
│  │                                                          │    │
│  │ Stats inline: ★ 4.9/5 rating | 200+ naskah | 2–14 hari  │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 2: APA YANG ANDA DAPATKAN                               │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H2: Apa yang Anda Dapatkan                               │    │
│  │                                                          │    │
│  │ ┌──────────┐  ┌──────────┐  ┌──────────┐                │    │
│  │ │ 📄        │  │ ✨        │  │ 🏅        │                │    │
│  │ │ File      │  │ File     │  │ Sertifikat│                │    │
│  │ │ Track     │  │ Clean    │  │ Keaslian  │                │    │
│  │ │ Changes   │  │ Version  │  │ + QR Code │                │    │
│  │ │           │  │          │  │           │                │    │
│  │ │ Semua     │  │ Versi    │  │ Bukti     │                │    │
│  │ │ perubahan │  │ bersih   │  │ editing   │                │    │
│  │ │ terlihat  │  │ siap     │  │ oleh      │                │    │
│  │ │ jelas     │  │ submit   │  │ profesional│               │    │
│  │ └──────────┘  └──────────┘  └──────────┘                │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 3: CAKUPAN PENYUNTINGAN                                 │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H2: Yang Kami Periksa & Perbaiki                         │    │
│  │                                                          │    │
│  │ ┌─────────────────────────┬──────────────────────────┐   │    │
│  │ │ ✅ Grammar & Spelling   │ ✅ Sentence Structure     │   │    │
│  │ │ ✅ Punctuation           │ ✅ Academic Tone          │   │    │
│  │ │ ✅ Word Choice           │ ✅ Style Consistency      │   │    │
│  │ │ ✅ Verb Tense            │ ✅ Format (APA/MLA/IEEE)  │   │    │
│  │ │ ✅ Subject-Verb Agreement│ ✅ Reference Formatting   │   │    │
│  │ │ ✅ Article Usage         │ ✅ Paragraph Flow         │   │    │
│  │ └─────────────────────────┴──────────────────────────┘   │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 4: HARGA                                                │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H2: Pilih Paket Durasi Anda                              │    │
│  │                                                          │    │
│  │ ┌──────────┐  ┌──────────────┐  ┌──────────────────┐    │    │
│  │ │ STANDAR  │  │  CEPAT       │  │  SUPER CEPAT     │    │    │
│  │ │ 2–3 Minggu│  │  1–2 Minggu  │  │  < 1 Minggu      │    │    │
│  │ │          │  │  ★ POPULER   │  │  ⚡ TERCEPAT      │    │    │
│  │ │ Rp 200   │  │  Rp 300      │  │  Rp 400          │    │    │
│  │ │ /kata    │  │  /kata       │  │  /kata           │    │    │
│  │ │          │  │              │  │                  │    │    │
│  │ │ [Pesan]  │  │  [Pesan]     │  │  [Pesan]         │    │    │
│  │ └──────────┘  └──────────────┘  └──────────────────┘    │    │
│  │                                                          │    │
│  │ 📌 Estimasi: Paper 3.000 kata = Rp 600.000 – Rp 1.200.000│   │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 5: PROSES KERJA                                         │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H2: Bagaimana Prosesnya                                  │    │
│  │                                                          │    │
│  │ Timeline vertikal:                                       │    │
│  │ ① Unggah naskah .docx                                    │    │
│  │ ② Kami assign editor sesuai bidang                       │    │
│  │ ③ Editor menyunting dengan Track Changes                 │    │
│  │ ④ Quality check oleh supervisor                          │    │
│  │ ⑤ Hasil tersedia di dashboard Anda                       │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 6: CONTOH HASIL (Before/After)                          │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H2: Contoh Hasil Editing                                 │    │
│  │                                                          │    │
│  │ ┌─────────────────┬─────────────────┐                    │    │
│  │ │ SEBELUM          │ SESUDAH          │                    │    │
│  │ │ (teks merah/     │ (teks hijau/     │                    │    │
│  │ │  coret)          │  bersih)         │                    │    │
│  │ └─────────────────┴─────────────────┘                    │    │
│  │ Slider toggle: Before ◄──●──► After                      │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 7: FAQ LAYANAN                                          │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H2: Pertanyaan Umum tentang English Editing              │    │
│  │                                                          │    │
│  │ [Accordion: 5–7 pertanyaan spesifik layanan]             │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│  SECTION 8: CTA FINAL (sama dengan Homepage)                     │
├──────────────────────────────────────────────────────────────────┤
│  [FOOTER]                                                        │
└──────────────────────────────────────────────────────────────────┘
```

### Spesifikasi Per Layanan

| Section | English Editing | Similarity Check | AI Humanization | Publication Assistance |
|---------|----------------|-----------------|-----------------|----------------------|
| **Output** | Track Changes + Clean + Sertifikat | Laporan Similarity + File Parafrase + Sertifikat | File Before/After + Skor AI + Sertifikat | Naskah Terformat + Cover Letter + Rekomendasi Jurnal |
| **Cakupan** | 12 aspek bahasa Inggris | Identifikasi paragraf bermasalah, parafrase manual | Deteksi skor AI, rewriting manual, verifikasi ulang | Formatting template jurnal, cover letter, journal matching |
| **Harga Mulai** | Rp 200/kata | Rp 250/kata | Rp 300/kata | Rp 1.500.000/proyek |
| **Contoh Before/After** | Kalimat grammar buruk → diperbaiki | Paragraf similarity tinggi → diparafrase | Teks AI-style → human-style | Format acak → format jurnal standar |
| **FAQ Spesifik** | "Apakah editor native?", "Apakah bisa format APA?" | "Apakah pakai Turnitin?", "Target similarity berapa?" | "Apakah 100% lolos AI detector?", "Berapa persen yang diubah?" | "Apakah bisa pilih jurnal?", "Apakah termasuk submission?" |

### CTA Utama & Sekunder

| CTA | Teks | Tujuan |
|-----|------|--------|
| **Utama** | "Pesan English Editing →" | `/pesan?layanan=english-editing` |
| **Sekunder** | "Konsultasi Gratis" | `/konsultasi` |
| **In-card** | "Pesan Paket Ini" (per pricing card) | `/pesan?layanan=...&durasi=...` |
| **Navigasi** | "Lihat Harga Lengkap" | `/harga` |

### Elemen Kepercayaan

1. **Rating bintang** + jumlah review inline di hero
2. **Before/After slider** — bukti nyata kualitas editing
3. **Checklist cakupan** — menunjukkan ketelitian dan kedalaman layanan
4. **Timeline proses** — transparansi alur kerja
5. **FAQ** — menjawab keraguan sebelum user bertanya
6. **Estimasi harga nyata** — "Paper 3.000 kata = Rp 600.000" — bukan abstrak

---

## Halaman 3: Harga

### Tujuan Halaman

Menjadi **satu-satunya halaman referensi harga** yang lengkap dan transparan. Halaman ini harus menghilangkan kecemasan harga dan membantu klien memilih paket yang tepat. Termasuk kalkulator interaktif untuk estimasi real-time.

### Target Pengguna

| Persona | Intent |
|---------|--------|
| Ahmad | Bandingkan harga antar layanan & durasi, cari yang paling murah |
| Dr. Rina | Perlu tahu total harga untuk pengajuan dana hibah |
| Prof. Widodo | Butuh estimasi volume untuk negosiasi kontrak institusi |
| Dian | Cari tahu apakah budget cukup, bandingkan dengan freelancer |

### Struktur Layout

```
┌──────────────────────────────────────────────────────────────────┐
│  [NAVBAR]                                                        │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 1: HERO                                                 │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ Eyebrow: HARGA                                           │    │
│  │ H1: Harga Transparan, Tanpa Biaya Tersembunyi            │    │
│  │ P: Semua harga dalam Rupiah. Bayar sesuai jumlah kata.   │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 2: TABEL HARGA UTAMA                                   │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │                                                          │    │
│  │  Tab: [English Editing] [Similarity] [AI Human.] [Pub.]  │    │
│  │                                                          │    │
│  │  ┌──────────────┬───────────────┬──────────────────┐     │    │
│  │  │   STANDAR    │    CEPAT      │   SUPER CEPAT    │     │    │
│  │  │   2–3 Minggu │   1–2 Minggu  │   < 1 Minggu     │     │    │
│  │  │              │  ★ POPULER    │   ⚡ TERCEPAT     │     │    │
│  │  ├──────────────┼───────────────┼──────────────────┤     │    │
│  │  │  Rp 200/kata │  Rp 300/kata  │  Rp 400/kata     │     │    │
│  │  ├──────────────┼───────────────┼──────────────────┤     │    │
│  │  │ ✅ Track Chng │ ✅ Track Chng  │ ✅ Track Chng     │     │    │
│  │  │ ✅ Clean Ver  │ ✅ Clean Ver   │ ✅ Clean Ver      │     │    │
│  │  │ ✅ Sertifikat │ ✅ Sertifikat  │ ✅ Sertifikat     │     │    │
│  │  │ ❌ Revisi     │ ❌ Revisi      │ ✅ 1x Revisi     │     │    │
│  │  │ ❌ Prioritas  │ ✅ Prioritas   │ ✅ Prioritas     │     │    │
│  │  ├──────────────┼───────────────┼──────────────────┤     │    │
│  │  │  [Pesan →]   │  [Pesan →]    │  [Pesan →]       │     │    │
│  │  └──────────────┴───────────────┴──────────────────┘     │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 3: KALKULATOR HARGA                                     │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H2: Hitung Estimasi Biaya Anda                           │    │
│  │                                                          │    │
│  │ ┌──────────────────────┬─────────────────────────────┐   │    │
│  │ │ INPUT:               │ OUTPUT:                      │   │    │
│  │ │                      │                              │   │    │
│  │ │ Jumlah Kata:         │ ┌─────────────────────────┐  │   │    │
│  │ │ [___3000___] kata    │ │ Estimasi Biaya:          │  │   │    │
│  │ │                      │ │                          │  │   │    │
│  │ │ Layanan:             │ │ Standar: Rp 600.000      │  │   │    │
│  │ │ ○ English Editing    │ │ Cepat:   Rp 900.000      │  │   │    │
│  │ │ ○ Similarity Check   │ │ S.Cepat: Rp 1.200.000   │  │   │    │
│  │ │ ○ AI Humanization    │ │                          │  │   │    │
│  │ │                      │ │ [Pesan Sekarang →]       │  │   │    │
│  │ │ Atau: Upload .docx   │ │                          │  │   │    │
│  │ │ untuk word count     │ │ Butuh Surat Penawaran?   │  │   │    │
│  │ │ otomatis             │ │ [Ajukan Penawaran]       │  │   │    │
│  │ └──────────────────────┴─────────────────────────────┘   │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 4: PAKET BUNDLING                                       │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H2: Hemat Lebih Banyak dengan Paket Bundling             │    │
│  │                                                          │    │
│  │ ┌────────────────────┐  ┌────────────────────┐           │    │
│  │ │ PUBLISH READY      │  │ FULL SHIELD        │           │    │
│  │ │ EE + Similarity    │  │ EE + SC + AI Human │           │    │
│  │ │ Diskon 10%         │  │ Diskon 15%         │           │    │
│  │ │ [Pesan Bundling →] │  │ [Pesan Bundling →] │           │    │
│  │ └────────────────────┘  └────────────────────┘           │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 5: HARGA INSTITUSI                                      │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H2: Harga Khusus untuk Institusi                         │    │
│  │ P: Universitas, LPPM, dan lembaga penelitian bisa        │    │
│  │    mendapatkan harga volume khusus dan pelaporan          │    │
│  │    terpusat.                                              │    │
│  │                                                          │    │
│  │ [Hubungi Tim Bisnis →]                                   │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 6: FAQ HARGA                                            │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H2: Pertanyaan Umum tentang Harga                        │    │
│  │                                                          │    │
│  │ [Accordion]                                              │    │
│  │ ► Apakah ada biaya tersembunyi?                          │    │
│  │ ► Bagaimana cara pembayaran?                             │    │
│  │ ► Apakah bisa bayar dengan dana hibah?                   │    │
│  │ ► Apakah ada diskon untuk mahasiswa?                     │    │
│  │ ► Bagaimana jika jumlah kata berubah?                    │    │
│  │ ► Apakah bisa minta invoice/kuitansi?                    │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│  SECTION 7: CTA FINAL                                            │
├──────────────────────────────────────────────────────────────────┤
│  [FOOTER]                                                        │
└──────────────────────────────────────────────────────────────────┘
```

### Komponen yang Dibutuhkan

| No | Komponen | Keterangan |
|----|----------|------------|
| 1 | `PricingTabSwitcher` | Tab switch antar 4 layanan (animasi slide) |
| 2 | `PricingCard` | 3 kartu per layanan dengan badge "Populer"/"Tercepat" |
| 3 | `PriceCalculator` | Input jumlah kata (number/slider) + dropdown layanan → real-time output |
| 4 | `FileUploadMini` | Drag-drop .docx untuk word count otomatis di kalkulator |
| 5 | `BundlingCard` | Kartu bundling dengan badge diskon |
| 6 | `InstitutionCTA` | Card full-width dengan ilustrasi universitas |
| 7 | `FAQAccordion` | Accordion expand/collapse |

### Elemen Kepercayaan

1. **"Tanpa Biaya Tersembunyi"** — headline langsung menghilangkan kecemasan
2. **Kalkulator real-time** — klien bisa hitung sendiri, tidak ada kejutan
3. **Tabel fitur per paket** — transparansi apa yang didapat vs tidak
4. **Opsi "Ajukan Penawaran"** — menunjukkan pemahaman kebutuhan dana kampus
5. **FAQ harga** — menjawab keraguan tentang biaya

---

## Halaman 4: Tentang Kami

### Tujuan Halaman

Membangun **kredibilitas dan kepercayaan** melalui cerita, visi-misi, dan informasi tentang tim di balik Juri Lingua. Halaman ini harus meyakinkan bahwa Juri Lingua bukan platform abal-abal — melainkan perusahaan serius dengan komitmen nyata terhadap akademisi Indonesia.

### Target Pengguna

Klien potensial yang masih **dalam fase pertimbangan** (consideration stage). Mereka sudah tertarik dari Homepage/layanan, namun ingin tahu lebih tentang siapa yang ada di balik platform ini.

### Struktur Layout

```
┌──────────────────────────────────────────────────────────────────┐
│  [NAVBAR]                                                        │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 1: HERO                                                 │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ Eyebrow: TENTANG KAMI                                    │    │
│  │ H1: Kami Percaya Setiap Akademisi Indonesia              │    │
│  │     Layak Mempublikasikan Karya Terbaiknya               │    │
│  │ P: Deskripsi singkat tentang misi JL                     │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 2: CERITA KAMI                                          │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ ┌──────────────────┬─────────────────────────────────┐   │    │
│  │ │                  │ H2: Cerita di Balik Juri Lingua  │   │    │
│  │ │   [Foto/Ilustrasi│                                  │   │    │
│  │ │    tim]          │ P: Narasi tentang bagaimana JL   │   │    │
│  │ │                  │ lahir dari pengalaman nyata      │   │    │
│  │ │                  │ pendiri sebagai akademisi yang    │   │    │
│  │ │                  │ frustrasi dengan layanan editing  │   │    │
│  │ │                  │ global yang mahal, berbahasa      │   │    │
│  │ │                  │ Inggris, dan tidak paham birokrasi│   │    │
│  │ │                  │ kampus Indonesia.                 │   │    │
│  │ └──────────────────┴─────────────────────────────────┘   │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 3: VISI & MISI                                          │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ ┌────────────────────┐  ┌────────────────────┐           │    │
│  │ │ 🎯 VISI            │  │ 🚀 MISI            │           │    │
│  │ │ Platform #1 di     │  │ 1. Aksesibilitas   │           │    │
│  │ │ Indonesia untuk    │  │ 2. Kualitas        │           │    │
│  │ │ penyuntingan       │  │ 3. Transparansi    │           │    │
│  │ │ akademik...        │  │ 4. Keamanan        │           │    │
│  │ │                    │  │ 5. Dukungan Birokr.│           │    │
│  │ └────────────────────┘  └────────────────────┘           │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 4: NILAI-NILAI KAMI                                     │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H2: Nilai yang Kami Pegang Teguh                         │    │
│  │                                                          │    │
│  │ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐             │    │
│  │ │ 🔒     │ │ 🤝     │ │ 🎓     │ │ ❤️     │             │    │
│  │ │Kerahasia│ │Integritas│ │Keahlian │ │Empati  │             │    │
│  │ │an      │ │        │ │        │ │ Lokal  │             │    │
│  │ └────────┘ └────────┘ └────────┘ └────────┘             │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 5: TIM KAMI                                             │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H2: Tim di Balik Juri Lingua                             │    │
│  │                                                          │    │
│  │ ┌──────────┐  ┌──────────┐  ┌──────────┐                │    │
│  │ │ [Foto]   │  │ [Foto]   │  │ [Foto]   │                │    │
│  │ │ Nama     │  │ Nama     │  │ Nama     │                │    │
│  │ │ Jabatan  │  │ Jabatan  │  │ Jabatan  │                │    │
│  │ │ Bio 2    │  │ Bio 2    │  │ Bio 2    │                │    │
│  │ │ baris    │  │ baris    │  │ baris    │                │    │
│  │ └──────────┘  └──────────┘  └──────────┘                │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 6: ANGKA PENCAPAIAN                                     │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐     │    │
│  │ │   200+   │ │    50+   │ │   98%    │ │    4     │     │    │
│  │ │ Naskah   │ │  Klien   │ │ Tingkat  │ │ Layanan  │     │    │
│  │ │ Disunting│ │  Aktif   │ │ Kepuasan │ │ Utama    │     │    │
│  │ └──────────┘ └──────────┘ └──────────┘ └──────────┘     │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│  SECTION 7: CTA — Bergabung / Kontak                             │
├──────────────────────────────────────────────────────────────────┤
│  [FOOTER]                                                        │
└──────────────────────────────────────────────────────────────────┘
```

### Elemen Kepercayaan

1. **Cerita pendiri** — humanisasi brand, menunjukkan empati
2. **Foto tim nyata** — bukan stock photo, membangun kesan "real people"
3. **Visi & Misi tertulis** — menunjukkan keseriusan organisasi
4. **Angka pencapaian** — social proof kuantitatif
5. **Nilai-nilai** — menunjukkan integritas dan profesionalisme

---

## Halaman 5: Kontak

### Tujuan Halaman

Memberikan **semua saluran komunikasi** yang dibutuhkan calon klien untuk menghubungi Juri Lingua. Halaman ini harus membuat klien merasa bahwa bantuan hanya **satu klik** jauhnya.

### Target Pengguna

Semua persona — terutama yang punya pertanyaan spesifik sebelum memesan, atau institusi yang ingin diskusi kemitraan.

### Struktur Layout

```
┌──────────────────────────────────────────────────────────────────┐
│  [NAVBAR]                                                        │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 1: HERO                                                 │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H1: Ada Pertanyaan? Kami Siap Membantu.                  │    │
│  │ P: Tim kami merespons dalam waktu kurang dari 2 jam      │    │
│  │    pada hari kerja.                                      │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 2: CHANNEL KONTAK                                       │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ ┌────────────────┐ ┌────────────────┐ ┌────────────────┐ │    │
│  │ │ 💬 WhatsApp     │ │ 📧 Email       │ │ 📞 Telepon     │ │    │
│  │ │ 0812-xxxx-xxxx │ │ hello@juri     │ │ (021) xxx-xxxx│ │    │
│  │ │ Respon < 1 jam │ │ lingua.id      │ │ Senin–Jumat   │ │    │
│  │ │ [Chat Sekarang]│ │ Respon < 2 jam │ │ 09.00–17.00   │ │    │
│  │ │                │ │ [Kirim Email]  │ │ [Telepon]     │ │    │
│  │ └────────────────┘ └────────────────┘ └────────────────┘ │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 3: FORMULIR KONTAK                                      │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ ┌─────────────────────────┬──────────────────────────┐   │    │
│  │ │ H2: Kirim Pesan         │                          │   │    │
│  │ │                         │  Jam Operasional:        │   │    │
│  │ │ Nama Lengkap: [_____]   │  Senin–Jumat: 09–17 WIB │   │    │
│  │ │ Email:        [_____]   │  Sabtu: 09–13 WIB       │   │    │
│  │ │ No. WhatsApp: [_____]   │  Minggu: Libur          │   │    │
│  │ │ Subjek:       [▾ Pilih] │                          │   │    │
│  │ │  • Tanya Layanan        │  Alamat:                 │   │    │
│  │ │  • Tanya Harga          │  Jl. ... No. ...         │   │    │
│  │ │  • Kemitraan Institusi  │  Samarinda, Kaltim      │   │    │
│  │ │  • Keluhan              │  75xxx                   │   │    │
│  │ │  • Lainnya              │                          │   │    │
│  │ │ Pesan:        [_____]   │  [Google Maps Embed]     │   │    │
│  │ │               [_____]   │                          │   │    │
│  │ │                         │                          │   │    │
│  │ │ [Kirim Pesan →]         │                          │   │    │
│  │ └─────────────────────────┴──────────────────────────┘   │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│  [FOOTER]                                                        │
└──────────────────────────────────────────────────────────────────┘
```

### Elemen Kepercayaan

1. **SLA respons** — "Respon < 2 jam" menunjukkan komitmen
2. **Multiple channel** — Bukan cuma form, ada WhatsApp, email, telepon
3. **Jam operasional jelas** — Transparansi ketersediaan
4. **Alamat fisik + Google Maps** — Menunjukkan bisnis nyata, bukan anonim
5. **Dropdown subjek** — Menunjukkan organisasi internal yang rapih

---

## Halaman 6: FAQ

### Tujuan Halaman

Menjawab **semua pertanyaan umum** yang menghambat konversi. Setiap jawaban harus mengarahkan pembaca ke aksi selanjutnya. FAQ yang baik mengurangi beban customer service dan meningkatkan kepercayaan.

### Target Pengguna

Semua persona — terutama yang masih ragu dan ingin jawaban spesifik sebelum memesan.

### Struktur Layout

```
┌──────────────────────────────────────────────────────────────────┐
│  [NAVBAR]                                                        │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 1: HERO + SEARCH                                        │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H1: Pusat Bantuan & FAQ                                  │    │
│  │ P: Temukan jawaban untuk pertanyaan Anda.                │    │
│  │                                                          │    │
│  │ [🔍 Cari pertanyaan...                              ]    │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 2: KATEGORI FAQ                                         │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ Tab/Pill: [Umum] [Layanan] [Harga] [Pembayaran]         │    │
│  │           [Keamanan] [Revisi] [Institusi]                │    │
│  │                                                          │    │
│  │ KATEGORI: UMUM                                           │    │
│  │ ┌──────────────────────────────────────────────────┐     │    │
│  │ │ ► Apa itu Juri Lingua Academica?                  │     │    │
│  │ │ ► Siapa yang menggunakan layanan ini?             │     │    │
│  │ │ ► Apakah naskah saya aman?                        │     │    │
│  │ │ ► Berapa lama proses pengerjaan?                  │     │    │
│  │ │ ► Apakah editor kalian native speaker?            │     │    │
│  │ └──────────────────────────────────────────────────┘     │    │
│  │                                                          │    │
│  │ KATEGORI: HARGA & PEMBAYARAN                             │    │
│  │ ┌──────────────────────────────────────────────────┐     │    │
│  │ │ ► Bagaimana cara menghitung biaya?                │     │    │
│  │ │ ► Metode pembayaran apa yang tersedia?            │     │    │
│  │ │ ► Apakah bisa bayar pakai dana hibah?             │     │    │
│  │ │ ► Apakah ada diskon mahasiswa?                    │     │    │
│  │ │ ► Bagaimana cara mendapatkan Surat Penawaran?     │     │    │
│  │ │ ► Apakah bisa minta invoice?                      │     │    │
│  │ └──────────────────────────────────────────────────┘     │    │
│  │                                                          │    │
│  │ ... (dst per kategori)                                   │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 3: MASIH ADA PERTANYAAN?                                │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ H2: Masih Ada Pertanyaan?                                │    │
│  │ P: Tim kami siap membantu Anda.                          │    │
│  │                                                          │    │
│  │ [Chat WhatsApp]    [Kirim Email]    [Konsultasi Gratis]  │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│  [FOOTER]                                                        │
└──────────────────────────────────────────────────────────────────┘
```

### Elemen Kepercayaan

1. **Search bar** — menunjukkan basis pengetahuan yang terorganisir
2. **Kategori terstruktur** — menunjukkan profesionalisme
3. **Jawaban yang mengarahkan ke aksi** — setiap jawaban berisi link CTA yang relevan
4. **Fallback "Masih ada pertanyaan?"** — menunjukkan aksesibilitas tim

---

## Halaman 7: Konsultasi Gratis

### Tujuan Halaman

Menjadi **jalur konversi low-commitment** bagi calon klien yang belum siap memesan langsung. Konsultasi gratis berfungsi sebagai **lead capture** sekaligus **trust builder** — memungkinkan tim Juri Lingua mendemonstrasikan keahlian dan meyakinkan calon klien secara personal.

### Target Pengguna

| Persona | Alasan Konsultasi |
|---------|-------------------|
| Dian (S2) | Tidak tahu layanan mana yang tepat |
| Dr. Rina | Ingin tahu detail layanan sebelum ajukan dana hibah |
| Ahmad (S3) | Punya paper dengan masalah kompleks (similarity + AI + bahasa) |
| Prof. Widodo | Diskusi kemitraan institusi |

### Struktur Layout

```
┌──────────────────────────────────────────────────────────────────┐
│  [NAVBAR]                                                        │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 1: HERO                                                 │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ Eyebrow: KONSULTASI GRATIS                               │    │
│  │ H1: Bingung Mulai dari Mana?                             │    │
│  │     Konsultasikan Gratis dengan Tim Kami.                 │    │
│  │ P: Kami akan membantu menganalisis kebutuhan naskah       │    │
│  │    Anda dan merekomendasikan layanan terbaik.             │    │
│  │                                                          │    │
│  │ ✅ 100% gratis, tanpa komitmen                            │    │
│  │ ✅ Respon dalam 2 jam (hari kerja)                        │    │
│  │ ✅ Via WhatsApp atau video call                           │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  SECTION 2: FORMULIR KONSULTASI                                  │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ ┌─────────────────────────┬──────────────────────────┐   │    │
│  │ │ H2: Ceritakan Kebutuhan │  APA YANG ANDA DAPATKAN  │   │    │
│  │ │     Anda                │                          │   │    │
│  │ │                         │  ✅ Analisis naskah gratis│   │    │
│  │ │ Nama:      [________]   │  ✅ Rekomendasi layanan   │   │    │
│  │ │ Email:     [________]   │  ✅ Estimasi biaya &      │   │    │
│  │ │ WhatsApp:  [________]   │     waktu pengerjaan     │   │    │
│  │ │                         │  ✅ Saran jurnal target   │   │    │
│  │ │ Status:    [▾ Pilih]    │     (opsional)           │   │    │
│  │ │  • Dosen                │                          │   │    │
│  │ │  • Peneliti             │  ─────────────────────   │   │    │
│  │ │  • Mahasiswa S2         │                          │   │    │
│  │ │  • Mahasiswa S3         │  💬 "Tim konsultan kami   │   │    │
│  │ │  • Institusi            │  sudah membantu 200+     │   │    │
│  │ │  • Lainnya              │  akademisi menemukan     │   │    │
│  │ │                         │  solusi tepat untuk      │   │    │
│  │ │ Layanan diminati:       │  naskah mereka."         │   │    │
│  │ │  □ English Editing      │                          │   │    │
│  │ │  □ Similarity Check     │  [Avatar stack + rating] │   │    │
│  │ │  □ AI Humanization      │                          │   │    │
│  │ │  □ Publication Assist.  │                          │   │    │
│  │ │  □ Belum tahu           │                          │   │    │
│  │ │                         │                          │   │    │
│  │ │ Ceritakan masalah Anda: │                          │   │    │
│  │ │ [____________________]  │                          │   │    │
│  │ │ [____________________]  │                          │   │    │
│  │ │                         │                          │   │    │
│  │ │ Upload naskah (opsional)│                          │   │    │
│  │ │ [📄 Drag & drop .docx]  │                          │   │    │
│  │ │                         │                          │   │    │
│  │ │ Preferensi konsultasi:  │                          │   │    │
│  │ │  ○ WhatsApp Chat        │                          │   │    │
│  │ │  ○ Video Call (Zoom)    │                          │   │    │
│  │ │  ○ Email saja           │                          │   │    │
│  │ │                         │                          │   │    │
│  │ │ [Ajukan Konsultasi →]   │                          │   │    │
│  │ └─────────────────────────┴──────────────────────────┘   │    │
│  └──────────────────────────────────────────────────────────┘    │
│                                                                  │
├──────────────────────────────────────────────────────────────────┤
│  [FOOTER]                                                        │
└──────────────────────────────────────────────────────────────────┘
```

### Elemen Kepercayaan

1. **"100% gratis, tanpa komitmen"** — menghilangkan rasa takut hidden sales
2. **"Respon dalam 2 jam"** — SLA yang jelas
3. **Benefit list** — apa yang didapat dari konsultasi
4. **Avatar stack + rating** — social proof
5. **Upload opsional** — menunjukkan keseriusan dalam membantu

---

## Halaman 8: Login

### Tujuan Halaman

Memberikan akses cepat dan aman ke dashboard klien. Halaman login harus **sederhana, cepat, dan reassuring** — meyakinkan bahwa data mereka aman.

### Target Pengguna

Klien yang sudah terdaftar, editor, dan admin.

### Struktur Layout

```
┌──────────────────────────────────────────────────────────────────┐
│  [NAVBAR — Minimal: Logo + Link "Daftar"]                        │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  ┌───────────────────────────────────────────────────────────┐   │
│  │                                                           │   │
│  │  ┌────────────────────┬──────────────────────────────┐    │   │
│  │  │                    │                              │    │   │
│  │  │  PANEL KIRI        │  PANEL KANAN                 │    │   │
│  │  │  (Ilustrasi/Brand) │  (Form Login)                │    │   │
│  │  │                    │                              │    │   │
│  │  │  [Logo JL besar]   │  H2: Masuk ke Akun Anda      │    │   │
│  │  │                    │                              │    │   │
│  │  │  Tagline:          │  Email:                      │    │   │
│  │  │  "Dari Manuskrip   │  [___________________]       │    │   │
│  │  │   ke Publikasi"    │                              │    │   │
│  │  │                    │  Kata Sandi:                 │    │   │
│  │  │  [Ilustrasi         │  [___________________] 👁    │    │   │
│  │  │   abstrak           │                              │    │   │
│  │  │   akademik:         │  □ Ingat saya                │    │   │
│  │  │   buku, jurnal,     │                              │    │   │
│  │  │   pen, graduation   │  [Masuk →]                   │    │   │
│  │  │   cap]              │                              │    │   │
│  │  │                    │  Lupa kata sandi?             │    │   │
│  │  │                    │                              │    │   │
│  │  │  Trust badges:     │  ────── atau masuk dengan ── │    │   │
│  │  │  🔒 Terenkripsi    │                              │    │   │
│  │  │  📋 200+ Naskah    │  [G] Masuk dengan Google     │    │   │
│  │  │                    │                              │    │   │
│  │  │                    │  Belum punya akun?           │    │   │
│  │  │                    │  Daftar Gratis               │    │   │
│  │  │                    │                              │    │   │
│  │  └────────────────────┴──────────────────────────────┘    │   │
│  │                                                           │   │
│  └───────────────────────────────────────────────────────────┘   │
│                                                                  │
│  Footer mini: © 2026 Juri Lingua · Kebijakan Privasi · Bantuan  │
└──────────────────────────────────────────────────────────────────┘
```

### Komponen yang Dibutuhkan

| No | Komponen | Keterangan |
|----|----------|------------|
| 1 | `InputField` | Email + Password (dengan toggle show/hide) |
| 2 | `Checkbox` | "Ingat saya" |
| 3 | `ButtonPrimary` | "Masuk →" (full-width) |
| 4 | `SocialLoginButton` | Google OAuth (opsional untuk Fase 2) |
| 5 | `TextLink` | "Lupa kata sandi?", "Daftar Gratis" |
| 6 | `BrandPanel` | Panel kiri dengan ilustrasi + trust badges |

### Elemen Kepercayaan

1. **🔒 Ikon gembok + "Terenkripsi"** — reassuring keamanan
2. **Ilustrasi brand** — bukan halaman kosong, terasa profesional
3. **"200+ Naskah Disunting"** — reminder social proof
4. **Link kebijakan privasi** — transparansi

---

## Halaman 9: Registrasi

### Tujuan Halaman

Mengonversi visitor menjadi **pengguna terdaftar** dengan proses yang **secepat dan sesederhana mungkin** — minimal field, maksimal konversi.

### Target Pengguna

Visitor baru dari Homepage, halaman layanan, atau referral yang sudah yakin ingin menggunakan layanan.

### Struktur Layout

```
┌──────────────────────────────────────────────────────────────────┐
│  [NAVBAR — Minimal: Logo + Link "Masuk"]                         │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  ┌───────────────────────────────────────────────────────────┐   │
│  │                                                           │   │
│  │  ┌────────────────────┬──────────────────────────────┐    │   │
│  │  │                    │                              │    │   │
│  │  │  PANEL KIRI        │  PANEL KANAN                 │    │   │
│  │  │  (Value Props)     │  (Form Registrasi)           │    │   │
│  │  │                    │                              │    │   │
│  │  │  H2: Daftar Gratis │  H2: Buat Akun Anda         │    │   │
│  │  │  dan Mulai         │                              │    │   │
│  │  │  Sekarang          │  Nama Lengkap:               │    │   │
│  │  │                    │  [___________________]       │    │   │
│  │  │  ✅ Gratis, tanpa   │                              │    │   │
│  │  │     kartu kredit   │  Email:                      │    │   │
│  │  │  ✅ Word count      │  [___________________]       │    │   │
│  │  │     otomatis       │                              │    │   │
│  │  │  ✅ Harga transparan│  No. WhatsApp:               │    │   │
│  │  │  ✅ Tracking real-  │  [___________________]       │    │   │
│  │  │     time           │                              │    │   │
│  │  │  ✅ Sertifikat QR   │  Kata Sandi:                │    │   │
│  │  │     Code           │  [___________________] 👁    │    │   │
│  │  │                    │                              │    │   │
│  │  │  ─────────────     │  Konfirmasi Kata Sandi:      │    │   │
│  │  │                    │  [___________________] 👁    │    │   │
│  │  │  💬 Testimoni mini: │                              │    │   │
│  │  │  "Proses mudah dan │  Status: (opsional)          │    │   │
│  │  │   hasil luar biasa"│  [▾ Dosen / Peneliti / S2 /  │    │   │
│  │  │  — Dr. Rina, FK    │     S3 / Institusi / Lainnya]│    │   │
│  │  │    Unmul            │                              │    │   │
│  │  │                    │  □ Saya setuju dengan        │    │   │
│  │  │                    │    Ketentuan Layanan dan      │    │   │
│  │  │                    │    Kebijakan Privasi          │    │   │
│  │  │                    │                              │    │   │
│  │  │                    │  [Daftar Sekarang →]          │    │   │
│  │  │                    │                              │    │   │
│  │  │                    │  ──── atau daftar dengan ─── │    │   │
│  │  │                    │                              │    │   │
│  │  │                    │  [G] Daftar dengan Google    │    │   │
│  │  │                    │                              │    │   │
│  │  │                    │  Sudah punya akun? Masuk     │    │   │
│  │  │                    │                              │    │   │
│  │  └────────────────────┴──────────────────────────────┘    │   │
│  └───────────────────────────────────────────────────────────┘   │
│                                                                  │
│  Footer mini: © 2026 Juri Lingua · Kebijakan Privasi · Bantuan  │
└──────────────────────────────────────────────────────────────────┘
```

### Alur Pengguna

```
Klik "Daftar Gratis" (dari mana saja)
        │
        ▼
    /register
        │
        ├── Isi form (Nama, Email, WA, Password, Status)
        │         │
        │         ├── Validasi real-time:
        │         │   • Email format valid ✅
        │         │   • Password minimal 8 karakter ✅
        │         │   • Password match ✅
        │         │
        │         └── Klik [Daftar Sekarang]
        │
        ├── ATAU: Klik [Daftar dengan Google]
        │
        ▼
    Email verifikasi terkirim
        │
        ▼
    Klik link verifikasi → /dashboard (redirect)
        │
        ▼
    Welcome modal: "Selamat datang! Pesan layanan pertama Anda"
                   [Pesan Sekarang →]  [Nanti dulu]
```

### Elemen Kepercayaan

1. **"Gratis, tanpa kartu kredit"** — menghilangkan rasa takut biaya tersembunyi
2. **Value proposition bullet points** — mengingatkan apa yang didapat
3. **Testimoni mini** — social proof langsung di halaman registrasi
4. **Checkbox ketentuan layanan** — menunjukkan legalitas
5. **Minimal fields** — hanya 5–6 field, tidak overwhelming

---

## Halaman 10: Dashboard Klien

### Tujuan Halaman

Menjadi **pusat kendali** klien untuk memantau semua pesanan, mengunduh file hasil, mengelola dokumen, dan mengakses fitur administrasi (Surat Penawaran, riwayat pembayaran).

### Target Pengguna

Klien yang sudah login — terutama Persona Ahmad, Dr. Rina, dan Dian.

### Struktur Layout

```
┌──────────────────────────────────────────────────────────────────┐
│  [TOP BAR — Full Width]                                          │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ [☰ Toggle]  Juri Lingua    [🔔 2]  [Avatar ▾ Nama User]  │    │
│  └──────────────────────────────────────────────────────────┘    │
├──────────────┬───────────────────────────────────────────────────┤
│              │                                                   │
│  SIDEBAR     │  MAIN CONTENT AREA                                │
│  (260px)     │                                                   │
│              │  ┌────────────────────────────────────────────┐   │
│  ┌─────────┐ │  │                                            │   │
│  │ 🏠       │ │  │  HALAMAN: BERANDA                          │   │
│  │ Beranda  │ │  │                                            │   │
│  │          │ │  │  Greeting: "Selamat sore, Ahmad! 👋"        │   │
│  │ 📋       │ │  │                                            │   │
│  │ Pesanan  │ │  │  ┌──────────┐ ┌──────────┐ ┌──────────┐   │   │
│  │  ├ Semua │ │  │  │ Pesanan  │ │ Pesanan  │ │ Total    │   │   │
│  │  ├ Aktif │ │  │  │ Aktif    │ │ Selesai  │ │ Penge-   │   │   │
│  │  └ Selesai│ │  │  │    2     │ │   12     │ │ luaran   │   │   │
│  │          │ │  │  │          │ │          │ │ Rp 4.8jt │   │   │
│  │ 📤       │ │  │  └──────────┘ └──────────┘ └──────────┘   │   │
│  │ Pesan    │ │  │                                            │   │
│  │ Baru     │ │  │  ┌────────────────────────────────────┐    │   │
│  │          │ │  │  │  PESANAN AKTIF                      │    │   │
│  │ 📄       │ │  │  │                                    │    │   │
│  │ Dokumen  │ │  │  │  ┌────────────────────────────┐    │    │   │
│  │  ├ Unggah│ │  │  │  │ #JL-2026-0142             │    │    │   │
│  │  ├ Hasil │ │  │  │  │ English Editing · Cepat    │    │    │   │
│  │  └ Sertif│ │  │  │  │ 2,450 kata                │    │    │   │
│  │          │ │  │  │  │ Status: [████████░░] 75%   │    │    │   │
│  │ 💰       │ │  │  │  │ "Sedang disunting editor"  │    │    │   │
│  │ Keuangan │ │  │  │  │ Est. selesai: 17 Juni 2026 │    │    │   │
│  │  ├ Riwayat│ │  │  │  │ [Lihat Detail →]           │    │    │   │
│  │  └ Quo-  │ │  │  │  └────────────────────────────┘    │    │   │
│  │   tation │ │  │  │                                    │    │   │
│  │          │ │  │  │  ┌────────────────────────────┐    │    │   │
│  │ ⚙️       │ │  │  │  │ #JL-2026-0139             │    │    │   │
│  │ Pengatur-│ │  │  │  │ AI Humanization · Standar  │    │    │   │
│  │ an       │ │  │  │  │ Status: [██████████] 100%  │    │    │   │
│  │  ├ Profil│ │  │  │  │ ✅ SELESAI — Siap diunduh   │    │    │   │
│  │  └ Keaman│ │  │  │  │ [Unduh Hasil ↓] [Sertif ↓]│    │    │   │
│  │   an     │ │  │  │  └────────────────────────────┘    │    │   │
│  │          │ │  │  └────────────────────────────────────┘    │   │
│  │ 💬       │ │  │                                            │   │
│  │ Bantuan  │ │  │  ┌────────────────────────────────────┐    │   │
│  │          │ │  │  │  AKTIVITAS TERBARU                  │    │   │
│  └─────────┘ │  │  │  • 12:30 — Editor menyelesaikan #139│    │   │
│              │  │  │  • 10:15 — #142 mulai disunting       │    │   │
│              │  │  │  • Kemarin — Pembayaran #142 diterima │    │   │
│              │  │  └────────────────────────────────────┘    │   │
│              │  │                                            │   │
│              │  └────────────────────────────────────────────┘   │
│              │                                                   │
├──────────────┴───────────────────────────────────────────────────┤
│  [Mini Footer: © 2026 Juri Lingua · Bantuan · v1.2.0]           │
└──────────────────────────────────────────────────────────────────┘
```

### Sub-Halaman Dashboard

#### 10a. Pesanan → Detail Pesanan (`/dashboard/pesanan/{id}`)

```
┌────────────────────────────────────────────────────────────────┐
│                                                                │
│  ← Kembali ke Daftar Pesanan                                  │
│                                                                │
│  H2: Pesanan #JL-2026-0142                                     │
│  Badge: [Sedang Disunting]    Tanggal Pesan: 10 Juni 2026      │
│                                                                │
│  ┌─────────────────────────────────────────────────────────┐   │
│  │  TIMELINE STATUS (horizontal)                            │   │
│  │  [✅ Dipesan] → [✅ Dibayar] → [●  Disunting] → [Selesai] │   │
│  └─────────────────────────────────────────────────────────┘   │
│                                                                │
│  ┌──────────────────────┬──────────────────────────────────┐   │
│  │  INFO PESANAN        │  FILE & DOKUMEN                   │   │
│  │                      │                                   │   │
│  │  Layanan: EE         │  📥 NASKAH ASLI                   │   │
│  │  Durasi: Cepat       │  manuscript_v1.docx (245 KB)      │   │
│  │  Jumlah Kata: 2,450  │  [Unduh ↓]                        │   │
│  │  Tarif: Rp 300/kata  │                                   │   │
│  │  Total: Rp 735.000   │  📤 HASIL EDITING                 │   │
│  │  Editor: Rina P.     │  (Belum tersedia — sedang          │   │
│  │  Est. Selesai: 17/6  │   dikerjakan editor)               │   │
│  │                      │                                   │   │
│  │  Catatan Klien:      │  🏅 SERTIFIKAT                    │   │
│  │  "Tolong fokus di    │  (Akan tersedia setelah selesai)   │   │
│  │   bagian Discussion" │                                   │   │
│  └──────────────────────┴──────────────────────────────────┘   │
│                                                                │
│  ┌─────────────────────────────────────────────────────────┐   │
│  │  RIWAYAT AKTIVITAS                                       │   │
│  │  • 11 Jun 12:30 — Editor Rina P. mulai mengerjakan       │   │
│  │  • 10 Jun 15:00 — Pembayaran dikonfirmasi (Midtrans)     │   │
│  │  • 10 Jun 14:45 — Pesanan dibuat oleh Ahmad              │   │
│  └─────────────────────────────────────────────────────────┘   │
│                                                                │
│  [Ajukan Re-editing]  [Hubungi CS]                             │
│                                                                │
└────────────────────────────────────────────────────────────────┘
```

#### 10b. Pesan Baru (`/dashboard/pesan-baru`)

```
Flow sama dengan halaman checkout /pesan, namun embedded di dalam dashboard layout (dengan sidebar tetap visible).
```

#### 10c. Keuangan → Quotation (`/dashboard/keuangan/quotation`)

```
┌────────────────────────────────────────────────────────────────┐
│  H2: Surat Penawaran & Quotation                              │
│                                                                │
│  Tabel:                                                        │
│  No. Surat | Pesanan | Tanggal | Status | Aksi                │
│  QUO-001   | #JL-142 | 10 Jun  | Aktif  | [📄 Unduh PDF]      │
│  QUO-002   | #JL-135 | 01 Jun  | Expired| [📄 Unduh PDF]      │
│                                                                │
│  [Ajukan Surat Penawaran Baru →]                               │
└────────────────────────────────────────────────────────────────┘
```

### Komponen yang Dibutuhkan

| No | Komponen | Keterangan |
|----|----------|------------|
| 1 | `Sidebar` | Collapsible sidebar dengan ikon + label, active state |
| 2 | `TopBar` | Logo, notifikasi bell badge, avatar dropdown |
| 3 | `StatCard` | Kartu KPI (angka besar + label + ikon) |
| 4 | `OrderCard` | Kartu pesanan dengan progress bar, status badge, quick actions |
| 5 | `StatusTimeline` | Timeline horizontal 4–6 step dengan status aktif |
| 6 | `FileDownloadZone` | Area unduh file dengan ikon tipe file, ukuran, tombol download |
| 7 | `ActivityLog` | Timeline vertikal aktivitas terbaru |
| 8 | `QuotationTable` | Tabel surat penawaran dengan aksi download |
| 9 | `NotificationBell` | Bell icon + red dot counter, dropdown list notifikasi |
| 10 | `EmptyState` | Ilustrasi + pesan ketika belum ada pesanan |

### CTA Utama & Sekunder

| CTA | Teks | Lokasi | Tujuan |
|-----|------|--------|--------|
| **Utama** | "Pesan Baru →" | Sidebar + Beranda | `/dashboard/pesan-baru` |
| **Per Order** | "Lihat Detail →" | Order card | `/dashboard/pesanan/{id}` |
| **Download** | "Unduh Hasil ↓" | Detail pesanan (selesai) | Download file |
| **Download** | "Unduh Sertifikat ↓" | Detail pesanan (selesai) | Download PDF sertifikat |
| **Sekunder** | "Ajukan Re-editing" | Detail pesanan | Buka form re-editing |
| **Sekunder** | "Ajukan Surat Penawaran" | Halaman keuangan | Buka flow quotation |

### Alur Pengguna

```
Login → /dashboard (Beranda)
    │
    ├── Lihat Pesanan Aktif → Klik "Lihat Detail" → /dashboard/pesanan/{id}
    │       │
    │       ├── Status: Selesai → [Unduh Hasil] + [Unduh Sertifikat]
    │       ├── Status: Aktif → Lihat progress & estimasi selesai
    │       └── Ingin revisi → [Ajukan Re-editing]
    │
    ├── Klik "Pesan Baru" → /dashboard/pesan-baru (checkout flow)
    │
    ├── Klik "Keuangan > Quotation" → Lihat/unduh Surat Penawaran
    │
    ├── Klik "Dokumen > Sertifikat" → Lihat & unduh semua sertifikat
    │
    └── Klik "Pengaturan" → Edit profil, ganti password
```

### Elemen Kepercayaan

1. **Progress bar real-time** — menunjukkan transparansi proses
2. **Estimasi tanggal selesai** — klien tahu kapan hasil siap
3. **Activity log timestamped** — bukti bahwa ada orang bekerja di naskah mereka
4. **File download zone** — mudah dan jelas, tidak harus email/chat
5. **Sertifikat QR Code** — bisa diverifikasi publik
6. **Riwayat pembayaran** — transparansi keuangan

---

## Lampiran: Ringkasan CTA per Halaman

| Halaman | CTA Utama | CTA Sekunder | CTA Tersier |
|---------|-----------|-------------|-------------|
| **Homepage** | Pesan Sekarang → | Daftar Gratis | Konsultasi Gratis |
| **Detail Layanan** | Pesan {Layanan} → | Konsultasi Gratis | Lihat Harga Lengkap |
| **Harga** | Pesan → (per paket) | Ajukan Penawaran | Hubungi Tim Bisnis |
| **Tentang Kami** | Mulai Sekarang → | Hubungi Kami | — |
| **Kontak** | Kirim Pesan → | Chat WhatsApp | Kirim Email |
| **FAQ** | (per jawaban) | Chat WhatsApp | Konsultasi Gratis |
| **Konsultasi** | Ajukan Konsultasi → | Chat WhatsApp | — |
| **Login** | Masuk → | Daftar Gratis | Lupa Kata Sandi |
| **Registrasi** | Daftar Sekarang → | Masuk | Daftar dengan Google |
| **Dashboard** | Pesan Baru → | Unduh Hasil ↓ | Ajukan Quotation |

---

## Lampiran: Ringkasan Trust Elements per Halaman

| Halaman | Trust Elements |
|---------|---------------|
| **Homepage** | Avatar stack, badge jurnal, statistik, testimoni, perbandingan kompetitor, mockup Surat Penawaran |
| **Detail Layanan** | Rating & review count, before/after slider, checklist cakupan, timeline proses, FAQ |
| **Harga** | "Tanpa biaya tersembunyi", kalkulator real-time, fitur per paket, FAQ harga |
| **Tentang Kami** | Cerita pendiri, foto tim, visi-misi, angka pencapaian, nilai perusahaan |
| **Kontak** | SLA respons, multiple channel, alamat fisik, Google Maps, jam operasional |
| **FAQ** | Search bar, kategori terstruktur, fallback kontak |
| **Konsultasi** | "Gratis tanpa komitmen", SLA respons, benefit list, avatar + rating |
| **Login** | 🔒 enkripsi badge, ilustrasi brand, social proof mini |
| **Registrasi** | "Gratis tanpa kartu kredit", value props, testimoni mini |
| **Dashboard** | Progress bar, estimasi tanggal, activity log, sertifikat QR, file download |

---

*Dokumen ini adalah panduan desain dan implementasi frontend. Semua spesifikasi harus divalidasi dengan user testing setelah implementasi awal.*

**© 2026 Juri Lingua Academica. Hak Cipta Dilindungi.**
