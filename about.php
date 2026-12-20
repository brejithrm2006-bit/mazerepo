<?php
// about.php – DB-driven About Us + Who We Are

require __DIR__ . '/db.php'; // should set $pdo (PDO instance)

// Load sections
$secStmt = $pdo->query("SELECT * FROM about_sections WHERE is_active = 1");
$sections = [];
while ($row = $secStmt->fetch(PDO::FETCH_ASSOC)) {
    $sections[$row['slug']] = $row;
}

// Helper to get value safely
function about_val(array $sections, string $slug, string $field, string $fallback = ''): string {
    return isset($sections[$slug][$field]) && $sections[$slug][$field] !== ''
        ? $sections[$slug][$field]
        : $fallback;
}

// Load stats
$statsStmt = $pdo->query("SELECT * FROM about_stats WHERE is_active = 1 ORDER BY sort_order, id");
$stats = $statsStmt->fetchAll(PDO::FETCH_ASSOC);

// Load diagonal images grouped by section_slug
$imgStmt = $pdo->query("
    SELECT *
    FROM about_images
    WHERE is_active = 1
    ORDER BY section_slug, sort_order, id
");
$aboutImagesBySection = [];
while ($row = $imgStmt->fetch(PDO::FETCH_ASSOC)) {
    $aboutImagesBySection[$row['section_slug']][] = $row;
}

// Owner popup config (single row)
$ownerPopup = null;
$ownerStmt = $pdo->query("SELECT * FROM about_owner_popup LIMIT 1");
$ownerPopup = $ownerStmt->fetch(PDO::FETCH_ASSOC) ?: null;

function section_images(array $aboutImagesBySection, string $slug): array {
    return $aboutImagesBySection[$slug] ?? [];
}

/**
 * Render a diagonal gallery for a given section slug
 */
function render_section_diagonal(array $aboutImagesBySection, string $slug): void {
    $group = section_images($aboutImagesBySection, $slug);
    if (!$group) return;
    ?>
    <section class="about-diagonal-wrapper reveal-on-load reveal-delay-4 about-diagonal-for-<?php echo htmlspecialchars($slug); ?>">
      <div class="about-diagonal">
        <?php foreach ($group as $img): ?>
          <?php if (empty($img['primary_image'])) continue; ?>
          <div class="about-diagonal-item">
            <div class="about-diagonal-item-inner">
              <img loading="lazy" decoding="async"
                src="<?php echo htmlspecialchars($img['primary_image']); ?>"
                data-original="<?php echo htmlspecialchars($img['primary_image']); ?>"
                data-hover="<?php echo htmlspecialchars($img['hover_image'] ?? ''); ?>"
                alt="">
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/jpeg" href="maze.jpg">
  <meta charset="UTF-8">
  <title>About Us | Muadh Al Zadjali Engineering &amp; Cont. Enterprises</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="about.css">
  <link rel="stylesheet" href="site.css">
</head>
<body>

<div class="bg-layer" id="bgLayer"></div>
<div class="slant-lines" id="slantLines"></div>

<?php require __DIR__ . '/site-header.php'; ?>

<main>
  <!-- Hero -->
  <section class="page-hero reveal-on-load reveal-delay-2" id="about-top">
    <div class="page-hero-inner">
      <span class="tag-label">About Us</span>
      <h1><?php echo htmlspecialchars(about_val($sections, 'hero', 'title', 'Decades of engineering and construction excellence.')); ?></h1>
      <p><?php echo nl2br(htmlspecialchars(about_val($sections, 'hero', 'content',
        'Trusted partnerships, strong technical capability, and an unwavering commitment to quality define Muadh Al Zadjali Engineering & Contracting Enterprises.'
      ))); ?></p>
    </div>
  </section>

  <!-- Ladder -->
  <div class="section-ladder reveal-on-load reveal-delay-3">
    <span class="section-ladder-label">Sections</span>
    <a href="#about-top"><span class="arrow hoist-icon" aria-hidden="true"></span><span>About Us</span></a>
    <a href="#who-we-are"><span class="arrow hoist-icon" aria-hidden="true"></span><span>Who We Are</span></a>
    <a href="#mission-vision"><span class="arrow hoist-icon" aria-hidden="true"></span><span>Mission &amp; Vision</span></a>
    <a href="#core-values"><span class="arrow hoist-icon" aria-hidden="true"></span><span>Core Values</span></a>
    <a href="#what-drives-us"><span class="arrow hoist-icon" aria-hidden="true"></span><span>What Drives Us</span></a>
  </div>

  <!-- Stats -->
  <section class="stats-section reveal-on-load reveal-delay-3">
    <div id="statsPaper">
      <div class="stats-heading">Key Project Milestones</div>
      <div class="stats-subtext">
        These highlights give a quick snapshot of our scale, capability, and client trust before you dive into our full story.
      </div>

      <div class="stats-grid">
        <?php if ($stats): ?>
          <?php foreach ($stats as $row): ?>
            <?php
              $val = $row['value_display'];
              if (preg_match('/^(\d+)(\D*)$/', $val, $m)) {
                  $target = (int)$m[1];
                  $suffix = $m[2];
              } else {
                  $target = 0;
                  $suffix = '';
              }
            ?>
            <div class="stat-card">
              <div class="stat-top">
                <?php if ($target > 0): ?>
                  <div class="stat-number" data-target="<?php echo (int)$target; ?>" data-suffix="<?php echo htmlspecialchars($suffix); ?>">0<?php echo htmlspecialchars($suffix); ?></div>
                <?php else: ?>
                  <div class="stat-number"><?php echo htmlspecialchars($val); ?></div>
                <?php endif; ?>
                <div class="stat-label"><?php echo htmlspecialchars($row['label']); ?></div>
              </div>
              <div class="stat-desc"><?php echo htmlspecialchars($row['description']); ?></div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Story -->
  <section class="book-section reveal-on-load reveal-delay-4">
    <div class="book-wrap">
      <article class="book-page">
        <h2><?php echo htmlspecialchars(about_val($sections, 'story', 'title', 'Our Story')); ?></h2>
        <p><?php echo nl2br(htmlspecialchars(about_val($sections, 'story', 'content',
          'Founded with a clear mission to deliver exceptional construction services built on integrity, quality, and client satisfaction, our company has grown from a focused contractor into a full‑service engineering and contracting enterprise.'
        ))); ?></p>
      </article>

      <aside class="book-page">
        <div class="book-side-heading">What this means for you</div>
        <ul class="book-bullets">
          <li>Clear project planning, regular updates, and transparent communication from start to handover.</li>
          <li>Site teams focused on safety, workmanship, and coordination with your stakeholders.</li>
          <li>Experience across different project types and complexities in Oman and the wider region.</li>
          <li>A partner committed to long‑term relationships, not just one‑time contracts.</li>
        </ul>
      </aside>
    </div>
  </section>

  <!-- Story images -->
  <?php render_section_diagonal($aboutImagesBySection, 'story'); ?>

  <!-- Who we are / mission / vision -->
  <section class="who-hero reveal-on-load reveal-delay-3" id="who-we-are">
    <div class="who-hero-inner">
      <span class="tag-label">Who We Are</span>
      <h2><?php echo htmlspecialchars(about_val($sections, 'who', 'title', 'Our mission, vision, and values guide every project.')); ?></h2>
      <p><?php echo nl2br(htmlspecialchars(about_val($sections, 'who', 'content',
        'We approach each relationship with clear purpose, strong ethics, and a commitment to delivering lasting value through every construction project.'
      ))); ?></p>
    </div>
  </section>

  <!-- Who images -->
  <?php render_section_diagonal($aboutImagesBySection, 'who'); ?>

  <section class="who-wrap" id="mission-vision">
    <article class="who-main">
      <h2>Our Mission &amp; Vision</h2>

      <div class="who-section" id="mission">
        <h3><?php echo htmlspecialchars(about_val($sections, 'mission', 'title', 'Our Mission')); ?></h3>
        <p><?php echo nl2br(htmlspecialchars(about_val($sections, 'mission', 'content',
          'To deliver exceptional construction and engineering services that transform visions into reality while maintaining the highest standards of quality, safety, and professionalism. We build more than structures – we build long‑term relationships and stronger communities.'
        ))); ?></p>
      </div>

      <!-- Mission images -->
      <?php render_section_diagonal($aboutImagesBySection, 'mission'); ?>

      <div class="who-section" id="vision">
        <h3><?php echo htmlspecialchars(about_val($sections, 'vision', 'title', 'Our Vision')); ?></h3>
        <p><?php echo nl2br(htmlspecialchars(about_val($sections, 'vision', 'content',
          'To be one of the most trusted and innovative construction partners in our region, recognized for excellence in execution, sustainable practices, and unwavering commitment to client satisfaction. Each project aims to set new benchmarks for quality and craftsmanship.'
        ))); ?></p>
      </div>

      <!-- Vision images -->
      <?php render_section_diagonal($aboutImagesBySection, 'vision'); ?>
    </article>

    <aside class="core-values" id="core-values">
      <h2>Our Core Values</h2>
      <div class="values-grid">
        <div class="value-item">
          <div class="value-title">Quality Excellence</div>
          <div class="value-text">We never compromise on quality. Every project is executed to high standards with meticulous attention to detail.</div>
        </div>
        <div class="value-item">
          <div class="value-title">Integrity</div>
          <div class="value-text">Honest communication, transparent pricing, and ethical business practices form the foundation of our relationships.</div>
        </div>
        <div class="value-item">
          <div class="value-title">Innovation</div>
          <div class="value-text">We embrace new technologies and methods to deliver better results, faster timelines, and more value.</div>
        </div>
        <div class="value-item">
          <div class="value-title">Client Focus</div>
          <div class="value-text">Your vision drives our work. We listen, collaborate, and deliver solutions that exceed expectations.</div>
        </div>
      </div>
    </aside>
  </section>

  <!-- What drives us / commitment -->
  <section class="drives-wrap" id="what-drives-us">
    <article class="drives-main">
      <h2>What Drives Us</h2>
      <p>Construction is more than our business – it is our passion. We take pride in transforming thoughtfully designed plans into durable structures that support communities for generations.</p>

      <div class="drives-columns">
        <div class="drive-item">
          <h3>Passion for Building</h3>
          <p>We are motivated by the impact our projects have on people, businesses, and cities.</p>
        </div>
        <div class="drive-item">
          <h3>Commitment to Safety</h3>
          <p>Every team member returns home safely each day. Rigorous safety protocols protect workers, clients, and the public.</p>
        </div>
        <div class="drive-item">
          <h3>Environmental Responsibility</h3>
          <p>We use sustainable practices and materials to reduce environmental impact while maintaining high performance.</p>
        </div>
      </div>
    </article>

    <aside class="commitment-box">
      <h2><?php echo htmlspecialchars(about_val($sections, 'commitment', 'title', 'Our Commitment to You')); ?></h2>
      <p><?php echo nl2br(htmlspecialchars(about_val($sections, 'commitment', 'content',
        'When you choose Muadh Al Zadjali Engineering & Cont. Enterprises, you choose a partner dedicated to your success throughout the entire project lifecycle.'
      ))); ?></p>
      <p>From initial consultation to final handover, we combine decades of experience, strong project management, and modern tools to ensure your project is delivered on time, on budget, and to the quality you expect.</p>
    </aside>
  </section>

  <!-- Commitment images -->
  <?php render_section_diagonal($aboutImagesBySection, 'commitment'); ?>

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

<?php if ($ownerPopup && !empty($ownerPopup['is_active'])): ?>
  <!-- Owner popup launcher -->
  <button
    type="button"
    class="owner-popup-launcher"
    id="ownerLauncher"
    aria-label="Message from the Owner"
  >
    <div class="owner-popup-avatar">
      <img loading="lazy" decoding="async" src="<?php echo htmlspecialchars($ownerPopup['photo_url']); ?>" alt="">
    </div>
    <div class="owner-popup-text">
      <span class="owner-popup-name">
        <?php echo htmlspecialchars($ownerPopup['owner_name'] ?: 'Owner'); ?>
      </span>
      <span class="owner-popup-tagline">
        <?php echo htmlspecialchars($ownerPopup['short_tagline'] ?: 'A personal note from our founder.'); ?>
      </span>
    </div>
  </button>

  <!-- Owner full popup -->
  <div class="owner-popup-overlay" id="ownerOverlay" aria-hidden="true">
    <div class="owner-popup-card" role="dialog" aria-modal="true" aria-labelledby="ownerDialogTitle">
      <button type="button" class="owner-popup-close" id="ownerClose" aria-label="Close">
        ×
      </button>
      <div class="owner-popup-inner">
        <div class="owner-popup-photo-lg">
          <img loading="lazy" decoding="async" src="<?php echo htmlspecialchars($ownerPopup['photo_url']); ?>" alt="">
        </div>
        <div>
          <div class="owner-popup-heading">
            <span id="ownerDialogTitle">
              <?php echo htmlspecialchars($ownerPopup['owner_name'] ?: 'Owner'); ?>
            </span>
            <?php if (!empty($ownerPopup['owner_title'])): ?>
              <span class="role"><?php echo htmlspecialchars($ownerPopup['owner_title']); ?></span>
            <?php endif; ?>
          </div>
          <?php if (!empty($ownerPopup['short_tagline'])): ?>
            <div class="owner-popup-message-title">
              <?php echo htmlspecialchars($ownerPopup['short_tagline']); ?>
            </div>
          <?php endif; ?>
          <div class="owner-popup-message-text">
            <?php echo nl2br(htmlspecialchars($ownerPopup['full_message'])); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<a class="question-popup-fixed" id="questionPopup" href="ask-question.php" aria-label="Ask a Question">?</a>

<script src="about.js" defer></script>

<script src="site.js" defer></script>
</body>
</html>
