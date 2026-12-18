<?php
/* Football Connection · accounts, roles, sessions, one-time tokens, throttling and CSRF.
   Every permission check on the platform goes through the functions in this file. */
declare(strict_types=1);

/* ---------- users and roles ---------- */
function user_by_email(string $e): ?array { return one('SELECT * FROM users WHERE email = ?', [norm_email($e)]); }
function user_by_id(int $id): ?array { return one('SELECT * FROM users WHERE id = ?', [$id]); }
function owner_exists(): bool { return (bool)val("SELECT 1 FROM users WHERE staff_role = 'owner' AND hash <> '' AND status = 'active'"); }
function new_member_code(): string { do { $c = 'FC-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6)); } while (val('SELECT 1 FROM users WHERE member_code = ?', [$c])); return $c; }
function roles_of(int $uid): array { return all('SELECT r.*, b.name AS branch_name, b.slug AS branch_slug, p.display_name AS profile_name, p.slug AS profile_slug FROM roles r LEFT JOIN branches b ON b.id = r.branch_id LEFT JOIN profiles p ON p.id = r.profile_id WHERE r.user_id = ? ORDER BY r.created', [$uid]); }
function has_role(?array $u, string $role, ?int $branch = null): bool {
  if (!$u) return false;
  $sql = "SELECT 1 FROM roles WHERE user_id = ? AND role = ? AND status = 'approved'" . ($branch !== null ? ' AND branch_id = ?' : '');
  return (bool)val($sql, $branch !== null ? [$u['id'], $role, $branch] : [$u['id'], $role]);
}
function exec_branch_ids(array $u): array { return array_map('intval', array_column(all("SELECT branch_id FROM roles WHERE user_id = ? AND role = 'branch_exec' AND status = 'approved'", [$u['id']]), 'branch_id')); }
function member_branch_ids(array $u): array { return array_map('intval', array_column(all("SELECT branch_id FROM roles WHERE user_id = ? AND role IN ('member','branch_exec') AND status = 'approved'", [$u['id']]), 'branch_id')); }
/* Staff check. The owner passes every staff check. */
function is_staff(?array $u, string ...$roles): bool { return $u && $u['staff_role'] !== '' && ($roles === [] || in_array($u['staff_role'], $roles, true) || $u['staff_role'] === 'owner'); }
function is_owner(?array $u): bool { return $u && $u['staff_role'] === 'owner'; }
function profile_of(int $uid, string $type): ?array { return one('SELECT * FROM profiles WHERE user_id = ? AND type = ? ORDER BY id DESC LIMIT 1', [$uid, $type]); }
function branch_exec_emails(int $bid): array { return array_column(all("SELECT u.email FROM roles r JOIN users u ON u.id = r.user_id WHERE r.branch_id = ? AND r.role = 'branch_exec' AND r.status = 'approved' AND u.status = 'active'", [$bid]), 'email'); }

/* ---------- one-time tokens ---------- */
function issue_token(string $purpose, string $email, int $minutes, string $scope = ''): string {
  $t = token();
  // One live token per email, purpose and scope (scope keeps a guardian's links for two children apart).
  q('DELETE FROM tokens WHERE expires < ? OR (email = ? AND purpose = ?)', [time(), norm_email($email) . $scope, $purpose]);
  insert('tokens', ['hash' => hash('sha256', $t), 'purpose' => $purpose, 'email' => norm_email($email) . $scope, 'expires' => time() + $minutes * 60]);
  return $t;
}
function check_token(string $t, ?string $purpose = null, bool $consume = false): ?array {
  if (!preg_match('/^[a-f0-9]{64}$/', $t)) return null;
  $row = one('SELECT * FROM tokens WHERE hash = ? AND expires > ?', [hash('sha256', $t), time()]);
  if (!$row || ($purpose !== null && $row['purpose'] !== $purpose)) return null;
  $row['scope'] = str_contains($row['email'], '#') ? substr($row['email'], strpos($row['email'], '#')) : '';
  $row['email'] = (string)preg_replace('/#.*$/', '', $row['email']);
  if ($consume) q('DELETE FROM tokens WHERE hash = ?', [hash('sha256', $t)]);
  return $row;
}

/* ---------- throttling ---------- */
function is_locked(string $key): bool {
  // Per account: MAX_FAILED_LOGINS. Per IP address: much higher, because many South African
  // mobile users share one carrier IP address and must not lock each other out.
  foreach ([$key => MAX_FAILED_LOGINS, 'ip:' . client_ip() => MAX_FAILED_LOGINS * 6] as $k => $max) {
    $r = one('SELECT * FROM attempts WHERE k = ?', [$k]);
    if ($r && $r['n'] >= $max && time() - $r['last'] < LOCKOUT_MINUTES * 60) return true;
  }
  return false;
}
function note_attempt(string $key, bool $ok): void {
  foreach ([$key, 'ip:' . client_ip()] as $k) {
    if ($ok) { q('DELETE FROM attempts WHERE k = ?', [$k]); continue; }
    $r = one('SELECT * FROM attempts WHERE k = ?', [$k]);
    $n = ($r && time() - $r['last'] <= LOCKOUT_MINUTES * 60) ? $r['n'] + 1 : 1;
    q('INSERT OR REPLACE INTO attempts(k,n,last) VALUES(?,?,?)', [$k, $n, time()]);
  }
}
function rate_ok(string $key, int $max, int $minutes): bool {
  $r = one('SELECT * FROM attempts WHERE k = ?', [$key]);
  $fresh = $r && time() - $r['last'] < $minutes * 60;
  if ($fresh && $r['n'] >= $max) return false;
  q('INSERT OR REPLACE INTO attempts(k,n,last) VALUES(?,?,?)', [$key, $fresh ? $r['n'] + 1 : 1, time()]);
  return true;
}

/* ---------- sessions ---------- */
function start_session(): void {
  if (session_status() !== PHP_SESSION_NONE || PHP_SAPI === 'cli') return;
  $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
  session_name('fcsession');
  session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
  session_start();
}
function current_user(bool $refresh = false): ?array {
  static $cache = false; if ($cache !== false && !$refresh) return $cache;
  $id = (int)($_SESSION['uid'] ?? 0); if (!$id) return $cache = null;
  if (time() - ($_SESSION['seen'] ?? 0) > SESSION_IDLE_MINUTES * 60) { unset($_SESSION['uid']); return $cache = null; }
  $u = user_by_id($id);
  if (!$u || !in_array($u['status'], ['active', 'guardian_pending'], true) || (int)$u['pwv'] !== (int)($_SESSION['pwv'] ?? -1)) { unset($_SESSION['uid']); return $cache = null; }
  $_SESSION['seen'] = time();
  return $cache = $u;
}
function sign_in(array $u): void {
  session_regenerate_id(true);
  $_SESSION['uid'] = (int)$u['id']; $_SESSION['pwv'] = (int)$u['pwv']; $_SESSION['seen'] = time();
  update('users', (int)$u['id'], ['last_login' => now()]);
  current_user(true);
}
function sign_out(): void { $_SESSION = []; if (session_status() === PHP_SESSION_ACTIVE) session_destroy(); }
function set_password(array $u, string $pw): array {
  update('users', (int)$u['id'], ['hash' => password_hash($pw, PASSWORD_DEFAULT), 'pwv' => (int)$u['pwv'] + 1, 'pw_changed' => now()]);
  return user_by_id((int)$u['id']);
}
function password_problem(string $pw, string $pw2): ?string {
  if (strlen($pw) < MIN_PASSWORD_LENGTH) return 'Use at least ' . MIN_PASSWORD_LENGTH . ' characters.';
  if ($pw !== $pw2) return 'The two passwords do not match.';
  if (preg_match('/^(.)\1+$/', $pw) || in_array(strtolower($pw), ['password123', 'footballconnection', '1234567890', 'qwertyuiop', 'orlandopirates', 'kaizerchiefs'], true)) return 'Choose a password that is harder to guess.';
  return null;
}
function ensure_supporter_role(int $uid): void {
  if (!val("SELECT 1 FROM roles WHERE user_id = ? AND role = 'supporter'", [$uid])) insert('roles', ['user_id' => $uid, 'role' => 'supporter', 'status' => 'approved', 'decided_by' => 'automatic', 'decided_at' => now(), 'created' => now()]);
}

/* ---------- CSRF ---------- */
function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = token(); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . h(csrf()) . '">'; }
function csrf_ok(): bool { return hash_equals(csrf(), (string)($_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF'] ?? '')); }
