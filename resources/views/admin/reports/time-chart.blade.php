@php
    $values = array_column($report->buckets, $measure);
    $available = array_filter($values, fn ($value) => $value !== null);
    $maximum = $available === [] ? null : max($available);
    $slotWidth = 600 / max(1, count($values));
    $barWidth = min(48, $slotWidth * 0.76);
@endphp

<figure class="report-time-chart" data-report-series="{{ $measure }}">
    <figcaption class="report-note"><x-report-text :label="$measure === 'amount' ? 'amount_sdg' : 'donation_count'" /></figcaption>
    @if ($maximum === null)
        <p class="report-chart-empty"><x-report-text label="unavailable" /></p>
    @else
        <div class="report-chart-scale" aria-hidden="true">
            <bdi dir="ltr">{{ $maximum }}</bdi>
            @if ($maximum > 0)<span>0</span>@endif
        </div>
        <svg class="report-plot" viewBox="0 0 600 120" preserveAspectRatio="none" aria-hidden="true">
            @if ($maximum > 0)
                <path class="report-gridlines" d="M0 2H600 M0 60H600"/>
            @endif
            <path class="report-gridlines" d="M0 118H600"/>
            @foreach ($values as $index => $value)
                @php
                    // Approximation for SVG coordinates only. Exact values stay in the report table.
                    $height = $value > 0 ? max(1, round(116 * ((float) $value / (float) $maximum), 3)) : 0;
                    $left = round(($index + 0.5) * $slotWidth - $barWidth / 2, 4);
                @endphp
                @if ($value === null)
                    <rect class="report-missing-bin" x="{{ $left }}" y="110" width="{{ round($barWidth, 4) }}" height="8"/>
                @elseif ($height > 0)
                    <rect class="report-positive-bin" x="{{ $left }}" y="{{ 118 - $height }}" width="{{ round($barWidth, 4) }}" height="{{ $height }}"/>
                @else
                    <rect class="report-zero-bin" x="{{ $left }}" y="117" width="{{ round($barWidth, 4) }}" height="1"/>
                @endif
            @endforeach
        </svg>
        @if (in_array(null, $values, true))
            <p class="report-note report-missing-key"><x-report-text label="unavailable" /></p>
        @endif
    @endif
    <div class="report-chart-dates">
        <bdi dir="ltr">{{ array_key_first($report->buckets) }}</bdi>
        @if (count($values) > 1)<bdi dir="ltr">{{ array_key_last($report->buckets) }}</bdi>@endif
    </div>
</figure>
