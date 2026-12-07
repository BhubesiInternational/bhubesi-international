<?php
// The Security page: change password, two-factor sign-in and recovery codes.

declare(strict_types=1);

function page_security(): never
{
    $user = require_user();
    $newCodes = null;
    if (is_post()) {
        require_csrf();
        $action = post_str('action', 30);
        if ($action === 'password') {
            $current = (string) ($_POST['current_password'] ?? '');
            $password = (string) ($_POST['password'] ?? '');
            if (!password_verify($current, (string) $user['password_hash'])) flash('error', 'Your current password is not right.');
            elseif ($p = password_problem($password)) flash('error', $p);
            elseif ($password !== ($_POST['password_confirm'] ?? '')) flash('error', 'The two new passwords do not match.');
            else {
                db_run('UPDATE users SET password_hash = ?, password_changed_at = NOW() WHERE id = ?', [hash_password($password), $user['id']]);
                session_regenerate_id(true);
                log_activity(null, $user, 'Changed their password');
                flash('success', 'Password changed.');
            }
            redirect('/portal/security');
        }
        if ($action === 'mfa_start') {
            $_SESSION['mfa_setup_secret'] = totp_new_secret();
            redirect('/portal/security#mfa');
        }
        if ($action === 'mfa_confirm') {
            $secret = $_SESSION['mfa_setup_secret'] ?? '';
            $step = $secret ? totp_verify($secret, post_str('code', 10)) : null;
            if ($step === null) {
                flash('error', 'That code is not right. Check that your phone shows the correct time, then enter the newest code.');
                redirect('/portal/security#mfa');
            }
            [$plain, $hashes] = new_recovery_codes();
            db_run('UPDATE users SET totp_secret = ?, totp_enabled_at = NOW(), totp_last_step = ?, recovery_codes = ? WHERE id = ?', [
                encrypt_secret($secret), $step, json_encode($hashes), $user['id'],
            ]);
            unset($_SESSION['mfa_setup_secret']);
            log_activity(null, $user, 'Turned on two-factor sign-in');
            $_SESSION['show_recovery'] = $plain;
            flash('success', 'Two-factor sign-in is on.');
            redirect('/portal/security#recovery');
        }
        if ($action === 'recovery_new' && $user['totp_enabled_at']) {
            [$plain, $hashes] = new_recovery_codes();
            db_run('UPDATE users SET recovery_codes = ? WHERE id = ?', [json_encode($hashes), $user['id']]);
            log_activity(null, $user, 'Created new recovery codes');
            $_SESSION['show_recovery'] = $plain;
            redirect('/portal/security#recovery');
        }
        if ($action === 'mfa_off' && $user['totp_enabled_at']) {
            if (mfa_required($user)) flash('error', 'Your role requires two-factor sign-in, so it cannot be switched off.');
            elseif (!password_verify((string) ($_POST['current_password'] ?? ''), (string) $user['password_hash'])) flash('error', 'Your password is not right.');
            else {
                db_run('UPDATE users SET totp_secret = NULL, totp_enabled_at = NULL, totp_last_step = NULL, recovery_codes = NULL WHERE id = ?', [$user['id']]);
                log_activity(null, $user, 'Turned off two-factor sign-in');
                flash('success', 'Two-factor sign-in is off.');
            }
            redirect('/portal/security');
        }
        redirect('/portal/security');
    }
    $newCodes = $_SESSION['show_recovery'] ?? null;
    unset($_SESSION['show_recovery']);
    $user = db_one('SELECT * FROM users WHERE id = ?', [$user['id']]);
    $setupSecret = $_SESSION['mfa_setup_secret'] ?? null;
    portal_page('Security', 'security', $user, view('portal/security', [
        'user' => $user,
        'setupSecret' => $setupSecret,
        'setupUri' => $setupSecret ? totp_uri($setupSecret, $user['email']) : null,
        'newCodes' => $newCodes,
        'codesLeft' => count(json_list($user['recovery_codes'])),
        'required' => mfa_required($user),
    ]));
}
