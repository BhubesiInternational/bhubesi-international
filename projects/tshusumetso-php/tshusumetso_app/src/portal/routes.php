<?php
// Portal routes: which address runs which page. Start here to find the code behind any portal screen.

declare(strict_types=1);

function portal_dispatch(string $path): never
{
    start_session();
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow');
    $path = rtrim($path, '/') ?: '/portal';

    $routes = [
        '/portal' => 'page_overview',
        '/portal/login' => 'page_login',
        '/portal/mfa' => 'page_mfa_challenge',
        '/portal/logout' => 'page_logout',
        '/portal/invite' => 'page_accept_invite',
        '/portal/forgot' => 'page_forgot_password',
        '/portal/reset' => 'page_reset_password',
        '/portal/register' => 'page_register',
        '/portal/verify' => 'page_verify_email',
        '/portal/setup' => 'page_setup',
        '/portal/security' => 'page_security',
        '/portal/onboarding' => 'page_client_onboarding',
        '/portal/documents' => 'page_client_documents',
        '/portal/gates' => 'page_client_gates',
        '/portal/submission' => 'page_client_submission',
        '/portal/journey' => 'page_client_journey',
        '/portal/inbox' => 'page_inbox',
        '/portal/clients' => 'page_clients',
        '/portal/verification' => 'page_verification',
        '/portal/committee' => 'page_committee',
        '/portal/team' => 'page_team',
        '/portal/activity' => 'page_activity',
    ];
    if (isset($routes[$path])) $routes[$path]();

    if (preg_match('#^/portal/agreements/(mutual_nda|non_circumvention)$#', $path, $m)) page_client_agreement($m[1]);
    if ($path === '/portal/journey/export') page_client_journey(true);
    if (preg_match('#^/portal/clients/(\d+)$#', $path, $m)) page_client_file((int) $m[1]);
    if (preg_match('#^/portal/clients/(\d+)/journey(/export)?$#', $path, $m)) page_staff_journey((int) $m[1], !empty($m[2]));
    if (preg_match('#^/portal/clients/(\d+)/agreements/(mutual_nda|non_circumvention)$#', $path, $m)) page_staff_agreement((int) $m[1], $m[2]);
    if (preg_match('#^/portal/files/(\d+)$#', $path, $m)) page_document_file((int) $m[1]);
    if (preg_match('#^/portal/inbox/(enquiry|request)/(\d+)$#', $path, $m)) page_inbox_item($m[1], (int) $m[2]);

    abort(404, 'The page you asked for does not exist.');
}

/** The signed-in client and their file. Staff who open a client page are sent to the client list instead. */
function client_context(): array
{
    $user = require_user();
    if (is_staff($user)) redirect('/portal/clients');
    $client = ensure_client_for_user($user);
    if (is_closed($client)) {
        if (is_post()) {
            flash('error', 'This engagement is closed, so the file can no longer be changed.');
            redirect('/portal');
        }
        flash('info', 'This engagement closed on ' . fmt_date($client['closed_at']) . ' (' . (CLOSE_OUTCOMES[$client['closed_outcome']] ?? 'closed')
            . '). Your file will be deleted from the portal. Download a copy of your information from My data journey before then.');
    }
    return [$user, client_bundle((int) $client['id'])];
}

/** Run a form action; on an HttpError show it as a message on the same page instead of an error page. */
function attempt(callable $action, string $back): never
{
    try {
        $action();
    } catch (HttpError $e) {
        if ($e->status >= 500) throw $e;
        flash('error', $e->getMessage());
    }
    redirect($back);
}
