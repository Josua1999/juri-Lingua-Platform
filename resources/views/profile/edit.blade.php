<x-panel-layout
    :pageTitle="'Pengaturan Profil'"
    :greeting="'Pengaturan Profil'"
    :headerSub="'Kelola informasi pribadi, perbarui kata sandi, dan atur keamanan akun Anda'"
>
    <div class="panel-animate" style="display: grid; grid-template-columns: 1fr; gap: 24px;">
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; align-items: start;">
            
            {{-- Column Left: Profile Information --}}
            <div class="panel-card" style="margin-bottom: 0; display: flex; flex-direction: column; gap: 20px;">
                @include('profile.partials.update-profile-information-form')
            </div>

            {{-- Column Right: Password Update & Delete Account --}}
            <div style="display: flex; flex-direction: column; gap: 24px;">
                
                {{-- Card 2: Update Password --}}
                <div class="panel-card" style="margin-bottom: 0;">
                    @include('profile.partials.update-password-form')
                </div>

                {{-- Card 3: Delete Account --}}
                <div class="panel-card" style="margin-bottom: 0; border-left: 4px solid var(--panel-danger);">
                    @include('profile.partials.delete-user-form')
                </div>

            </div>

        </div>

    </div>
</x-panel-layout>

