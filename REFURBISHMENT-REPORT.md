# Website 2.0 refurbishment and verification report

## Implementation summary

- The public-facing website now uses a shared midnight-navy and ocean-blue visual identity with a steel and amber accent palette, responsive typography, consistent margins, panels, forms, and footers.
- The home hero incorporates an existing construction photograph and immediately available bilingual headings. The previous artificial loader delay and typing dependency were removed to reduce layout shift.
- Construction truss menu controls transform into crane silhouettes with a mechanical hook. Existing header menu and section destinations remain available, including the home overlay and its social and policy links.
- Header dropdown and return-to-top controls use steel ladder and hook indicators. Existing section ladder links highlight the current section while retaining their existing anchor targets.
- The ocean background uses CSS layers and gradients. Scroll-responsive architectural grids are coordinated with requestAnimationFrame, and section entry uses IntersectionObserver. CSS respects reduced motion preferences.
- Public and admin inline CSS and executable scripts were extracted into external files. PHP-generated map data and admin service/contract JSON are transferred safely through a data attribute and application/json blocks.
- Existing assets were retained. Appropriate public images use lazy loading, and the main photo has explicit dimensions and high fetch priority.
- The contact page's existing content was rearranged into a responsive details grid. The existing page provides contact links rather than a submitted contact form.

## Modified files

| File or group | Changes |
| --- | --- |
| index.php, index.css, index.js | Home hero, photo, menu controls, cookie interactions, immediate rendering, shared navigation |
| about.php, about.css, about.js | About sections, image galleries, section ladder, owner popup, statistics, responsive layout |
| services.php, services.css, services.js | Service media carousel, media modal, visual panels, contact controls |
| contracts.php, contracts.css, contracts.js | Contract media slider and modal, page sections and layout |
| insights.php, insights.css, insights.js | Articles, galleries, categories, typography and contact controls |
| industry.php, industry.css, industry.js | Trends, forecasts, indicators and ladder navigation |
| location.php, location.css, location.js | Office and map content, safe PHP-generated map URL, keyboard access and ladder navigation |
| contact.php, contact.css, contact.js | Contact details, responsive layout and links |
| ask-question.php, ask-question.css, ask-question.js | Question form, FAQ layout and navigation |
| terms.php, privacy-policy.php, cookie-policy.php and corresponding CSS | Policy layouts and responsive navigation |
| jil.php, jil.css, jil.js | Existing alternate contracts page and its hash navigation. The missing who-we-are.php destination now points to about.php#who-we-are |
| site.css, site.js | Shared design variables, styles, ocean environment, blueprint grid, accessibility and navigation |
| admin-about.php, admin-ask-question.php, admin-contact.php, admin-contracts.php, admin-dashboard.php, admin-industry.php, admin-insights.php, admin-location.php, admin-login.php, admin-services.php and corresponding CSS | Externalized existing admin presentation; PHP functionality preserved |
| admin-ask-question.js, admin-contracts.js, admin-services.js, admin-utilities.css | Externalized existing admin scripts, event handlers and recurring declarations |
| favicon.ico and public/admin HTML heads | Existing company logo used as browser favicon; fallback icon served successfully |
| db.sql | Import compatibility repairs described below |
| XAMPP-SETUP.md, REFURBISHMENT-REPORT.md | Local installation and verification documentation |

## Database compatibility

The original dump had two incompatibilities with existing application code.

1. `about_images.section_slug` was missing from CREATE TABLE even though the INSERT statement and both the public and admin queries use this column. Restored the expected VARCHAR(50) NOT NULL column while preserving the existing unique slot-key index.
2. `ask_questions.email` was NOT NULL with no explicit default. The existing question form collects a name and question and inserts only those columns. Added DEFAULT '' while retaining the column name, data type, and NOT NULL constraint so the existing query works under MariaDB strict mode.

All existing INSERT statements and their supplied records have been retained. Explicit InnoDB and utf8mb4 table defaults were added where they were missing, and SET NAMES utf8mb4 was added. The existing ask_faqs source-question foreign key with ON DELETE SET NULL remains present. No production database credentials were changed.

### Performed SQL tests

- Imported the final db.sql into a fresh isolated XAMPP MariaDB database using the MySQL client. Exit status 0.
- Repeated import with a database default of latin1. All 19 tables were created with utf8mb4_general_ci; the foreign-key count was 1.
- Verified three about_images seed records, three FAQ seed records, and five insights article seed records.
- Submitted the existing question form after the email-default correction. HTTP 200, successful confirmation message, and a matching retrieved database row.
- Temporarily populated the isolated validation database with service and contract records referencing existing media. Executed their public media interactions. These records are isolated test fixtures and are absent from db.sql.

## Functional regression tests performed

| Check | Result |
| --- | --- |
| PHP syntax | All 25 PHP files passed php -l |
| JavaScript syntax | All 14 external JS files passed node --check |
| Public HTTP routes | All 13 public pages returned HTTP 200 without detected PHP fatal errors or warnings |
| Public browser rendering | Headless Chrome loaded all 13 public pages at 1440px and 320px viewport widths; no detected JS exceptions, failed local requests, visible broken images, missing same-page anchors, or horizontal overflow |
| Home responsive width | Tested 320, 375, 480, 768, 1024, 1440, 1920, and 2560 pixels; no horizontal overflow |
| Home menu | Ladder button and crane control opened the menu; scroll locking, outside dismissal, Escape closure, initial keyboard focus, Shift+Tab wrapping, and return focus to the opener passed |
| Mobile menu | Open, initial focus inside navigation, Escape-close, and return focus to the opener passed on About |
| Reduced motion | Browser emulation confirmed the ocean animation duration was reduced to 0.000001 seconds |
| Cookie choice | Rejection persisted across page reload |
| Final contact layout | Desktop details grid rendered with equal client and scroll widths |
| Ladder links | Existing anchor targets resolved; current-state tracking implemented |
| Service media | Isolated fixture rendered, two slides present, next-button advanced, modal opened |
| Contract media | Isolated fixture rendered, two slides present, second dot activated |
| Arabic title | Verified first Arabic character Unicode value after screenshot-based correction |
| Static local assets and links | No missing static local href or src references detected |
| Question submission | Passed after SQL correction |
| Unauthorized admin routes | All protected admin pages redirected to admin-login.php. Login and location routes rendered HTTP 200 |
| External CSS/JS | No inline style attributes or executable inline script tags remain; PHP-generated JSON data blocks are retained |

## Authenticated admin regression tests

Following the XAMPP reinstall, PHP 8.2.37, PDO MySQL and MariaDB 10.11.20 were available. The final SQL was imported into a fresh isolated database on a separate localhost port. A temporary copy of the website and its uploads was used for authenticated mutations and filesystem checks. The supplied admin credentials were rejected by the original credential configuration, so the user authorized a temporary credential configuration in that copy only.

| Check | Result |
| --- | --- |
| Invalid credentials and unauthenticated dashboard | Invalid login rejected; dashboard redirected to admin-login.php |
| Authorized temporary-copy login | HTTP 302 redirected to admin-dashboard.php; session cookie issued |
| Authenticated routes | All 9 admin content/dashboard pages returned HTTP 200 with no detected PHP warnings or fatal errors |
| Content saves | About, Ask a Question, Contact, Industry, Insights and Location forms saved test values; corresponding public pages displayed those values |
| Questions and FAQs | New question was listed in admin; cancelled deletion confirmation prevented submission; deletion removed the test question; manual FAQ and promoted question appeared publicly; deleting the promoted source removed its linked FAQ |
| Services | Added test record with image upload; edit UI populated; cancel reset the form; successful edit appeared publicly; cancelled deletion confirmation prevented submission; confirmed server deletion removed the test record and uploaded file |
| Contracts | Same image upload, edit, cancel, delete confirmation, public content and uploaded-file removal checks passed |
| Video media | Existing sample video uploaded into a new isolated service and contract record, rendered as video media on each public page, and was removed when the test record was deleted |
| About gallery and owner | Primary and hover image fields populated in the isolated DB; uploaded files and owner photo were present; enabled owner bubble rendered; popup opened and closed successfully |
| Insights | New article appeared publicly; primary and hover gallery image fields populated and uploaded images rendered |
| Browser errors | No JavaScript exceptions during the authenticated browser test |
| Favicon | All 22 tested public and authenticated content routes declared the logo icon; the browser's fallback favicon.ico request was corrected and verified HTTP 200 |
| Logout and post-logout guard | Logout redirected to admin-login.php; subsequent dashboard request was redirected |
| Isolation | The testing database had no service or contract test records left after CRUD tests. Temporary servers were stopped and the temporary login file restored to match the project file |

All test content and file mutations were confined to the disposable copy and isolated database. The project credential configuration and authentication PHP were preserved. No credentials are recorded in this report.

## Remaining verification and assumptions

- During the prior handover, the supplied credentials were verified in a disposable test copy. The subsequent user-requested built-in admin upgrade is now implemented and verified against the current project code. See the latest update below.
- The previously observed missing session guard on admin-location.php was corrected as part of the requested admin credential upgrade. The isolated unauthenticated route and post-logout access now both redirect to admin-login.php.
- The provided db.sql contains partial seed data rather than a complete production content export. Services, contracts, FAQ, About and Insights admin workflows were tested with isolated fixtures, including generated gallery and media uploads. Full production records and all production media still require an authorized local copy for exhaustive content verification.
- The external map and social link URLs were preserved. Delivery or behavior on third-party services was not exercised.
- Lighthouse scores and sustained 60 FPS on physical devices were not measured. Browser layout and exception tests were performed using headless Chrome, and screenshots were visually inspected.
- No AWS deployment or live database operations were performed.


## Latest requested navigation, quote page and admin branding update

- Embedded the user-supplied administrator account using a password hash in admin-login.php. No database credential initialization is needed. Existing session checks remain in place, and admin-location.php now uses the same session guard.
- Consolidated all public headers into site-header.php. The single crane control remains visible during opening and closing so the beam and hook transitions continue smoothly. Direct links were moved inside the menu, and existing home anchor navigation remains available.
- Added paired side page-up and page-down buttons and denser repeating diagonal background lines. The diagonal patterns move with scroll and tile back in from the top.
- Added quote.php, the company profile page linked from the company logo, with a short quotation cited to the existing home-page text.
- Added admin-branding.php, site-settings.php and a site_settings table for the administrator-managed Powered by name and destination. The menu, footer and quote page display the configured credit. Empty fields hide it.
- Updated the shared responsive styles and interactions, preserving the existing page content and aligned layout. Existing database installations automatically receive the missing branding table when Branding Settings is opened. A fresh import now creates 20 tables.

### Verified latest implementation

| Check | Result |
| --- | --- |
| PHP and JavaScript syntax | All 29 PHP files and 14 JavaScript files passed syntax checks |
| New built-in login | Supplied credentials successfully authenticated against the current code in an isolated copy, with no test credential override |
| Access guards | Dashboard, branding and location admin routes redirected before login; location also redirected after logout |
| Database | Final db.sql imported successfully, 20 tables and one foreign key; legacy 19-table database migrated to 20 tables through the Branding Settings page |
| Branding | Save, restore and clear worked; invalid URL, incomplete fields and incorrect CSRF token rejected. The configured name and link appeared in every public menu and footer, plus the quote page |
| Public pages | All 14 pages returned HTTP 200 without detected PHP errors; all tested at 1440px and 320px with no horizontal overflow in the final browser check |
| Header | One navigation button per public header; no direct header navigation list |
| Crane menu | Open, initial focus, active crane transform, close using the same button, Escape, and outside-click dismissal passed |
| Side controls and slant lines | Page-down scrolled 738px, page-up returned to the top, slant-line phase changed while scrolling, and reduced-motion emulation disabled diagonal transforms |
| Company profile | Clicking the logo opened quote.php; citation target and all three Powered by links resolved correctly |
| Browser | Final checks detected no JS exceptions or failed local requests |

The Powered by name/link fields are intentionally blank until configured by the site administrator. Test setting values and database changes were confined to an isolated database. No production data or server configuration was modified.
