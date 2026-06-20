<section>
    <header style="margin-bottom: 24px;">
        <h3 class="panel-card-title" style="font-size: 18px; display: flex; align-items: center; gap: 8px;">
            🔑 {{ __('Perbarui Kata Sandi') }}
        </h3>
        <p style="font-size: 13px; color: var(--panel-text-secondary); margin-top: 4px;">
            {{ __('Pastikan akun Anda menggunakan kata sandi yang kuat dan aman.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" style="display: flex; flex-direction: column; gap: 20px;">
        @csrf
        @method('put')

        <div>
            <label class="panel-label" for="update_password_current_password">{{ __('Kata Sandi Saat Ini') }}</label>
            <input id="update_password_current_password" name="current_password" type="password" class="panel-input" autocomplete="current-password" />
            @if($errors->updatePassword->get('current_password'))
                <p style="color: var(--panel-danger); font-size: 12px; margin-top: 6px; font-weight: 500;">
                    {{ $errors->updatePassword->get('current_password')[0] }}
                </p>
            @endif
        </div>

        <div>
            <label class="panel-label" for="update_password_password">{{ __('Kata Sandi Baru') }}</label>
            <input id="update_password_password" name="password" type="password" class="panel-input" autocomplete="new-password" />
            @if($errors->updatePassword->get('password'))
                <p style="color: var(--panel-danger); font-size: 12px; margin-top: 6px; font-weight: 500;">
                    {{ $errors->updatePassword->get('password')[0] }}
                </p>
            @endif
        </div>

        <div>
            <label class="panel-label" for="update_password_password_confirmation">{{ __('Konfirmasi Kata Sandi Baru') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="panel-input" autocomplete="new-password" />
            @if($errors->updatePassword->get('password_confirmation'))
                <p style="color: var(--panel-danger); font-size: 12px; margin-top: 6px; font-weight: 500;">
                    {{ $errors->updatePassword->get('password_confirmation')[0] }}
                </p>
            @endif
        </div>

        <div style="display: flex; align-items: center; gap: 16px; margin-top: 8px;">
            <button type="submit" class="panel-btn panel-btn-primary">
                {{ __('Perbarui Sandi') }}
            </button>

            @if (session('status') === 'password-updated')
                <span
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    style="font-size: 13px; color: #166534; font-weight: 600; display: flex; align-items: center; gap: 6px;"
                >
                    ✓ {{ __('Berhasil diperbarui.') }}
                </span>
            @endif
        </div>
    </form>
</section>

