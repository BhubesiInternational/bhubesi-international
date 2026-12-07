<?php
// Client screens: overview, onboarding and agreements, documents, checkpoints and submission.

declare(strict_types=1);

function page_overview(): never
{
    $user = require_user();
    if (is_staff($user)) {
        portal_page('Overview', 'overview', $user, view('portal/staff/overview', [
            'user' => $user,
            'metrics' => staff_metrics(),
            'queue' => db_all("SELECT c.*, (SELECT COUNT(*) FROM documents d WHERE d.client_id = c.id AND d.status = 'pending') AS pending_docs
                FROM clients c WHERE c.stage IN ('onboarding','verification','committee') ORDER BY c.updated_at DESC LIMIT 8"),
            'activity' => db_all('SELECT a.*, c.company_name FROM activity a LEFT JOIN clients c ON c.id = a.client_id WHERE a.client_id IS NOT NULL ORDER BY a.id DESC LIMIT 12'),
        ]));
    }
    [$user, $b] = client_context();
    portal_page('Overview', 'overview', $user, view('portal/client/overview', ['user' => $user] + $b));
}

function page_client_onboarding(): never
{
    [$user, $b] = client_context();
    $client = $b['client'];
    $steps = onboarding_steps();
    $step = query_str('step', 20);
    if (!isset($steps[$step])) $step = 'company';
    $data = array_replace(blank_onboarding(), $b['onboarding']['data'] ?? []);

    if (is_post()) {
        require_csrf();
        $action = post_str('action', 20) ?: (post_str('goto', 20) !== '' ? 'goto' : 'save');
        if ($action === 'sign') {
            attempt(function () use ($user, $client) {
                sign_agreement($user, $client, post_str('agreement_type', 40), post_str('signatory_name', 160), post_str('signatory_capacity', 160), post_str('signature', 160), post_str('accept', 5) === 'yes');
                flash('success', 'Agreement signed.');
            }, '/portal/onboarding?step=' . $step . '&sign=' . rawurlencode(post_str('agreement_type', 40)) . '#agreements');
        }
        $postStep = post_str('step', 20);
        if (!isset($steps[$postStep])) $postStep = 'company';
        if ($postStep === 'company') {
            $fields = is_array($_POST['f'] ?? null) ? $_POST['f'] : [];
            foreach (COMPANY_FIELDS as $f) $data[$f['key']] = $fields[$f['key']] ?? '';
        } elseif (isset(ONBOARDING_LISTS[$postStep])) {
            $rows = is_array($_POST['rows'] ?? null) ? $_POST['rows'] : [];
            $remove = is_array($_POST['remove'] ?? null) ? $_POST['remove'] : [];
            $keep = [];
            foreach ($rows as $i => $row) if (empty($remove[$i])) $keep[] = $row;
            $data[$postStep] = $keep;
        }
        $keys = array_keys($steps);
        $pos = array_search($postStep, $keys, true);
        $target = match ($action) {
            'next' => $keys[min($pos + 1, count($keys) - 1)],
            'back' => $keys[max($pos - 1, 0)],
            'goto' => isset($steps[post_str('goto', 20)]) ? post_str('goto', 20) : $postStep,
            default => $postStep,
        };
        $submit = $action === 'submit';
        attempt(function () use ($user, $client, $data, $submit, $action) {
            save_onboarding($user, $client, $data, $submit);
            if ($submit) flash('success', 'Onboarding pack submitted. Next: sign both agreements and upload your documents.');
            elseif ($action === 'save') flash('success', 'Progress saved.');
        }, '/portal/onboarding?step=' . ($submit ? 'review' : $target));
    }

    portal_page('Onboarding & NDA', 'onboarding', $user, view('portal/client/onboarding', [
        'user' => $user,
        'steps' => $steps,
        'step' => $step,
        'data' => $data,
        'editable' => $client['stage'] === 'onboarding',
    ] + $b));
}

function page_client_documents(): never
{
    [$user, $b] = client_context();
    $client = $b['client'];
    if (is_post()) {
        require_csrf();
        $action = post_str('action', 20);
        attempt(function () use ($action, $user, $client) {
            if ($action === 'upload') {
                upload_document($user, $client, $_FILES['file'] ?? [], post_str('title', 200), post_str('category', 40));
                flash('success', 'Document uploaded. Your credit analyst will review it.');
            } elseif ($action === 'remove') {
                $doc = find_document((int) post_str('document_id', 12));
                if ((int) $doc['client_id'] !== (int) $client['id']) abort(404, 'Document not found.');
                remove_document($user, $client, $doc);
                flash('success', 'Document removed.');
            } elseif ($action === 'submit') {
                submit_for_verification($user, (int) $client['id']);
                flash('success', 'Pack submitted for verification. Your credit analyst will review each document.');
            }
        }, '/portal/documents');
    }
    // A form larger than post_max_size arrives empty: tell the client rather than failing silently.
    portal_page('Documents', 'documents', $user, view('portal/client/documents', [
        'user' => $user,
        'maxMb' => (int) config('portal.max_upload_mb', 20),
        'editable' => documents_editable($client),
    ] + $b));
}

function page_client_gates(): never
{
    [$user, $b] = client_context();
    $client = $b['client'];
    if (is_post()) {
        require_csrf();
        attempt(function () use ($user, $client) {
            update_gate($user, $client, (int) post_str('gate', 2), post_str('status', 20), post_str('notes', 2000));
            flash('success', 'Checkpoint updated.');
        }, '/portal/gates');
    }
    portal_page('Checkpoints', 'gates', $user, view('portal/gates', [
        'user' => $user,
        'client' => $client,
        'editable' => $client['stage'] === 'onboarding',
        'action' => '/portal/gates',
    ]));
}

function page_client_submission(): never
{
    [$user, $b] = client_context();
    portal_page('Submission', 'submission', $user, view('portal/client/submission', ['user' => $user] + $b));
}

/** The client's own copy of one agreement, ready to read or print. */
function page_client_agreement(string $type): never
{
    [$user, $b] = client_context();
    $agreement = find_agreement((int) $b['client']['id'], $type);
    portal_page(AGREEMENTS[$type]['title'], 'onboarding', $user, view('portal/agreement-document', [
        'agreement' => $agreement,
        'client' => $b['client'],
        'text' => render_agreement($agreement, $b['client'], $b['onboarding']['data'] ?? null),
        'back' => '/portal/onboarding#agreements',
    ]));
}

/** The client's own data journey map, and a download of everything held about their file. */
function page_client_journey(bool $export = false): never
{
    [$user, $b] = client_context();
    if ($export) send_data_export($user, (int) $b['client']['id']);
    portal_page('My data journey', 'journey', $user, view('portal/journey', data_journey((int) $b['client']['id']) + [
        'user' => $user, 'exportUrl' => '/portal/journey/export',
    ]));
}
