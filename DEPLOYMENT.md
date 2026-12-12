# Sky Mentors Academy — deploying to Hostinger

Everything is pre-wired for your hosting account. Follow these steps in order;
budget about 20 minutes.

Your database details are already filled in — no editing required:

| Setting | Value |
|---|---|
| Database | `redesigned_dynamic_website` |
| User | `dynamic_website` |
| Host | `localhost` |

---

## 1. Import the database tables

hPanel → **Databases → phpMyAdmin** → select `redesigned_dynamic_website`.

1. **Import** tab → choose `sql/schema.sql` → **Go**
2. **Import** tab again → choose `sql/posts-seed.sql` → **Go**

That creates the six tables and loads the six existing blog articles with all
their SEO metadata. Both files are safe to re-import — they skip rows that
already exist.

> Prefer the command line? `php sql/migrate-posts.php` does the same thing by
> re-reading the original page files. You only need one of the two methods.

> **Already imported an older `schema.sql` before?** Then your `enquiries` table
> is missing the `state`, `city` and `consent` columns the callback popup now
> sends. Import `sql/upgrade-enquiry-fields.sql` once to add them. A first-time
> import of `schema.sql` already includes them, so skip this.

## 2. Upload the files

Use **`skymentor-live.zip`** (in your Downloads folder). It is already packaged
for this: local-only files are stripped and the live config is in place.

1. cPanel -> **File Manager** -> open **`public_html`**
2. **Upload** the zip
3. Right-click it -> **Extract** -> into `public_html`
4. **Delete the zip** from the server once extracted

Files sit at the top level of the archive, so they land directly in
`public_html` with no wrapper folder.

> Uploading by FTP instead? Turn on hidden files in your client, or `/.htaccess`
> and `/assets/img/.htaccess` will be skipped and every blog URL will 404.
> Do not upload `_archive/` or your local `includes/env.php`.

## 3. Configuration — already done

`includes/env.php` inside the zip is the live config: your database name, user
and password, `APP_ENV => production` and the live site URL. Nothing to rename
or edit.

If the site launches on a domain other than `skymentorsacademy.com`, change the
`SITE_URL` line in that file — it drives canonical URLs, the sitemap and social
share tags.

## 4. Create your admin account

Visit **https://skymentorsacademy.com/admin/setup.php**

Enter your name, email and a password of at least 10 characters.

**Then delete `admin/setup.php` from the server.** It refuses to run twice, but
deleting it removes all doubt.

## 5. Turn on SSL

hPanel → **Security → SSL** → install the free certificate and enable
**Force HTTPS**. The `.htaccess` also redirects HTTP to HTTPS as a backstop.

## 6. Verify

Sign in and open **https://skymentorsacademy.com/admin/health.php**

It checks the database, PHP version and extensions, folder permissions, HTTPS,
and whether the setup script was removed. Every row should say **Pass**.

Then spot-check by hand:

- [ ] `/blog/` lists all six articles
- [ ] `/blog/how-to-become-a-pilot-in-india/` opens at the **same URL as before**
- [ ] `/sitemap.xml` returns XML including your posts
- [ ] Submit the contact form, then confirm the row in **Admin → Enquiries**
- [ ] `/includes/env.php` in a browser shows **403 Forbidden**, never your password

---

## Day-to-day use

### Enquiries

**No emails are sent, by design.** Every submission is saved to the database and
appears at **Admin → Enquiries**, with a red badge in the sidebar counting leads
nobody has actioned yet.

Because nothing is emailed, someone has to open the panel to see new leads.
Treat the "Awaiting follow-up" tile on the dashboard as the morning to-do list.

Each row has a WhatsApp button, click-to-call, a status
(New → Contacted → Converted → Closed) and a notes field for the counsellor.
**CSV** exports whatever the current filter shows.

### Writing a post

**Admin → Blog posts → Write new post.**

To bring an article across from Word or Google Docs: select all, copy, paste.
Headings, bold, lists, tables and links are kept; fonts, colours and sizes are
stripped so the article matches the site design.

Fill in **Meta title** and **Meta description** — the Google preview shows
exactly how the result will look, and the counters turn amber when a field is
too short, red when Google will truncate it.

Save as **Draft** while writing. **Preview draft** shows the real page, marked
noindex so Google never sees it. Switch to **Published** when ready; it appears
on `/blog/`, in the sitemap and on the author page immediately.

### The callback popup

Every "Enroll Now", "Request a Callback" and "Check Your Eligibility Now" button
opens the same popup. It collects name, email, mobile with a country dialling
code, state and city, preferred course, education status, a free-text query, a
security code and an SMS/WhatsApp consent tick.

The city list filters from the chosen state. Both are re-checked on the server,
so a forged submission cannot store a city that does not belong to its state.

Consent is stored per enquiry and shown as a green **Consent** badge in
Admin -> Enquiries, which is your record of permission to message that person.

### Images

**Admin → Media** — upload, then click any path to copy it and paste it into a
post's hero image field.

Phone photos are often 4–8 MB. The limit is 5 MB, and large images badly slow
the site on mobile, so resize before uploading.

---

## Changing things after client testing

Content — posts, categories, authors, images, enquiry statuses — is all edited
in the admin panel, no developer needed.

For design or layout changes, the files that matter:

| What | Where |
|---|---|
| Public site styling | `assets/css/style.css` |
| Admin panel styling | `assets/css/admin.css` |
| Article page layout | `blog/post.php` |
| Blog listing layout | `blog/index.php` |
| Header / footer | `includes/header.php`, `includes/footer.php` |

## Rollback

The original hand-written article files are in `_archive/blog-static/` locally.

To restore one, upload its folder to `/blog/<slug>/`. A real folder takes
priority over the database version, so the old file wins immediately with no
config change.

---

## Security summary

- Passwords stored as bcrypt hashes, never plain text
- Five failed sign-ins lock an account for 15 minutes
- CSRF tokens on every admin form
- Prepared statements on every database query
- Article HTML sanitised on save, so a pasted `<script>` cannot reach visitors
- Uploads validated by real file content, not filename
- `assets/img/.htaccess` blocks script execution in the uploads folder
- Sessions are HTTP-only, SameSite=Lax, 2-hour idle timeout
- Enquiry forms carry a honeypot and a 5-per-10-minutes rate limit per IP
