@props(['label'])

<span data-report-label="{{ $label }}">{{ __('admin_reports.'.$label, [], app()->getLocale() === 'ar' ? 'ar' : 'en') }}</span>
