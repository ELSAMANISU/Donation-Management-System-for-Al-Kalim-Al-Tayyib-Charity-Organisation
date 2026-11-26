<x-app-layout>
    @php
        $locale = app()->getLocale() === 'ar' ? 'ar' : 'en';
        $translations = [
            'en' => __('admin_reports', [], 'en'),
            'ar' => __('admin_reports', [], 'ar'),
        ];
        $panels = [
            'overview' => 'donations',
            'statuses' => 'statuses',
            'reconciliation' => 'reconciliation',
        ];
    @endphp
    <link rel="stylesheet" href="{{ asset('css/admin-reports.css') }}">
    <script src="{{ asset('js/admin-reports.js') }}" defer></script>

    <div class="admin-reports" data-admin-reports lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
        <header class="report-heading">
            <h1><x-report-text label="title" /></h1>
            <div class="report-meta">
                <p><x-report-text label="sandbox" /></p>
                <p><x-report-text label="generated" /> <time dir="ltr">{{ $report->generatedAt }}</time> · <x-report-text label="utc" /></p>
            </div>
        </header>

        <nav class="report-tabs" data-report-tabs aria-labelledby="report-tabs-label">
            <span class="sr-only" id="report-tabs-label"><x-report-text label="title" /></span>
            @foreach ($panels as $name => $partial)
                <a id="report-tab-{{ $name }}" href="#report-{{ $name }}" data-report-tab aria-controls="report-{{ $name }}">
                    <x-report-text :label="$name" />
                </a>
            @endforeach
        </nav>

        @if ($report->warnings)
            <details class="report-integrity">
                <summary><x-report-text label="integrity" /></summary>
                <p><x-report-text label="integrity_note" /></p>
                <ul>
                    @foreach ($report->warnings as $key => $count)
                        <li><x-report-text :label="'warning_'.$key" /> · {{ $count }}</li>
                    @endforeach
                </ul>
            </details>
        @endif

        @foreach ($panels as $name => $partial)
            <section class="report-panel" id="report-{{ $name }}" data-report-panel aria-labelledby="report-tab-{{ $name }}">
                @include('admin.reports.'.$partial)
            </section>
        @endforeach

        <script type="application/json" data-report-translations>@json($translations)</script>
    </div>
</x-app-layout>
