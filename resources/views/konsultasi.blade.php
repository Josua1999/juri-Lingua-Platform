<x-public-layout
    :pageTitle="'Konsultasi Gratis'"
    :metaDescription="'Konsultasikan kebutuhan naskah akademik Anda secara gratis dengan tim Juri Lingua. Analisis naskah, rekomendasi layanan, dan estimasi biaya — tanpa komitmen.'"
    :breadcrumbs="[['label' => 'Konsultasi Gratis', 'url' => route('konsultasi')]]"
    :showCta="false"
>

@push('styles')
<style>
    .consult-hero-benefits {
        display: flex;
        justify-content: center;
        gap: 24px;
        margin-top: 24px;
        flex-wrap: wrap;
    }

    .consult-hero-benefit {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 600;
        color: var(--dark);
    }

    .consult-hero-benefit .check {
        width: 22px;
        height: 22px;
        border-radius: 6px;
        background: rgba(46,125,91,0.1);
        color: var(--success);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    /* Form Layout */
    .consult-layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 40px;
        align-items: start;
    }

    .consult-form-card {
        background: var(--white);
        border: 1px solid var(--gray-200);
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.04);
    }

    .consult-form-card h2 {
        font-size: 24px;
        margin-bottom: 24px;
    }

    /* Form fields (reuse from kontak styles) */
    .form-field { margin-bottom: 20px; }
    .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 8px; }
    .form-input, .form-select, .form-textarea {
        width: 100%; padding: 13px 16px; border: 1.5px solid var(--gray-200); border-radius: 14px;
        font-size: 14px; font-family: inherit; color: var(--dark); background: var(--white);
        outline: none; transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus {
        border-color: var(--teal); box-shadow: 0 0 0 4px rgba(83,122,122,0.1);
    }
    .form-input.error { border-color: var(--error); }
    .form-error { font-size: 12px; color: var(--error); margin-top: 4px; }
    .form-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238A9BA0' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 16px center; padding-right: 40px;
    }
    .form-textarea { min-height: 120px; resize: vertical; }

    /* Checkbox group */
    .checkbox-group { display: flex; flex-direction: column; gap: 10px; }
    .checkbox-item {
        display: flex; align-items: center; gap: 10px;
        font-size: 14px; color: var(--dark); cursor: pointer;
    }
    .checkbox-item input[type="checkbox"] {
        width: 18px; height: 18px; accent-color: var(--teal); cursor: pointer;
    }

    /* Radio group */
    .radio-group { display: flex; flex-direction: column; gap: 10px; }
    .radio-item {
        display: flex; align-items: center; gap: 10px;
        font-size: 14px; color: var(--dark); cursor: pointer;
    }
    .radio-item input[type="radio"] {
        width: 18px; height: 18px; accent-color: var(--teal); cursor: pointer;
    }

    /* Info Sidebar */
    .consult-sidebar { display: flex; flex-direction: column; gap: 24px; }

    .consult-info-card {
        background: var(--gray-50); border: 1px solid var(--gray-100);
        border-radius: 20px; padding: 28px 24px;
    }

    .consult-info-card h4 {
        font-family: 'Inter', sans-serif; font-size: 12px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 1.2px; color: var(--navy);
        margin-bottom: 16px;
    }

    .consult-benefit-list { list-style: none; }
    .consult-benefit-list li {
        display: flex; align-items: center; gap: 10px;
        padding: 8px 0; font-size: 13px; color: var(--dark);
    }
    .consult-benefit-list li .check {
        width: 20px; height: 20px; border-radius: 6px;
        background: rgba(46,125,91,0.1); color: var(--success);
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; flex-shrink: 0;
    }

    .consult-testimonial {
        padding: 20px; background: var(--white);
        border: 1px solid var(--gray-100); border-radius: 16px;
    }

    .consult-testimonial p {
        font-size: 13px; line-height: 1.6; color: var(--gray-600);
        font-style: italic; margin-bottom: 12px;
    }

    .consult-testimonial-author {
        font-size: 12px; font-weight: 700; color: var(--navy);
    }

    .consult-testimonial-role {
        font-size: 11px; color: var(--gray-400);
    }

    .form-success {
        padding: 16px 20px; background: rgba(46,125,91,0.06);
        border: 1px solid rgba(46,125,91,0.15); border-radius: 14px;
        font-size: 14px; color: var(--success); margin-bottom: 24px;
    }

    @media (max-width: 1024px) {
        .consult-layout { grid-template-columns: 1fr; }
    }
</style>
@endpush

<!-- Hero -->
<div class="page-hero">
    <div class="page-hero-eyebrow">Konsultasi Gratis</div>
    <h1>Bingung Mulai dari Mana?<br>Konsultasikan Gratis dengan Tim Kami.</h1>
    <p>Kami akan membantu menganalisis kebutuhan naskah Anda dan merekomendasikan layanan terbaik tanpa biaya apa pun.</p>

    <div class="consult-hero-benefits">
        <span class="consult-hero-benefit"><span class="check">✓</span> 100% gratis, tanpa komitmen</span>
        <span class="consult-hero-benefit"><span class="check">✓</span> Respon dalam 2 jam</span>
        <span class="consult-hero-benefit"><span class="check">✓</span> Via WhatsApp atau video call</span>
    </div>
</div>

<!-- Form + Sidebar -->
<section class="pub-section" style="padding-top:0;">
    <div class="consult-layout">
        <!-- Form -->
        <div class="consult-form-card">
            <h2>Ceritakan Kebutuhan Anda</h2>

            @if(session('success'))
            <div class="form-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('konsultasi.submit') }}">
                @csrf
                <div class="form-field">
                    <label class="form-label" for="consult-name">Nama Lengkap</label>
                    <input type="text" id="consult-name" name="name" class="form-input {{ $errors->has('name') ? 'error' : '' }}" value="{{ old('name') }}" required>
                    @error('name')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-field">
                    <label class="form-label" for="consult-email">Email</label>
                    <input type="email" id="consult-email" name="email" class="form-input {{ $errors->has('email') ? 'error' : '' }}" value="{{ old('email') }}" required>
                    @error('email')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-field">
                    <label class="form-label" for="consult-phone">No. WhatsApp</label>
                    <input type="text" id="consult-phone" name="phone" class="form-input {{ $errors->has('phone') ? 'error' : '' }}" value="{{ old('phone') }}" placeholder="0812xxxxxxxx" required>
                    @error('phone')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-field">
                    <label class="form-label" for="consult-status">Status Anda</label>
                    <select id="consult-status" name="status" class="form-select" required>
                        <option value="">Pilih status...</option>
                        <option value="dosen" {{ old('status') == 'dosen' ? 'selected' : '' }}>Dosen</option>
                        <option value="peneliti" {{ old('status') == 'peneliti' ? 'selected' : '' }}>Peneliti</option>
                        <option value="mahasiswa_s2" {{ old('status') == 'mahasiswa_s2' ? 'selected' : '' }}>Mahasiswa S2</option>
                        <option value="mahasiswa_s3" {{ old('status') == 'mahasiswa_s3' ? 'selected' : '' }}>Mahasiswa S3</option>
                        <option value="institusi" {{ old('status') == 'institusi' ? 'selected' : '' }}>Institusi</option>
                        <option value="lainnya" {{ old('status') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>
                <div class="form-field">
                    <label class="form-label">Layanan yang Diminati</label>
                    <div class="checkbox-group">
                        <label class="checkbox-item"><input type="checkbox" name="services[]" value="english_editing"> English Editing</label>
                        <label class="checkbox-item"><input type="checkbox" name="services[]" value="similarity_check"> Similarity Check</label>
                        <label class="checkbox-item"><input type="checkbox" name="services[]" value="ai_humanization"> AI Humanization</label>
                        <label class="checkbox-item"><input type="checkbox" name="services[]" value="publication_assistance"> Publication Assistance</label>
                        <label class="checkbox-item"><input type="checkbox" name="services[]" value="belum_tahu"> Belum tahu</label>
                    </div>
                </div>
                <div class="form-field">
                    <label class="form-label" for="consult-message">Ceritakan Masalah Anda</label>
                    <textarea id="consult-message" name="message" class="form-textarea {{ $errors->has('message') ? 'error' : '' }}" placeholder="Contoh: Saya punya paper untuk jurnal Scopus Q2, tapi similarity 40% dan bahasa Inggrisnya perlu diperbaiki..." required>{{ old('message') }}</textarea>
                    @error('message')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-field">
                    <label class="form-label">Preferensi Konsultasi</label>
                    <div class="radio-group">
                        <label class="radio-item"><input type="radio" name="preference" value="whatsapp" checked> WhatsApp Chat</label>
                        <label class="radio-item"><input type="radio" name="preference" value="video"> Video Call (Zoom/Google Meet)</label>
                        <label class="radio-item"><input type="radio" name="preference" value="email"> Email saja</label>
                    </div>
                </div>
                <button type="submit" class="btn-primary" style="width:100%;justify-content:center;">
                    Ajukan Konsultasi Gratis
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg>
                </button>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="consult-sidebar">
            <div class="consult-info-card">
                <h4>Apa yang Anda Dapatkan</h4>
                <ul class="consult-benefit-list">
                    <li><span class="check">✓</span> Analisis naskah gratis</li>
                    <li><span class="check">✓</span> Rekomendasi layanan yang tepat</li>
                    <li><span class="check">✓</span> Estimasi biaya & waktu pengerjaan</li>
                    <li><span class="check">✓</span> Saran jurnal target (opsional)</li>
                    <li><span class="check">✓</span> Tanpa komitmen apa pun</li>
                </ul>
            </div>

            <div class="consult-info-card">
                <h4>Testimoni</h4>
                <div class="consult-testimonial">
                    <p>"Tim konsultan Juri Lingua sangat membantu. Mereka menganalisis paper saya dengan detail dan merekomendasikan layanan yang tepat. Paper saya akhirnya diterima di jurnal Scopus Q2!"</p>
                    <div class="consult-testimonial-author">Dr. Rina Kartika</div>
                    <div class="consult-testimonial-role">Dosen FK, Universitas Mulawarman</div>
                </div>
            </div>

            <div class="consult-info-card" style="text-align:center;">
                <h4>Sudah Yakin?</h4>
                <p style="font-size:13px;color:var(--gray-600);margin-bottom:14px;">Langsung pesan layanan tanpa konsultasi.</p>
                <a href="{{ route('checkout') }}" class="btn-primary" style="font-size:13px;padding:10px 24px;width:100%;justify-content:center;">Pesan Sekarang</a>
            </div>
        </div>
    </div>
</section>

</x-public-layout>
