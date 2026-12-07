<?php
// The onboarding pack a client completes in the portal: its fields, steps and saving.

declare(strict_types=1);

// The onboarding pack: one page of company fields, then repeatable tables, then a review step.
const COMPANY_FIELDS = [
    ['key' => 'legal_name', 'label' => 'Registered legal name'],
    ['key' => 'trading_name', 'label' => 'Trading name'],
    ['key' => 'registration_number', 'label' => 'Registration number', 'placeholder' => 'e.g. 2014/123456/07'],
    ['key' => 'date_registered', 'label' => 'Date registered', 'type' => 'date'],
    ['key' => 'sector', 'label' => 'Sector'],
    ['key' => 'bbbee_level', 'label' => 'B-BBEE level'],
    ['key' => 'employees', 'label' => 'Employees'],
    ['key' => 'annual_turnover', 'label' => 'Annual turnover (ZAR)'],
    ['key' => 'website', 'label' => 'Website'],
    ['key' => 'registered_address', 'label' => 'Registered address', 'textarea' => true, 'span' => 2],
    ['key' => 'operating_address', 'label' => 'Operating address', 'textarea' => true, 'span' => 2],
    ['key' => 'company_summary', 'label' => 'Company profile', 'textarea' => true, 'span' => 2, 'placeholder' => 'What the company does, its track record and the mandate it is seeking'],
];

const ONBOARDING_LISTS = [
    'ownership' => ['label' => 'Ownership', 'item' => 'Shareholder', 'add' => 'Add shareholder', 'blurb' => 'Every shareholder and their percentage of the entity.', 'fields' => [
        ['key' => 'shareholder', 'label' => 'Shareholder'], ['key' => 'registration', 'label' => 'ID / registration no.'],
        ['key' => 'percentage', 'label' => 'Shareholding %'], ['key' => 'role', 'label' => 'Role'],
    ]],
    'contacts' => ['label' => 'Key contacts', 'item' => 'Contact', 'add' => 'Add contact', 'blurb' => 'Who Tshusumetso deals with day to day.', 'fields' => [
        ['key' => 'name', 'label' => 'Full name'], ['key' => 'role', 'label' => 'Position'],
        ['key' => 'email', 'label' => 'Email', 'type' => 'email'], ['key' => 'phone', 'label' => 'Phone', 'type' => 'tel'],
    ]],
    'projects' => ['label' => 'Project portfolio', 'item' => 'Project', 'add' => 'Add project', 'blurb' => 'Delivered and current projects that evidence capability.', 'fields' => [
        ['key' => 'name', 'label' => 'Project'], ['key' => 'client_name', 'label' => 'Client / sponsor'],
        ['key' => 'value', 'label' => 'Value (ZAR)'], ['key' => 'year', 'label' => 'Year'], ['key' => 'status', 'label' => 'Status'],
        ['key' => 'description', 'label' => 'Description', 'textarea' => true, 'span' => 2],
    ]],
    'stakeholders' => ['label' => 'Stakeholders', 'item' => 'Stakeholder', 'add' => 'Add stakeholder', 'blurb' => 'Parties with an interest in the mandate.', 'fields' => [
        ['key' => 'name', 'label' => 'Stakeholder'], ['key' => 'relationship', 'label' => 'Relationship'],
        ['key' => 'interest', 'label' => 'Interest / influence', 'textarea' => true, 'span' => 2],
    ]],
    'risks' => ['label' => 'Risks', 'item' => 'Risk', 'add' => 'Add risk', 'blurb' => 'Known risks and how each is mitigated.', 'fields' => [
        ['key' => 'description', 'label' => 'Risk', 'textarea' => true, 'span' => 2], ['key' => 'category', 'label' => 'Category'],
        ['key' => 'likelihood', 'label' => 'Likelihood'], ['key' => 'impact', 'label' => 'Impact'],
        ['key' => 'mitigation', 'label' => 'Mitigation', 'textarea' => true, 'span' => 2],
    ]],
    'conflicts' => ['label' => 'Conflicts', 'item' => 'Conflict', 'add' => 'Add conflict', 'blurb' => 'Declare any actual or potential conflict of interest.', 'fields' => [
        ['key' => 'party', 'label' => 'Party'], ['key' => 'nature', 'label' => 'Nature of the conflict', 'textarea' => true, 'span' => 2],
        ['key' => 'mitigation', 'label' => 'Mitigation', 'textarea' => true, 'span' => 2],
    ]],
];

const MAX_LIST_ROWS = 40;

const ONBOARDING_STEP_KEYS = ['company', 'ownership', 'contacts', 'projects', 'stakeholders', 'risks', 'conflicts', 'review'];

function onboarding_steps(): array
{
    $steps = ['company' => ['label' => 'Company profile', 'blurb' => 'Statutory details, scale and what the entity does.']];
    foreach (ONBOARDING_LISTS as $key => $list) $steps[$key] = ['label' => $list['label'], 'blurb' => $list['blurb']];
    $steps['review'] = ['label' => 'Review & submit', 'blurb' => 'Check the pack and submit it to Tshusumetso.'];
    return $steps;
}

function blank_onboarding(): array
{
    $data = [];
    foreach (COMPANY_FIELDS as $f) $data[$f['key']] = '';
    foreach (ONBOARDING_LISTS as $key => $_) $data[$key] = [];
    return $data;
}

/** Keep only known fields, as text, with at most 40 rows per table. Wholly empty rows are dropped. */
function sanitize_onboarding(array $src): array
{
    $out = [];
    foreach (COMPANY_FIELDS as $f) $out[$f['key']] = mb_substr(trim((string) (is_scalar($src[$f['key']] ?? null) ? $src[$f['key']] : '')), 0, 4000);
    foreach (ONBOARDING_LISTS as $key => $list) {
        $rows = is_array($src[$key] ?? null) ? array_values($src[$key]) : [];
        $clean = [];
        foreach ($rows as $row) {
            if (!is_array($row)) continue;
            $r = [];
            foreach ($list['fields'] as $f) $r[$f['key']] = mb_substr(trim((string) (is_scalar($row[$f['key']] ?? null) ? $row[$f['key']] : '')), 0, 2000);
            if (implode('', $r) !== '') $clean[] = $r;
            if (count($clean) >= MAX_LIST_ROWS) break;
        }
        $out[$key] = $clean;
    }
    return $out;
}

function save_onboarding(array $user, array $client, array $data, bool $submit): void
{
    if (!is_staff($user) && $client['stage'] !== 'onboarding') {
        abort(409, 'The onboarding pack can only be changed while the file is at onboarding. Contact your credit analyst if something needs correcting.');
    }
    $data = sanitize_onboarding($data);
    if ($submit && $data['legal_name'] === '') abort(422, 'Enter the registered legal name before submitting the pack.');
    $existing = db_one('SELECT * FROM onboarding WHERE client_id = ?', [$client['id']]);
    $row = ['data' => json_encode($data, JSON_UNESCAPED_UNICODE)];
    if ($submit) $row += ['status' => 'submitted', 'submitted_at' => now()];
    if ($existing) db_update('onboarding', (int) $existing['id'], $row);
    else db_insert('onboarding', $row + ['client_id' => $client['id']]);

    // Keep the file's headline details in step with the pack.
    $changes = [];
    if ($data['legal_name'] !== '') $changes['company_name'] = $data['legal_name'];
    if ($data['registration_number'] !== '') $changes['registration_number'] = $data['registration_number'];
    if ($changes) db_update('clients', (int) $client['id'], $changes);

    log_activity((int) $client['id'], $user, $submit ? 'Submitted the onboarding pack' : 'Saved onboarding progress');
    if ($submit) notify_staff("Onboarding pack submitted: {$changes['company_name']}", "{$user['full_name']} submitted the onboarding pack for {$changes['company_name']}.\n\nOpen the client file: " . site_url('/portal/clients/' . $client['id']));
}
