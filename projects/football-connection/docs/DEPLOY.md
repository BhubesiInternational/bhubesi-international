# Putting Football Connection v6.1 live (Afrihost cPanel)

Plan about 60 to 90 minutes, at a quiet time. Each step says what to click. Nothing here needs a
developer, but read it through once before you start.

## Before you start

* cPanel login for footballconnection.org.
* The deploy file `football-connection-v6.0.zip`. It contains `public_html/` and `fc-app/`.
* The video MP4s and cover images (see step 7). The old site has none on the server, which is why the
  gallery was broken.

## 1. Back up the current site (5 minutes)

cPanel → **File Manager** → select `public_html` → **Compress** → Zip → download the zip to your
computer. Keep it until v6 has run for a month.

## 2. Check PHP (2 minutes)

cPanel → **Select PHP Version**. Choose **8.1 or newer** (8.3 recommended). Under **Extensions**,
make sure these are ticked: `pdo_sqlite`, `sqlite3`, `fileinfo`, `mbstring`, `gd`.

## 3. Upload the application folder (10 minutes)

1. In File Manager, go to your **home folder**: the one that *contains* `public_html`, not inside it.
2. Upload `football-connection-v6.0.zip` there and **Extract** it.
3. You now have `~/fc-app` beside `~/public_html`, plus a new `~/public_html` folder from the zip.
   If cPanel asks to overwrite files, say yes. Your old pages are in the backup.

The result must look like this:

```
/home/<you>/
├── fc-app/          ← application, database, private files (never public)
└── public_html/
    ├── index.php    ← new
    ├── .htaccess    ← new (turn on "Show hidden files" to see it)
    ├── assets/  media/  robots.txt
    └── … old v5 folders (dealt with in step 5)
```

## 4. Bring the v5.0 members across (5 minutes)

If v5.0 (the portal) was live, its database is at `public_html/data/football-connection.sqlite`.

1. **Copy** `public_html/data/football-connection.sqlite` to `fc-app/storage/football-connection.sqlite`.
2. **Copy** everything inside `public_html/data/private/` into `fc-app/storage/private/`.
3. Leave `public_html/content/` where it is for now. The first visit to the new site imports the
   gallery list and the site notice from it.

Visit https://footballconnection.org once. The upgrade runs by itself, and every member, branch,
listing and memorial is kept. It also moves any unapproved memorial photo out of the public folder.

If v5.0 was never used, skip this step. A fresh database is created on the first visit.

## 5. Remove the old folders (5 minutes)

Once the home page loads, delete these from `public_html`. Their contents now live in `fc-app`, and
old addresses redirect automatically.

* `portal/` · `admin/` · `app/` · `data/` · `content/`
* every old `.html` page (`index.html`, `branches.html` and the rest) and `send.php` if present
* `assets/js/legends-data.js` (it exposed the private legends research, audit item 4)

Keep `assets/`, `media/`, `index.php`, `.htaccess` and `robots.txt`.

## 6. Owner account (5 minutes)

* **v5.0 was live with an owner:** sign in as before at https://footballconnection.org/sign-in.
* **New install:** open https://footballconnection.org/admin/setup and click **Email a setup link**.
  It goes to info@footballconnection.org only, works once and expires in 60 minutes.
* **If the email never arrives**, the hosting mail is not working. Open `fc-app/config.php` in
  File Manager, put a long random code (20+ characters) in `SETUP_CODE`, use it on
  `/admin/setup`, then set it back to `''`.

Then go to **Management → Team** and add Princess Ndobe and the moderators and editors. Existing
member accounts are never deleted by an invitation.

## 7. Make the videos play (20 to 40 minutes)

The gallery shows only videos that can play. Management → **Videos** lists each one and the reason
it is not playing yet.

1. On a computer with ffmpeg, prepare each video so it plays on every phone:
   `site/tools/prepare-video.sh "Jerry Sikhosana raw.mov" jerry-sikhosana`
   This gives `out/videos/jerry-sikhosana.mp4` and `out/posters/jerry-sikhosana.jpg`.
2. Upload the MP4s to `public_html/media/videos/` and the covers to `public_html/media/posters/`
   with File Manager or FTP. Use the exact names shown in Management → Videos, for example
   `princess-ndobe-opening-address.mp4`. Large files go faster over FTP (FileZilla).
3. Refresh Management → Videos. Each video should now say **Playing**. If a name differs, open the
   video and choose its file from the list.

YouTube or Facebook links also work, and save hosting space: open the video, choose **YouTube or
Facebook link** and paste the address.

### v6.1 additions to upload

* `public_html/media/videos/` now ships with three clips (and their covers in `media/posters/`):
  `gogo-dupa-100th-birthday.mp4` (plays in the gallery at once), `legends-unite-invitation.mp4`
  (gallery only, because the 10 December event has passed), and `not-in-our-homes-gbvf.mp4`, which is
  **held hidden on purpose**: it still shows the old "The African Football Connection" logo and end card.
  Management → Videos shows the red team note. Re-export it with the FC logo, upload it under the same
  name, then tick Published.
* The upgrade runs two small database steps automatically on the first visit (pinned posts, journey map).
  Nothing to do by hand.

## 7b. Facebook updates (5 minutes, then ongoing)

The **Updates** page and the home page show the live Football Connection Facebook timeline
(facebook.com/profile.php?id=61596085895098). It loads only when someone scrolls to it, to save mobile data,
and a "Open on Facebook" link stays underneath in case Facebook is blocked or slow.

To put a specific post on the site (a speech, an event recap, a branch story):

1. Open the post on Facebook in a browser, click its date or time so the post opens on its own, and copy the
   address from the browser bar. **Share links (`facebook.com/share/...`) do not work**: Facebook refuses to
   embed them, and the form will say so.
2. Management → **Updates** → paste the link, add a short title and choose where it shows: Updates page,
   home page, Events, Programmes, a branch page or a published legend's page.
3. Use "To top" to change the order and "Hide" to take it down. Videos and reels are detected from the link.

For a Facebook video that belongs in the gallery, use Management → Videos → **YouTube or Facebook link** instead.

## 8. Check it (10 minutes)

Visit each address and confirm it works:

| Check | Expected |
|---|---|
| `/` `/branches` `/marketplace` `/legends` `/partners` `/memorial` `/gallery` | Page loads in the brand |
| `/index.html`, `/portal/login.php` | Redirect to the new address |
| `/fc-app/config.php`, `/data/football-connection.sqlite` | "Forbidden" or "Not found", never a download |
| `/join` → register with a test email | A confirmation email arrives |
| `/contact` → send a message | Shown in Management → Enquiries, and emailed to info@ |
| `/gallery` on a phone | A video plays |
| `/updates` | The Facebook timeline loads (or the "Open on Facebook" link if Facebook is blocked) |
| A phone, any page | The bottom bar shows Home · Branches · Market · Updates · My space (Join when signed out) |
| Sign up and confirm the email | You land on My space with your journey map and a "next step" button |

## 9. After launch

* **Google:** in Search Console, request removal of the old `/assets/js/legends-data.js` address,
  and submit `https://footballconnection.org/sitemap.xml`.
* **Backups:** monthly, download `fc-app/storage/` (database and private files). It is
  everything that cannot be re-uploaded.
* **Daily (team):** Management dashboard: approvals, enquiries, memorial messages. Deletion requests
  must be completed within 30 days.
* **Every 11 April:** the minute of silence for Ellis Park appears across the site automatically.

## If something goes wrong

| Symptom | Fix |
|---|---|
| White page or "500" | cPanel → Errors log. Usually PHP below 8.1 or `pdo_sqlite` off (step 2). |
| "The server needs the PHP pdo_sqlite extension" | Step 2. |
| Every page 404s except the home page | `.htaccess` was not uploaded (hidden files), or mod_rewrite is off: ask Afrihost support. |
| Emails do not arrive | Check spam. In cPanel → Email Deliverability, repair SPF and DKIM for footballconnection.org. Every enquiry is still saved in Management → Enquiries. |
| Videos still do not play | Management → Videos shows the exact file name it expects. |
| Need to roll back | Restore the step 1 backup zip into `public_html`. v5 data is untouched until you delete it in step 5. |
