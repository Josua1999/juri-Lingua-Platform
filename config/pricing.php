<?php

/**
 * Juri Lingua — Pricing Matrix Configuration
 *
 * All prices are in Indonesian Rupiah (IDR) per word.
 * Speed tier multipliers adjust the base rate.
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Service Pricing (Rp per word)
    |--------------------------------------------------------------------------
    */

    'services' => [
        'proofreading' => [
            'label' => 'Proofreading Plus',
            'description' => 'Pemeriksaan tata bahasa, ejaan, dan tanda baca.',
            'standard'   => 200,
            'fast'       => 300,
            'super_fast' => 400,
        ],
        'english_editing' => [
            'label' => 'English Editing',
            'description' => 'Penyuntingan substansi, gaya, dan struktur kalimat.',
            'standard'   => 250,
            'fast'       => 350,
            'super_fast' => 450,
        ],
        'humbot' => [
            'label' => 'Humbot (AI Bypass)',
            'description' => 'Konversi teks AI agar lolos deteksi AI-checker.',
            'standard'   => 300,
            'fast'       => 400,
            'super_fast' => 500,
        ],
        'plagiarism' => [
            'label' => 'Pengecekan Plagiarisme',
            'description' => 'Pengecekan dan perbaikan tingkat plagiarisme.',
            'standard'   => 250,
            'fast'       => 350,
            'super_fast' => 450,
        ],
        're_editing' => [
            'label' => '1x Pengeditan ulang (Berlaku 1 Tahun)',
            'description' => 'Hindari penolakan jurnal karena masalah bahasa dengan menggunakan layanan pengecekan ulang terjangkau.',
            'standard'   => 1500000,
            'fast'       => 1500000,
            'super_fast' => 1500000,
            'flat_price' => 1500000,
        ],
        'graphical_abstract' => [
            'label' => 'Pembuatan Abstrak Grafis',
            'description' => 'Dapatkan abstrak grafis yang sesuai dengan persyaratan jurnal Anda dan siap untuk disubmit.',
            'standard'   => 2940000,
            'fast'       => 2940000,
            'super_fast' => 2940000,
            'flat_price' => 2940000,
        ],
        'publication_assistance' => [
            'label' => 'Publication Assistance',
            'description' => 'Bantuan end-to-end publikasi jurnal (formatting, cover letter, & rekomendasi jurnal).',
            'standard'   => 1500000,
            'fast'       => 2000000,
            'super_fast' => 2500000,
            'is_flat'    => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Speed Tiers
    |--------------------------------------------------------------------------
    */

    'speed_tiers' => [
        'standard' => [
            'label'    => 'Paket Standar',
            'subtitle' => '2–3 Pekan',
            'min_days' => 14,
            'max_days' => 21,
        ],
        'fast' => [
            'label'    => 'Paket Cepat',
            'subtitle' => '1–2 Pekan',
            'min_days' => 7,
            'max_days' => 14,
        ],
        'super_fast' => [
            'label'    => 'Paket Super Cepat',
            'subtitle' => '< 1 Pekan',
            'min_days' => 3,
            'max_days' => 7,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Minimum Order
    |--------------------------------------------------------------------------
    */

    'minimum_word_count' => 500,
    'minimum_price' => 100000, // Rp 100.000

];
