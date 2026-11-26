@if ($value === null)
    <span class="report-unavailable"><x-report-text label="unavailable" /></span>
@else
    <span class="report-money"><bdi dir="ltr">{{ $value }}</bdi> <x-report-text label="unit" /></span>
@endif
