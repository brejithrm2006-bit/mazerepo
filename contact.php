<?php
// contact.php – Contact Us (details only, no form)

require __DIR__ . '/db.php';

function esc($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

// Load sections (hero and visit note are still useful)
function get_section($pdo, $slug) {
    $stmt = $pdo->prepare("SELECT * FROM contact_sections WHERE slug = :slug AND is_active = 1");
    $stmt->execute([':slug' => $slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['title' => '', 'content' => ''];
}

$hero      = get_section($pdo, 'hero');
$visitNote = get_section($pdo, 'visit_note');

// Load details
$detailsStmt = $pdo->query("SELECT * FROM contact_details WHERE is_active = 1");
$detailsRaw  = $detailsStmt->fetchAll(PDO::FETCH_ASSOC);
$details = [];
foreach ($detailsRaw as $d) {
    $details[$d['label']] = $d;
}

// Load social links
$socialStmt = $pdo->query("SELECT label, url FROM contact_social_links WHERE is_active = 1");
$socialRaw  = $socialStmt->fetchAll(PDO::FETCH_ASSOC);
$social = [];
foreach ($socialRaw as $row) {
    $social[$row['label']] = $row['url'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/jpeg" href="maze.jpg">
  <meta charset="UTF-8">
  <title>Contact Us | Muadh Al Zadjali Engineering &amp; Cont. Enterprises</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="contact.css">
  <link rel="stylesheet" href="site.css">
</head>
<body>

<div class="bg-layer" id="bgLayer"></div>
<div class="slant-lines" id="slantLines"></div>

<?php require __DIR__ . '/site-header.php'; ?>

<main>
  <section class="page-hero reveal-on-load reveal-delay-2" id="top">
    <div class="page-hero-inner">
      <span class="tag-label">Contact</span>
      <h1><?php echo esc($hero['title'] ?: 'Get in touch with our team.'); ?></h1>
      <p><?php echo esc($hero['content'] ?: 'You can reach us using the contact information below.'); ?></p>
    </div>
  </section>

  <section class="contact-wrap reveal-on-load reveal-delay-3">
    <aside class="contact-info">
      <h2>Contact Details</h2>
      <p>
        <strong>Phone</strong><br>
        <?php
          $phoneValue = $details['phone']['value'] ?? '+968-0000 0000';
          $phoneHref  = 'tel:' . preg_replace('/\s+/', '', $phoneValue);
        ?>
        <a class="accent-link" href="<?php echo esc($phoneHref); ?>">
          <?php echo esc($phoneValue); ?>
        </a><br>
        <?php echo esc($details['phone']['extra'] ?? 'Monday – Friday, 8:00 AM – 6:00 PM'); ?>
      </p>
      <p>
        <strong>Email</strong><br>
        <?php
          $emailValue = $details['email']['value'] ?? 'info@muadhalzadjali.com';
          $emailHref  = 'mailto:' . $emailValue;
        ?>
        <a class="accent-link" href="<?php echo esc($emailHref); ?>">
          <?php echo esc($emailValue); ?>
        </a>
      </p>
      <p>
        <strong>Office Location</strong><br>
        <?php echo nl2br(esc($details['office']['value'] ?? "Behind Grand Muttrah, Ruwi\nMuscat, 112, Sultanate of Oman")); ?>
      </p>
      <p>
        <?php echo esc($visitNote['content'] ?: 'Visits by appointment to ensure access and proper site coordination.'); ?>
      </p>

      <?php if (!empty($social)): ?>
        <div class="social-links">
          <div class="social-links-title">Connect with us</div>
          <div class="social-icons">
            <?php if (!empty($social['whatsapp'])): ?>
              <?php
                $wa = $social['whatsapp'];
                if (strpos($wa, 'http') !== 0) {
                    $waClean = preg_replace('/\D+/', '', $wa);
                    $waHref  = 'https://wa.me/' . $waClean;
                } else {
                    $waHref = $wa;
                }
              ?>
              <a href="<?php echo esc($waHref); ?>" target="_blank" rel="noopener" class="social-icon whatsapp" aria-label="WhatsApp">W</a>
            <?php endif; ?>

            <?php if (!empty($social['facebook'])): ?>
              <a href="<?php echo esc($social['facebook']); ?>" target="_blank" rel="noopener" class="social-icon facebook" aria-label="Facebook">f</a>
            <?php endif; ?>

            <?php if (!empty($social['instagram'])): ?>
              <a href="<?php echo esc($social['instagram']); ?>" target="_blank" rel="noopener" class="social-icon instagram" aria-label="Instagram">I</a>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>
    </aside>
  </section>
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

<script src="contact.js" defer></script>

<script src="site.js" defer></script>
</body>
</html>
