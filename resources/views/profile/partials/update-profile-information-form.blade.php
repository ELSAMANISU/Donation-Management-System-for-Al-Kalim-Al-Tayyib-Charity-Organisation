<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}" class="profile-form">
    @csrf
    @method('patch')

    <div>
        <x-input-label for="name" :value="__('account_profile.name')" />
        <x-text-input id="name" name="name" type="text" dir="auto" :value="old('name', $user->name)" required autocomplete="name"
            :aria-invalid="$errors->has('name') ? 'true' : 'false'" aria-describedby="profile-name-errors" />
        <div id="profile-name-errors"><x-input-error :messages="$errors->get('name')" /></div>
    </div>

    <div>
        <x-input-label for="email" :value="__('account_profile.email')" />
        <x-text-input id="email" name="email" type="email" dir="ltr" :value="old('email', $user->email)" required autocomplete="username"
            :aria-invalid="$errors->has('email') ? 'true' : 'false'" aria-describedby="profile-email-errors" />
        <div id="profile-email-errors"><x-input-error :messages="$errors->get('email')" /></div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="profile-verification">
                <p>{{ __('account_profile.unverified_email') }}</p>
                <button type="submit" form="send-verification">{{ __('account_profile.resend_verification') }}</button>

                @if (session('status') === 'verification-link-sent')
                    <p class="profile-feedback" role="status">{{ __('account_profile.verification_sent') }}</p>
                @endif
            </div>
        @endif
    </div>

    <div class="profile-actions">
        <button class="profile-button" type="submit">{{ __('account_profile.save_changes') }}</button>

        @if (session('status') === 'profile-updated')
            <p class="profile-feedback" role="status">{{ __('account_profile.profile_saved') }}</p>
        @endif
    </div>
</form>
