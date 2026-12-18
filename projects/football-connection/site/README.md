# Football Connection platform · v6.0

The website and member platform for footballconnection.org: one site, one brand, with each section
built for its purpose. It runs on ordinary cPanel hosting (Afrihost) with PHP 8.1+ and SQLite.
There is no framework to install and no build step. Base44 is retired.

| Folder | What it is | On the server |
|---|---|---|
| `public_html/` | The only public folder: `index.php`, assets, uploaded media | `~/public_html` |
| `fc-app/` | The application: routes, handlers, views, database, private storage | `~/fc-app` (beside public_html, **not inside it**) |
| `tools/prepare-video.sh` | Converts any video into a web-safe MP4 and cover | Your computer |
| `tests/run.sh` | End-to-end checks on a throwaway copy | Your computer |

* How it is built: [`../docs/ARCHITECTURE.md`](../docs/ARCHITECTURE.md)
* How to put it live: [`../docs/DEPLOY.md`](../docs/DEPLOY.md)
* What was broken on v4.3/v5.0 and how each problem is fixed: [`../docs/AUDIT-2026-12-18.md`](../docs/AUDIT-2026-12-18.md)

## Run it locally

```bash
cd site/public_html
FC_STORAGE=/tmp/fc FC_MAIL_LOG=/tmp/fc/mail.log php -S 127.0.0.1:8080 index.php
```

Open http://127.0.0.1:8080. The first request creates and seeds the database. Emails are written to
`/tmp/fc/mail.log` instead of being sent. Set up the owner account at `/admin/setup`; the link
arrives in the mail log.

## Test it

```bash
site/tests/run.sh
```

The script covers: registration and email verification, member pages, memorial nominations,
candles, messages and family requests, partner and dialog enquiries, the owner setup, every
management page, approvals, the legend publishing rule, the site notice, team invitations, branch
and video creation, moderator role limits, and (when Playwright is available) a browser pass that
checks pages for script and content-security errors and plays a gallery video.
