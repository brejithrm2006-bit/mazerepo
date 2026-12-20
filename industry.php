<?php
// industry.php – DB-driven Industry Outlook (full themed)

require __DIR__ . '/db.php';

function esc($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

function get_section($pdo, $slug) {
    $stmt = $pdo->prepare("SELECT * FROM industry_sections WHERE slug = :s AND is_active = 1");
    $stmt->execute([':s' => $slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['title' => '', 'content' => ''];
}

$hero  = get_section($pdo, 'hero');
$trend = [];
for ($i = 1; $i <= 4; $i++) {
    $trend[$i] = get_section($pdo, "trend_{$i}");
}
$forecast = [];
foreach (['2026','2027','2028'] as $year) {
    $forecast[$year] = get_section($pdo, "forecast_{$year}");
}
$metrics = get_section($pdo, 'metrics');
$regions = get_section($pdo, 'regions_intro');

// Simple helper to split bullet lines for regions content
$regionsLines = preg_split('/\r\n|\r|\n/', $regions['content'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Industry Outlook | Muadh Al Zadjali Engineering &amp; Cont. Enterprises</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="maze.jpg">

  <link rel="stylesheet" href="industry.css">
  <link rel="stylesheet" href="site.css">
</head>
<body>
<div class="bg-layer" id="bgLayer"></div>
<div class="slant-lines" id="slantLines"></div>

<?php require __DIR__ . '/site-header.php'; ?>

<main>
  <!-- Hero -->
  <section class="page-hero reveal-on-load reveal-delay-2" id="top">
    <div class="page-hero-inner">
      <span class="tag-label">Industry Outlook</span>
      <h1><?php echo esc($hero['title'] ?: 'Trends, forecasts, and opportunities in construction.'); ?></h1>
      <p><?php echo esc($hero['content'] ?: 'Stay informed about construction market growth, technology adoption, sustainability, and labor dynamics shaping the sector.'); ?></p>
    </div>
  </section>

  <!-- Ladder nav -->
  <div class="section-ladder reveal-on-load reveal-delay-3">
    <span class="section-ladder-label">Sections</span>
    <a href="#trends"><span class="arrow hoist-icon" aria-hidden="true"></span><span>Trends</span></a>
    <a href="#forecast"><span class="arrow hoist-icon" aria-hidden="true"></span><span>Forecast</span></a>
    <a href="#key-indicators"><span class="arrow hoist-icon" aria-hidden="true"></span><span>Key Indicators</span></a>
    <a href="#regions"><span class="arrow hoist-icon" aria-hidden="true"></span><span>Regional Snapshot</span></a>
  </div>

  <!-- Trends + Forecast -->
  <section class="industry-wrap">
    <article class="trends" id="trends">
      <h2>Current Industry Trends</h2>
      <div class="trend-list">
        <?php for ($i = 1; $i <= 4; $i++): ?>
          <?php if (trim($trend[$i]['title']) === '' && trim($trend[$i]['content']) === '') continue; ?>
          <div class="trend-item">
            <div class="trend-label"><?php echo esc($trend[$i]['title']); ?></div>
            <p><?php echo esc($trend[$i]['content']); ?></p>
          </div>
        <?php endfor; ?>
      </div>
    </article>

    <aside class="forecast" id="forecast">
      <h2>Market Forecast</h2>
      <?php foreach (['2026','2027','2028'] as $year): ?>
        <?php if (trim($forecast[$year]['title']) === '' && trim($forecast[$year]['content']) === '') continue; ?>
        <p class="forecast-year">
          <strong><?php echo esc($forecast[$year]['title']); ?></strong><br>
          <?php echo esc($forecast[$year]['content']); ?>
        </p>
      <?php endforeach; ?>
    </aside>
  </section>

  <!-- Key Insights -->
  <section class="key-insights">
    <article class="metrics" id="key-indicators">
      <h2><?php echo esc($metrics['title'] ?: 'Key Market Indicators'); ?></h2>
      <p class="metrics-note"><?php echo nl2br(esc($metrics['content'])); ?></p>
    </article>

    <aside class="regions" id="regions">
      <h2><?php echo esc($regions['title'] ?: 'Regional Activity Snapshot'); ?></h2>
      <?php
        $firstLine = array_shift($regionsLines);
        $firstLine = trim($firstLine ?? '');
      ?>
      <?php if ($firstLine): ?>
        <p><?php echo esc($firstLine); ?></p>
      <?php endif; ?>

      <?php if ($regionsLines): ?>
        <ul>
          <?php foreach ($regionsLines as $line): ?>
            <?php $line = trim($line); if ($line === '') continue; ?>
            <li><?php echo esc($line); ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </aside>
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

<!-- Fixed Ask Question popup -->
<a class="question-popup-fixed" id="questionPopup" href="ask-question.php" aria-label="Ask a Question">?</a>

<script src="industry.js" defer></script>
<script src="site.js" defer></script>
</body>
</html>
