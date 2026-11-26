<section class="report-card report-delivery" aria-labelledby="report-delivery-title">
    <h2 id="report-delivery-title"><x-report-text label="delivery" /></h2>
    <dl>
        <div>
            <dt><x-report-text label="delivered" /></dt>
            <dd>@include('admin.reports.money', ['value' => $report->delivery['amount']])</dd>
        </div>
        <div>
            <dt><x-report-text label="terminal" /></dt>
            <dd>{{ $report->delivery['count'] }}
                @if ($report->delivery['incomplete'])<small><x-report-text label="incomplete" /></small>@endif
            </dd>
        </div>
        <div>
            <dt><x-report-text label="undelivered" /></dt>
            <dd>@include('admin.reports.money', ['value' => $report->undelivered])</dd>
        </div>
        <div>
            <dt><x-report-text label="completed_assistance" /></dt>
            <dd>{{ $report->completedAssistance }}</dd>
        </div>
    </dl>
    <p class="report-note"><x-report-text label="delivery_note" /></p>
</section>

<section id="report-campaign-data" class="report-card report-reconciliation" aria-labelledby="report-campaign-caption">
    <div class="report-table-scroll" tabindex="0" role="region" aria-labelledby="report-campaign-caption">
        <table>
            <caption id="report-campaign-caption"><x-report-text label="campaign_reconciliation" /></caption>
            <thead><tr>
                @foreach (['campaign', 'ledger', 'stored', 'target', 'difference'] as $column)
                    <th scope="col"><x-report-text :label="$column" /></th>
                @endforeach
            </tr></thead>
            <tbody>
                @forelse ($report->campaigns as $campaign)
                    <tr>
                        <th scope="row">
                            <bdi>#{{ $campaign['id'] }}</bdi> @include('admin.reports.name', ['record' => $campaign])
                            @if ($campaign['archived'])<small><x-report-text label="archived" /></small>@endif
                        </th>
                        @foreach (['ledger', 'stored', 'target', 'difference'] as $column)
                            <td>@include('admin.reports.money', ['value' => $campaign[$column]])</td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td colspan="5"><x-report-text label="no_campaigns" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('admin.reports.pagination', ['parameter' => 'campaign_page', 'total' => $report->campaignCount, 'label' => 'campaigns', 'anchor' => 'report-campaign-data'])
</section>
