<p class="report-note"><x-report-text label="snapshots" /></p>
<div class="report-status-grid">
    @foreach ([
        'donation_statuses' => $report->donationStatuses,
        'campaign_statuses' => $report->campaignStatuses,
        'application_statuses' => $report->applicationStatuses,
    ] as $title => $counts)
        @php($maximum = max([1, ...array_values($counts)]))
        <section class="report-card report-status-card" aria-labelledby="report-{{ $title }}">
            <h2 id="report-{{ $title }}"><x-report-text :label="$title" /></h2>
            <table>
                <thead class="sr-only"><tr>
                    <th scope="col"><x-report-text label="statuses" /></th>
                    <th scope="col"><x-report-text label="table_count" /></th>
                </tr></thead>
                <tbody>
                    @foreach ($counts as $status => $count)
                        <tr>
                            <th scope="row">
                                <x-report-text :label="'status_'.$status" />
                                <div class="report-bar-track" aria-hidden="true">
                                    <span style="--bar: {{ round(100 * $count / $maximum, 4) }}%"></span>
                                </div>
                            </th>
                            <td>{{ $count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($title === 'campaign_statuses')
                <div class="report-status-notes">
                    <p><x-report-text label="archived_campaigns" /> · <bdi>{{ $report->archivedCampaigns }}</bdi></p>
                    <p><x-report-text label="past_expiry" /> · <bdi>{{ $report->expiredActiveCampaigns }}</bdi></p>
                </div>
            @endif
        </section>
    @endforeach
</div>
