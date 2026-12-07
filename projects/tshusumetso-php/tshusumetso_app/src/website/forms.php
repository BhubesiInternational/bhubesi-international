<?php
// The website's two forms: the contact enquiry and the client onboarding request.

declare(strict_types=1);

/**
 * Answers a website form: JSON for the page script ({ok, message, ref}), or a redirect when the browser posted
 * the form without JavaScript.
 */
function form_reply(bool $ok, string $message, string $redirectTo, array $extra = []): never
{
    if (wants_json()) json_out(['ok' => $ok, 'message' => $message] + $extra, $ok ? 200 : 422);
    redirect($redirectTo);
}

function handle_enquiry(): never
{
    require_same_origin();
    $back = in_array(post_str('source_page', 120), ['/', '/contact'], true) ? post_str('source_page', 120) : '/contact';
    $fail = fn(string $msg, int $code = 422) => wants_json()
        ? json_out(['ok' => false, 'message' => $msg], $code)
        : redirect(($back === '/' ? '/' : $back) . '?sent=error#contact');

    // A bot filled the hidden field: answer as if it worked and store nothing.
    if (post_str('website', 200) !== '') form_reply(true, 'Thank you. We will be in touch shortly.', $back . '?sent=ok#contact');
    if (!rate_limit('enquiry:' . client_ip(), 5, 3600)) $fail('Too many enquiries from your connection. Please email ' . COMPANY['email'] . ' instead.', 429);

    $in = [
        'name' => post_str('name', 120),
        'email' => post_str('email', 160),
        'organisation' => post_str('organisation', 160),
        'message' => post_str('message', 5000),
    ];
    $v = (new Validator())
        ->required('name', $in['name'], 'Please tell us your name.')
        ->required('email', $in['email'], 'Please enter your email address.')
        ->email('email', $in['email'])
        ->required('message', $in['message'], 'Please tell us a little about the project.');
    if (!$v->ok()) $fail($v->first());

    $reference = new_reference();
    db_insert('web_enquiries', $in + ['reference' => $reference, 'source_page' => $back, 'status' => 'new', 'ip' => client_ip()]);

    send_mail(
        notify_recipients(),
        "New website enquiry {$reference}: {$in['name']}",
        "A new enquiry arrived through the website.\n\n"
        . "Reference: {$reference}\nName: {$in['name']}\nEmail: {$in['email']}\nOrganisation: " . ($in['organisation'] ?: '-') . "\n\n"
        . "Message:\n{$in['message']}\n\nReply to this email to answer them, and record it in the portal: " . site_url('/portal/inbox?tab=enquiries'),
        $in['email']
    );
    form_reply(true, 'Thank you. We will be in touch shortly.', $back . '?sent=ok#contact', ['ref' => $reference]);
}

const ONBOARDING_ENTITY_TYPES = ['Company', 'Trust', 'Other entity', 'Individual'];

const ONBOARDING_STAGES = ['Idea', 'Feasibility', 'Pre-financial close', 'Operating'];

const ONBOARDING_CURRENCIES = ['ZAR', 'USD', 'EUR', 'GBP', 'Other'];

function handle_onboarding_request(): never
{
    require_same_origin();
    $fail = fn(string $msg, int $code = 422) => wants_json()
        ? json_out(['ok' => false, 'message' => $msg], $code)
        : redirect('/onboarding?error=1');

    if (post_str('website', 200) !== '') {
        form_reply(true, 'Received.', '/onboarding/received', ['ref' => new_reference()]);
    }
    if (!rate_limit('onboarding:' . client_ip(), 5, 3600)) $fail('Too many forms from your connection. Please email ' . COMPANY['email'] . ' instead.', 429);

    $entity = post_str('entity_type', 20);
    $in = [
        'entity_type' => $entity,
        'legal_name' => post_str('legal_name', 160),
        'trading_name' => post_str('trading_name', 160),
        'reg_number' => post_str('reg_number', 60),
        'vat_number' => post_str('vat_number', 40),
        'physical_address' => post_str('physical_address', 400),
        'postal_address' => post_str('postal_address', 400),
        'contact_person' => post_str('contact_person', 120),
        'position' => post_str('position', 120),
        'email' => post_str('email', 160),
        'mobile' => post_str('mobile', 40),
        'website_url' => post_str('website_url', 200),
        'industry' => post_str('industry', 200),
        'referred_by' => post_str('referred_by', 160),
        'services' => post_list('services', 80, 10),
        'project_name' => post_str('project_name', 160),
        'sector' => post_str('sector', 200),
        'sector_other' => post_str('sector_other', 160),
        'project_stage' => post_str('project_stage', 30),
        'funding_amount' => post_str('funding_amount', 40),
        'funding_currency' => post_str('funding_currency', 10) ?: 'ZAR',
        'countries' => post_list('countries', 60, 10),
        'country_other' => post_str('country_other', 160),
        'funders' => post_str('funders', 300),
        'timeline' => post_str('timeline', 160),
        'summary' => post_str('summary', 3000),
        // Only the checklist for the chosen entity type is enabled in the form, so only one of these is sent.
        'docs_ready' => array_merge(post_list('docs_entity', 160, 20), post_list('docs_individual', 160, 20)),
        'terms_ack' => post_str('terms_ack', 10) === 'yes',
        'consent' => post_str('consent', 10) === 'yes',
        'signature_name' => post_str('signature_name', 120),
    ];

    $v = (new Validator())
        ->in('entity_type', $entity, ONBOARDING_ENTITY_TYPES, 'Please choose the type of client.')
        ->required('legal_name', $in['legal_name'], 'Please enter the legal name.')
        ->check('reg_number', $entity === 'Individual' || $in['reg_number'] !== '', 'A registration number is required for a company, trust or other entity.')
        ->required('physical_address', $in['physical_address'], 'Please enter the physical address.')
        ->required('contact_person', $in['contact_person'], 'Please enter the contact person.')
        ->required('email', $in['email'], 'Please enter an email address.')
        ->email('email', $in['email'])
        ->check('mobile', mb_strlen($in['mobile']) >= 5, 'Please enter a mobile number.')
        ->check('services', count($in['services']) > 0, 'Choose at least one service.')
        ->required('project_name', $in['project_name'], 'Please name the project.')
        ->required('sector', $in['sector'], 'Please choose a sector.')
        ->check('sector_other', $in['sector'] !== 'Other / not listed' || $in['sector_other'] !== '', 'Please describe the sector.')
        ->in('project_stage', $in['project_stage'], ONBOARDING_STAGES, 'Please choose the project stage.')
        ->in('funding_currency', $in['funding_currency'], ONBOARDING_CURRENCIES, 'Please choose a currency.')
        ->check('countries', count($in['countries']) > 0, 'Choose at least one country.')
        ->check('country_other', !in_array('Other', $in['countries'], true) || $in['country_other'] !== '', 'Please name the other country.')
        ->check('terms_ack', $in['terms_ack'], 'Please confirm you have read the engagement terms.')
        ->check('consent', $in['consent'], 'Your consent is needed to process the form.')
        ->required('signature_name', $in['signature_name'], 'Please type your name to sign the form.');
    if (!$v->ok()) $fail($v->first());

    $reference = new_reference();
    db_insert('onboarding_requests', $in + [
        'reference' => $reference,
        'signed_date' => date('Y-m-d'), // the server's date is the signature date, as on the original site
        'status' => 'new',
        'ip' => client_ip(),
    ]);

    $lines = [
        "Reference: {$reference}",
        "Client: {$in['legal_name']} ({$entity})" . ($in['reg_number'] ? ", reg. {$in['reg_number']}" : ''),
        "Contact: {$in['contact_person']}" . ($in['position'] ? ", {$in['position']}" : '') . " · {$in['email']} · {$in['mobile']}",
        "Project: {$in['project_name']} · {$in['sector']}" . ($in['sector_other'] ? " ({$in['sector_other']})" : '') . " · {$in['project_stage']}",
        'Funding sought: ' . ($in['funding_amount'] ? "{$in['funding_currency']} {$in['funding_amount']}" : 'not stated'),
        'Countries: ' . implode(', ', $in['countries']) . ($in['country_other'] ? " ({$in['country_other']})" : ''),
        'Services: ' . implode(', ', $in['services']),
    ];
    send_mail(
        notify_recipients(),
        "New onboarding request {$reference}: {$in['legal_name']}",
        "A new client onboarding form arrived through the website.\n\n" . implode("\n", $lines)
        . "\n\nReview it and invite the client to the portal: " . site_url('/portal/inbox'),
        $in['email']
    );
    send_mail(
        $in['email'],
        "We received your onboarding form ({$reference})",
        "Dear {$in['contact_person']},\n\nThank you for choosing Tshusumetso. We have received the onboarding form for {$in['legal_name']}.\n"
        . "Your reference number is {$reference}. Please quote it in any correspondence.\n\n"
        . "What happens next:\n1. Review. A Tshusumetso credit analyst reviews your form and may email you a question.\n"
        . "2. Portal access. Once the analyst confirms your form, you receive an invitation to your private client portal.\n"
        . "3. Documents. In the portal you sign the NDA and upload your verification documents.\n"
        . "4. Verification and decision. Your analyst verifies each document and prepares your application for our credit committee.\n\n"
        . "Please do not email your documents. Upload them in the portal once you have access.\n\n"
        . "Yours sincerely,\nPrincess Ndobe\nChief Executive Officer, Tshusumetso\n" . COMPANY['email'] . ' · ' . COMPANY['phone_display']
    );

    form_reply(true, 'Received.', '/onboarding/received?ref=' . rawurlencode($reference), ['ref' => $reference]);
}

function notify_recipients(): array
{
    $list = config('notify_emails', [COMPANY['email']]);
    return is_array($list) && $list ? $list : [COMPANY['email']];
}
