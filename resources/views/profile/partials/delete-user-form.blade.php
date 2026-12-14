<div class="profile-danger">
    <h3>{{ __('account_profile.delete_account') }}</h3>
    <p>{{ __('account_profile.delete_description') }}</p>

    <button type="button" class="profile-button profile-button-danger"
        x-on:click="$dispatch('open-modal', 'confirm-user-deletion')">
        {{ __('account_profile.delete_account') }}
    </button>
</div>

<x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" maxWidth="lg" focusable>
    <div class="profile-delete-dialog" role="dialog" aria-modal="true" aria-labelledby="profile-delete-title" aria-describedby="profile-delete-description"
        @if ($errors->userDeletion->isNotEmpty()) x-init="$nextTick(() => $refs.deletionPassword.focus())" @endif>
        <h2 id="profile-delete-title">{{ __('account_profile.delete_confirmation') }}</h2>
        <p id="profile-delete-description">{{ __('account_profile.delete_prompt') }}</p>

        <form method="post" action="{{ route('profile.destroy') }}" class="profile-form">
            @csrf
            @method('delete')

            <div>
                <x-input-label for="password" :value="__('account_profile.current_password')" />
                <x-text-input id="password" name="password" type="password" autocomplete="current-password" x-ref="deletionPassword"
                    :aria-invalid="$errors->userDeletion->has('password') ? 'true' : 'false'" aria-describedby="profile-deletion-errors" />
                <div id="profile-deletion-errors"><x-input-error :messages="$errors->userDeletion->get('password')" /></div>
            </div>

            <div class="profile-actions">
                <button type="button" class="profile-button profile-button-neutral" x-on:click="$dispatch('close')">
                    {{ __('account_profile.cancel') }}
                </button>
                <button type="submit" class="profile-button profile-button-danger">{{ __('account_profile.delete_account') }}</button>
            </div>
        </form>
    </div>
</x-modal>
