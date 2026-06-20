<x-guest-layout>
    <div class="auth-form-header">
        <h1>Buat Akun Gratis</h1>
        <p>Daftar dalam 30 detik — langsung akses semua layanan penyuntingan akademik kami.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="auth-field">
            <label for="name" class="auth-label">Nama Lengkap</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="auth-input {{ $errors->has('name') ? 'error' : '' }}"
                placeholder="Dr. Rina Kartika"
                required
                autofocus
                autocomplete="name"
            >
            @error('name')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div class="auth-field">
            <label for="email" class="auth-label">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="auth-input {{ $errors->has('email') ? 'error' : '' }}"
                placeholder="nama@universitas.ac.id"
                required
                autocomplete="username"
            >
            @error('email')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- WhatsApp (optional field — we keep the form minimal but useful) -->
        <div class="auth-field">
            <label for="phone" class="auth-label">No. WhatsApp <span style="color:var(--gray-400);font-weight:400;">(opsional)</span></label>
            <input
                id="phone"
                type="tel"
                name="phone"
                value="{{ old('phone') }}"
                class="auth-input {{ $errors->has('phone') ? 'error' : '' }}"
                placeholder="0812-xxxx-xxxx"
                autocomplete="tel"
            >
            @error('phone')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Universitas -->
        <div class="auth-field">
            <label for="university" class="auth-label">Universitas / Afiliasi <span style="color:var(--gray-400);font-weight:400;">(opsional)</span></label>
            <input
                id="university"
                type="text"
                name="university"
                value="{{ old('university') }}"
                class="auth-input {{ $errors->has('university') ? 'error' : '' }}"
                placeholder="Universitas Indonesia"
                autocomplete="organization"
            >
            @error('university')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Fakultas -->
        <div class="auth-field">
            <label for="faculty" class="auth-label">Fakultas / Departemen <span style="color:var(--gray-400);font-weight:400;">(opsional)</span></label>
            <input
                id="faculty"
                type="text"
                name="faculty"
                value="{{ old('faculty') }}"
                class="auth-input {{ $errors->has('faculty') ? 'error' : '' }}"
                placeholder="Fakultas Kedokteran"
            >
            @error('faculty')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="auth-field">
            <label for="password" class="auth-label">Kata Sandi</label>
            <div class="auth-input-wrap">
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="auth-input {{ $errors->has('password') ? 'error' : '' }}"
                    placeholder="Minimal 8 karakter"
                    required
                    autocomplete="new-password"
                >
                <button type="button" class="auth-pw-toggle" onclick="togglePassword('password')">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
            @error('password')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="auth-field">
            <label for="password_confirmation" class="auth-label">Konfirmasi Kata Sandi</label>
            <div class="auth-input-wrap">
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    class="auth-input"
                    placeholder="Ketik ulang kata sandi"
                    required
                    autocomplete="new-password"
                >
                <button type="button" class="auth-pw-toggle" onclick="togglePassword('password_confirmation')">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
            @error('password_confirmation')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit -->
        <button type="submit" class="auth-btn" style="margin-top:8px;">
            Daftar Sekarang
            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg>
        </button>
    </form>

    <div class="auth-divider">
        <span>Sudah punya akun?</span>
    </div>

    <div class="auth-alt-link">
        <a href="{{ route('login') }}">Masuk ke Akun Anda →</a>
    </div>
</x-guest-layout>
