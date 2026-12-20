<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: admin-login.php');
    exit;
}

require __DIR__ . '/db.php';
require_once __DIR__ . '/site-settings.php';

$error = '';
$branding = ['powered_by_name' => '', 'powered_by_url' => ''];
if (empty($_SESSION['branding_csrf'])) {
    $_SESSION['branding_csrf'] = bin2hex(random_bytes(32));
}

try {
    mazeEnsureSiteSettings($pdo);
    $branding = mazeReadSiteSettings($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $branding = [
            'powered_by_name' => trim((string) ($_POST['powered_by_name'] ?? '')),
            'powered_by_url' => trim((string) ($_POST['powered_by_url'] ?? ''))
        ];

        if (!hash_equals($_SESSION['branding_csrf'], (string) ($_POST['csrf'] ?? ''))) {
            $error = 'Please reload the page and try again.';
        } elseif (preg_match('/\A.{0,150}\z/us', $branding['powered_by_name']) !== 1 || strlen($branding['powered_by_url']) > 2048) {
            $error = 'The name or link is too long.';
        } elseif (($branding['powered_by_name'] === '') !== ($branding['powered_by_url'] === '')) {
            $error = 'Enter both a name and a link, or leave both empty to hide the credit.';
        } elseif ($branding['powered_by_url'] !== '' && !mazeValidPoweredUrl($branding['powered_by_url'])) {
            $error = 'Enter a valid http:// or https:// website link.';
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO site_settings (id, powered_by_name, powered_by_url) VALUES (1, :name, :url)
                 ON DUPLICATE KEY UPDATE powered_by_name = VALUES(powered_by_name), powered_by_url = VALUES(powered_by_url)'
            );
            $stmt->execute([':name' => $branding['powered_by_name'], ':url' => $branding['powered_by_url']]);
            header('Location: admin-branding.php?saved=1');
            exit;
        }
    }
} catch (PDOException $e) {
    $error = 'Branding settings could not be saved. Verify the database configuration.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="favicon.ico">
  <title>Branding Settings | Admin</title>
  <link rel="stylesheet" href="admin-contact.css">
  <link rel="stylesheet" href="admin-utilities.css">
</head>
<body>
<header>
  <div>Admin – Branding Settings</div>
  <div><a href="admin-dashboard.php">Dashboard</a> <a href="admin-logout.php">Logout</a></div>
</header>
<main>
  <h1>Powered by</h1>
  <?php if (isset($_GET['saved']) && !$error): ?>
    <div class="message" role="status">Branding settings saved successfully.</div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="error" role="alert"><?= mazeEscape($error) ?></div>
  <?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= mazeEscape($_SESSION['branding_csrf']) ?>">
    <div class="section-card">
      <h2>Website attribution</h2>
      <p>Displayed in the public footer, menu and company quote page.</p>
      <label for="powered_by_name">Display name</label>
      <input id="powered_by_name" name="powered_by_name" type="text" maxlength="150" value="<?= mazeEscape($branding['powered_by_name']) ?>">
      <label for="powered_by_url">Destination link</label>
      <input id="powered_by_url" name="powered_by_url" type="url" maxlength="2048" placeholder="https://example.com" value="<?= mazeEscape($branding['powered_by_url']) ?>">
      <p>Leave both fields empty to hide the attribution.</p>
    </div>
    <button type="submit">Save settings</button>
  </form>
</main>
</body>
</html>
