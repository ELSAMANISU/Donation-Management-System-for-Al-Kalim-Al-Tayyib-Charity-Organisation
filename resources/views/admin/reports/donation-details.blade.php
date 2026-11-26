<div class="report-details">
    <details class="report-card">
        <summary><x-report-text label="view_period" /></summary>
        <div class="report-table-scroll" tabindex="0" role="region" aria-labelledby="report-period-caption">
            <table>
                <caption id="report-period-caption"><x-report-text label="period_table" /></caption>
                <thead><tr>
                    <th scope="col"><x-report-text label="period" /></th>
                    <th scope="col"><x-report-text label="table_count" /></th>
                    <th scope="col"><x-report-text label="table_amount" /></th>
                </tr></thead>
                <tbody>
                    @foreach ($report->buckets as $date => $bucket)
                        <tr>
                            <th scope="row"><bdi dir="ltr">{{ $date }}</bdi></th>
                            <td>{{ $bucket['count'] }}</td>
                            <td>@include('admin.reports.money', ['value' => $bucket['amount']])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </details>
    <details class="report-card" @if (request()->query->has('category_page')) open @endif>
        <summary><x-report-text label="view_category" /></summary>
        <div id="report-category-data" class="report-table-scroll" tabindex="0" role="region" aria-labelledby="report-category-caption">
            <table>
                <caption id="report-category-caption"><x-report-text label="category_table" /></caption>
                <thead><tr>
                    <th scope="col"><x-report-text label="category" /></th>
                    <th scope="col"><x-report-text label="table_count" /></th>
                    <th scope="col"><x-report-text label="table_amount" /></th>
                </tr></thead>
                <tbody>
                    @forelse ($report->categories as $category)
                        <tr>
                            <th scope="row">@include('admin.reports.name', ['record' => $category])</th>
                            <td>{{ $category['count'] }}</td>
                            <td>@include('admin.reports.money', ['value' => $category['amount']])</td>
                        </tr>
                    @empty
                        <tr><td colspan="3"><x-report-text label="no_categories" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="report-note report-detail-note"><x-report-text label="archived_categories" /> · {{ $report->archivedCategory['count'] }} · @include('admin.reports.money', ['value' => $report->archivedCategory['amount']])</p>
        @include('admin.reports.pagination', ['parameter' => 'category_page', 'total' => $report->categoryCount, 'label' => 'categories', 'anchor' => 'report-category-data'])
    </details>
</div>
