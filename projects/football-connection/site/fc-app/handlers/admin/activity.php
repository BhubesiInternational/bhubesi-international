<?php
/* Owner only: the audit trail. */
declare(strict_types=1);

const ACTIVITY_WARN = ['login.failed', 'login.locked', 'setup.code_failed', 'video.deleted', 'team.revoked', 'member.suspended', 'account.deleted', 'document.viewed_by_staff', 'guardian.declined', 'access.denied'];

function admin_activity_index(array $p): void {
  $qs = getq('q', 80);
  $rows = $qs !== '' ? all('SELECT * FROM activity WHERE who LIKE ? OR action LIKE ? OR detail LIKE ? ORDER BY id DESC LIMIT 500', ["%$qs%", "%$qs%", "%$qs%"]) : all('SELECT * FROM activity ORDER BY id DESC LIMIT 500');
  admin_render('activity', compact('rows', 'qs'), 'Activity');
}
