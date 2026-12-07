# Deploying tshusumetso.com on Afrihost (cPanel)

This puts the website and the client portal on your Afrihost hosting. It takes about an hour. You need your cPanel login and access to the domain's DNS.

There are two folders:

| Folder | Where it goes | What it holds |
|---|---|---|
| `public_html/` | Your existing `public_html` folder | Pages, images, styles, scripts. Everything here can be seen on the web. |
| `tshusumetso_app/` | **Next to** `public_html`, in your home folder. **Never inside it.** | The code, settings, database script, uploaded client documents and logs. Nothing here can be reached from the web. |

After uploading, your home folder looks like this:

```
/home/yourcpaneluser/
├── public_html/          ← website
└── tshusumetso_app/      ← private application folder
```

---

## Before you start

1. **Back up the current site.** cPanel → **Backup** → download a full backup. Or cPanel → **File Manager** → select everything in `public_html` → **Compress** → download the zip.
2. **Note what the current site has that this one does not** (for example a `.well-known` folder used for SSL or email verification). Keep that.
3. **The old Base44 portal holds no client data** (checked 7 December 2026: no clients, documents or agreements, only the owner account), so there is nothing to export. Enquiries sent through the old website's forms went to the company mailbox by email; they stay there.

## 1. Choose the PHP version

cPanel → **Select PHP Version** (or **MultiPHP Manager**):

- Choose **PHP 8.2** or later (8.1 is the minimum).
- Under **Extensions**, make sure these are ticked: `pdo_mysql`, `mbstring`, `sodium`, `fileinfo`, `curl`. If one is missing, the site tells you which.
- Under **Options** (or **MultiPHP INI Editor**), set `upload_max_filesize` to `20M` and `post_max_size` to `25M`, so clients can upload documents up to 20 MB.

## 2. Create the database

1. cPanel → **MySQL® Databases**.
2. **Create New Database**, for example `tshusumetso`. cPanel adds your username in front: `cpaneluser_tshusumetso`. Write the full name down.
3. **Add New User**, for example `tsh`, with a long generated password. Write down the full user name (`cpaneluser_tsh`) and password.
4. **Add User To Database**: choose the user and the database, tick **ALL PRIVILEGES**, save.
5. cPanel → **phpMyAdmin** → click the new database on the left → **Import** → choose `tshusumetso_app/sql/schema.sql` → **Go**. You should see 11 tables.

## 3. Create the sending mailbox

The site emails enquiry alerts, onboarding confirmations, portal invitations and password resets.

1. cPanel → **Email Accounts** → **Create**: `noreply@tshusumetso.com`, with a strong password.
2. Click **Connect Devices** next to it and note the **Secure SSL/TLS settings**: the outgoing server (usually `mail.tshusumetso.com`) and port `465`.
3. cPanel → **Email Deliverability** (SPF and DKIM): agreed to do this after the rebuilt site is live. Until then some portal emails may land in spam, so ask the first clients to check their spam folder.

## 4. Upload the files

Use cPanel → **File Manager** (or an FTP program such as FileZilla).

1. Upload `tshusumetso-deploy.zip` to your **home folder** (one level above `public_html`) and **Extract** it. You get `public_html_new/` and `tshusumetso_app/`.
2. Move the old site out of the way: rename `public_html` contents into a folder such as `old-site-2026-12` (inside your home folder, not inside `public_html`), keeping any `.well-known` folder in `public_html`.
3. Move everything from `public_html_new/` into `public_html/`. Turn on **Settings → Show Hidden Files** in File Manager so the `.htaccess` file is moved too.
4. Delete the now-empty `public_html_new` folder and the zip.

## 5. Fill in the settings

1. In `tshusumetso_app/`, copy `config.sample.php` to `config.php`.
2. Edit `config.php`:
   - `db`: the database name, user and password from step 2.
   - `mail`: the mailbox and server from step 3. Put the mailbox password in `smtp_pass`.
   - `notify_emails`: who receives website enquiries and onboarding requests, for example `info@tshusumetso.com`.
   - `app_key` and `setup_key`: two **different** long random strings. In cPanel → **Terminal**, run `php -r "echo bin2hex(random_bytes(24)), PHP_EOL;"` twice. If you have no Terminal, use a password manager to generate 48-character random strings.
3. Save. `config.php` holds secrets: never email it or put it in Git. Keep a copy of `app_key` somewhere safe; losing it means every user sets up two-factor sign-in again.
4. File permissions: folders `755`, files `644`, and `tshusumetso_app/config.php` `600`. The folders inside `tshusumetso_app/storage/` must be writable by PHP (`755` is normally enough on Afrihost).

## 6. SSL

cPanel → **SSL/TLS Status** → make sure `tshusumetso.com` and `www.tshusumetso.com` have a valid certificate (AutoSSL). Run AutoSSL if not. The site sends every visitor to `https://www.tshusumetso.com`.

## 7. Check the website

Visit `https://www.tshusumetso.com`:

- Every page in the menu opens.
- Old addresses still work: `/about.html` goes to `/about`.
- Send a test message from **Contact**: you get a reference number, and the email arrives at `notify_emails`.
- Submit the **Onboarding** form with test details: the applicant gets a confirmation email.
- **Markets** and **ESG advisory** show live headlines within a few seconds.

If a page shows "Something went wrong", look in `tshusumetso_app/storage/logs/php-error.log`.

## 8. Create the first administrator

1. Go to `https://www.tshusumetso.com/portal/setup`.
2. Enter the `setup_key` from `config.php`, your name, and a password of at least 10 characters. The email is filled in as **info@tshusumetso.com**, the administrator account; keep it.
3. You are asked to set up **two-factor sign-in**: scan the QR code with Google Authenticator, Microsoft Authenticator or similar, and enter the code. **Save the 10 recovery codes** in a password manager.
4. Edit `config.php` again and set `'setup_key' => ''`. The setup page then stays switched off.

## 9. Invite the team and the first clients

- **Team** (administrators only): invite credit analysts by email. They set a password and two-factor sign-in.
- **Website inbox**: open an onboarding request → **Invite to the portal**. This opens the client file, copies the company details across, and emails the client an invitation (valid for 7 days).
- **Clients** → *Open a client file* for clients who did not use the website form.

## 10. Remove test data and the old site

- Delete test enquiries and requests in phpMyAdmin (tables `web_enquiries`, `onboarding_requests`) if you sent any.
- After a week without problems, delete the `old-site-…` folder.

---

## Day-to-day

| Task | Where |
|---|---|
| New enquiries and onboarding requests | Portal → Website inbox (also emailed) |
| Review a client's documents | Portal → Verification → the client |
| Send a pack to the credit committee | Client file → *Release to the committee* (this deletes the uploaded files from the server) |
| Record the committee's decision | Portal → Credit committee |
| Who did what, when | Portal → Activity log (administrators) |
| Someone lost their phone | Team → *Reset 2FA* |
| Capital deployed or rejected, and all parties satisfied | Client file → *Close and delete* → *Close the engagement* (the client is emailed and can download their information) |
| Delete a closed client file | Client file → *Close and delete* → type the company name → *Delete the file permanently* (administrators only; cannot be undone). First download any signed agreement whose confidentiality period is still running. |

## Backups

cPanel → **Backup** → download a **MySQL database backup** and a **home directory backup** at least weekly. Client documents are in `tshusumetso_app/storage/uploads` until release to the committee. A deleted client file still exists in older backups, so keep backups only as long as you need them (for example, the last four weekly ones).

## Updating the site later

Upload changed files over the old ones. Never overwrite `tshusumetso_app/config.php` or anything in `tshusumetso_app/storage/`. When `sql/schema.sql` changes, import it again: it only creates tables that are missing.

## Troubleshooting

| Problem | Fix |
|---|---|
| "Configuration missing" | `tshusumetso_app/config.php` does not exist, or the folder is not next to `public_html`. |
| "needs these PHP extensions" | Step 1: tick the listed extensions. |
| Database error in the log | Check the `db` settings; the user needs ALL PRIVILEGES on the database. |
| Emails do not arrive | Check `smtp_*` settings and Email Deliverability (SPF/DKIM). The log says why a send failed. To test without email, set `'transport' => 'log'`: messages are written to `storage/logs/mail.log`. |
| Upload fails for larger files | Raise `upload_max_filesize` and `post_max_size` (step 1). |
| Every page shows 404 or the home page only | `.htaccess` was not copied into `public_html` (turn on hidden files) or mod_rewrite is off (ask Afrihost support). |
| Locked out of the only admin account | In phpMyAdmin, set `totp_enabled_at`, `totp_secret` and `recovery_codes` to NULL for your user in `users`, then sign in and set two-factor sign-in up again. |
