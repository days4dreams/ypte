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

## Going live on yourpropertytaxexpert.co.uk

1. Check the page on its test address.
2. In `robots.txt`, change `Disallow: /` to `Allow: /` and merge.
3. Screenshot the domain's DNS records (Microsoft 365 email: MX, autodiscover,
   TXT). Only the website records change; the email records must stay.
4. Point the domain's A record (and www) at the Unity server,
   185.199.220.117. Keep every email record exactly as it is.
5. Check https://www.yourpropertytaxexpert.co.uk loads with a padlock, then
   cancel the Wix plan.
