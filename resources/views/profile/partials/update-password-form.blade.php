<form method="post" action="{{ route('password.update') }}" class="profile-form">
    @csrf
    @method('put')

    @foreach ([
        'current_password' => ['current_password', 'current-password'],
        'password' => ['new_password', 'new-password'],
        'password_confirmation' => ['confirm_password', 'new-password'],
    ] as $field => [$label, $autocomplete])
        <div>
            <x-input-label :for="'update_password_'.$field" :value="__('account_profile.'.$label)" />
            <x-text-input :id="'update_password_'.$field" :name="$field" type="password" :autocomplete="$autocomplete"
                :aria-invalid="$errors->updatePassword->has($field) ? 'true' : 'false'" :aria-describedby="'profile-'.$field.'-errors'" />
            <div id="profile-{{ $field }}-errors"><x-input-error :messages="$errors->updatePassword->get($field)" /></div>
        </div>
    @endforeach

    <div class="profile-actions">
        <button class="profile-button" type="submit">{{ __('account_profile.update_password') }}</button>

        @if (session('status') === 'password-updated')
            <p class="profile-feedback" role="status">{{ __('account_profile.password_saved') }}</p>
        @endif
    </div>
</form>
