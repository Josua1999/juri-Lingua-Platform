<x-public-layout
    :pageTitle="'Kontak'"
    :metaDescription="'Hubungi tim Juri Lingua Academica melalui WhatsApp, email, atau telepon. Kami merespons dalam waktu kurang dari 2 jam.'"
    :breadcrumbs="[['label' => 'Kontak', 'url' => route('kontak')]]"
>

@push('styles')
<style>
    /* Stunning animated background for page-hero */
    .kontak-hero-wrap {
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 80% 20%, rgba(83, 122, 122, 0.06) 0%, transparent 40%),
                    radial-gradient(circle at 10% 80%, rgba(11, 19, 48, 0.04) 0%, transparent 45%);
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        padding: 40px 0 20px;
    }

    /* Channel Cards */
    .channel-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 64px;
    }

    .channel-card {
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

    .channel-card:hover {
        transform: translateY(-4px);
        border-color: rgba(83, 122, 122, 0.2);
        box-shadow: 0 20px 48px rgba(11, 19, 48, 0.06);
        background: rgba(255, 255, 255, 0.75);
    }

    .channel-icon {
        width: 48px; height: 48px; border-radius: 14px;
        background: var(--gray-50); border: 1px solid var(--gray-100);
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 20px;
        color: var(--gray-500);
        transition: all 0.3s ease;
    }
    
    .channel-card:hover .channel-icon {
        background: var(--navy);
        border-color: var(--navy);
        color: var(--white);
    }

    .channel-icon svg { width: 22px; height: 22px; color: currentColor; stroke-width: 1.5; }

    .channel-card h3 {
        font-size: 18px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 6px;
    }

    .channel-card .detail {
        font-size: 14px;
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 4px;
    }

    .channel-card .sla {
        font-size: 11px;
        color: var(--gray-400);
        margin-bottom: 20px;
    }

    /* Contact Form */
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 40px;
        align-items: start;
    }

    .form-card {
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 16px 40px rgba(11, 19, 48, 0.03);
    }

    .form-card h2 {
        font-size: 24px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 24px;
    }

    .form-field {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 8px;
    }

    .form-input, .form-select, .form-textarea {
        width: 100%;
        padding: 14px 18px;
        border: 1px solid rgba(0, 0, 0, 0.06);
        border-radius: 14px;
        font-size: 14px;
        font-weight: 500;
        color: var(--dark);
        background: rgba(255, 255, 255, 0.65);
        backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
        outline: none;
        transition: all 0.3s ease;
    }

    .form-input:focus, .form-select:focus, .form-textarea:focus {
        border-color: var(--teal);
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 8px 24px rgba(83, 122, 122, 0.08);
    }

    .form-input.error, .form-select.error, .form-textarea.error {
        border-color: var(--error);
    }

    .form-error {
        font-size: 12px;
        color: var(--error);
        margin-top: 4px;
    }

    .form-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238A9BA0' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        padding-right: 40px;
    }

    .form-textarea {
        min-height: 120px;
        resize: vertical;
    }

    /* Info Sidebar */
    .info-sidebar {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .info-card {
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 20px;
        padding: 32px 24px;
        box-shadow: 0 16px 40px rgba(11, 19, 48, 0.03);
    }

    .info-card h4 {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--navy);
        margin-bottom: 16px;
    }

    .info-card p {
        font-size: 13px;
        line-height: 1.7;
        color: var(--gray-600);
    }

    .info-hours {
        list-style: none;
    }

    .info-hours li {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        font-size: 13px;
        border-bottom: 1px solid var(--gray-100);
    }

    .info-hours li:last-child { border-bottom: none; }

    .info-hours .day { color: var(--dark); font-weight: 600; }
    .info-hours .time { color: var(--gray-600); }

    /* Success Message */
    .form-success {
        padding: 16px 20px;
        background: rgba(46,125,91,0.06);
        border: 1px solid rgba(46,125,91,0.15);
        border-radius: 14px;
        font-size: 14px;
        color: var(--success);
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    @media (max-width: 1024px) {
        .channel-grid { grid-template-columns: 1fr; max-width: 400px; margin-left: auto; margin-right: auto; }
        .contact-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

<!-- Hero -->
<div class="kontak-hero-wrap">
    <div class="page-hero">
        <div class="page-hero-eyebrow">Kontak</div>
        <h1>Ada Pertanyaan? Kami Siap Membantu.</h1>
        <p>Tim kami merespons dalam waktu kurang dari 2 jam pada hari kerja. Hubungi kami melalui channel manapun yang paling nyaman bagi Anda.</p>
    </div>
</div>

<!-- Channel Cards -->
<section class="pub-section" style="padding-top:0;">
    <div class="channel-grid">
        <a href="https://wa.me/6281234567890" target="_blank" class="channel-card">
            <div class="channel-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            </div>
            <h3>WhatsApp</h3>
            <div class="detail">0812-xxxx-xxxx</div>
            <div class="sla">Respon &lt; 1 jam (hari kerja)</div>
            <span class="btn-primary" style="font-size:13px;padding:10px 20px;border-radius:12px;">Chat Sekarang</span>
        </a>
        
        <a href="mailto:hello@jurilingua.id" class="channel-card">
            <div class="channel-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <h3>Email</h3>
            <div class="detail">hello@jurilingua.id</div>
            <div class="sla">Respon &lt; 2 jam (hari kerja)</div>
            <span class="btn-secondary" style="font-size:13px;padding:10px 20px;border-radius:12px;">Kirim Email</span>
        </a>
        
        <a href="tel:05411234567" class="channel-card">
            <div class="channel-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.684.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            </div>
            <h3>Telepon</h3>
            <div class="detail">(0541) 123-4567</div>
            <div class="sla">Senin–Jumat, 09.00–17.00 WITA</div>
            <span class="btn-secondary" style="font-size:13px;padding:10px 20px;border-radius:12px;">Telepon Kami</span>
        </a>
    </div>
</section>

<!-- Contact Form + Info -->
<section class="pub-section-alt">
    <div class="pub-section">
        <div class="contact-grid">
            <!-- Form -->
            <div class="form-card">
                <h2>Kirim Pesan</h2>

                @if(session('success'))
                <div class="form-success">
                    {{ session('success') }}
                </div>
                @endif

                <form method="POST" action="{{ route('kontak.submit') }}">
                    @csrf
                    <div class="form-field">
                        <label class="form-label" for="contact-name">Nama Lengkap</label>
                        <input type="text" id="contact-name" name="name" class="form-input {{ $errors->has('name') ? 'error' : '' }}" value="{{ old('name') }}" placeholder="Dr. Rina Kartika" required>
                        @error('name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-field">
                        <label class="form-label" for="contact-email">Email</label>
                        <input type="email" id="contact-email" name="email" class="form-input {{ $errors->has('email') ? 'error' : '' }}" value="{{ old('email') }}" placeholder="rina@unmul.ac.id" required>
                        @error('email')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-field">
                        <label class="form-label" for="contact-phone">No. WhatsApp <span style="color:var(--gray-400);font-weight:400">(opsional)</span></label>
                        <input type="text" id="contact-phone" name="phone" class="form-input" value="{{ old('phone') }}" placeholder="0812xxxxxxxx">
                    </div>
                    <div class="form-field">
                        <label class="form-label" for="contact-subject">Subjek</label>
                        <select id="contact-subject" name="subject" class="form-select {{ $errors->has('subject') ? 'error' : '' }}" required>
                            <option value="">Pilih subjek...</option>
                            <option value="tanya_layanan" {{ old('subject') == 'tanya_layanan' ? 'selected' : '' }}>Tanya Layanan</option>
                            <option value="tanya_harga" {{ old('subject') == 'tanya_harga' ? 'selected' : '' }}>Tanya Harga</option>
                            <option value="kemitraan" {{ old('subject') == 'kemitraan' ? 'selected' : '' }}>Kemitraan Institusi</option>
                            <option value="keluhan" {{ old('subject') == 'keluhan' ? 'selected' : '' }}>Keluhan</option>
                            <option value="lainnya" {{ old('subject') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('subject')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-field">
                        <label class="form-label" for="contact-message">Pesan</label>
                        <textarea id="contact-message" name="message" class="form-textarea {{ $errors->has('message') ? 'error' : '' }}" placeholder="Ceritakan kebutuhan atau pertanyaan Anda..." required>{{ old('message') }}</textarea>
                        @error('message')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn-primary" style="width:100%;justify-content:center;border-radius:14px;padding:14px 0;">
                        Kirim Pesan
                        <svg viewBox="0 0 20 20" fill="currentColor" style="width:16px;height:16px;margin-left:6px;"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg>
                    </button>
                </form>
            </div>

            <!-- Info Sidebar -->
            <div class="info-sidebar">
                <div class="info-card">
                    <h4>Jam Operasional</h4>
                    <ul class="info-hours">
                        <li><span class="day">Senin — Jumat</span><span class="time">09.00 — 17.00 WITA</span></li>
                        <li><span class="day">Sabtu</span><span class="time">09.00 — 13.00 WITA</span></li>
                        <li><span class="day">Minggu</span><span class="time">Libur</span></li>
                    </ul>
                </div>

                <div class="info-card">
                    <h4>Alamat Kantor</h4>
                    <p>Samarinda, Kalimantan Timur<br>Indonesia</p>
                </div>

                <div class="info-card">
                    <h4>Butuh Bantuan Cepat?</h4>
                    <p style="margin-bottom:20px;">Konsultasikan kebutuhan naskah Anda secara gratis — kami akan merekomendasikan layanan terbaik.</p>
                    <a href="{{ route('konsultasi') }}" class="btn-secondary" style="font-size:13px;padding:10px 20px;width:100%;justify-content:center;border-radius:12px;">Konsultasi Gratis</a>
                </div>
            </div>
        </div>
    </div>
</section>

</x-public-layout>
