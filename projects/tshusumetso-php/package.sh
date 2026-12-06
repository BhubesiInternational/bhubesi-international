#!/usr/bin/env bash
# Build dist/tshusumetso-deploy.zip for upload to cPanel. Leaves out config.php, uploads, logs, cache and sessions.
set -euo pipefail
cd "$(dirname "$0")"
rm -rf dist && mkdir -p dist/stage
cp -a public_html dist/stage/public_html_new
rsync -a --exclude config.php --exclude 'storage/*/*' --include 'storage/*/.gitkeep' tshusumetso_app/ dist/stage/tshusumetso_app/
for d in uploads cache logs sessions; do mkdir -p "dist/stage/tshusumetso_app/storage/$d"; touch "dist/stage/tshusumetso_app/storage/$d/.gitkeep"; done
cp DEPLOY.md dist/stage/
(cd dist/stage && zip -qr ../tshusumetso-deploy.zip .)
rm -rf dist/stage
echo "Created dist/tshusumetso-deploy.zip"
