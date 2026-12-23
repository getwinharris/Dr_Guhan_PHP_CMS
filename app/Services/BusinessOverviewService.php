<?php
namespace App\Services;

/** Owner-only counts. Keep contact details and message bodies out of the overview. */
final class BusinessOverviewService {
    public function overview(int $days, bool $blogEnabled): array {
        $now = time();
        $contacts = $this->read(fn() => (new ContactService())->all());
        $sessions = $this->read(fn() => (new ResourceService('therapy_sessions'))->all());
        $tickets = $this->read(fn() => (new SupportTicketService())->inbox());
        $result = self::summarise($contacts, $sessions, $tickets, $days, $now);
        if ($blogEnabled) {
            $start = $result['start'];
            $result['drafts'] = $this->read(static function () use ($now, $start) {
                $events = (new AuditLogService())->agentRunsBetween($start, $now);
                return AuditLogService::agentSummary($events, $now, $start)['admin']['draft'];
            });
        }
        return $result;
    }

    /** A failed collection or provider never appears as an empty queue. */
    private function read(callable $load): mixed {
        try { return $load(); }
        catch (\Throwable $error) {
            error_log('Dashboard source unavailable: ' . get_class($error));
            return null;
        }
    }

    public static function summarise(?array $contacts, ?array $sessions, ?array $tickets, int $days, int $now): array {
        $today = strtotime('today', $now);
        $days = $days === 28 ? 28 : 7;
        $start = strtotime('-'.($days - 1).' days', $today);
        $daily = [];
        for ($i = 0; $i < $days; $i++) {
            $daily[date('Y-m-d', strtotime("+$i days", $start))] = ['requests'=>0, 'enquiries'=>0];
        }
        $record = static function (mixed $created, string $key) use (&$daily, $now): void {
            $stamp = is_numeric($created) ? (int)$created : strtotime((string)$created);
            if (!$stamp || $stamp > $now) return;
            $date = date('Y-m-d', $stamp);
            if (isset($daily[$date])) $daily[$date][$key]++;
        };
        $direct = $enquiries = $pending = $confirmed = $open = 0;
        $services = [];
        foreach ($contacts ?? [] as $contact) {
            if (!empty($contact['campaign_slug'])) {
                // Service requests and their scheduling records share a single ID.
                $services[$contact['id']] = ['status'=>'requested', 'created_at'=>$contact['created_at'] ?? null];
                continue;
            }
            $visit = in_array($contact['subject'] ?? '', ['appointment','follow-up'], true);
            $record($contact['created_at'] ?? null, $visit ? 'requests' : 'enquiries');
            if (($contact['status'] ?? 'new') === 'new') {
                if ($visit) $direct++;
                else $enquiries++;
            }
        }
        foreach ($sessions ?? [] as $session) {
            $id = $session['id'];
            $services[$id] = ['status'=>$session['status'] ?? 'requested',
                'created_at'=>$services[$id]['created_at'] ?? $session['created_at'] ?? null];
            if (($session['status'] ?? '') === 'confirmed' && ($session['starts_at'] ?? 0) >= $now) $confirmed++;
        }
        foreach ($services as $service) {
            $record($service['created_at'], 'requests');
            if (in_array($service['status'], ['requested','approved'], true)) $pending++;
        }
        foreach ($tickets ?? [] as $ticket) {
            if (($ticket['status'] ?? 'open') === 'open') $open++;
        }
        $complete = $contacts !== null && $sessions !== null;
        return [
            'start'=>$start, 'daily'=>$complete ? $daily : null,
            'requests'=>$complete ? array_sum(array_column($daily,'requests')) : null,
            'enquiries'=>$contacts === null ? null : array_sum(array_column($daily,'enquiries')),
            'direct'=>$contacts === null ? null : $direct,
            'unread'=>$contacts === null ? null : $enquiries,
            'pending'=>$complete ? $pending : null, 'confirmed'=>$sessions === null ? null : $confirmed,
            'open'=>$tickets === null ? null : $open,
        ];
    }
}
