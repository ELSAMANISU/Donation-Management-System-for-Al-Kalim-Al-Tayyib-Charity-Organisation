@props(['label'])

<span data-admin-label="{{ $label }}">{{ __('administration.'.$label, [], app()->getLocale() === 'ar' ? 'ar' : 'en') }}</span>
