<?php
// Portal screens: what each page loads, which form actions it accepts, and which view renders it.

declare(strict_types=1);

const ONBOARDING_STEP_KEYS = ['company', 'ownership', 'contacts', 'projects', 'stakeholders', 'risks', 'conflicts', 'review'];

function onboarding_steps(): array
{
    $steps = ['company' => ['label' => 'Company profile', 'blurb' => 'Statutory details, scale and what the entity does.']];
    foreach (ONBOARDING_LISTS as $key => $list) $steps[$key] = ['label' => $list['label'], 'blurb' => $list['blurb']];
    $steps['review'] = ['label' => 'Review & submit', 'blurb' => 'Check the pack and submit it to Tshusumetso.'];
    return $steps;
}

/** The signed-in client and their file. Staff who open a client page are sent to the client list instead. */
function client_context(): array
{
    $user = require_user();
    if (is_staff($user)) redirect('/portal/clients');
    $client = ensure_client_for_user($user);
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

// --- overview ---------------------------------------------------------------------------------------------------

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

// --- client: onboarding pack and agreements ---------------------------------------------------------------------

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
                sign_agreement($user, $client, post_str('agreement_type', 40), post_str('signatory_name', 160), post_str('signatory_capacity', 160), post_str('signature', 160));
                flash('success', 'Agreement signed.');
            }, '/portal/onboarding?step=' . $step . '#agreements');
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

// --- client: documents ------------------------------------------------------------------------------------------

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

// --- client: checkpoints and submission -------------------------------------------------------------------------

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

// --- staff: website inbox ---------------------------------------------------------------------------------------

function page_inbox(): never
{
    $user = require_staff_user();
    $tab = query_str('tab', 20) === 'enquiries' ? 'enquiries' : 'requests';
    $status = query_str('status', 20);
    if ($tab === 'requests') {
        $valid = ['new', 'reviewing', 'invited', 'declined'];
        $rows = in_array($status, $valid, true)
            ? db_all('SELECT * FROM onboarding_requests WHERE status = ? ORDER BY id DESC LIMIT 200', [$status])
            : db_all('SELECT * FROM onboarding_requests ORDER BY id DESC LIMIT 200');
    } else {
        $valid = ['new', 'in_progress', 'closed'];
        $rows = in_array($status, $valid, true)
            ? db_all('SELECT * FROM web_enquiries WHERE status = ? ORDER BY id DESC LIMIT 200', [$status])
            : db_all('SELECT * FROM web_enquiries ORDER BY id DESC LIMIT 200');
    }
    portal_page('Website inbox', 'inbox', $user, view('portal/staff/inbox', [
        'tab' => $tab, 'status' => in_array($status, $valid, true) ? $status : '', 'statuses' => $valid, 'rows' => $rows,
        'counts' => [
            'requests' => (int) db_value("SELECT COUNT(*) FROM onboarding_requests WHERE status = 'new'"),
            'enquiries' => (int) db_value("SELECT COUNT(*) FROM web_enquiries WHERE status = 'new'"),
        ],
    ]));
}

function page_inbox_item(string $type, int $id): never
{
    $user = require_staff_user();
    $table = $type === 'request' ? 'onboarding_requests' : 'web_enquiries';
    $item = db_one("SELECT * FROM {$table} WHERE id = ?", [$id]);
    if (!$item) abort(404, 'That item does not exist.');
    $back = "/portal/inbox/{$type}/{$id}";

    if (is_post()) {
        require_csrf();
        $action = post_str('action', 20);
        attempt(function () use ($action, $type, $table, $item, $user) {
            if ($action === 'update') {
                $statuses = $type === 'request' ? ['new', 'reviewing', 'invited', 'declined'] : ['new', 'in_progress', 'closed'];
                $status = post_str('status', 20);
                if (!in_array($status, $statuses, true)) abort(422, 'Unknown status.');
                $changes = ['status' => $status, 'staff_notes' => post_str('staff_notes', 4000)];
                $changes[$type === 'request' ? 'reviewed_by_email' : 'handled_by_email'] = $user['email'];
                db_update($table, (int) $item['id'], $changes);
                log_activity($item['client_id'] ?? null, $user, $type === 'request' ? 'Updated an onboarding request' : 'Updated a website enquiry', $item['reference'] . ': ' . $status);
                flash('success', 'Saved.');
            } elseif ($action === 'invite' && $type === 'request') {
                $clientId = invite_from_request($user, $item);
                flash('success', 'Client file opened and the invitation emailed to ' . $item['email'] . '.');
                redirect('/portal/clients/' . $clientId);
            }
        }, $back);
    }

    $client = !empty($item['client_id']) ? db_one('SELECT id, company_name, stage FROM clients WHERE id = ?', [$item['client_id']]) : null;
    $existingUser = db_one('SELECT id, status, role FROM users WHERE email = ?', [$item['email']]);
    portal_page($type === 'request' ? 'Onboarding request' : 'Website enquiry', 'inbox', $user, view('portal/staff/inbox-item', [
        'type' => $type, 'item' => $item, 'client' => $client, 'existingUser' => $existingUser,
    ]));
}

/** Turn a website onboarding request into a client file, prefilled from the form, and invite the contact. */
function invite_from_request(array $user, array $req): int
{
    $email = normalise_email($req['email']);
    $existing = db_one('SELECT * FROM users WHERE email = ?', [$email]);
    if ($existing && $existing['role'] !== 'client') abort(409, 'That email address belongs to a staff account.');
    $client = db_one('SELECT * FROM clients WHERE client_user_email = ?', [$email]);
    if (!$client) {
        $client = create_client([
            'company_name' => $req['legal_name'],
            'registration_number' => $req['reg_number'],
            'client_user_email' => $email,
            'signatory_name' => $req['contact_person'],
            'signatory_email' => $email,
            'signatory_capacity' => $req['position'],
            'onboarding_request_id' => $req['id'],
        ], $user);
        $data = blank_onboarding();
        $data['legal_name'] = $req['legal_name'];
        $data['trading_name'] = $req['trading_name'];
        $data['registration_number'] = $req['reg_number'];
        $data['registered_address'] = $req['physical_address'];
        $data['website'] = $req['website_url'];
        $data['sector'] = $req['sector'] === 'Other' && $req['sector_other'] ? $req['sector_other'] : $req['sector'];
        $data['company_summary'] = $req['summary'] ?? '';
        $data['contacts'] = [['name' => $req['contact_person'], 'role' => $req['position'], 'email' => $email, 'phone' => $req['mobile']]];
        db_insert('onboarding', ['client_id' => $client['id'], 'data' => json_encode(sanitize_onboarding($data), JSON_UNESCAPED_UNICODE)]);
    }
    $result = invite_user($email, $req['contact_person'], 'client', $user);
    if (!$result['existing'] && !$result['sent']) abort(502, 'The client file was created, but the invitation email could not be sent. Check the mail settings, then use "Send the invitation again" on the client file.');
    db_update('onboarding_requests', (int) $req['id'], ['status' => 'invited', 'client_id' => $client['id'], 'reviewed_by_email' => $user['email']]);
    log_activity((int) $client['id'], $user, 'Invited the client to the portal', $email . ' · from ' . $req['reference']);
    return (int) $client['id'];
}

// --- staff: clients ---------------------------------------------------------------------------------------------

function page_clients(): never
{
    $user = require_staff_user();
    if (is_post()) {
        require_csrf();
        attempt(function () use ($user) {
            $company = post_str('company_name', 200);
            $name = post_str('contact_name', 160);
            $email = normalise_email(post_str('email', 160));
            if ($company === '' || $name === '' || !is_valid_email($email)) abort(422, 'Enter the company, the contact person and a valid email address.');
            if (db_one('SELECT id FROM clients WHERE client_user_email = ?', [$email])) abort(409, 'A client file already exists for that email address.');
            $existing = db_one('SELECT role FROM users WHERE email = ?', [$email]);
            if ($existing && $existing['role'] !== 'client') abort(409, 'That email address belongs to a staff account.');
            $client = create_client(['company_name' => $company, 'client_user_email' => $email, 'signatory_name' => $name, 'signatory_email' => $email], $user);
            $r = invite_user($email, $name, 'client', $user);
            log_activity((int) $client['id'], $user, 'Invited the client to the portal', $email);
            flash($r['sent'] || $r['existing'] ? 'success' : 'error', $r['existing'] ? 'Client file opened. This person already has an active portal account.' : ($r['sent'] ? 'Client file opened and invitation emailed.' : 'Client file opened, but the invitation email failed. Check the mail settings and send it again.'));
            redirect('/portal/clients/' . $client['id']);
        }, '/portal/clients');
    }
    $q = query_str('q', 100);
    $stage = query_str('stage', 20);
    $where = [];
    $params = [];
    if ($q !== '') {
        $where[] = '(c.company_name LIKE ? OR c.client_user_email LIKE ? OR c.registration_number LIKE ?)';
        $like = '%' . addcslashes($q, '%_\\') . '%';
        array_push($params, $like, $like, $like);
    }
    if (isset(STAGE_LABELS[$stage])) {
        $where[] = 'c.stage = ?';
        $params[] = $stage;
    }
    $rows = db_all('SELECT c.*, u.status AS user_status,
            (SELECT COUNT(*) FROM documents d WHERE d.client_id = c.id) AS docs,
            (SELECT COUNT(*) FROM documents d WHERE d.client_id = c.id AND d.status = \'verified\') AS docs_verified
        FROM clients c LEFT JOIN users u ON u.email = c.client_user_email'
        . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY c.updated_at DESC LIMIT 300', $params);
    portal_page('Clients', 'clients', $user, view('portal/staff/clients', ['rows' => $rows, 'q' => $q, 'stage' => isset(STAGE_LABELS[$stage]) ? $stage : '']));
}

function page_client_file(int $id): never
{
    $user = require_staff_user();
    $back = '/portal/clients/' . $id;
    if (is_post()) {
        require_csrf();
        $action = post_str('action', 20);
        attempt(function () use ($action, $user, $id, $back) {
            $client = find_client($id);
            switch ($action) {
                case 'review':
                    $doc = find_document((int) post_str('document_id', 12));
                    if ((int) $doc['client_id'] !== $id) abort(404, 'Document not found.');
                    review_document($user, $doc, post_str('status', 20), post_str('notes', 2000));
                    flash('success', 'Review saved.');
                    redirect($back . '#documents');
                case 'gate':
                    update_gate($user, $client, (int) post_str('gate', 2), post_str('status', 20), post_str('notes', 2000));
                    flash('success', 'Checkpoint updated.');
                    redirect($back . '#gates');
                case 'release':
                    if (post_str('confirm', 5) !== 'yes') abort(422, 'Tick the box to confirm that the documents will be deleted.');
                    $ref = release_to_committee($user, $id);
                    flash('success', "Released to the credit committee as {$ref}. The uploaded files have been deleted from the portal.");
                    redirect('/portal/committee');
                case 'reinvite':
                    $u = db_one('SELECT * FROM users WHERE email = ?', [$client['client_user_email']]);
                    if ($u && $u['status'] === 'active') abort(409, 'The client has already joined the portal.');
                    $r = invite_user($client['client_user_email'], $u['full_name'] ?? $client['signatory_name'], 'client', $user);
                    if (!$r['sent']) abort(502, 'The invitation email could not be sent. Check the mail settings in config.php.');
                    log_activity($id, $user, 'Sent the portal invitation again', $client['client_user_email']);
                    flash('success', 'Invitation sent again.');
                    break;
                case 'details':
                    $name = post_str('company_name', 200);
                    if ($name === '') abort(422, 'The company name cannot be empty.');
                    db_update('clients', $id, ['company_name' => $name, 'registration_number' => post_str('registration_number', 80)]);
                    log_activity($id, $user, 'Updated the client details', $name);
                    flash('success', 'Details saved.');
                    break;
            }
        }, $back);
    }
    $b = client_bundle($id);
    $portalUser = db_one('SELECT id, full_name, status, last_login_at, totp_enabled_at FROM users WHERE email = ?', [$b['client']['client_user_email']]);
    $request = $b['client']['onboarding_request_id'] ? db_one('SELECT id, reference FROM onboarding_requests WHERE id = ?', [$b['client']['onboarding_request_id']]) : null;
    portal_page($b['client']['company_name'], 'clients', $user, view('portal/staff/client-file', ['user' => $user, 'portalUser' => $portalUser, 'request' => $request] + $b));
}

function page_document_file(int $id): never
{
    $user = require_staff_user();
    $doc = find_document($id);
    log_activity((int) $doc['client_id'], $user, 'Opened a document', $doc['title']);
    stream_document($doc);
}

function page_verification(): never
{
    $user = require_staff_user();
    $clients = db_all("SELECT c.*,
            (SELECT COUNT(*) FROM documents d WHERE d.client_id = c.id) AS docs,
            (SELECT COUNT(*) FROM documents d WHERE d.client_id = c.id AND d.status = 'pending') AS pending,
            (SELECT COUNT(*) FROM documents d WHERE d.client_id = c.id AND d.status = 'rejected') AS rejected,
            (SELECT COUNT(*) FROM documents d WHERE d.client_id = c.id AND d.status = 'verified') AS verified
        FROM clients c WHERE c.stage = 'verification' ORDER BY c.submitted_for_verification_at");
    $early = db_all("SELECT d.*, c.company_name FROM documents d JOIN clients c ON c.id = d.client_id
        WHERE c.stage = 'onboarding' AND d.status = 'pending' ORDER BY d.created_at LIMIT 100");
    portal_page('Verification', 'verification', $user, view('portal/staff/verification', ['clients' => $clients, 'early' => $early]));
}

function page_committee(): never
{
    $user = require_staff_user();
    if (is_post()) {
        require_csrf();
        attempt(function () use ($user) {
            record_decision($user, (int) post_str('submission_id', 12), post_str('status', 20), post_str('notes', 4000));
            flash('success', 'Decision recorded.');
        }, '/portal/committee');
    }
    $open = query_str('show', 10) !== 'all';
    $rows = db_all('SELECT * FROM credit_submissions' . ($open ? " WHERE status IN ('submitted','in_review')" : '') . ' ORDER BY id DESC LIMIT 200');
    $ready = db_all("SELECT c.id, c.company_name FROM clients c WHERE c.stage = 'verification'
        AND NOT EXISTS (SELECT 1 FROM documents d WHERE d.client_id = c.id AND d.status <> 'verified')
        AND EXISTS (SELECT 1 FROM documents d WHERE d.client_id = c.id)");
    portal_page('Credit committee', 'committee', $user, view('portal/staff/committee', ['rows' => $rows, 'open' => $open, 'ready' => $ready]));
}

// --- admin: team and activity -----------------------------------------------------------------------------------

function page_team(): never
{
    $user = require_admin_user();
    if (is_post()) {
        require_csrf();
        $action = post_str('action', 20);
        attempt(function () use ($action, $user) {
            if ($action === 'invite') {
                $email = normalise_email(post_str('email', 160));
                $name = post_str('full_name', 160);
                $role = post_str('role', 20);
                if (!is_valid_email($email) || $name === '') abort(422, 'Enter a name and a valid email address.');
                if (!in_array($role, ['admin', 'credit_analyst'], true)) abort(422, 'Choose a role.');
                $existing = db_one('SELECT * FROM users WHERE email = ?', [$email]);
                if ($existing && $existing['role'] === 'client') abort(409, 'That address belongs to a client. Use a different address for staff access.');
                $r = invite_user($email, $name, $role, $user);
                if ($r['existing']) abort(409, 'That person already has an active account. Change their role below instead.');
                log_activity(null, $user, 'Invited a team member', $email . ' as ' . ROLE_LABELS[$role]);
                flash($r['sent'] ? 'success' : 'error', $r['sent'] ? "Invitation emailed to {$email}." : 'The account was created, but the email could not be sent. Check the mail settings.');
                return;
            }
            $target = db_one('SELECT * FROM users WHERE id = ?', [(int) post_str('user_id', 12)]);
            if (!$target || $target['role'] === 'client') abort(404, 'Team member not found.');
            if ((int) $target['id'] === (int) $user['id']) abort(409, 'You cannot change your own access. Ask another administrator.');
            $admins = (int) db_value("SELECT COUNT(*) FROM users WHERE role = 'admin' AND status = 'active'");
            $isLastAdmin = $target['role'] === 'admin' && $target['status'] === 'active' && $admins <= 1;
            switch ($action) {
                case 'role':
                    $role = post_str('role', 20);
                    if (!in_array($role, ['admin', 'credit_analyst'], true)) abort(422, 'Choose a role.');
                    if ($isLastAdmin && $role !== 'admin') abort(409, 'There must be at least one administrator.');
                    db_update('users', (int) $target['id'], ['role' => $role]);
                    log_activity(null, $user, 'Changed a team member\'s role', $target['email'] . ' → ' . ROLE_LABELS[$role]);
                    flash('success', 'Role changed.');
                    break;
                case 'disable':
                    if ($isLastAdmin) abort(409, 'There must be at least one administrator.');
                    db_update('users', (int) $target['id'], ['status' => 'disabled']);
                    log_activity(null, $user, 'Switched off a team member\'s access', $target['email']);
                    flash('success', 'Access switched off.');
                    break;
                case 'enable':
                    db_update('users', (int) $target['id'], ['status' => $target['password_hash'] ? 'active' : 'invited']);
                    log_activity(null, $user, 'Restored a team member\'s access', $target['email']);
                    flash('success', 'Access restored.');
                    break;
                case 'reset_mfa':
                    db_run('UPDATE users SET totp_secret = NULL, totp_enabled_at = NULL, totp_last_step = NULL, recovery_codes = NULL WHERE id = ?', [$target['id']]);
                    log_activity(null, $user, 'Reset a team member\'s two-factor sign-in', $target['email']);
                    flash('success', 'Two-factor sign-in reset. They will set it up again at their next sign-in.');
                    break;
            }
        }, '/portal/team');
    }
    portal_page('Team', 'team', $user, view('portal/staff/team', [
        'user' => $user,
        'rows' => db_all("SELECT * FROM users WHERE role IN ('admin','credit_analyst') ORDER BY status = 'disabled', full_name"),
    ]));
}

function page_activity(): never
{
    $user = require_admin_user();
    $per = 100;
    $page = max(1, (int) query_str('page', 6));
    $q = query_str('q', 100);
    $params = [];
    $where = '';
    if ($q !== '') {
        $like = '%' . addcslashes($q, '%_\\') . '%';
        $where = ' WHERE a.actor_email LIKE ? OR a.actor_name LIKE ? OR a.action LIKE ? OR a.detail LIKE ? OR c.company_name LIKE ?';
        $params = [$like, $like, $like, $like, $like];
    }
    $total = (int) db_value('SELECT COUNT(*) FROM activity a LEFT JOIN clients c ON c.id = a.client_id' . $where, $params);
    $rows = db_all('SELECT a.*, c.company_name FROM activity a LEFT JOIN clients c ON c.id = a.client_id' . $where
        . ' ORDER BY a.id DESC LIMIT ' . $per . ' OFFSET ' . (($page - 1) * $per), $params);
    portal_page('Activity log', 'activity', $user, view('portal/staff/activity', [
        'rows' => $rows, 'page' => $page, 'pages' => max(1, (int) ceil($total / $per)), 'total' => $total, 'q' => $q,
    ]));
}
