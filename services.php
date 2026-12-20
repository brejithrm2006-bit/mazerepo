<?php
// services.php – Our Services (zig-zag sections, animated background, images + videos)

require __DIR__ . '/db.php';

// Load services from DB
$stmt = $pdo->query("SELECT * FROM services ORDER BY sort_order, id");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/jpeg" href="maze.jpg">
  <meta charset="UTF-8">
  <title>Services | Muadh Al Zadjali Engineering &amp; Cont. Enterprises</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="services.css">
  <link rel="stylesheet" href="site.css">
</head>
<body class="reveal-ready">

<div class="bg-layer" id="bgLayer"></div>
<div class="slant-lines" id="slantLines"></div>

<?php require __DIR__ . '/site-header.php'; ?>

<main>
  <!-- Hero (section 0) -->
  <section class="services-hero section-scroll reveal-on-load reveal-delay-4" data-index="0" id="top">
    <span class="tag-label">Our Services</span>
    <h1>Comprehensive construction solutions tailored to your needs.</h1>
    <p>From residential developments to large-scale commercial and industrial projects, we deliver end‑to‑end engineering and contracting services with quality and reliability.</p>
  </section>

  <?php
  $idx = 1;
  foreach ($services as $service):
      $side = ($idx % 2 === 1) ? 'left' : 'right';

      // Build media items from media_json; fallback to image_path
      $mediaItems = [];
      if (!empty($service['media_json'])) {
          $decoded = json_decode($service['media_json'], true);
          if (is_array($decoded)) {
              foreach ($decoded as $m) {
                  if (empty($m['type']) || empty($m['src'])) continue;
                  $type = $m['type'] === 'video' ? 'video' : 'image';
                  $mediaItems[] = ['type' => $type, 'src' => $m['src']];
              }
          }
      } else {
          if (!empty($service['image_path'])) {
              $parts = explode(',', $service['image_path']);
              foreach ($parts as $p) {
                  $trimmed = trim($p);
                  if ($trimmed !== '') {
                      $mediaItems[] = ['type' => 'image', 'src' => $trimmed];
                  }
              }
          }
      }
  ?>
    <section
      class="service-section section-scroll reveal-on-load reveal-delay-<?php echo ($idx % 3) + 4; ?>"
      data-index="<?php echo $idx; ?>"
      data-side="<?php echo $side; ?>"
      id="<?php echo htmlspecialchars($service['slug']); ?>"
      data-service-title="<?php echo htmlspecialchars($service['en_title'], ENT_QUOTES); ?>"
      data-service-desc="<?php echo htmlspecialchars($service['en_description'], ENT_QUOTES); ?>"
    >
      <div class="service-content">
        <h2><?php echo htmlspecialchars($service['en_title']); ?></h2>
        <div class="service-content-text">
          <p><?php echo htmlspecialchars($service['en_description']); ?></p>
        </div>

        <!-- EASY CONTACT ROW -->
        <div class="service-contact-row"
             data-service-title="<?php echo htmlspecialchars($service['en_title'], ENT_QUOTES); ?>"
             data-service-desc="<?php echo htmlspecialchars($service['en_description'], ENT_QUOTES); ?>">
          <span class="service-contact-label">Easy contact:</span>

          <!-- Phone -->
          <a href="tel:+9685789594" class="phone-pill">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path fill="currentColor" d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24 11.36 11.36 0 003.56.57 1 1 0 011 1v3.54a1 1 0 01-.91 1A17.91 17.91 0 013 4.91 1 1 0 014 4h3.55a1 1 0 011 1 11.36 11.36 0 00.57 3.56 1 1 0 01-.25 1.01z"/>
            </svg>
            <span>Call</span>
          </a>

          <!-- Email -->
          <a href="mailto:muadhalzadjalienterprises@gmail.com" class="email-pill">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path fill="currentColor" d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 2v.01L12 11 4 6.01V6h16zM4 18V8l8 5 8-5v10H4z"/>
            </svg>
            <span>Email</span>
          </a>

          <!-- WhatsApp -->
          <a href="#"
             class="service-wa-link"
             target="_blank"
             rel="noopener noreferrer">
            <svg viewBox="0 0 32 32" aria-hidden="true">
              <path fill="#25D366" d="M16 3C9.373 3 4 8.373 4 15c0 2.115.551 4.099 1.602 5.9L4 29l8.313-1.567C13.987 28.469 14.983 28.7 16 28.7 22.627 28.7 28 23.327 28 16.7 28 10.073 22.627 4.7 16 4.7z"/>
              <path fill="#FFF" d="M21.4 18.73c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.66.15-.2.29-.76.96-.93 1.16-.17.2-.34.22-.64.07-.3-.15-1.28-.47-2.44-1.5-.9-.8-1.5-1.8-1.68-2.1-.18-.3-.02-.46.13-.61.14-.14.3-.36.45-.54.15-.18.2-.29.3-.48.1-.19.05-.36-.02-.51-.07-.15-.66-1.6-.91-2.19-.24-.58-.49-.5-.66-.51l-.56-.01c-.19 0-.5.07-.76.35-.26.29-1 1-1 2.46 0 1.46 1.03 2.87 1.18 3.07.15.2 2.02 3.18 4.9 4.46.68.29 1.21.47 1.62.61.68.22 1.3.19 1.79.11.55-.08 1.76-.72 2.01-1.42.25-.7.25-1.3.18-1.42-.07-.12-.27-.2-.57-.35z"/>
            </svg>
            <span>WhatsApp</span>
          </a>

          <!-- Instagram DM -->
          <a href="https://ig.me/m/muadhalzadjali"
             class="service-ig-link"
             target="_blank"
             rel="noopener noreferrer">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <radialGradient id="igGrad" cx="1.5" cy="0" r="1.5">
                <stop offset="0%" stop-color="#fdf497"/>
                <stop offset="45%" stop-color="#fd5949"/>
                <stop offset="60%" stop-color="#d6249f"/>
                <stop offset="90%" stop-color="#285AEB"/>
              </radialGradient>
              <path fill="url(#igGrad)" d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5z"/>
              <path fill="#fff" d="M12 7a5 5 0 105 5 5 5 0 00-5-5zm0 8.2A3.2 3.2 0 1115.2 12 3.21 3.21 0 0112 15.2zm5.25-8.73a1.17 1.17 0 11-1.17-1.17 1.17 1.17 0 011.17 1.17z"/>
            </svg>
            <span>Instagram</span>
          </a>

          <!-- Facebook Messenger -->
          <a href="https://m.me/muadhalzadjali"
             class="service-fb-link"
             target="_blank"
             rel="noopener noreferrer">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <linearGradient id="fbmGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#00B2FF"/>
                <stop offset="100%" stop-color="#006AFF"/>
              </linearGradient>
              <path fill="url(#fbmGrad)" d="M12 2C6.48 2 2 6.06 2 11.12c0 2.75 1.22 5.21 3.22 6.86V22l2.95-1.61A11.4 11.4 0 0012 20.24c5.52 0 10-4.06 10-9.12S17.52 2 12 2z"/>
              <path fill="#fff" d="M18.14 10.28l-3.06 3.26a1.07 1.07 0 01-1.45.07l-2.15-1.8-2.9 2.47a.6.6 0 01-.96-.42l-.3-4.37a.86.86 0 011.37-.7l2.93 2.1 2.64-2.8a1.07 1.07 0 011.58.09l1.25 1.58a.79.79 0 01-.05 1.02z"/>
            </svg>
            <span>Messenger</span>
          </a>
        </div>
      </div>

      <div class="service-media">
        <?php if (!empty($mediaItems)): ?>
          <div class="service-carousel pop-on-load"
               data-count="<?php echo count($mediaItems); ?>"
               data-service-title="<?php echo htmlspecialchars($service['en_title'], ENT_QUOTES); ?>">
            <?php foreach ($mediaItems as $i => $item): ?>
              <div class="service-carousel-item<?php echo $i === 0 ? ' active' : ''; ?>"
                   data-type="<?php echo htmlspecialchars($item['type']); ?>">
                <?php if ($item['type'] === 'video'): ?>
                  <video src="<?php echo htmlspecialchars($item['src']); ?>"
                         preload="metadata"
                         muted
                         playsinline></video>
                  <div class="media-watermark-inline">
                    <img loading="lazy" decoding="async" src="maze.jpg" alt="Logo">
                    <span>© 2026 Muadh Al Zadjali Engineering &amp; Cont. Enterprises</span>
                  </div>
                <?php else: ?>
                  <img loading="lazy" decoding="async" src="<?php echo htmlspecialchars($item['src']); ?>" alt="">
                <?php endif; ?>
              </div>
            <?php endforeach; ?>

            <div class="carousel-nav">
              <button type="button" class="carousel-arrow carousel-prev"><span>‹</span></button>
              <button type="button" class="carousel-arrow carousel-next"><span>›</span></button>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </section>
  <?php
    $idx++;
  endforeach;
  ?>
</main>

<footer class="reveal-on-load reveal-delay-5">
  <div class="footer-inner">
    <div class="footer-links">
      <a href="privacy-policy.php">Privacy Policy</a>
      <a href="cookie-policy.php">Cookie Policy</a>
      <a href="terms.php">Terms of Use</a>
    </div>
    <div class="footer-copy">
      © 2026 Muadh Al Zadjali Engineering &amp; Cont. Enterprises. All rights reserved.
    </div>
  </div>
  <div class="footer-credit"><?= mazePoweredByLink() ?></div>
</footer>

<!-- Shared modal -->
<div class="media-modal" id="mediaModal">
  <div class="media-modal-inner">
    <div class="media-modal-header">
      <div class="media-modal-title">
        <img loading="lazy" decoding="async" src="maze.jpg" alt="Logo" class="media-modal-logo">
        <span id="mediaModalTitle">Service</span>
      </div>
      <div class="media-modal-close" id="mediaModalClose">×</div>
    </div>
    <div class="media-modal-body" id="mediaModalBody">
      <div class="media-watermark">
        <img loading="lazy" decoding="async" src="maze.jpg" alt="Logo">
        <span>© 2026 Muadh Al Zadjali Engineering &amp; Cont. Enterprises</span>
      </div>
    </div>
  </div>
</div>

<!-- FIXED CONTACT POPUP -->
<div class="contact-popup-fixed" id="contactPopup" role="link" tabindex="0" aria-label="Contact our team">
  <div class="contact-popup-icon">☎</div>
  <div class="contact-popup-text">
    <div class="contact-popup-title">Need to talk?</div>
    <div class="contact-popup-details">
      Call +968 578 9594 or email us – tap to open the Contact page.
    </div>
  </div>
  <button class="contact-popup-close" id="contactPopupClose" aria-label="Close contact popup">×</button>
</div>

<a class="question-popup-fixed" id="questionPopup" href="ask-question.php" aria-label="Ask a Question">?</a>

<script src="services.js" defer></script>

<script src="site.js" defer></script>
</body>
</html>
