# Tshusumetso website and client portal (PHP)

The public website for tshusumetso.com and the client portal, in plain PHP and MySQL, for shared cPanel hosting such as Afrihost. No build step, no framework, no Node.js on the server.

**To put it live, follow [DEPLOY.md](DEPLOY.md).**

## What it does

**Website** (`/`, `/about`, `/services`, `/esg-advisory`, `/markets`, `/onboarding`, `/contact`, `/privacy`, `/terms`)
- The original pages, with old `.html` addresses redirected.
- Contact and onboarding forms save to the database, email staff, and email the applicant a confirmation with a reference number.
- Live market and ESG headlines from public feeds, cached on the server.
- No cookies for ordinary visitors.

**Client portal** (`/portal`)
- Clients: onboarding pack (company, ownership, contacts, projects, stakeholders, risks, conflicts), electronic signing of the mutual NDA and non-circumvention agreement, document uploads, the eight project checkpoints, and the committee outcome.
- Staff: website inbox, invite to portal, client files, document verification, release to the credit committee (deletes the uploaded files), committee decisions.
- Administrators: team invitations and roles, two-factor resets, full activity log.
- Accounts by invitation; password resets by email; two-factor sign-in (authenticator app with recovery codes), required for staff.

## Layout

```
public_html/                 web root: index.php (front controller), .htaccess, assets/
tshusumetso_app/             private: never inside public_html
  bootstrap.php              loads config and libraries
  config.sample.php          copy to config.php and fill in
  lib/                       http, db, security, validate, mailer, totp, feeds, site, portal_*
  views/site, views/portal   page templates
  sql/schema.sql             database tables (safe to re-import)
  storage/                   uploads, cache, logs, sessions (not in Git)
  bin/dev-router.php         local development router
```

## Security

- Passwords hashed with Argon2id (bcrypt fallback); lockout after 5 wrong passwords; rate limits on sign-in, resets and forms.
- Two-factor codes cannot be reused; secrets encrypted with `app_key`; recovery codes stored as keyed hashes.
- CSRF tokens on every portal form; same-origin check on website forms; strict Content-Security-Policy; sessions expire after 30 minutes idle and 12 hours in total.
- Uploads are checked by content type, stored outside the web root under random names with a SHA-256 fingerprint, and only staff can open them. Every opening is logged.
- Agreement signatures record name, capacity, email, time, IP address and browser, plus the wording signed.

## Run it locally

Needs PHP 8.1+ (with pdo_mysql, mbstring, sodium, fileinfo, curl) and MySQL or MariaDB.

```sh
mysql -e "CREATE DATABASE tsh_dev; CREATE USER 'tsh'@'localhost' IDENTIFIED BY 'devpass'; GRANT ALL ON tsh_dev.* TO 'tsh'@'localhost';"
mysql tsh_dev < tshusumetso_app/sql/schema.sql
cp tshusumetso_app/config.sample.php tshusumetso_app/config.php   # set site_url http://localhost:8090,
                                                                    # environment development, db, mail transport 'log', keys
php -S localhost:8090 -t public_html tshusumetso_app/bin/dev-router.php
```

Then open http://localhost:8090 and http://localhost:8090/portal/setup. With mail transport `log`, emails (including invitation links) are written to `tshusumetso_app/storage/logs/mail.log`.

## Build the upload package

```sh
./package.sh      # creates dist/tshusumetso-deploy.zip (public_html_new/ + tshusumetso_app/, no config.php or storage data)
```

## Before go-live: review

- **Agreement wording** (`lib/portal_model.php`, `AGREEMENTS`): carried over from the previous portal. It names "Kings Forum" and "Tshusumetso Financial Solutions". Have an attorney confirm the wording and the legal entity.
- **Regulatory wording** across the site: confirm with your compliance adviser whether any services need FAIS / FSP disclosures.
- **Email deliverability**: SPF and DKIM for tshusumetso.com (cPanel → Email Deliverability).
