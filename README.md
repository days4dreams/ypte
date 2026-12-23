# Your Property Tax Expert website

A one-page holding site for www.yourpropertytaxexpert.co.uk while the full
property tax site is built. It points visitors to Your Personal Tax Expert.
Plain PHP, no database. Built and hosted by Green Smoke Studio on the Krystal
reseller hosting (Unity).

## What's where

- `index.php`: the page. Contact details and links are in `$site` at the top.
- `css/site.css`: the styles (YPTE navy, pale blue-grey and bright blue).
- `fonts/`: IBM Plex Serif (headings) and Karla (body), self-hosted.
- `images/`: logo, brand pattern, favicons.
- `.htaccess`: server rules. Any other address (old Wix pages like `/about`)
  redirects to the homepage.
- `robots.txt`: currently keeps the site out of Google (see Going live).

## Preview on your Mac

In Terminal, in this folder: `php -S localhost:8000 router.php`,
then open http://localhost:8000

## Publishing

Every change merged to `main` publishes itself to Krystal
(`.github/workflows/deploy.yml`). Work on a branch and merge a pull request
when you're happy.

Settings it needs (github.com → this repo → Settings → Secrets and
variables → Actions):

| Name | Type | Value |
| --- | --- | --- |
| `SFTP_HOST` | Secret | `c117.lon.cloudhosting.net` |
| `SFTP_USER` | Secret | this site's cPanel username |
| `SFTP_PASSWORD` | Secret | this site's cPanel password |
| `SFTP_KNOWN_HOSTS` | Secret | output of `ssh-keyscan -p 722 c117.lon.cloudhosting.net` |
| `REMOTE_DIR` | Variable | optional, default `public_html` |

To roll back: Actions → "Deploy to Krystal" → "Run workflow", and paste the
commit ID of the version you want live.

## Where the DNS lives

The DNS for yourpropertytaxexpert.co.uk is managed in the **KRYSTAL client
area** (krystal.io → My Domains → DNS Records), on KRYSTAL's separate DNS
service (kloudns nameservers). It is **not** the DNS shown in cPanel or WHM:
changes there do nothing for this domain. Email runs on Microsoft 365, so
leave the MX, autodiscover, MS=, SPF and DKIM records alone.

## Going live on yourpropertytaxexpert.co.uk

1. Check the page on its test address.
2. In `robots.txt`, change `Disallow: /` to `Allow: /` and merge.
3. In the ypte cPanel: Domains → Create A New Domain →
   yourpropertytaxexpert.co.uk, with "Share document root" ticked.
4. In the KRYSTAL client area DNS (see above): A record → 185.199.220.117,
   CNAME www → yourpropertytaxexpert.co.uk. Change nothing else.
   Then run AutoSSL for the account in WHM.
5. Check https://www.yourpropertytaxexpert.co.uk loads with a padlock, then
   cancel the Wix plan.
