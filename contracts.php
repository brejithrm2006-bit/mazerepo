<?php
// contracts.php – Contracts & Agreements (same theme & behavior style as services.php)

require __DIR__ . '/db.php';

// Load contracts from DB
$stmt = $pdo->query("SELECT * FROM contracts ORDER BY sort_order, id");
$contracts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/jpeg" href="maze.jpg">
  <meta charset="UTF-8">
  <title>Contracts &amp; Agreements | Muadh Al Zadjali Engineering &amp; Cont. Enterprises</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="contracts.css">
  <link rel="stylesheet" href="site.css">
</head>
<body class="reveal-ready">

<div class="bg-layer" id="bgLayer"></div>
<div class="slant-lines" id="slantLines"></div>

<?php require __DIR__ . '/site-header.php'; ?>

<main>
  <!-- Hero (section 0) -->
  <section class="contracts-hero section-scroll reveal-on-load reveal-delay-4" data-index="0" id="top">
    <span class="tag-label">Contracts &amp; Agreements</span>
    <h1>Flexible contract options for every project.</h1>
    <p>Choose from multiple contract structures to match your project scope, risk profile, and budget requirements, from fixed price to design‑build partnerships.</p>
  </section>

  <?php
  $idx = 1;
  foreach ($contracts as $contract):
      $side = ($idx % 2 === 1) ? 'left' : 'right';

      // Build media items from media_json; fallback to image_path
      $mediaItems = [];
      if (!empty($contract['media_json'])) {
          $decoded = json_decode($contract['media_json'], true);
          if (is_array($decoded)) {
              foreach ($decoded as $m) {
                  if (empty($m['type']) || empty($m['src'])) continue;
                  $type = $m['type'] === 'video' ? 'video' : 'image';
                  $mediaItems[] = ['type' => $type, 'src' => $m['src']];
              }
          }
      } else {
          if (!empty($contract['image_path'])) {
              $parts = explode(',', $contract['image_path']);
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
      class="contract-section section-scroll reveal-on-load reveal-delay-<?php echo ($idx % 3) + 4; ?>"
      data-index="<?php echo $idx; ?>"
      data-side="<?php echo $side; ?>"
      id="<?php echo htmlspecialchars($contract['slug']); ?>"
    >
      <div class="contract-content">
        <h2><?php echo htmlspecialchars($contract['en_title']); ?></h2>
        <div class="contract-content-text">
          <p><?php echo htmlspecialchars($contract['en_description']); ?></p>
        </div>
      </div>
      <div class="contract-media">
        <?php if (!empty($mediaItems)): ?>
          <div class="contract-slider pop-on-load" data-slider>
            <div class="contract-slider-track" data-slider-track>
              <?php foreach ($mediaItems as $mi): ?>
                <div class="contract-slide" data-slide
                     data-type="<?php echo htmlspecialchars($mi['type']); ?>"
                     data-src="<?php echo htmlspecialchars($mi['src']); ?>">
                  <?php if ($mi['type'] === 'video'): ?>
                    <video src="<?php echo htmlspecialchars($mi['src']); ?>"
                           preload="metadata"
                           muted
                           playsinline></video>
                  <?php else: ?>
                    <img loading="lazy" decoding="async" src="<?php echo htmlspecialchars($mi['src']); ?>" alt="">
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>

            <?php if (count($mediaItems) > 1): ?>
              <div class="contract-slider-dots" data-slider-dots>
                <?php foreach ($mediaItems as $i => $_): ?>
                  <div class="contract-slider-dot<?php echo $i === 0 ? ' active' : ''; ?>" data-slider-dot data-index="<?php echo $i; ?>"></div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <div class="media-watermark-inline">
              <img loading="lazy" decoding="async" src="maze.jpg" alt="Logo">
              <span>© 2026 Muadh Al Zadjali Engineering &amp; Cont. Enterprises</span>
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
        <span id="mediaModalTitle">Contract</span>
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

<script src="contracts.js" defer></script>

<script src="site.js" defer></script>
</body>
</html>
