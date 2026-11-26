<form method="post" action="{{ route('donations.outcome', $checkout + ['action' => 'cancellation']) }}">
    @csrf
    <button class="checkout-text checkout-cancel" type="submit">{{ __('checkout.cancel') }}</button>
</form>
