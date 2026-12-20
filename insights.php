<?php
// insights.php – DB-driven Insights & Articles

require __DIR__ . '/db.php';

// hero
$heroRow = $pdo->query("SELECT * FROM insights_sections WHERE slug='hero' AND is_active=1")->fetch(PDO::FETCH_ASSOC);

// featured
$featured = $pdo->query("SELECT * FROM insights_featured WHERE is_active=1 ORDER BY id LIMIT 1")->fetch(PDO::FETCH_ASSOC);

// articles
$articlesStmt = $pdo->query("SELECT * FROM insights_articles WHERE is_active=1 ORDER BY sort_order, id");
$articles = $articlesStmt->fetchAll(PDO::FETCH_ASSOC);

// images
$imgStmt = $pdo->query("SELECT * FROM insights_images WHERE is_active=1 ORDER BY sort_order, id");
$insightsImages = $imgStmt->fetchAll(PDO::FETCH_ASSOC);

function esc($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/jpeg" href="maze.jpg">
  <meta charset="UTF-8">
  <title>Insights &amp; Articles | Muadh Al Zadjali Engineering &amp; Cont. Enterprises</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="insights.css">
  <link rel="stylesheet" href="site.css">
</head>
<body>

<div class="bg-layer" id="bgLayer"></div>
<div class="slant-lines" id="slantLines"></div>

<?php require __DIR__ . '/site-header.php'; ?>

<main>
  <section class="page-hero reveal-on-load reveal-delay-2">
    <div class="page-hero-inner">
      <span class="tag-label">Insights &amp; Articles</span>
      <h1><?php echo esc($heroRow['title'] ?? 'Expert perspectives on construction and engineering.'); ?></h1>
      <p><?php echo nl2br(esc($heroRow['content'] ?? 'Read articles, thought leadership, and analysis from our team on safety, technology, sustainability, and market trends in construction.')); ?></p>
    </div>
  </section>

  <!-- Optional diagonal images -->
  <?php if ($insightsImages): ?>
  <section class="insights-diagonal-wrapper reveal-on-load reveal-delay-3">
    <div class="insights-diagonal">
      <?php foreach ($insightsImages as $img): ?>
        <?php if (empty($img['primary_image'])) continue; ?>
        <div class="insights-diagonal-item">
          <div class="insights-diagonal-inner">
            <img loading="lazy" decoding="async"
              src="<?php echo esc($img['primary_image']); ?>"
              data-original="<?php echo esc($img['primary_image']); ?>"
              data-hover="<?php echo esc($img['hover_image'] ?? ''); ?>"
              alt="">
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <section class="insights-shell reveal-on-load reveal-delay-3">
    <div class="insights-grid">
      <article class="card featured-article">
        <h2><?php echo esc($featured['title'] ?? ''); ?></h2>
        <?php
          $cat  = $featured['category']     ?? '';
          $date = $featured['published_at'] ?? '';
          $min  = $featured['read_minutes'] ?? '';
          $metaParts = [];
          if ($cat)  $metaParts[] = $cat;
          if ($date) $metaParts[] = date('F j, Y', strtotime($date));
          if ($min)  $metaParts[] = $min . ' min read';
        ?>
        <?php if ($metaParts): ?>
          <div class="meta"><?php echo esc(implode(' • ', $metaParts)); ?></div>
        <?php endif; ?>
        <p><?php echo nl2br(esc($featured['summary'] ?? '')); ?></p>
      </article>

      <aside class="card recent-articles">
        <h2>Recent Articles</h2>

        <?php foreach ($articles as $a): ?>
          <?php
            $metaParts = [];
            if ($a['category_label']) $metaParts[] = $a['category_label'];
            if ($a['published_at'])   $metaParts[] = date('F j, Y', strtotime($a['published_at']));
            if ($a['read_minutes'])   $metaParts[] = $a['read_minutes'] . ' min read';
          ?>
          <div class="article-item" data-cat="<?php echo esc($a['category_slug']); ?>">
            <h3><?php echo esc($a['title']); ?></h3>
            <?php if ($metaParts): ?>
              <div class="meta"><?php echo esc(implode(' • ', $metaParts)); ?></div>
            <?php endif; ?>
            <p><?php echo nl2br(esc($a['excerpt'])); ?></p>
          </div>
        <?php endforeach; ?>

        <div class="categories">
          <span class="cat-pill active" data-filter="all">All</span>
          <span class="cat-pill" data-filter="safety">Safety</span>
          <span class="cat-pill" data-filter="sustainability">Sustainability</span>
          <span class="cat-pill" data-filter="technology">Technology</span>
          <span class="cat-pill" data-filter="business">Business</span>
          <span class="cat-pill" data-filter="design">Design</span>
          <span class="cat-pill" data-filter="workforce">Workforce</span>
        </div>
      </aside>
    </div>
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

<!-- Fixed Ask Question popup -->
<a class="question-popup-fixed" id="questionPopup" href="ask-question.php" aria-label="Ask a Question">?</a>


<script src="insights.js" defer></script>

<script src="site.js" defer></script>
</body>
</html>
