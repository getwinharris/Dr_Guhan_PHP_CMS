# Owner overview and activity

The owner dashboard uses the existing AdminController authorization and private,
no-store responses. The native adaptation uses rea-wp-performance for a bounded
aggregate read and rea-wpds for navigation, accessible disclosure and focus.
No additional tracking tag, cookies, scheduled job or record writes are needed.

BusinessOverviewService counts appointment and follow-up forms and service
requests once per intake. A scheduling record shares its campaign contact ID
and supersedes the intake status. Count future confirmed starts separately.
Other contact subjects are enquiries. Open tickets come from the filtered
support inbox. Show current work across all dates, even with a shorter report
window. Historical appointments remain separate. The admin draft outcome
records generation only. Saving or publishing requires a separate owner action.

The existing GoogleSiteKitClient reads the configured GA4 property with the
read-only analytics scope and the screenPageViews metric. It uses the previous
7 or 28 complete days, while operational counts include the current local day.
The owner session caches totals for 30 minutes. Keep empty, stale, denied,
unavailable and unconfigured states distinct. Never turn missing data into a
zero or let the optional report block access to inboxes on failure.

The chat page retains the existing form, permissions, reports, tools and history.
Only its transcript scrolls during a conversation. The separate owner activity
route reads operational summaries, recent traces and the guide. Keep session
archives permission checked. Verify with tests/run.php, tests/google-reports.php,
the admin-navigation and agent-workspace browser fixtures and owner-routes.
Synthetic reports do not verify live provider permissions or reporting volume.
