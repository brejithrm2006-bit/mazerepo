<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="favicon.ico">
  <title>Company profile | Muadh Al Zadjali</title>
  <link rel="stylesheet" href="site.css">
</head>
<body>
<div class="bg-layer" id="bgLayer" aria-hidden="true"></div>
<div class="slant-lines" id="slantLines" aria-hidden="true"></div>
<?php require __DIR__ . '/site-header.php'; ?>
<main class="quote-page">
  <section class="quote-panel" aria-labelledby="quote-heading">
    <img class="quote-logo" src="maze.jpg" alt="Muadh Al Zadjali company logo" width="88" height="88">
    <p class="tag-label">Company profile</p>
    <h1 id="quote-heading">Muadh Al Zadjali Engineering &amp; Cont. Enterprises</h1>
    <blockquote cite="index.php#sec-hero">
      <p>“Building excellence, one project at a time, across Oman and beyond, with a focus on safety, reliability, and engineering precision.”</p>
      <cite><a href="index.php#sec-hero">Muadh Al Zadjali Engineering &amp; Cont. Enterprises</a></cite>
    </blockquote>
    <p>We deliver engineering and construction solutions for residential, commercial and industrial projects, with a commitment to safety, quality and long-term client partnerships.</p>
    <div class="quote-actions">
      <a class="section-link-pill" href="about.php">Our story</a>
      <a class="quote-contact" href="contact.php">Contact our team</a>
    </div>
    <?= mazePoweredByLink() ?>
  </section>
</main>
<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-links"><a href="privacy-policy.php">Privacy Policy</a> <a href="cookie-policy.php">Cookie Policy</a> <a href="terms.php">Terms of Use</a></div>
    <div class="footer-copy">© 2026 Muadh Al Zadjali Engineering &amp; Cont. Enterprises. All rights reserved.</div>
    <div class="footer-credit"><?= mazePoweredByLink() ?></div>
  </div>
</footer>
<script src="site.js" defer></script>
</body>
</html>
