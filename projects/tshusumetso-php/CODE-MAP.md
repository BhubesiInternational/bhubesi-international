# Code map: where to change what

Everything a person edits regularly is in `tshusumetso_app/content/` or `tshusumetso_app/views/`. The PHP logic is in `tshusumetso_app/src/`. Upload the changed file to the same place on the server; there is no build step.

## Words and company details

| To change | Open |
|---|---|
| Company name, legal name, registration number, address, email, phone | `tshusumetso_app/content/company.php` (`COMPANY`) |
| Team members shown on the contact block | `tshusumetso_app/content/company.php` (`TEAM`) |
| Main menu and footer links | `tshusumetso_app/content/company.php` (`SITE_NAV`, `FOOTER_NAV`) |
| Frequently asked questions (website and search engines) | `tshusumetso_app/content/faq.php` |
| NDA wording | `tshusumetso_app/content/agreements/mutual-nda.txt` |
| Non-circumvention wording | `tshusumetso_app/content/agreements/non-circumvention.txt` |
| What the `{{placeholders}}` in the agreements mean | `tshusumetso_app/content/agreements/README.txt` |
| Default agreement term, confidentiality period, non-circumvention period | `tshusumetso_app/src/portal/agreements.php` (`AGREEMENTS`) |

## Website pages

| Page | Template |
|---|---|
| Home | `views/website/home.php` |
| About, Services, ESG advisory, Markets, Contact | `views/website/about.php`, `services.php`, `esg-advisory.php`, `markets.php`, `contact.php` |
| Client onboarding form and its thank-you page | `views/website/onboarding.php`, `onboarding-received.php` |
| Privacy Policy (including how long records are kept), Terms of Use | `views/website/privacy.php`, `terms.php` |
| Blocks used on several pages: process steps, sectors, FAQ, contact form | `views/website/partials/` |
| Page titles, descriptions and addresses | `src/website/pages.php` (`site_pages`) |
| Header, footer and `<head>` | `src/website/layout.php` |
| What the forms do when sent | `src/website/forms.php` |
| Market and ESG headline sources | `src/website/feeds.php` |

(Paths in this table and below are inside `tshusumetso_app/`.)

## Client portal

| To change | Open |
|---|---|
| Which address shows which page | `src/portal/routes.php` |
| Client pages (overview, onboarding pack, documents, checkpoints, submission, data journey) | `src/portal/pages/client.php` and `views/portal/client/` |
| Staff pages (inbox, client files, verification, committee) | `src/portal/pages/staff.php` and `views/portal/staff/` |
| Administrator pages (team, activity log) | `src/portal/pages/admin.php` |
| Sign-in, invitations, password reset, two-factor | `src/portal/pages/sign_in.php`, `src/portal/accounts.php`, `views/portal/auth/` |
| Agreements: references, filling in the client's details, signing | `src/portal/agreements.php`, `views/portal/partials/agreements.php`, `views/portal/agreement-document.php` |
| Each client's data journey and data export | `src/portal/data_journey.php`, `views/portal/journey.php` |
| Document types allowed and file size limits | `src/portal/documents.php` |
| The eight project checkpoints and application stages | `src/portal/clients.php` |
| Credit committee release and decisions | `src/portal/committee.php` |
| Closing an engagement and deleting a client file (retention) | `src/portal/retention.php`, the *Close and delete* card in `views/portal/staff/client-file.php` |
| Portal menu, header and footer | `src/portal/layout.php` |

## Look and feel

| To change | Open |
|---|---|
| Website colours, fonts, spacing | `public_html/assets/css/site.css` (colours are the variables at the top) |
| Portal colours and layout | `public_html/assets/css/portal.css` |
| Logo, photographs | `public_html/assets/img/` |
| Fade-in on scroll, header shadow, ticker, count-up (every page) | `public_html/assets/js/motion.js` |
| Home page map of Africa and markets strip; enquiry form | `public_html/assets/js/main.js` |
| Markets page figures, headlines and ticker | `public_html/assets/js/markets.js` |
| ESG news list, filters and ticker | `public_html/assets/js/esg.js` |

After changing a CSS or JavaScript file, raise `SITE_ASSET_VERSION` in `src/website/pages.php` (or `PORTAL_ASSET_VERSION` in `src/portal/layout.php`) so browsers fetch the new file.

## Plumbing (rarely changed)

| Area | Open |
|---|---|
| Database tables | `sql/schema.sql` |
| Settings and secrets on the server | `config.php` (copy of `config.sample.php`; never in Git) |
| Startup: loads every file in `content/` and `src/` | `bootstrap.php` |
| Requests, database, security headers, CSRF, rate limits, email, two-factor codes | `src/core/` |
