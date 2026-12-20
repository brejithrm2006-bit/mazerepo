<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: admin-login.php');
    exit;
}

require __DIR__ . '/db.php';
require_once __DIR__ . '/site-settings.php';

$error = '';
$branding = mazeReadSiteSettings(null);
if (empty($_SESSION['branding_csrf'])) {
    $_SESSION['branding_csrf'] = bin2hex(random_bytes(32));
}

try {
    mazeEnsureSiteSettings($pdo);
    $branding = mazeReadSiteSettings($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        foreach (array_keys($branding) as $field) {
            $branding[$field] = trim((string) ($_POST[$field] ?? ''));
        }

        if (!hash_equals($_SESSION['branding_csrf'], (string) ($_POST['csrf'] ?? ''))) {
            $error = 'Please reload the page and try again.';
        } else {
            foreach (['' => 1, '_2' => 2] as $suffix => $number) {
                $name = $branding['powered_by_name' . $suffix];
                $url = $branding['powered_by_url' . $suffix];
                if (preg_match('/\A.{0,150}\z/us', $name) !== 1 || strlen($url) > 2048) {
                    $error = "Credit $number: The name or link is too long.";
                } elseif (($name === '') !== ($url === '')) {
                    $error = "Credit $number: Enter both a name and a link, or leave both empty.";
                } elseif ($url !== '' && !mazeValidPoweredUrl($url)) {
                    $error = "Credit $number: Enter a valid http:// or https:// website link.";
                }
                if ($error) {
                    break;
                }
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare(
                'INSERT INTO site_settings (id, powered_by_name, powered_by_url, powered_by_name_2, powered_by_url_2)
                 VALUES (1, :powered_by_name, :powered_by_url, :powered_by_name_2, :powered_by_url_2)
                 ON DUPLICATE KEY UPDATE powered_by_name = VALUES(powered_by_name), powered_by_url = VALUES(powered_by_url),
                 powered_by_name_2 = VALUES(powered_by_name_2), powered_by_url_2 = VALUES(powered_by_url_2)'
            );
            $stmt->execute($branding);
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
      <?php foreach (['' => 1, '_2' => 2] as $suffix => $number): ?>
        <label for="powered_by_name<?= $suffix ?>">Display name <?= $number ?></label>
        <input id="powered_by_name<?= $suffix ?>" name="powered_by_name<?= $suffix ?>" type="text" maxlength="150" value="<?= mazeEscape($branding['powered_by_name' . $suffix]) ?>">
        <label for="powered_by_url<?= $suffix ?>">Destination link <?= $number ?></label>
        <input id="powered_by_url<?= $suffix ?>" name="powered_by_url<?= $suffix ?>" type="url" maxlength="2048" placeholder="https://example.com" value="<?= mazeEscape($branding['powered_by_url' . $suffix]) ?>">
      <?php endforeach; ?>
      <p>Leave a credit's name and link empty to hide it.</p>
    </div>
    <button type="submit">Save settings</button>
  </form>
</main>
</body>
</html>
