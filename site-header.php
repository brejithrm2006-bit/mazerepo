<?php
require_once __DIR__ . '/site-settings.php';
$mazeCurrentPage = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$mazeMenuHome = $mazeCurrentPage === 'index.php';
?>
<div class="loader-overlay" id="loaderOverlay" aria-hidden="true">
  <div class="loader-logo">
    <img src="maze.jpg" alt="" width="86" height="86" fetchpriority="high">
  </div>
  <div class="loader-text">MUADH AL ZADJALI</div>
  <div class="loader-subtitle">Engineering &amp; Cont. Enterprises</div>
  <div class="loader-progress" aria-hidden="true"><span></span></div>
</div>
<header class="site-header single-menu-header">
  <div class="header-inner">
    <a href="quote.php" class="header-left brand-quote-link" aria-label="Muadh Al Zadjali company profile and quotation">
      <img src="maze.jpg" alt="Muadh Al Zadjali logo" class="logo-img" width="52" height="52">
      <div class="logo">
        <span class="logo-title">MUADH AL ZADJALI</span>
        <span class="logo-sub">ENGINEERING &amp; CONT. ENTERPRISES</span>
      </div>
    </a>
    <button type="button" class="crane-toggle single-menu-toggle" id="hamburger" aria-label="Open menu" aria-controls="menuOverlay" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>
<div class="menu-overlay" id="menuOverlay" aria-label="Site navigation" aria-hidden="true" inert>
  <div class="menu-inner">
    <nav aria-label="Site pages">
    <ul class="menu-list">
      <li class="menu-item">
        <a href="<?= mazeEscape($mazeMenuHome ? '#sec-hero' : 'index.php') ?>"<?= !$mazeMenuHome && $mazeCurrentPage === 'index.php' ? ' aria-current="page"' : '' ?>>
          <span class="menu-item-icon">
            <!-- Home icon -->
            <svg viewBox="0 0 24 24">
              <path d="M12 3l9 8h-3v9h-5v-6H11v6H6v-9H3z"/>
            </svg>
          </span>
          <span>Home</span>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?= mazeEscape($mazeMenuHome ? '#sec-services' : 'services.php') ?>"<?= !$mazeMenuHome && $mazeCurrentPage === 'services.php' ? ' aria-current="page"' : '' ?>>
          <span class="menu-item-icon">
            <!-- Services / tools icon -->
            <svg viewBox="0 0 24 24">
              <path d="M21 14.35l-2.17-.31a4.28 4.28 0 00-.76-1.83l1.29-1.79-2.12-2.12-1.79 1.29a4.28 4.28 0 00-1.83-.76L13.65 3h-3.3l-.31 2.17a4.28 4.28 0 00-1.83.76L6.42 4.64 4.3 6.76l1.29 1.79a4.28 4.28 0 00-.76 1.83L3 13.65v3.3l2.17.31a4.28 4.28 0 00.76 1.83l-1.29 1.79 2.12 2.12 1.79-1.29a4.28 4.28 0 001.83.76L13.65 21h3.3l.31-2.17a4.28 4.28 0 001.83-.76l1.79 1.29 2.12-2.12-1.29-1.79a4.28 4.28 0 00.76-1.83L21 13.65v.7zM12 16a4 4 0 114-4 4 4 0 01-4 4z"/>
            </svg>
          </span>
          <span>Services</span>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?= mazeEscape($mazeMenuHome ? '#sec-contracts' : 'contracts.php') ?>"<?= !$mazeMenuHome && $mazeCurrentPage === 'contracts.php' ? ' aria-current="page"' : '' ?>>
          <span class="menu-item-icon">
            <!-- Contracts / document icon -->
            <svg viewBox="0 0 24 24">
              <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
              <path d="M14 2v6h6"/>
              <path d="M8 13h8M8 17h5" stroke="#fff" stroke-width="1.2" fill="none"/>
            </svg>
          </span>
          <span>Contracts</span>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?= mazeEscape($mazeMenuHome ? '#sec-about' : 'about.php') ?>"<?= !$mazeMenuHome && $mazeCurrentPage === 'about.php' ? ' aria-current="page"' : '' ?>>
          <span class="menu-item-icon">
            <!-- About / info icon -->
            <svg viewBox="0 0 24 24">
              <path d="M12 2a10 10 0 1010 10A10.011 10.011 0 0012 2zm0 4a1.5 1.5 0 11-1.5 1.5A1.5 1.5 0 0112 6zm2 12h-4v-1.5h1.25V11.5H10V10h4v6.5H14z"/>
            </svg>
          </span>
          <span>About Us</span>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?= mazeEscape($mazeMenuHome ? '#sec-who' : 'insights.php') ?>"<?= !$mazeMenuHome && $mazeCurrentPage === 'insights.php' ? ' aria-current="page"' : '' ?>>
          <span class="menu-item-icon">
            <!-- Insights / lightbulb -->
            <svg viewBox="0 0 24 24">
              <path d="M9 21h6v-1H9zM12 2a7 7 0 00-4 12.74V17h8v-2.26A7 7 0 0012 2z"/>
            </svg>
          </span>
          <span>Insights</span>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?= mazeEscape($mazeMenuHome ? '#sec-insights' : 'industry.php') ?>"<?= !$mazeMenuHome && $mazeCurrentPage === 'industry.php' ? ' aria-current="page"' : '' ?>>
          <span class="menu-item-icon">
            <!-- Chart / outlook -->
            <svg viewBox="0 0 24 24">
              <path d="M3 3v18h18v-2H5V3z"/>
              <path d="M9 17l3-5 2 3 4-7" stroke="#fff" stroke-width="1.4" fill="none"/>
            </svg>
          </span>
          <span>Industry Outlook</span>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?= mazeEscape($mazeMenuHome ? '#sec-industry' : 'location.php') ?>"<?= !$mazeMenuHome && $mazeCurrentPage === 'location.php' ? ' aria-current="page"' : '' ?>>
          <span class="menu-item-icon">
            <!-- Location / pin -->
            <svg viewBox="0 0 24 24">
              <path d="M12 2a7 7 0 00-7 7c0 4.25 7 13 7 13s7-8.75 7-13a7 7 0 00-7-7zm0 9.5A2.5 2.5 0 1114.5 9 2.5 2.5 0 0112 11.5z"/>
            </svg>
          </span>
          <span>Location</span>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?= mazeEscape($mazeMenuHome ? '#sec-location' : 'contact.php') ?>"<?= !$mazeMenuHome && $mazeCurrentPage === 'contact.php' ? ' aria-current="page"' : '' ?>>
          <span class="menu-item-icon">
            <!-- Phone / contact -->
            <svg viewBox="0 0 24 24">
              <path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24 11.36 11.36 0 003.56.57 1 1 0 011 1v3.54a1 1 0 01-.91 1A17.91 17.91 0 013 4.91 1 1 0 014 4h3.55a1 1 0 011 1 11.36 11.36 0 00.57 3.56 1 1 0 01-.25 1.01z"/>
            </svg>
          </span>
          <span>Contact</span>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?= mazeEscape($mazeMenuHome ? '#sec-contact' : 'ask-question.php') ?>"<?= !$mazeMenuHome && $mazeCurrentPage === 'ask-question.php' ? ' aria-current="page"' : '' ?>>
          <span class="menu-item-icon">
            <!-- Question mark -->
            <svg viewBox="0 0 24 24">
              <path d="M11.95 2a8 8 0 108 8 8 8 0 00-8-8zm.05 14a1.25 1.25 0 111.25-1.25A1.25 1.25 0 0112 16zm1.68-5.21l-.78.7A1.68 1.68 0 0012.5 13h-1.5v-.38a2.59 2.59 0 01.86-1.94l1.09-.98a1.4 1.4 0 00.47-1.06A1.64 1.64 0 0011.59 6a1.72 1.72 0 00-1.91 1.46L9.6 8.35H8a3.58 3.58 0 016.93-.8 3 3 0 01-.25 2.24z"/>
            </svg>
          </span>
          <span>Ask a Question</span>
        </a>
      </li>
      <li class="menu-item"><a href="quote.php"<?= $mazeCurrentPage === 'quote.php' ? ' aria-current="page"' : '' ?>><span class="menu-item-icon quote-menu-icon" aria-hidden="true">“</span><span>Company profile</span></a></li>
    </ul>
    </nav>

    <!-- Footer-style social and links replicated in menu -->
    <div class="menu-footer">
      <div>Connect with us:</div>
      <div class="menu-social-row">
        <!-- WhatsApp -->
        <a class="menu-social-link" href="https://wa.me/96895789594" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
          <svg viewBox="0 0 32 32">
            <path d="M16 3C9.373 3 4 8.373 4 15c0 2.115.551 4.099 1.602 5.9L4 29l8.313-1.567C13.987 28.469 14.983 28.7 16 28.7 22.627 28.7 28 23.327 28 16.7 28 10.073 22.627 4.7 16 4.7zm0 22.4c-.87 0-1.722-.17-2.53-.506l-.18-.076-4.93.93.94-4.81-.12-.19C8.43 19.1 8 17.58 8 16.01 8 10.94 11.94 7 17.01 7 22.08 7 26 10.94 26 16.01 26 21.08 22.08 25.4 17.01 25.4z"/>
            <path d="M21.4 18.73c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.66.15-.2.29-.76.96-.93 1.16-.17.2-.34.22-.64.07-.3-.15-1.28-.47-2.44-1.5-.9-.8-1.5-1.8-1.68-2.1-.18-.3-.02-.46.13-.61.14-.14.3-.36.45-.54.15-.18.2-.29.3-.48.1-.19.05-.36-.02-.51-.07-.15-.66-1.6-.91-2.19-.24-.58-.49-.5-.66-.51l-.56-.01c-.19 0-.5.07-.76.35-.26.29-1 1-1 2.46 0 1.46 1.03 2.87 1.18 3.07.15.2 2.02 3.18 4.9 4.46.68.29 1.21.47 1.62.61.68.22 1.3.19 1.79.11.55-.08 1.76-.72 2.01-1.42.25-.7.25-1.3.18-1.42-.07-.12-.27-.2-.57-.35z"/>
          </svg>
        </a>

        <!-- Instagram -->
        <a class="menu-social-link" href="https://www.instagram.com/muadhalzadjali?igsh=bWd2NHpod2c2bGY=" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
          <svg viewBox="0 0 32 32">
            <path d="M11 4C7.14 4 4 7.14 4 11v10c0 3.86 3.14 7 7 7h10c3.86 0 7-3.14 7-7V11c0-3.86-3.14-7-7-7H11zm0 2h10c2.77 0 5 2.23 5 5v10c0 2.77-2.23 5-5 5H11c-2.77 0-5-2.23-5-5V11c0-2.77 2.23-5 5-5z"/>
            <path d="M16 10a6 6 0 100 12 6 6 0 000-12zm0 2a4 4 0 110 8 4 4 0 010-8z"/>
            <circle cx="23" cy="9" r="1.2"/>
          </svg>
        </a>

        <!-- Facebook -->
        <a class="menu-social-link" href="https://www.facebook.com/profile.php?id=61587933443449" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
          <svg viewBox="0 0 32 32">
            <path d="M18.5 6H21V2.5h-2.5C14.91 2.5 13 4.41 13 7.75V10H10v3.5h3V29h4.25V13.5H21V10h-3.75V7.75c0-1.02.23-1.75 1.25-1.75z"/>
          </svg>
        </a>
      </div>
      <div class="space-top-md">
        <a class="accent-link-spaced" href="privacy-policy.php">Privacy Policy</a>
        <a class="accent-link-spaced" href="cookie-policy.php">Cookie Policy</a>
        <a class="accent-link" href="terms.php">Terms of Use</a>
      </div>
      <?= mazePoweredByLink() ?>
    </div>
  </div>
</div>
<div class="page-scroll-controls" role="group" aria-label="Page scrolling">
  <button type="button" class="page-scroll-button" id="pageUp" aria-label="Page up" title="Page up"><span aria-hidden="true"></span></button>
  <button type="button" class="page-scroll-button" id="pageDown" aria-label="Page down" title="Page down"><span aria-hidden="true"></span></button>
</div>
