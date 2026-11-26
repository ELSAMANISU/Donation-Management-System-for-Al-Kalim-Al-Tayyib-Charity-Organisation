@php
    $page = $report->filters[$parameter];
    $last = max(1, min(10000, (int) ceil($total / 25)));
@endphp
<nav class="report-pagination" aria-labelledby="{{ $anchor }}-pagination-label">
    <span id="{{ $anchor }}-pagination-label"><x-report-text :label="$label" /> · <bdi>{{ $page }} / {{ $last }} ({{ $total }})</bdi></span>
    @if ($page > 1)
        <a href="{{ route('admin.reports.index', array_replace($report->filters, [$parameter => $page - 1])) }}#{{ $anchor }}"><x-report-text label="previous" /></a>
    @endif
    @if ($page < $last)
        <a href="{{ route('admin.reports.index', array_replace($report->filters, [$parameter => $page + 1])) }}#{{ $anchor }}"><x-report-text label="next" /></a>
    @endif
</nav>
