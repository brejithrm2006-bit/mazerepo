<?php
// index.php – Home (zig-zag with animations, cookies, bg/image change, hamburger)
// Section and splash animations are coordinated externally.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Muadh Al Zadjali Engineering &amp; Cont. Enterprises</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="maze.jpg">

  <link rel="stylesheet" href="index.css">
  <link rel="stylesheet" href="site.css">
</head>
<body>


<div class="bg-layer" id="bgLayer"></div>
<div class="slant-lines" id="slantLines"></div>

<?php require __DIR__ . '/site-header.php'; ?>

<!-- main content with side padding -->
<div class="page-shell">
<main>
  <!-- HERO / HOME -->
  <section class="section reveal-on-load reveal-delay-4" id="sec-hero" data-index="0" data-side="left">
    <div class="section-content">
      <div class="section-tag">Home</div>
      <h1 class="hero-company" id="heroCompany">Muadh Al Zadjali Engineering &amp; Cont. Enterprises</h1>
      <h2 class="hero-title" id="heroTitle" lang="ar" dir="rtl">مؤسسة معاذ الزدجالي للهندسة والمقاولات</h2>
      <p class="hero-sub">Building excellence, one project at a time, across Oman and beyond, with a focus on safety, reliability, and engineering precision.</p>
      <p>Explore our services, learn who we are, and discover insights into the construction industry—all from this single page before visiting each detailed section.</p>
    </div>
    <div class="section-label">
      <figure class="hero-photo"><img src="uploads/svc_img_69889d9a5ef408.36480054.jpg" alt="Tower cranes and bridge construction over water" width="612" height="413" fetchpriority="high"></figure>
      <a class="section-link-pill pop-on-load reveal-delay-5" href="#sec-services">
        Services Overview
        <span class="arrow">↓</span>
      </a>
    </div>
  </section>

  <!-- SERVICES (left) -->
  <section class="section reveal-on-load reveal-delay-4" id="sec-services" data-index="1" data-side="left">
    <div class="section-content">
      <div class="section-tag">Services</div>
      <h2>Comprehensive engineering &amp; construction services.</h2>
      <p>From residential developments to large-scale commercial and industrial projects, our team delivers end‑to‑end solutions including design‑build, general contracting, and project management.</p>
      <p class="space-top-sm">View detailed descriptions for residential, commercial, industrial, and general contracting services on the dedicated Services page.</p>
    </div>
    <div class="section-label">
      <a class="section-link-pill pop-on-load reveal-delay-5" href="services.php">
        Go to Services
        <span class="arrow">↗</span>
      </a>
    </div>
  </section>

  <!-- CONTRACTS (right) -->
  <section class="section reveal-on-load reveal-delay-5" id="sec-contracts" data-index="2" data-side="right">
    <div class="section-content">
      <div class="section-tag">Contracts &amp; Agreements</div>
      <h2>Flexible contract models for different project needs.</h2>
      <p>Choose from fixed price, cost plus, time &amp; materials, or design‑build agreements to align with project complexity, risk profile, and budget control.</p>
      <p class="space-top-sm">Each contract type is clearly explained with key benefits to help you select the most suitable structure for your project.</p>
    </div>
    <div class="section-label">
      <a class="section-link-pill pop-on-load reveal-delay-6" href="contracts.php">
        View Contract Types
        <span class="arrow">↗</span>
      </a>
    </div>
  </section>

  <!-- ABOUT (left) -->
  <section class="section reveal-on-load reveal-delay-4" id="sec-about" data-index="3" data-side="left">
    <div class="section-content">
      <div class="section-tag">About Us</div>
      <h2>Decades of experience and trusted partnerships.</h2>
      <p>Learn about our history, milestones, and key statistics, including projects delivered, team size, and years of experience in the engineering and construction sector.</p>
      <p class="space-top-sm">The About page highlights our story, growth, and reputation for quality and reliability.</p>
    </div>
    <div class="section-label">
      <a class="section-link-pill pop-on-load reveal-delay-5" href="about.php">
        Read Our Story
        <span class="arrow">↗</span>
      </a>
    </div>
  </section>

  <!-- INSIGHTS (right) -->
  <section class="section reveal-on-load reveal-delay-5" id="sec-who" data-index="4" data-side="right">
    <div class="section-content">
      <div class="section-tag">Insights</div>
      <h2>Insights &amp; articles from our experts.</h2>
      <p>Read about safety best practices, sustainable materials, BIM technology, cost strategies, and workforce trends in our Insights section.</p>
      <p class="space-top-sm">You will also see what drives us: passion for building, commitment to safety, and environmental responsibility.</p>
    </div>
    <div class="section-label">
      <a class="section-link-pill pop-on-load reveal-delay-6" href="insights.php">
        Explore Insights
        <span class="arrow">↗</span>
      </a>
    </div>
  </section>

  <!-- INDUSTRY OUTLOOK (left, small) -->
  <section class="section small reveal-on-load reveal-delay-4" id="sec-insights" data-index="5" data-side="left">
    <div class="section-content">
      <div class="section-tag">Industry Outlook</div>
      <h2>Trends and forecasts in construction.</h2>
      <p>Follow market growth projections, technology adoption, sustainability, and labor market indicators in the Industry Outlook page.</p>
    </div>
    <div class="section-label">
      <a class="section-link-pill pop-on-load reveal-delay-5" href="industry.php">
        View Industry Outlook
        <span class="arrow">↗</span>
      </a>
    </div>
  </section>

  <!-- LOCATION (right, small) -->
  <section class="section small reveal-on-load reveal-delay-5" id="sec-industry" data-index="6" data-side="right">
    <div class="section-content">
      <div class="section-tag">Location</div>
      <h2>Find our main office and service areas.</h2>
      <p>See maps, address details, business hours, and primary service regions on the Location page, including the Ruwi, Muscat head office.</p>
    </div>
    <div class="section-label">
      <a class="section-link-pill pop-on-load reveal-delay-6" href="location.php">
        View Location
        <span class="arrow">↗</span>
      </a>
    </div>
  </section>

  <!-- CONTACT (left, small) -->
  <section class="section small reveal-on-load reveal-delay-4" id="sec-location" data-index="7" data-side="left">
    <div class="section-content">
      <div class="section-tag">Contact</div>
      <h2>Contact our team about your project.</h2>
      <p>Use the Contact page to send a message, ask for estimates, or schedule a meeting at our office.</p>

      <p class="space-top-lg">
        Phone:
        <a class="accent-link" href="tel:+9685789594">+968 578 9594</a><br>
        Email:
        <a class="accent-link" href="mailto:muadhalzadjalienterprises@gmail.com">muadhalzadjalienterprises@gmail.com</a>
      </p>
    </div>
    <div class="section-label">
      <a class="section-link-pill pop-on-load reveal-delay-5" href="contact.php">
        Go to Contact Page
        <span class="arrow">↗</span>
      </a>
    </div>
  </section>

  <!-- ASK A QUESTION (right, small) -->
  <section class="section small reveal-on-load reveal-delay-5" id="sec-contact" data-index="8" data-side="right">
    <div class="section-content">
      <div class="section-tag">Ask a Question &amp; FAQ</div>
      <h2>Submit questions and read answers.</h2>
      <p>The Ask a Question page lets you submit queries about timelines, methods, or working with us, plus review common FAQs.</p>
    </div>
    <div class="section-label">
      <a class="section-link-pill pop-on-load reveal-delay-6" href="ask-question.php">
        Ask a Question
        <span class="arrow">↗</span>
      </a>
    </div>
  </section>

</main>
</div><!-- end .page-shell -->

<!-- FOOTER -->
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
        </div>
      </div>
    </div>
    <div class="footer-bottom-text">
      By continuing to use this site, you acknowledge our use of cookies and our commitment to quality, safety, and client satisfaction.
    </div>
  </div>
  <div class="footer-credit"><?= mazePoweredByLink() ?></div>
</footer>

<div class="cookie-banner" id="cookieBanner">
  <p>We use cookies to enhance your browsing experience and analyze site usage. You can accept or reject non‑essential cookies.</p>
  <div class="cookie-actions">
    <button class="cookie-btn cookie-reject" id="cookieReject">Reject</button>
    <button class="cookie-btn cookie-accept" id="cookieAccept">Accept</button>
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

<!-- FIXED ASK QUESTION POPUP -->
<a class="question-popup-fixed" id="questionPopup" href="ask-question.php" aria-label="Ask a Question">?</a>

<script src="index.js" defer></script>

<script src="site.js" defer></script>
</body>
</html>
