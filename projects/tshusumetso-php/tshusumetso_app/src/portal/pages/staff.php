<?php
// Staff screens: website inbox, clients, client file, verification queue and credit committee.

declare(strict_types=1);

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
                case 'particulars':
                    update_agreement_particulars($user, $client, post_str('agreement_type', 40), post_str('purpose', 600),
                        (int) post_str('term_months', 4), (int) post_str('confidentiality_years', 3), (int) post_str('non_circumvention_months', 4));
                    flash('success', 'Agreement particulars saved.');
                    redirect($back . '#agreements');
                case 'close':
                    close_engagement($user, $client, post_str('outcome', 20), post_str('settled', 5) === 'yes', post_str('note', 300));
                    flash('success', 'Engagement closed. The client has been emailed. An administrator can now delete the file.');
                    redirect($back . '#retention');
                case 'reopen':
                    reopen_engagement($user, $client);
                    flash('success', 'Engagement reopened.');
                    redirect($back . '#retention');
                case 'delete':
                    delete_client_file($user, $client, post_str('confirm_name', 200));
                    flash('success', 'The client file and everything linked to it have been deleted.');
                    redirect('/portal/clients');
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

/** A client's agreement as staff see it, with the signing evidence. */
function page_staff_agreement(int $clientId, string $type): never
{
    $user = require_staff_user();
    $b = client_bundle($clientId, false);
    $agreement = find_agreement($clientId, $type);
    portal_page(AGREEMENTS[$type]['title'], 'clients', $user, view('portal/agreement-document', [
        'agreement' => $agreement,
        'client' => $b['client'],
        'text' => render_agreement($agreement, $b['client'], $b['onboarding']['data'] ?? null),
        'back' => '/portal/clients/' . $clientId . '#agreements',
        'staff' => true,
    ]));
}

/** A client's data journey as staff see it. */
function page_staff_journey(int $clientId, bool $export = false): never
{
    $user = require_staff_user();
    if ($export) send_data_export($user, $clientId);
    $j = data_journey($clientId);
    portal_page('Data journey: ' . $j['client']['company_name'], 'clients', $user, view('portal/journey', $j + [
        'user' => $user, 'exportUrl' => '/portal/clients/' . $clientId . '/journey/export', 'back' => '/portal/clients/' . $clientId,
    ]));
}
