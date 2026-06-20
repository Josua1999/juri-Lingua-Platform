<x-guest-layout>
    <div class="auth-form-header">
        <h1>Lupa Kata Sandi?</h1>
        <p>Tidak masalah — masukkan alamat email Anda dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi baru.</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="auth-session-status">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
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

        <!-- Submit -->
        <button type="submit" class="auth-btn">
            Kirim Tautan Reset
            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg>
        </button>
    </form>

    <div class="auth-divider">
        <span>Ingat kata sandi Anda?</span>
    </div>

    <div class="auth-alt-link">
        <a href="{{ route('login') }}">← Kembali ke halaman masuk</a>
    </div>
</x-guest-layout>
