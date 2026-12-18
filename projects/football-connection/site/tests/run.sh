#!/usr/bin/env bash
# Runs the end-to-end checks against a throwaway copy of the platform (fresh database, mail to a file).
# Usage: site/tests/run.sh            Needs PHP 8.1+ with pdo_sqlite, Python 3; Node + Playwright for screenshots.
set -euo pipefail
here="$(cd "$(dirname "$0")" && pwd)"; tmp="$(mktemp -d)"; port=8099
( cd "$here/../public_html" && FC_STORAGE="$tmp" FC_MAIL_LOG="$tmp/mail.log" exec php -S 127.0.0.1:$port index.php >"$tmp/server.log" 2>&1 ) &
pid=$!; trap 'kill $pid 2>/dev/null; rm -rf "$tmp"' EXIT; sleep 1
python3 -I "$here/public_flow.py" "http://127.0.0.1:$port" "$tmp/mail.log"
python3 -I "$here/admin_flow.py"  "http://127.0.0.1:$port" "$tmp/mail.log"
python3 -I "$here/roles.py"       "http://127.0.0.1:$port" "$tmp/mail.log"
if grep -qiE "fatal|warning" "$tmp/server.log"; then echo "PHP warnings:"; grep -iE "fatal|warning" "$tmp/server.log"; exit 1; fi
if command -v node >/dev/null && node -e "require('playwright')" 2>/dev/null; then mkdir -p "$tmp/shots"; node "$here/browser_check.js" "$tmp/shots" "http://127.0.0.1:$port"; fi
