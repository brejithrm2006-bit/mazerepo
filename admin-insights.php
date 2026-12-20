<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: admin-login.php');
    exit;
}

require __DIR__ . '/db.php'; // must define $pdo

$message = '';
$errors  = [];

// HANDLE POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Hero section
    $hero_title   = trim($_POST['hero_title'] ?? '');
    $hero_content = trim($_POST['hero_content'] ?? '');

    $stmt = $pdo->prepare("
        UPDATE insights_sections
        SET title = :t, content = :c
        WHERE slug = 'hero'
    ");
    $stmt->execute([
        ':t' => $hero_title,
        ':c' => $hero_content,
    ]);

    // Featured article
    $feat_title   = trim($_POST['feat_title'] ?? '');
    $feat_cat     = trim($_POST['feat_category'] ?? '');
    $feat_date    = trim($_POST['feat_date'] ?? '');
    $feat_minutes = (int)($_POST['feat_minutes'] ?? 0);
    $feat_summary = trim($_POST['feat_summary'] ?? '');

    // ensure one row exists
    $count = (int)$pdo->query("SELECT COUNT(*) FROM insights_featured")->fetchColumn();
    if ($count === 0) {
        $ins = $pdo->prepare("INSERT INTO insights_featured (title, category, published_at, read_minutes, summary) VALUES (:t,:c,:d,:m,:s)");
        $ins->execute([
            ':t'=>$feat_title, ':c'=>$feat_cat, ':d'=>$feat_date ?: null, ':m'=>$feat_minutes ?: null, ':s'=>$feat_summary
        ]);
    } else {
        $upd = $pdo->prepare("UPDATE insights_featured SET title=:t, category=:c, published_at=:d, read_minutes=:m, summary=:s WHERE id = (SELECT id FROM (SELECT id FROM insights_featured ORDER BY id LIMIT 1) AS x)");
        $upd->execute([
            ':t'=>$feat_title, ':c'=>$feat_cat, ':d'=>$feat_date ?: null, ':m'=>$feat_minutes ?: null, ':s'=>$feat_summary
        ]);
    }

    // Articles inline update
    if (!empty($_POST['art_id']) && is_array($_POST['art_id'])) {
        foreach ($_POST['art_id'] as $idx => $id) {
            $id = (int)$id;
            $title   = trim($_POST['art_title'][$idx] ?? '');
            $catSlug = trim($_POST['art_cat_slug'][$idx] ?? '');
            $catLbl  = trim($_POST['art_cat_label'][$idx] ?? '');
            $date    = trim($_POST['art_date'][$idx] ?? '');
            $mins    = (int)($_POST['art_minutes'][$idx] ?? 0);
            $excerpt = trim($_POST['art_excerpt'][$idx] ?? '');
            $sort    = (int)($_POST['art_sort'][$idx] ?? 0);

            if ($title === '') continue;

            $stmt = $pdo->prepare("
                UPDATE insights_articles
                SET title = :t,
                    category_slug = :cs,
                    category_label = :cl,
                    published_at = :d,
                    read_minutes = :m,
                    excerpt = :e,
                    sort_order = :s
                WHERE id = :id
            ");
            $stmt->execute([
                ':t'=>$title,
                ':cs'=>$catSlug,
                ':cl'=>$catLbl,
                ':d'=>$date ?: null,
                ':m'=>$mins ?: null,
                ':e'=>$excerpt,
                ':s'=>$sort,
                ':id'=>$id,
            ]);
        }
    }

    // OPTIONAL: new article add (simple)
    if (!empty($_POST['new_title'])) {
        $nt  = trim($_POST['new_title']);
        $ncs = trim($_POST['new_cat_slug']);
        $ncl = trim($_POST['new_cat_label']);
        $nd  = trim($_POST['new_date']);
        $nm  = (int)($_POST['new_minutes'] ?? 0);
        $ne  = trim($_POST['new_excerpt']);
        $ns  = (int)($_POST['new_sort'] ?? 0);

        if ($nt !== '' && $ncs !== '' && $ncl !== '') {
            $ins = $pdo->prepare("
                INSERT INTO insights_articles
                (title, category_slug, category_label, published_at, read_minutes, excerpt, sort_order)
                VALUES (:t,:cs,:cl,:d,:m,:e,:s)
            ");
            $ins->execute([
                ':t'=>$nt,
                ':cs'=>$ncs,
                ':cl'=>$ncl,
                ':d'=>$nd ?: null,
                ':m'=>$nm ?: null,
                ':e'=>$ne,
                ':s'=>$ns,
            ]);
        } else {
            $errors[] = 'To add a new article please fill title, category slug, and category label.';
        }
    }

    // Diagonal images (like about)
    $uploadDirRel = 'uploads/insights/';
    $uploadDirAbs = __DIR__ . '/' . $uploadDirRel;
    if (!is_dir($uploadDirAbs)) {
        mkdir($uploadDirAbs, 0775, true);
    }

    if (!empty($_POST['img_id']) && is_array($_POST['img_id'])) {
        foreach ($_POST['img_id'] as $idx => $imgId) {
            $imgId = (int)$imgId;

            $stmt = $pdo->prepare("SELECT primary_image, hover_image FROM insights_images WHERE id = :id");
            $stmt->execute([':id' => $imgId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) continue;

            $primary = $row['primary_image'];
            $hover   = $row['hover_image'];

            // primary upload
            if (!empty($_FILES['primary_image']['name'][$idx])) {
                if ($_FILES['primary_image']['error'][$idx] === UPLOAD_ERR_OK) {
                    $name = $_FILES['primary_image']['name'][$idx];
                    $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                        $newName = 'ins_p_' . $imgId . '_' . time() . '.' . $ext;
                        if (move_uploaded_file($_FILES['primary_image']['tmp_name'][$idx], $uploadDirAbs . $newName)) {
                            $primary = $uploadDirRel . $newName;
                        } else {
                            $errors[] = 'Failed to upload primary image for slot ' . $imgId;
                        }
                    }
                }
            }

            // hover upload
            if (!empty($_FILES['hover_image']['name'][$idx])) {
                if ($_FILES['hover_image']['error'][$idx] === UPLOAD_ERR_OK) {
                    $name = $_FILES['hover_image']['name'][$idx];
                    $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                        $newName = 'ins_h_' . $imgId . '_' . time() . '.' . $ext;
                        if (move_uploaded_file($_FILES['hover_image']['tmp_name'][$idx], $uploadDirAbs . $newName)) {
                            $hover = $uploadDirRel . $newName;
                        } else {
                            $errors[] = 'Failed to upload hover image for slot ' . $imgId;
                        }
                    }
                }
            }

            $up = $pdo->prepare("
                UPDATE insights_images
                SET primary_image = :p, hover_image = :h
                WHERE id = :id
            ");
            $up->execute([
                ':p'=>$primary,
                ':h'=>$hover,
                ':id'=>$imgId,
            ]);
        }
    }

    if (!$errors) {
        $message = 'Insights page updated successfully.';
    }
}

// LOAD DATA
$heroRow = $pdo->query("SELECT * FROM insights_sections WHERE slug = 'hero'")->fetch(PDO::FETCH_ASSOC);

$featured = $pdo->query("SELECT * FROM insights_featured ORDER BY id LIMIT 1")->fetch(PDO::FETCH_ASSOC);

$articlesStmt = $pdo->query("SELECT * FROM insights_articles WHERE is_active = 1 ORDER BY sort_order, id");
$articles = $articlesStmt->fetchAll(PDO::FETCH_ASSOC);

$imgStmt = $pdo->query("SELECT * FROM insights_images WHERE is_active = 1 ORDER BY sort_order, id");
$insightsImages = $imgStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/jpeg" href="maze.jpg">
  <meta charset="UTF-8">
  <title>Admin Insights | Muadh Al Zadjali</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="admin-insights.css">
  <link rel="stylesheet" href="admin-utilities.css">
</head>
<body>
<header>
  <div>Admin – Insights</div>
  <div>
    <a href="admin-dashboard.php">Dashboard</a>
    <a href="admin-logout.php">Logout</a>
  </div>
</header>

<main>
  <h1>Manage Insights Page</h1>

  <?php if ($message): ?>
    <div class="message"><?php echo htmlspecialchars($message); ?></div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="errors">
      <?php foreach ($errors as $e): ?>
        <div><?php echo htmlspecialchars($e); ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">

    <div class="section-card">
      <h2 class="admin-section-heading">Hero Section</h2>
      <label for="hero_title">Headline</label>
      <input type="text" id="hero_title" name="hero_title"
             value="<?php echo htmlspecialchars($heroRow['title'] ?? ''); ?>">
      <label for="hero_content">Intro Text</label>
      <textarea id="hero_content" name="hero_content"><?php
        echo htmlspecialchars($heroRow['content'] ?? '');
      ?></textarea>
    </div>

    <div class="section-card">
      <h2 class="admin-section-heading">Featured Article</h2>
      <label for="feat_title">Title</label>
      <input type="text" id="feat_title" name="feat_title"
             value="<?php echo htmlspecialchars($featured['title'] ?? ''); ?>">

      <label for="feat_category">Category label (e.g. Safety)</label>
      <input type="text" id="feat_category" name="feat_category"
             value="<?php echo htmlspecialchars($featured['category'] ?? ''); ?>">

      <label for="feat_date">Published date</label>
      <input type="date" id="feat_date" name="feat_date"
             value="<?php echo htmlspecialchars($featured['published_at'] ?? ''); ?>">

      <label for="feat_minutes">Read minutes</label>
      <input type="number" id="feat_minutes" name="feat_minutes"
             value="<?php echo htmlspecialchars($featured['read_minutes'] ?? ''); ?>">

      <label for="feat_summary">Summary</label>
      <textarea id="feat_summary" name="feat_summary"><?php
        echo htmlspecialchars($featured['summary'] ?? '');
      ?></textarea>
    </div>

    <div class="section-card">
      <h2 class="admin-section-heading">Recent Articles (existing)</h2>
      <table>
        <thead>
        <tr>
          <th>Title</th>
          <th>Category Slug</th>
          <th>Category Label</th>
          <th>Date</th>
          <th>Minutes</th>
          <th>Excerpt</th>
          <th>Order</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($articles as $a): ?>
          <tr>
            <td>
              <input type="hidden" name="art_id[]" value="<?php echo (int)$a['id']; ?>">
              <input type="text" name="art_title[]" value="<?php echo htmlspecialchars($a['title']); ?>">
            </td>
            <td>
              <input type="text" name="art_cat_slug[]" value="<?php echo htmlspecialchars($a['category_slug']); ?>">
            </td>
            <td>
              <input type="text" name="art_cat_label[]" value="<?php echo htmlspecialchars($a['category_label']); ?>">
            </td>
            <td>
              <input type="date" name="art_date[]" value="<?php echo htmlspecialchars($a['published_at']); ?>">
            </td>
            <td>
              <input type="number" name="art_minutes[]" value="<?php echo htmlspecialchars($a['read_minutes']); ?>">
            </td>
            <td>
              <textarea class="admin-textarea-min-height" name="art_excerpt[]"><?php
                echo htmlspecialchars($a['excerpt']);
              ?></textarea>
            </td>
            <td>
              <input class="admin-field-width-60" type="number" name="art_sort[]" value="<?php echo (int)$a['sort_order']; ?>">
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>

      <h3 class="admin-subheading-spaced">Add New Article</h3>
      <table>
        <tr>
          <td class="admin-column-width-20">
            <label>Title</label>
            <input type="text" name="new_title">
          </td>
          <td class="admin-column-width-15">
            <label>Category Slug</label>
            <input type="text" name="new_cat_slug" placeholder="safety">
          </td>
          <td class="admin-column-width-15">
            <label>Category Label</label>
            <input type="text" name="new_cat_label" placeholder="Safety">
          </td>
          <td class="admin-column-width-15">
            <label>Date</label>
            <input type="date" name="new_date">
          </td>
          <td class="admin-column-width-10">
            <label>Minutes</label>
            <input class="admin-field-width-70" type="number" name="new_minutes">
          </td>
          <td>
            <label>Excerpt</label>
            <textarea class="admin-textarea-min-height" name="new_excerpt"></textarea>
          </td>
          <td class="admin-column-width-10">
            <label>Order</label>
            <input class="admin-field-width-60" type="number" name="new_sort" value="10">
          </td>
        </tr>
      </table>
    </div>

    <div class="section-card">
      <h2 class="admin-section-heading">Diagonal Images (optional)</h2>
      <p class="admin-form-helper">
        Upload primary and hover images for the diagonal gallery on the Insights page.
      </p>
      <div class="img-grid">
        <?php foreach ($insightsImages as $img): ?>
          <div class="img-slot">
            <input type="hidden" name="img_id[]" value="<?php echo (int)$img['id']; ?>">
            <strong>Slot <?php echo (int)$img['sort_order']; ?> (<?php echo htmlspecialchars($img['slot_key']); ?>)</strong>
            <div class="img-preview">
              <div>
                <div class="admin-media-label">Primary</div>
                <?php if ($img['primary_image']): ?>
                  <img src="<?php echo htmlspecialchars($img['primary_image']); ?>" alt="">
                <?php else: ?>
                  <div class="admin-image-placeholder">
                    No image
                  </div>
                <?php endif; ?>
              </div>
              <div>
                <div class="admin-media-label">Hover</div>
                <?php if ($img['hover_image']): ?>
                  <img src="<?php echo htmlspecialchars($img['hover_image']); ?>" alt="">
                <?php else: ?>
                  <div class="admin-image-placeholder">
                    No image
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <label>Upload Primary Image</label>
            <input type="file" name="primary_image[]">

            <label>Upload Hover Image</label>
            <input type="file" name="hover_image[]">
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <button type="submit">Save Insights Page</button>
  </form>
</main>
</body>
</html>
