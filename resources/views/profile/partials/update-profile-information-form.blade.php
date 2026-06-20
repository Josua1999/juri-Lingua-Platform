<section>
    <header style="margin-bottom: 24px;">
        <h3 class="panel-card-title" style="font-size: 18px; display: flex; align-items: center; gap: 8px;">
            👤 {{ __('Informasi Profil') }}
        </h3>
        <p style="font-size: 13px; color: var(--panel-text-secondary); margin-top: 4px;">
            {{ __('Perbarui informasi akun, nama lengkap, dan alamat email Anda.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" style="display: flex; flex-direction: column; gap: 20px;">
        @csrf
        @method('patch')

        <div>
            <label class="panel-label" for="name">{{ __('Nama Lengkap') }}</label>
            <input id="name" name="name" type="text" class="panel-input" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            @if($errors->get('name'))
                <p style="color: var(--panel-danger); font-size: 12px; margin-top: 6px; font-weight: 500;">
                    {{ $errors->get('name')[0] }}
                </p>
            @endif
        </div>

        <div>
            <label class="panel-label" for="email">{{ __('Alamat Email') }}</label>
            <input id="email" name="email" type="email" class="panel-input" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            @if($errors->get('email'))
                <p style="color: var(--panel-danger); font-size: 12px; margin-top: 6px; font-weight: 500;">
                    {{ $errors->get('email')[0] }}
                </p>
            @endif

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div style="margin-top: 12px; padding: 12px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px;">
                    <p style="font-size: 12.5px; color: #92400e; margin: 0; display: flex; align-items: center; gap: 6px;">
                        ⚠️ {{ __('Alamat email Anda belum terverifikasi.') }}
                        <button form="send-verification" style="background: none; border: none; padding: 0; text-decoration: underline; color: var(--panel-accent); font-weight: 600; cursor: pointer; font-size: 12.5px;">
                            {{ __('Klik di sini untuk mengirim ulang email verifikasi.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p style="margin-top: 8px; font-weight: 600; font-size: 12px; color: #166534;">
                            {{ __('Tautan verifikasi baru telah dikirim ke alamat email Anda.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div style="display: flex; align-items: center; gap: 16px; margin-top: 8px;">
            <button type="submit" class="panel-btn panel-btn-primary">
                {{ __('Simpan Perubahan') }}
            </button>

            @if (session('status') === 'profile-updated' || session('status') === 'profile-updated-success')
                <span
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    style="font-size: 13px; color: #166534; font-weight: 600; display: flex; align-items: center; gap: 6px;"
                >
                    ✓ {{ __('Berhasil disimpan.') }}
                </span>
            @endif
        </div>
    </form>
</section>

