<x-guest-layout>
    <div class="auth-form-header">
        <h1>Masuk ke Akun Anda</h1>
        <p>Selamat datang kembali! Masuk untuk memantau pesanan dan mengunduh hasil editing Anda.</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="auth-session-status">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="auth-field">
            <label for="email" class="auth-label">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="auth-input {{ $errors->has('email') ? 'error' : '' }}"
                placeholder="nama@email.com"
                required
                autofocus
                autocomplete="username"
            >
            @error('email')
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
                    placeholder="Masukkan kata sandi"
                    required
                    autocomplete="current-password"
                >
                <button type="button" class="auth-pw-toggle" onclick="togglePassword('password')">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
            @error('password')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember & Forgot -->
        <div class="auth-row">
            <label class="auth-checkbox-label">
                <input type="checkbox" name="remember" id="remember_me">
                Ingat saya
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="auth-forgot">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <!-- Submit -->
        <button type="submit" class="auth-btn">
            Masuk
            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg>
        </button>
    </form>

    <div class="auth-divider">
        <span>Belum punya akun?</span>
    </div>

    <div class="auth-alt-link">
        <a href="{{ route('register') }}">Daftar Gratis Sekarang →</a>
    </div>
</x-guest-layout>
