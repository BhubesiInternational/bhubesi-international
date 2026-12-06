# Tshusumetso: website and client portal in one app

This app now serves both of these:

- **The public website** for tshusumetso.com, rebuilt from the published PHP/HTML site.
- **The client portal**, the former Base44 app, which now lives under `/portal`.

One codebase, one deployment, one design language for the brand.

## Map

| URL | What it is | Where it lives |
| --- | --- | --- |
| `/` | Home: hero map, services, engagement process, leadership, portal, FAQ, contact | `src/routes/_site/index.jsx` |
| `/about`, `/services`, `/esg-advisory`, `/markets` | Company pages | `src/routes/_site/*.jsx` |
| `/contact` | Contact page with the enquiry form and FAQ (new) | `src/routes/_site/contact.jsx` |
| `/onboarding` → `/onboarding/received` | Client onboarding form and its confirmation | `src/routes/_site/onboarding*.jsx` |
| `/privacy`, `/terms` | Legal pages, unchanged text | `src/routes/_site/` |
| `/portal/...` | Client portal (sign-in required) | `src/routes/portal.jsx`, `src/routes/portal/` |
| `/portal/inbox` | Staff inbox for website enquiries and onboarding requests (new) | `src/routes/portal/inbox.jsx` |
| `/login`, `/register`, ... | Portal sign-in pages | `src/routes/*.jsx` |
| `/api/feeds/markets.json`, `/api/feeds/esg.json` | Live data for Markets and the ESG monitor | `src/routes/api/feeds/`, `src/lib/feeds.server.js` |
| `/about.html` and other old addresses | Permanent (301) redirects to the new addresses | `src/routes/{$page}[.]html.jsx` |
| `/robots.txt`, `/sitemap.xml` | Search engine files | `public/` |

## How it is built

- **Two visual systems, kept apart.** Website pages render inside `src/routes/_site.jsx`, which loads `src/site/site.css`. That file is a verbatim copy of the original stylesheet. The layout also loads `site-extra.css`, which styles the new sections. The website's fonts are self-hosted in `public/assets/fonts/`, as the privacy policy promises: no third-party font requests. The portal keeps its Tailwind UI and Google Fonts, and these load only on portal and sign-in pages (`src/lib/appHead.js`).
- **Server-rendered website.** Search engines and first paint get full HTML. The portal renders in the browser only (`ssr: false`) and needs sign-in.
- **Original interactions kept.** The animated Africa map, card glyphs, markets board and ESG monitor are the original scripts. They live in `src/site/legacy/`, wrapped so React starts and stops them with the page (`src/site/useLegacy.js`, `src/site/legacy/scope.js`).
- **Forms without PHP.** The enquiry and onboarding forms call server functions in `src/lib/site-fns.js`. These validate every field and store the submission as `WebEnquiry` or `OnboardingRequest`. Anyone may create one; only admins may read one (`base44/entities/*.jsonc`). Each submission gets a reference such as `TSH-261206-7KQ2M`. Spam is caught by a honeypot field.
- **Feeds without PHP.** `src/lib/feeds.server.js` rebuilds `markets-data.php` and `esg-data.php` with the same JSON shapes.
  - Exchange rates come from Frankfurter (ECB reference rates) and gold and silver prices from gold-api.com.
  - Headlines come from the publishers' RSS feeds, classified by lens, African country, framework and severity.
  - The data is cached for 3 to 5 minutes. If a source is unavailable, the last good copy is kept.
- **Staff inbox.** The free Base44 plan cannot email non-members, so new submissions are not emailed to staff. Staff review them in the portal under *Website Inbox* instead. There they set a status and keep notes.
- **Single source of company facts.** The address, phone numbers, team and navigation live in `src/site/company.js`.

## Content rule

Every statement on the site comes from the published tshusumetso.com pages. The new sections restate facts the site already publishes: the engagement process, sector focus, FAQ and contact page.

The rebuild adds no statistics, testimonials, client names or licence numbers. If you add any, make sure they are true and approved.

## Before going live

1. **Domain.** In Base44, add `tshusumetso.com` and `www.tshusumetso.com` as custom domains, then update DNS. Keep the old host running until the new site is verified.
2. **Search visibility.** In the Base44 app settings, SEO is currently off (`seo_disabled: true`). Switch it on, or search engines will be told not to index the site.
3. **Entities.** Push the two new entities, `WebEnquiry` and `OnboardingRequest`, with `base44 deploy` or from the editor. Then send one test enquiry and one test onboarding form, and check that both appear in *Website Inbox*.
4. **Staff roles.** Give analysts `portal_role: credit_analyst` so they see the inbox. Admins see it automatically. Agree who checks it daily.
5. **Email alerts (optional).** Instant email to staff needs Base44 workflows on a plan that supports them. Until then the inbox is the alert.
6. **Review the NDA wording.** `src/components/onboarding/AgreementPanel.jsx` still names "Tshusumetso Financial Solutions" and "Kings Forum". Confirm the correct legal entity names with your legal adviser.
7. **Regulatory wording.** If any Tshusumetso entity holds or needs an FSP licence under FAIS, legal counsel should confirm the required disclosures. Add them to the footer and terms.
8. **Search Console.** After the switch, submit `https://www.tshusumetso.com/sitemap.xml`.

## Local development

```bash
npm install --legacy-peer-deps
base44 login && base44 link
base44 dev
```

`npm run lint` and `npm run build` both pass.

Without a linked app, pages render but form submissions fail at the Base44 call. In a sandbox without outbound DNS, the feeds return empty data. The feed code was tested against live sources.
