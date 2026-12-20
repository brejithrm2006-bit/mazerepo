<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: admin-login.php');
    exit;
}

require __DIR__ . '/db.php';

$message = '';

function esc($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

function get_section($pdo, $slug) {
    $stmt = $pdo->prepare("SELECT * FROM industry_sections WHERE slug = :s AND is_active = 1");
    $stmt->execute([':s' => $slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['title' => '', 'content' => ''];
}

// Ensure required slugs exist
$slugs = [
    'hero','trend_1','trend_2','trend_3','trend_4',
    'forecast_2026','forecast_2027','forecast_2028',
    'metrics','regions_intro'
];
foreach ($slugs as $slug) {
    $q = $pdo->prepare("SELECT COUNT(*) FROM industry_sections WHERE slug = :s");
    $q->execute([':s' => $slug]);
    if (!$q->fetchColumn()) {
        $ins = $pdo->prepare("INSERT INTO industry_sections (slug,title,content) VALUES (:s,'','')");
        $ins->execute([':s' => $slug]);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $upd = $pdo->prepare("UPDATE industry_sections SET title = :t, content = :c WHERE slug = :s");

    $upd->execute([':t'=>trim($_POST['hero_title'] ?? ''), ':c'=>trim($_POST['hero_content'] ?? ''), ':s'=>'hero']);

    for ($i = 1; $i <= 4; $i++) {
        $upd->execute([
            ':t' => trim($_POST["trend{$i}_title"] ?? ''),
            ':c' => trim($_POST["trend{$i}_content"] ?? ''),
            ':s' => "trend_{$i}",
        ]);
    }

    foreach (['2026','2027','2028'] as $year) {
        $upd->execute([
            ':t' => trim($_POST["forecast_{$year}_title"] ?? ''),
            ':c' => trim($_POST["forecast_{$year}_content"] ?? ''),
            ':s' => "forecast_{$year}",
        ]);
    }

    $upd->execute([
        ':t' => trim($_POST['metrics_title'] ?? ''),
        ':c' => trim($_POST['metrics_content'] ?? ''),
        ':s' => 'metrics',
    ]);

    $upd->execute([
        ':t' => trim($_POST['regions_title'] ?? ''),
        ':c' => trim($_POST['regions_content'] ?? ''),
        ':s' => 'regions_intro',
    ]);

    $message = 'Industry Outlook content updated.';
}

// Load sections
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/jpeg" href="maze.jpg">
  <meta charset="UTF-8">
  <title>Admin Industry Outlook | Muadh Al Zadjali</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="admin-industry.css">
  <link rel="stylesheet" href="admin-utilities.css">
</head>
<body>
<header>
  <div>Admin – Industry Outlook</div>
  <div>
    <a href="admin-dashboard.php">Dashboard</a>
    <a href="admin-logout.php">Logout</a>
  </div>
</header>

<main>
  <h1>Manage Industry Outlook Page</h1>

  <?php if ($message): ?>
    <div class="message"><?php echo esc($message); ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="section-card">
      <h2>Hero Section</h2>
      <label for="hero_title">Headline</label>
      <input type="text" id="hero_title" name="hero_title" value="<?php echo esc($hero['title']); ?>">
      <label for="hero_content">Intro</label>
      <textarea id="hero_content" name="hero_content"><?php echo esc($hero['content']); ?></textarea>
    </div>

    <div class="section-card">
      <h2>Current Trends (4 items)</h2>
      <div class="two-col">
        <?php for ($i=1;$i<=4;$i++): ?>
          <div>
            <label>Trend <?php echo $i; ?> title</label>
            <input type="text" name="trend<?php echo $i; ?>_title" value="<?php echo esc($trend[$i]['title']); ?>">
            <label>Trend <?php echo $i; ?> text</label>
            <textarea name="trend<?php echo $i; ?>_content"><?php echo esc($trend[$i]['content']); ?></textarea>
          </div>
        <?php endfor; ?>
      </div>
    </div>

    <div class="section-card">
      <h2>Forecast (2026–2028)</h2>
      <?php foreach (['2026','2027','2028'] as $year): ?>
        <label>Forecast <?php echo $year; ?> title</label>
        <input type="text" name="forecast_<?php echo $year; ?>_title"
               value="<?php echo esc($forecast[$year]['title']); ?>">
        <label>Forecast <?php echo $year; ?> text</label>
        <textarea name="forecast_<?php echo $year; ?>_content"><?php
          echo esc($forecast[$year]['content']);
        ?></textarea>
        <hr class="admin-section-divider">
      <?php endforeach; ?>
    </div>

    <div class="section-card">
      <h2>Key Indicators & Regions</h2>
      <label for="metrics_title">Metrics title</label>
      <input type="text" id="metrics_title" name="metrics_title" value="<?php echo esc($metrics['title']); ?>">
      <label for="metrics_content">Metrics content (free text, you can list values)</label>
      <textarea id="metrics_content" name="metrics_content"><?php echo esc($metrics['content']); ?></textarea>

      <label class="admin-margin-top-10" for="regions_title">Regions title</label>
      <input type="text" id="regions_title" name="regions_title" value="<?php echo esc($regions['title']); ?>">
      <label for="regions_content">Regions intro + bullets (one per line)</label>
      <textarea id="regions_content" name="regions_content"><?php echo esc($regions['content']); ?></textarea>
    </div>

    <button type="submit">Save Industry Outlook</button>
  </form>
</main>
</body>
</html>
