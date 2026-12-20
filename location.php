<?php
// location.php – Our Location (themed like industry.php, DB driven)
require __DIR__ . '/db.php';

function esc($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

$stmt = $pdo->query("SELECT * FROM location_settings ORDER BY id LIMIT 1");
$loc  = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

$officeAddress = $loc['office_address'] ?? 'Behind Grand Muttrah, Ruwi';
$officeCity    = $loc['office_city']    ?? 'Muscat';
$officePostal  = $loc['office_postal']  ?? '112';
$officeCountry = $loc['office_country'] ?? 'Sultanate of Oman';
$phone         = $loc['phone']          ?? '+968-0000 0000';
$email         = $loc['email']          ?? 'info@muadhalzadjali.com';

$businessHours = preg_split('/\r\n|\r|\n/', $loc['business_hours'] ?? '');
$businessHours = array_filter(array_map('trim', $businessHours));

$mapQuery      = $loc['map_query'] ?? 'Muadh+Al+Zadjali+Engineering+Ruwi+Muscat';

$serviceAreasLines = preg_split('/\r\n|\r|\n/', $loc['service_areas'] ?? '');
$serviceAreasLines = array_filter(array_map('trim', $serviceAreasLines));

$directionsText = $loc['directions_text'] ?? 'Use your preferred maps application and search for “Muadh Al Zadjali Engineering & Cont. Enterprises, Ruwi, Muscat” for turn‑by‑turn directions.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Location | Muadh Al Zadjali Engineering &amp; Cont. Enterprises</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="maze.jpg">

  <link rel="stylesheet" href="location.css">
  <link rel="stylesheet" href="site.css">
</head>
<body>
<div class="bg-layer" id="bgLayer"></div>
<div class="slant-lines" id="slantLines"></div>

<?php require __DIR__ . '/site-header.php'; ?>

<main>
  <section class="page-hero reveal-on-load reveal-delay-2" id="top">
    <div class="page-hero-inner">
      <span class="tag-label">Location</span>
      <h1>Visit our office or project sites.</h1>
      <p>Find our main office in Ruwi, Muscat, and understand the regions we serve so you can plan your visit or site meeting with confidence.</p>
    </div>
  </section>

  <!-- Ladder nav -->
  <div class="section-ladder reveal-on-load reveal-delay-3">
    <span class="section-ladder-label">Sections</span>
    <a href="#main-office"><span class="arrow hoist-icon" aria-hidden="true"></span><span>Main Office</span></a>
    <a href="#map-directions"><span class="arrow hoist-icon" aria-hidden="true"></span><span>Map &amp; Directions</span></a>
    <a href="#service-areas"><span class="arrow hoist-icon" aria-hidden="true"></span><span>Service Areas</span></a>
  </div>

  <section class="location-wrap">
    <article class="office-card reveal-on-load reveal-delay-3" id="main-office">
      <h2>Main Office</h2>
      <p><strong>Address</strong><br>
        <?php echo nl2br(esc($officeAddress)); ?><br>
        <?php echo esc($officeCity); ?>, <?php echo esc($officePostal); ?><br>
        <?php echo esc($officeCountry); ?>
      </p>
      <p><strong>Phone</strong><br><?php echo esc($phone); ?></p>
      <p><strong>Email</strong><br><?php echo esc($email); ?></p>

      <?php if ($businessHours): ?>
        <div class="hours-list">
          <p><strong>Business Hours</strong></p>
          <?php foreach ($businessHours as $line): ?>
            <p><?php echo esc($line); ?></p>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </article>

    <aside class="map-card reveal-on-load reveal-delay-4" id="map-directions">
      <h2>Map &amp; Directions</h2>
      <div class="map-placeholder" id="mapPlaceholder" role="link" tabindex="0" aria-label="Open office location in Google Maps" data-map-url="https://www.google.com/maps/search/?api=1&amp;query=<?php echo rawurlencode($mapQuery); ?>">
        <div class="map-location-icon"></div>
        <div class="map-click-text">Click to see map</div>
      </div>
      <p><?php echo esc($directionsText); ?></p>
    </aside>
  </section>

  <section class="service-areas">
    <article class="areas-card reveal-on-load reveal-delay-4" id="service-areas">
      <h2>Service Areas</h2>
      <p>We support projects across key regions with a focus on quality, safety, and on‑time delivery.</p>
      <?php if ($serviceAreasLines): ?>
        <ul>
          <?php foreach ($serviceAreasLines as $line): ?>
            <li><?php echo esc($line); ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </article>
  </section>
</main>

<footer class="reveal-on-load reveal-delay-5">
  <div class="footer-inner">
    <div class="footer-main">
      <div class="footer-left">
        <div>© 2026 Muadh Al Zadjali Engineering &amp; Cont. Enterprises. All rights reserved.</div>
        <div class="space-top-xs">
          Committed to quality, safety, timely delivery, and long‑term client partnerships across Oman and the wider region.
        </div>
      </div>
      <div>
        <div class="footer-social-row">
          <span class="footer-social-label">Connect with us:</span>

          <!-- WhatsApp -->
          <a class="social-link" href="https://wa.me/96895789594" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
            <svg viewBox="0 0 32 32">
              <path d="M16 3C9.373 3 4 8.373 4 15c0 2.115.551 4.099 1.602 5.9L4 29l8.313-1.567C13.987 28.469 14.983 28.7 16 28.7 22.627 28.7 28 23.327 28 16.7 28 10.073 22.627 4.7 16 4.7zm0 22.4c-.87 0-1.722-.17-2.53-.506l-.18-.076-4.93.93.94-4.81-.12-.19C8.43 19.1 8 17.58 8 16.01 8 10.94 11.94 7 17.01 7 22.08 7 26 10.94 26 16.01 26 21.08 22.08 25.4 17.01 25.4z"/>
              <path d="M21.4 18.73c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.66.15-.2.29-.76.96-.93 1.16-.17.2-.34.22-.64.07-.3-.15-1.28-.47-2.44-1.5-.9-.8-1.5-1.8-1.68-2.1-.18-.3-.02-.46.13-.61.14-.14.3-.36.45-.54.15-.18.2-.29.3-.48.1-.19.05-.36-.02-.51-.07-.15-.66-1.6-.91-2.19-.24-.58-.49-.5-.66-.51l-.56-.01c-.19 0-.5.07-.76.35-.26.29-1 1-1 2.46 0 1.46 1.03 2.87 1.18 3.07.15.2 2.02 3.18 4.9 4.46.68.29 1.21.47 1.62.61.68.22 1.3.19 1.79.11.55-.08 1.76-.72 2.01-1.42.25-.7.25-1.3.18-1.42-.07-.12-.27-.2-.57-.35z"/>
            </svg>
          </a>

          <!-- Instagram -->
          <a class="social-link" href="https://www.instagram.com/muadhalzadjali?igsh=bWd2NHpod2c2bGY=" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
            <svg viewBox="0 0 32 32">
              <path d="M11 4C7.14 4 4 7.14 4 11v10c0 3.86 3.14 7 7 7h10c3.86 0 7-3.14 7-7V11c0-3.86-3.14-7-7-7H11zm0 2h10c2.77 0 5 2.23 5 5v10c0 2.77-2.23 5-5 5H11c-2.77 0-5-2.23-5-5V11c0-2.77 2.23-5 5-5z"/>
              <path d="M16 10a6 6 0 100 12 6 6 0 000-12zm0 2a4 4 0 110 8 4 4 0 010-8z"/>
              <circle cx="23" cy="9" r="1.2"/>
            </svg>
          </a>

          <!-- Facebook -->
          <a class="social-link" href="https://www.facebook.com/profile.php?id=61587933443449" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
            <svg viewBox="0 0 32 32">
              <path d="M18.5 6H21V2.5h-2.5C14.91 2.5 13 4.41 13 7.75V10H10v3.5h3V29h4.25V13.5H21V10h-3.75V7.75c0-1.02.23-1.75 1.25-1.75z"/>
            </svg>
          </a>
        </div>
        <div class="footer-links space-top-md">
          <a href="privacy-policy.php">Privacy Policy</a>
          <a href="cookie-policy.php">Cookie Policy</a>
          <a href="terms.php">Terms of Use</a>
        </div>
      </div>
    </div>
    <div class="footer-bottom-text">
      By continuing to use this site, you acknowledge our use of cookies and our commitment to quality, safety, and client satisfaction.
    </div>
  </div>
  <div class="footer-credit"><?= mazePoweredByLink() ?></div>
</footer>

<a class="question-popup-fixed" id="questionPopup" href="ask-question.php" aria-label="Ask a Question">?</a>

<script src="location.js" defer></script>
<script src="site.js" defer></script>
</body>
</html>
