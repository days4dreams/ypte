<?php
/**
 * Your Property Tax Expert: holding page.
 *
 * One page while the full property tax site is being built. It sends visitors
 * to Your Personal Tax Expert, where the property services live for now.
 * Every other address on this domain (old Wix pages like /about or
 * /services/property) redirects here: see .htaccess.
 *
 * To change a detail (phone, email, links), edit $site below.
 */
$site = [
    'name'        => 'Your Property Tax Expert',
    'url'         => 'https://www.yourpropertytaxexpert.co.uk/',
    'sister_url'  => 'https://www.yourpersonaltaxexpert.co.uk/',
    'phone'       => '07928 960845',
    'phone_link'  => '+447928960845',
    'email'       => 'david@yourpersonaltaxexpert.co.uk',
    'company_no'  => '15616848',
    'address'     => 'The Greenhouse, Meadowfield Industrial Estate, Ponteland, Northumberland, NE20 9SD',
    'linkedin'    => 'https://www.linkedin.com/company/your-personal-tax-expert/',
    'facebook'    => 'https://www.facebook.com/yourpersonaltaxexpert',
    'instagram'   => 'https://www.instagram.com/yourpersonaltaxexpert',
];

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

$title = 'Property Tax Advice You Can Trust | Ponteland | Your Property Tax Expert';
$description = 'Property tax advice for landlords and property investors from Chartered Tax Advisers in Ponteland, Northumberland. Our property services are now on Your Personal Tax Expert.';
?><!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($description) ?>">
  <link rel="canonical" href="<?= e($site['url']) ?>">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e($description) ?>">
  <meta property="og:url" content="<?= e($site['url']) ?>">
  <link rel="icon" href="/images/favicon.ico" sizes="any">
  <link rel="icon" href="/images/favicon-32x32.png" type="image/png">
  <link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
  <link rel="preload" href="/fonts/ibm-plex-serif-v19-latin-500.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="/css/site.css">
</head>
<body>

<header class="header">
  <div class="wrap">
    <a href="/" class="logo" aria-label="<?= e($site['name']) ?> home">
      <picture>
        <source srcset="/images/logo.webp" type="image/webp">
        <img src="/images/logo.png" alt="Your Property Tax Expert" width="267" height="60">
      </picture>
    </a>
  </div>
</header>

<main>
  <section class="hero">
    <div class="wrap">
      <h1>Professional property tax advice, meets years of personal experience.</h1>
      <p class="lead">We're Chartered Tax Advisers who also happen to be property investors. That's fifteen years with leading firms, plus plenty of hands-on buying, selling and structuring of our own.</p>

      <!-- Desktop only: the large photo with the "Based in Ponteland" tab
           cut into its top-left corner. -->
      <div class="hero-image desktop-only">
        <img src="/images/hero.webp" alt="The River Pont and Ponteland Bridge in autumn, with the Diamond Inn" width="1024" height="430">
        <span class="tab">Based in Ponteland</span>
      </div>
    </div>
  </section>

  <!-- Desktop only: the four steps from the original page. -->
  <section class="steps desktop-only">
    <div class="wrap">
      <h2>How we work</h2>
      <ol>
        <li><span>01</span><h3>Find the service that suits</h3><p>Whether you're a landlord, an investor or just starting out.</p></li>
        <li><span>02</span><h3>Tailor your package</h3><p>Limited company or personal ownership, with clear, up-front pricing.</p></li>
        <li><span>03</span><h3>Time to talk</h3><p>We go through your documents and deadlines together.</p></li>
        <li><span>04</span><h3>Sit back and relax</h3><p>We take it from there, and keep you in the loop.</p></li>
      </ol>
    </div>
  </section>

  <section class="moving">
    <div class="wrap">
      <div class="moving-card">
        <h2>We're moving websites!</h2>
        <p>Our new property tax website is almost ready. Until then, you'll find all our property and landlord services on Your Personal Tax Expert.</p>
        <a class="button" href="<?= e($site['sister_url']) ?>">Visit YPTE</a>
      </div>
    </div>
  </section>

  <section class="local">
    <div class="wrap">
      <h2>Your local expert</h2>
      <p>We're real people at a real address in Ponteland, helping landlords and property investors across Northumberland make sense of UK property tax, in plain English.</p>
      <p><a href="tel:<?= e($site['phone_link']) ?>"><?= e($site['phone']) ?></a> &middot; <a href="mailto:<?= e($site['email']) ?>?subject=Website%20enquiry"><?= e($site['email']) ?></a></p>
    </div>
  </section>
</main>

<footer class="footer">
  <div class="wrap">
    <p class="tagline">Dedicated to providing first-class property tax advice and services.</p>
    <p><?= e($site['address']) ?></p>
    <ul class="social">
      <li><a href="<?= e($site['linkedin']) ?>">LinkedIn</a></li>
      <li><a href="<?= e($site['facebook']) ?>">Facebook</a></li>
      <li><a href="<?= e($site['instagram']) ?>">Instagram</a></li>
    </ul>
    <p class="small">Photo: <a href="https://www.geograph.org.uk/photo/2147550">River Pont, Ponteland</a> &copy; Andrew Curtis, <a href="https://creativecommons.org/licenses/by-sa/2.0/">CC BY-SA 2.0</a> (cropped)</p>
    <p class="small">Company registration number <?= e($site['company_no']) ?> &middot; &copy; <?= date('Y') ?> YPTE &middot; Website by <a href="https://www.greensmokestudio.com">Green Smoke Studio</a></p>
  </div>
</footer>

</body>
</html>
