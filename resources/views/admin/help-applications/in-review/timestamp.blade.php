@if ($timestamp)
    <time datetime="{{ $timestamp->toIso8601String() }}">{{ $timestamp->format('Y-m-d H:i') }}</time>
@else
    Unavailable / <span lang="ar" dir="rtl">غير متاح</span>
@endif
