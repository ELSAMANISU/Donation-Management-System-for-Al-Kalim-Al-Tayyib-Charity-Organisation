<form method="GET" action="{{ route('admin.reports.index') }}" class="report-card report-filter" aria-describedby="report-filter-note">
    <div class="report-filter-fields">
        <div>
            <label for="start_date"><x-report-text label="start" /></label>
            <input id="start_date" name="start_date" type="date" dir="ltr" required value="{{ $report->filters['start_date'] }}">
        </div>
        <div>
            <label for="end_date"><x-report-text label="end" /></label>
            <input id="end_date" name="end_date" type="date" dir="ltr" required value="{{ $report->filters['end_date'] }}">
        </div>
        <div>
            <label for="group_by"><x-report-text label="group" /></label>
            <select id="group_by" name="group_by" data-report-options>
                <option value="day" @selected($report->filters['group_by'] === 'day')>{{ __('admin_reports.day', [], $locale) }}</option>
                <option value="month" @selected($report->filters['group_by'] === 'month')>{{ __('admin_reports.month', [], $locale) }}</option>
            </select>
        </div>
        <button type="submit" class="report-apply"><x-report-text label="apply" /></button>
    </div>
    <p class="report-note" id="report-filter-note"><x-report-text label="filter_note" /></p>
</form>

<div class="report-metrics">
    <section class="report-card report-metric-group report-metric-primary" aria-labelledby="report-selected-title">
        <h2 id="report-selected-title"><x-report-text label="selected" /></h2>
        <dl>
            <div>
                <dt><x-report-text label="amount" /></dt>
                <dd data-report-metric="period-amount">@include('admin.reports.money', ['value' => $report->period['amount']])</dd>
            </div>
            <div>
                <dt><x-report-text label="count" /></dt>
                <dd data-report-metric="period-count"><bdi>{{ $report->period['count'] }}</bdi>
                    @if ($report->period['incomplete'])<small><x-report-text label="incomplete" /></small>@endif
                </dd>
            </div>
        </dl>
    </section>
    <section class="report-card report-metric-group report-metric-secondary" aria-labelledby="report-lifetime-title">
        <h2 id="report-lifetime-title"><x-report-text label="lifetime" /></h2>
        <dl>
            <div>
                <dt><x-report-text label="amount" /></dt>
                <dd data-report-metric="lifetime-amount">@include('admin.reports.money', ['value' => $report->lifetime['amount']])</dd>
            </div>
            <div>
                <dt><x-report-text label="count" /></dt>
                <dd data-report-metric="lifetime-count"><bdi>{{ $report->lifetime['count'] }}</bdi></dd>
            </div>
        </dl>
    </section>
</div>

<div class="report-charts">
    <section class="report-card report-chart" aria-labelledby="report-time-title">
        <h2 id="report-time-title"><x-report-text label="over_time" /></h2>
        <fieldset class="report-measure">
            <legend class="sr-only"><x-report-text label="chart_measure" /></legend>
            <input id="report-measure-amount" type="radio" name="report-measure" value="amount" checked>
            <label for="report-measure-amount"><x-report-text label="amount_sdg" /></label>
            <input id="report-measure-count" type="radio" name="report-measure" value="count">
            <label for="report-measure-count"><x-report-text label="donation_count" /></label>
            @include('admin.reports.time-chart', ['measure' => 'amount'])
            @include('admin.reports.time-chart', ['measure' => 'count'])
        </fieldset>
    </section>

    <section class="report-card report-chart" aria-labelledby="report-category-title">
        <h2 id="report-category-title"><x-report-text label="by_category" /></h2>
        <p class="report-note"><x-report-text label="category_note" /></p>
        @php($categoryMaximum = max([0, ...array_column($report->categories, 'amount')]))
        @if ($report->categories)
            <ul class="report-category-bars" aria-labelledby="report-category-title" @if (count($report->categories) > 4) tabindex="0" @endif>
                @foreach ($report->categories as $category)
                    <li>
                        <div class="report-bar-label">
                            @include('admin.reports.name', ['record' => $category])
                            @include('admin.reports.money', ['value' => $category['amount']])
                        </div>
                        @if ($category['amount'] !== null)
                            <div class="report-bar-track" aria-hidden="true">
                                <span style="--bar: {{ $categoryMaximum > 0 ? round(100 * ((float) $category['amount'] / (float) $categoryMaximum), 4) : 0 }}%"></span>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        @else
            <p class="report-chart-empty"><x-report-text label="no_categories" /></p>
        @endif
        <p class="report-archived-note">
            <x-report-text label="archived_categories" /> · @include('admin.reports.money', ['value' => $report->archivedCategory['amount']])
        </p>
    </section>
</div>
@include('admin.reports.donation-details')
