<section style="display: flex; flex-direction: column; gap: 16px;">
    <header>
        <h3 class="panel-card-title" style="font-size: 18px; color: var(--panel-danger); display: flex; align-items: center; gap: 8px;">
            ⚠️ {{ __('Hapus Akun') }}
        </h3>
        <p style="font-size: 13px; color: var(--panel-text-secondary); margin-top: 4px;">
            {{ __('Setelah akun Anda dihapus, semua sumber daya dan data di dalamnya akan dihapus secara permanen. Sebelum menghapus akun, silakan unduh data atau informasi penting yang ingin Anda simpan.') }}
        </p>
    </header>

    <div>
        <button
            class="panel-btn"
            style="background: #fee2e2; color: #dc2626;"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        >
            {{ __('Hapus Akun Saya') }}
        </button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" style="padding: 28px; display: flex; flex-direction: column; gap: 20px;">
            @csrf
            @method('delete')

            <div>
                <h4 style="font-size: 18px; font-weight: 700; color: var(--panel-text); margin: 0; display: flex; align-items: center; gap: 8px;">
                    🚨 {{ __('Apakah Anda yakin ingin menghapus akun?') }}
                </h4>
                <p style="font-size: 13px; color: var(--panel-text-secondary); margin-top: 8px; line-height: 1.5;">
                    {{ __('Tindakan ini tidak dapat dibatalkan. Semua data Anda akan dihapus secara permanen. Silakan masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun.') }}
                </p>
            </div>

            <div>
                <label class="panel-label" for="password" style="font-size: 11px;">{{ __('Kata Sandi Konfirmasi') }}</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="panel-input"
                    placeholder="{{ __('Masukkan Kata Sandi Anda') }}"
                    style="max-width: 100%;"
                    required
                />
                @if($errors->userDeletion->get('password'))
                    <p style="color: var(--panel-danger); font-size: 12px; margin-top: 6px; font-weight: 500;">
                        {{ $errors->userDeletion->get('password')[0] }}
                    </p>
                @endif
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 8px; border-top: 1px solid var(--panel-border); padding-top: 20px;">
                <button type="button" class="panel-btn panel-btn-outline" x-on:click="$dispatch('close')">
                    {{ __('Batal') }}
                </button>

                <button type="submit" class="panel-btn" style="background: #dc2626; color: #ffffff;">
                    {{ __('Ya, Hapus Akun Secara Permanen') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>

