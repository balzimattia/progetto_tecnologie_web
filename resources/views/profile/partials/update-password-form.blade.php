<section>
    <header style="margin-bottom: 15px;">
        <h2 style="font-size: 18px; font-weight: 500; color: #111827;">
            {{ __('Modifica Password') }}
        </h2>
    </header>

    <form method="post" action="{{ route('password.update', $user->id) }}">
        @csrf
        @method('put')

        <div style="margin-top:8px; width:100%;">
            <x-input-label for="update_password_password" :value="__('Nuova Password')" />
            <x-text-input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="off"
                style="margin-top:4px; display:block; width:100%;"
            />
            <x-input-error :messages="$errors->updatePassword->get('password')" />
        </div>

        <div style="margin-top:8px; width:100%;">
            <x-input-label for="update_password_password_confirmation" :value="__('Conferma Password')" />
            <x-text-input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="off"
                style="margin-top:4px; display:block; width:100%;"
            />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
        </div>

        <div style="display:flex; align-items:center; gap:10px; margin-top:12px;">
            <x-primary-button type="submit">
                {{ __('Salva') }}
            </x-primary-button>

            @if (session('status') === 'password-updated')
                <p id="password-saved" style="font-size:14px; color:#4b5563;">
                    {{ __('Salvato.') }}
                </p>
            @endif
        </div>
    </form>
</section>

