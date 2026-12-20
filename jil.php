<?php
// contracts.php – Contracts & Agreements
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/jpeg" href="maze.jpg">
  <meta charset="UTF-8">
  <title>Contracts &amp; Agreements | Muadh Al Zadjali Engineering &amp; Cont. Enterprises</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="jil.css">
  <link rel="stylesheet" href="site.css">
</head>
<body>
<div class="bg-layer" id="bgLayer" aria-hidden="true"></div>
<div class="slant-lines" id="slantLines" aria-hidden="true"></div>

<?php require __DIR__ . '/site-header.php'; ?>

<main>
  <section class="page-hero">
    <div class="page-hero-inner">
      <span class="tag-label">Contracts &amp; Agreements</span>
      <h1>Flexible contract options for every project.</h1>
      <p>Choose from multiple contract structures to match your project scope, risk profile, and budget requirements, from fixed price to design‑build partnerships. [file:46]</p>
    </div>
  </section>

  <section class="contracts-wrap">
    <article class="contract-card" id="fixed-price">
      <h2>Fixed Price Contracts</h2>
      <p>A predetermined total cost for the entire project, ideal for well‑defined work with clear drawings and specifications. [file:46]</p>
      <h3>Key Benefits:</h3>
      <ul>
        <li>Budget certainty</li>
        <li>Predictable costs</li>
        <li>Clear scope definition</li>
        <li>Risk transfer to contractor</li>
      </ul>
    </article>

    <article class="contract-card" id="cost-plus">
      <h2>Cost Plus Contracts</h2>
      <p>Reimbursement of actual project costs plus a fixed fee or percentage, best for evolving or complex requirements. [file:46]</p>
      <h3>Key Benefits:</h3>
      <ul>
        <li>Flexibility for changes</li>
        <li>Transparent pricing</li>
        <li>Quality‑focused decisions</li>
        <li>Detailed cost tracking</li>
      </ul>
    </article>

    <article class="contract-card" id="time-materials">
      <h2>Time &amp; Materials</h2>
      <p>Payment based on actual hours worked and materials used, suitable for repair work and smaller or uncertain scopes. [file:46]</p>
      <h3>Key Benefits:</h3>
      <ul>
        <li>Pay for actual work completed</li>
        <li>Flexible scope adjustments</li>
      </ul>
    </article>

    <article class="contract-card" id="design-build">
      <h2>Design‑Build Contracts</h2>
      <p>Single contract for both design and construction services, creating a streamlined process with one point of responsibility. [file:46]</p>
      <h3>Key Benefits:</h3>
      <ul>
        <li>Single responsibility</li>
        <li>Faster delivery timelines</li>
        <li>Improved coordination</li>
        <li>Reduced change orders</li>
      </ul>
    </article>
  </section>
</main>

<footer class="site-footer">
  <p>&copy; 2026 Muadh Al Zadjali Engineering &amp; Cont. Enterprises. All rights reserved.</p>
  <div class="footer-credit"><?= mazePoweredByLink() ?></div>
</footer>

<script src="jil.js" defer></script>

<script src="site.js" defer></script>
</body>
</html>
