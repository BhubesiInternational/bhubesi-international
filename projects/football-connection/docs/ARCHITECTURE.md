# Football Connection v6.1 · Architecture

## Decisions and why

| Decision | Why |
|---|---|
| PHP 8.1+ and SQLite, no framework | Runs on the Afrihost cPanel plan you already pay for. One file holds the database, so backups are one download. No Composer or build step means a non-developer can deploy by uploading two folders. |
| One front controller (`public_html/index.php`) | Every address goes through one router, so access rules, security headers and old-link redirects are applied in one place and cannot be skipped. v5 had about 40 separate PHP entry files. |
| Application outside `public_html` | The database, private uploads, logs and code cannot be downloaded even if the web server is misconfigured. On v5 the database sat inside the public folder (audit item 8). |
| Server-rendered pages, little JavaScript | Fast on mobile data, works without JavaScript, and is indexed by search engines. JavaScript only adds dialogs, filters, the gallery player and background form sending. |
| Strict Content Security Policy | No inline scripts or styles are allowed, which blocks most injected-script attacks. All styling is in CSS files. |
| Enquiries saved before email | Every form lands in the database first, then emails the desk that owns it. If hosting mail fails, nothing is lost. v5 posted to a `send.php` that did not exist (audit item 2). |

## Request flow

```
browser ──> public_html/index.php ──> fc-app/bootstrap.php ──> run_app()
                                         │
            redirects.php (v4/v5 links, 301) ── routes.php: [methods, path, handler, guard]
                                         │
            guard: '' public · auth · active · staff · staff:<role> · owner
                                         │
            handlers/<file>.php  <file>_<fn>($params)  ──> render(view, data, options)
                                         │
            views/layouts/{site,admin}.php  +  views/<section>/<page>.php
```

`lib/` holds the shared code. `core.php` covers the database, mail, uploads and constants.
`auth.php` covers sessions, roles, tokens and lockout. `http.php` covers routing, rendering, the CSP
and CSRF. `domain.php` holds queries shared across sections: remembrance, figures, videos and
enquiries. `admin.php` holds the management helpers.

## Sections and their character

| Section | Address | Theme | Purpose |
|---|---|---|---|
| Story pages | `/`, `/platform`, `/supporters`, `/heritage`, `/programmes`, `/events`, `/initiatives/anoda-mirakle` | Brand red and black | What Football Connection does |
| Branches | `/branches`, `/branches/{slug}`, `/branches/register` | Pitch green | Live directory of verified branches, joining, registering a branch. No money. |
| Marketplace | `/marketplace`, `/marketplace/{slug}` | Night black | Supporter businesses, up to 30 listings each, quote requests. No payments. Verified only after a BizPortal check. |
| Legends | `/legends`, `/legends/{slug}` | Black hall with gold | Profiles managed by FC, published only with the legend's or family's recorded approval. Enquiries go through FC. |
| Partners | `/partners` | Clean white | The case for partnering, live combined figures (below 5 shown as "fewer than 5"), enquiry form to the owner. |
| Memorial | `/memorial`, `/memorial/{slug}` | Quiet: dark heading, gold accents, no adverts, no notice banner | Committee-approved tributes, candles, moderated messages, family requests, the 11 April minute of silence. |
| Gallery | `/gallery` | Brand | Only videos that can actually play are shown. |
| Updates | `/updates` | Brand | The live Facebook timeline plus posts the team pins. |
| My space | `/my/...` | Member | Each person sees only their own information and the tools their approved roles allow. |
| Management | `/admin/...` | Plain tools | The team, each limited to its role. |

## Who can do what

| Person | Can |
|---|---|
| Visitor | Read public pages, send enquiries, nominate for the memorial, light a candle (shown once a moderator reads it) |
| Supporter (verified email) | Own profile, card with QR code, data export and deletion request, apply for further roles |
| Branch member | The above, plus their branch's member notices |
| Branch executive | Approve their own branch's members, and see those members' **names and card numbers only** |
| Business | Storefront and up to 30 listings, quote requests addressed to them |
| Partner | Combined platform figures only; never individuals |
| Legend or representative | Linked to the FC-managed profile; changes go through the legends desk |
| Editor | Videos, site notice, legend profiles |
| Moderator | Approvals of branch executives and businesses (and members of branches with no executive), members, branches, memorial committee, moderation, rights, badges |
| Owner (info@footballconnection.org) | Everything, including partner and legend approvals, the team and the activity log |

The rules are enforced on the server in two places: the route guard and the query itself. For
example, an executive's member list selects only branches where that person is an approved executive.
Hiding a button is never the only protection.

## Privacy (POPIA) built in

* Under 13: cannot register. Ages 13 to 17: the account stays inactive until a parent or guardian approves it by email.
* Data export at `/my/data/export`. Deletion requests appear to the owner with a 30-day due date.
* Memorial photos stay in private storage until the committee approves the tribute, and go back to private storage if the tribute is hidden.
* Viewing a member's private document is recorded in the activity log.
* Partner figures below 5 are suppressed.
* Information Officers: Princess Ndobe and Sibusiso Ethan Ntuli (`config.php`).

## Data

SQLite file `fc-app/storage/football-connection.sqlite`. Numbered migrations in
`fc-app/database/migrations/` run automatically on the first request after an upgrade. A v5.0
database is upgraded in place and its data is kept. The first install seeds:

* the Ellis Park 2001 collective memorial;
* the 46 researched legend records, as hidden drafts;
* the eight gallery videos;
* the default badges.

## v6.1: navigation, Facebook updates and the journey map

**Navigation.** Five main links (Branches, Marketplace, Updates, Legends, Memorial) and a "More" menu for the
rest. On phones (760px and under) a fixed bottom bar gives Home · Branches · Market · Updates · My space
(Join for visitors), clear of the iPhone home indicator. The bottom bar is plain links, so it works without JavaScript.

**Facebook.** No Facebook SDK and no tracking script: the timeline and pinned posts are Facebook's own iframe
plugins, created by `assets/js/app.js` only when scrolled into view and sized to the screen (180–500px wide).
The CSP allows only those frames. Pinned posts live in `pinned_posts` (placement + optional branch or legend id),
managed at `/admin/updates` by editors. `fb_post_problem()` rejects share links and non-Facebook addresses;
`fb_canonical()` rewrites web./m. links to www.

**Journey map.** `lib/journey.php` builds each member's road from live data (roles, profiles, listings, quotes,
branch posts) rather than a stored checklist, so it cannot drift out of date. Each step is *done*, *now* (the one
next action), *waiting* (with our team or a branch) or *next*. Tracks: Supporter for everyone, plus Branch
executive, Business, Partner and Legend when the person has requested that role or chose it at sign-up
(`users.intent`). The only stored milestones are in `users.seen` (opened the card, read Updates, opened the
partner view). After confirming their email, everyone lands on `/my?welcome=1`.
