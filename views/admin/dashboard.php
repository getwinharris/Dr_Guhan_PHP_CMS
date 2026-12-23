<?php
$count = static fn(?int $n): string => $n === null ? 'Unavailable' : number_format($n);
$traffic = $analytics['state'];
$totals = in_array($traffic, ['connected','stale'], true) ? ($analytics['data']['totals'] ?? []) : [];
$views = $totals['Views'] ?? null;
$trafficMessage = match ($traffic) {
    'connected' => 'Google Analytics 4',
    'setup' => 'Connect Google Analytics to see page views.',
    'access' => 'Check reporting access for this property.',
    'empty' => 'Google returned no traffic data for this period.',
    'stale' => 'Last saved report. Google could not refresh it.',
    default => 'Google Analytics is temporarily unavailable.',
};
$setup = in_array($traffic, ['setup','access'], true);
$trafficNote = match ($traffic) {
    'setup','access' => 'Manage reporting',
    'stale' => 'Last saved report',
    'empty' => 'No data returned',
    'connected' => 'GA4 · through yesterday',
    default => 'Report unavailable',
};
$trafficUrl = $setup ? '/admin/integrations#google-reporting' : '/admin/search-performance?days='.$dashboardDays.'#report-analytics';
$queues = [
    ['Visit requests', 'New appointment and follow-up messages', 'direct', '/admin/contact-submissions'],
    ['Service bookings', 'Requested or approved, awaiting confirmation', 'pending', '/admin/therapy'],
    ['Other enquiries', 'New messages in Contacts', 'unread', '/admin/contact-submissions'],
    ['Support tickets', 'Open in the support inbox', 'open', '/admin/support-tickets?status=open'],
];
?>
<div class="dashboard-overview clinic-overview">
    <div class="dashboard-heading">
        <div><h2>Practice overview</h2><p><?= e(date('j M', $overview['start'])) ?> – <?= e(date('j M Y')) ?> · Includes today</p></div>
        <nav class="dashboard-period" aria-label="Reporting period">
            <?php foreach ([7,28] as $period): ?>
                <a class="btn btn-sm btn-outline" href="/admin?days=<?= $period ?>"<?= $period === $dashboardDays ? ' aria-current="true"' : '' ?>><?= $period ?> days</a>
            <?php endforeach; ?>
        </nav>
    </div>
    <div class="clinic-metrics">
        <?php foreach ([
            ['Booking requests', $overview['requests'], 'Visits and services', '#follow-up'],
            ['Other enquiries', $overview['enquiries'], 'Received in Contacts', '/admin/contact-submissions'],
            ['Confirmed bookings', $overview['confirmed'], 'Upcoming · all dates', '/admin/therapy'],
            ['Site views', $views, $trafficNote, '#site-views'],
        ] as [$label,$value,$note,$url]): ?>
            <a href="<?= e($url) ?>"><span><?= e($label) ?></span>
                <strong><?= $value === null ? '—' : number_format((int)$value) ?></strong>
                <small><?= e($note) ?></small></a>
        <?php endforeach; ?>
    </div>
    <div class="clinic-panels">
        <section class="admin-card clinic-queue" aria-labelledby="follow-up">
            <h2 id="follow-up" tabindex="-1">Needs follow-up</h2>
            <p>Outstanding work across all dates</p>
            <?php foreach ($queues as [$name,$note,$key,$url]): ?>
                <a href="<?= e($url) ?>">
                    <span><?= e($name) ?><small><?= e($note) ?></small></span>
                    <b<?= ($overview[$key] ?? 0) > 0 ? ' class="has-work"' : '' ?>><?= e($count($overview[$key])) ?></b>
                    <span aria-hidden="true">→</span>
                </a>
            <?php endforeach; ?>
        </section>
        <section class="admin-card clinic-trend" aria-labelledby="inbound-title">
            <h2 id="inbound-title">Incoming requests</h2>
            <p>Bookings and enquiries by day</p>
            <?php if ($overview['daily'] === null): ?>
                <p role="status">Request history is temporarily unavailable.</p>
            <?php else:
                $peak = max(array_map('array_sum', $overview['daily']));
                $week = $dashboardDays === 7;
            ?>
                <div class="clinic-legend"><span>Bookings</span><span>Other enquiries</span></div>
                <?php if ($peak > 0): ?>
                    <div class="clinic-bars">
                        <?php foreach ($overview['daily'] as $date=>$point):
                            $stamp = strtotime($date);
                            $label = date('j M', $stamp).' · '.$point['requests'].' booking requests, '.$point['enquiries'].' other enquiries';
                        ?>
                            <div title="<?= e($label) ?>">
                                <span class="sr-only"><?= e($label) ?></span>
                                <svg viewBox="0 0 10 100" preserveAspectRatio="none" aria-hidden="true">
                                    <?php $y = 100; foreach ($point as $key=>$number):
                                        $height = 100 * $number / $peak; $y -= $height; ?>
                                        <rect x="0" y="<?= $y ?>" width="10" height="<?= $height ?>" class="<?= e($key) ?>"/>
                                    <?php endforeach; ?>
                                </svg>
                                <?php if ($week): ?><small><?= e(date('D',$stamp)) ?></small><?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (!$week): ?><p class="clinic-axis"><span><?= e(date('j M',$overview['start'])) ?></span><span>Today</span></p><?php endif; ?>
                    <details><summary>Daily counts</summary>
                        <table><thead><tr><th>Date</th><th>Bookings</th><th>Enquiries</th></tr></thead><tbody>
                        <?php foreach (array_reverse($overview['daily']) as $date=>$point): ?>
                            <tr><th scope="row"><?= e(date('j M',strtotime($date))) ?></th><td><?= $point['requests'] ?></td><td><?= $point['enquiries'] ?></td></tr>
                        <?php endforeach; ?>
                        </tbody></table>
                    </details>
                <?php else: ?><p>No new requests in this period.</p><?php endif; ?>
            <?php endif; ?>
        </section>
        <section class="admin-card" aria-labelledby="site-views">
            <h2 id="site-views" tabindex="-1">Website traffic</h2>
            <p><?= e($trafficMessage) ?></p>
            <?php if ($views !== null): ?>
                <p><?= e($analytics['dates']['startDate']) ?> – <?= e($analytics['dates']['endDate']) ?></p>
                <dl class="clinic-totals">
                    <?php foreach (['Views','Active users','Sessions'] as $name): ?>
                        <div><dt><?= e($name) ?></dt><dd><?= isset($totals[$name]) ? number_format((int)$totals[$name]) : '—' ?></dd></div>
                    <?php endforeach; ?>
                </dl>
            <?php endif; ?>
            <a href="<?= e($trafficUrl) ?>"><?= $setup ? 'Manage reporting' : 'Open traffic report' ?> →</a>
        </section>
        <section class="admin-card clinic-links" aria-label="More business activity">
            <?php if (array_key_exists('drafts',$overview)): ?>
                <a href="/admin/blog"><span>Blog drafts generated by the agent<small>Last <?= $dashboardDays ?> days · publication requires review</small></span><b><?= e($count($overview['drafts'])) ?></b></a>
            <?php endif; ?>
            <a href="/admin/consultation-analytics">Session analytics <span aria-hidden="true">→</span></a>
            <a href="/admin/search-performance">Search performance <span aria-hidden="true">→</span></a>
        </section>
    </div>
</div>
<div class="admin-card dashboard-sessions">
    <div class="dashboard-heading">
        <div>
            <h2 id="recent-sessions" tabindex="-1">Recent sessions</h2>
            <p>Historical appointment requests are retained here for follow-up.</p>
        </div>
        <a href="/admin/appointments" class="btn btn-sm btn-ghost">View all sessions</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Customer</th><th>Requested for</th><th>Status</th><th>Submitted</th></tr></thead>
            <tbody>
            <?php if ($appointments === null): ?>
                <tr><td colspan="4">Session history is temporarily unavailable.</td></tr>
            <?php elseif (empty($appointments)): ?>
                <tr><td colspan="4" class="dashboard-empty">No saved session requests yet.</td></tr>
            <?php else: ?>
                <?php foreach ($appointments as $appointment): ?>
                <tr>
                    <td><?= e((string)($appointment['customer_email'] ?? 'Guest')) ?></td>
                    <td><?= e(trim((string)($appointment['preferred_date'] ?? '') . ' ' . (string)($appointment['preferred_time'] ?? '')) ?: 'Not specified') ?></td>
                    <td><?= e(ucfirst(str_replace('_', ' ', (string)($appointment['status'] ?? 'requested')))) ?></td>
                    <td><?= e(substr((string)($appointment['created_at'] ?? ''), 0, 10) ?: '—') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
