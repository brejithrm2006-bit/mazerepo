<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: admin-login.php');
    exit;
}

require __DIR__ . '/db.php';

$message = '';
$errors  = [];

/*
  DB REMINDER:

  CREATE TABLE contracts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) NOT NULL,
    en_title VARCHAR(255) NOT NULL,
    en_description TEXT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    media_json TEXT DEFAULT NULL,
    sort_order INT DEFAULT 0
  );
*/

// Handle DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int)$_POST['delete_id'];

    // Remove files (images/videos) from disk
    $stmt = $pdo->prepare("SELECT image_path, media_json FROM contracts WHERE id = :id");
    $stmt->execute([':id' => $deleteId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        // legacy image_path
        if (!empty($row['image_path'])) {
            $paths = array_filter(array_map('trim', explode(',', $row['image_path'])));
            foreach ($paths as $p) {
                $full = __DIR__ . '/' . $p;
                if (is_file($full)) {
                    @unlink($full);
                }
            }
        }
        // media_json (image/video)
        if (!empty($row['media_json'])) {
            $media = json_decode($row['media_json'], true);
            if (is_array($media)) {
                foreach ($media as $m) {
                    if (empty($m['src'])) continue;
                    $p   = trim($m['src']);
                    $full = __DIR__ . '/' . $p;
                    if (is_file($full)) {
                        @unlink($full);
                    }
                }
            }
        }

        $del = $pdo->prepare("DELETE FROM contracts WHERE id = :id");
        $del->execute([':id' => $deleteId]);
        $message = 'Contract deleted successfully.';
    }
}

// Handle ADD / UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST['delete_id'])) {

    $mode    = $_POST['mode'] ?? 'add'; // add | edit
    $editId  = isset($_POST['edit_id']) ? (int)$_POST['edit_id'] : 0;

    $slug           = trim($_POST['slug'] ?? '');
    $en_title       = trim($_POST['en_title'] ?? '');
    $en_description = trim($_POST['en_description'] ?? '');
    $sort_order     = (int)($_POST['sort_order'] ?? 0);

    $existing_media_json = $_POST['existing_media_json'] ?? '[]';
    $existing_media      = json_decode($existing_media_json, true);
    if (!is_array($existing_media)) {
        $existing_media = [];
    }

    $delete_indexes = isset($_POST['delete_media']) && is_array($_POST['delete_media'])
        ? array_map('intval', $_POST['delete_media'])
        : [];

    if ($slug === '' || $en_title === '' || $en_description === '') {
        $errors[] = 'Please fill in slug, English title, and English description.';
    }

    $uploadDirRel = 'uploads/';
    $uploadDirAbs = __DIR__ . '/' . $uploadDirRel;
    if (!is_dir($uploadDirAbs)) {
        mkdir($uploadDirAbs, 0777, true);
    }

    $final_media = [];

    // Keep existing media except deleted ones
    foreach ($existing_media as $idx => $item) {
        if (in_array((int)$idx, $delete_indexes, true)) {
            if (!empty($item['src'])) {
                $full = __DIR__ . '/' . $item['src'];
                if (is_file($full)) {
                    @unlink($full);
                }
            }
            continue;
        }
        if (!empty($item['type']) && !empty($item['src'])) {
            $final_media[] = [
                'type' => $item['type'] === 'video' ? 'video' : 'image',
                'src'  => $item['src'],
            ];
        }
    }

    // New image uploads
    if (!empty($_FILES['image']['name']) && is_array($_FILES['image']['name'])) {
        foreach ($_FILES['image']['name'] as $idx => $name) {
            if (!$name) continue;

            if ($_FILES['image']['error'][$idx] === UPLOAD_ERR_OK) {
                $ext      = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                $safeName = uniqid('ctr_img_', true) . '.' . $ext;
                $targetAbs = $uploadDirAbs . $safeName;

                if (move_uploaded_file($_FILES['image']['tmp_name'][$idx], $targetAbs)) {
                    $final_media[] = [
                        'type' => 'image',
                        'src'  => $uploadDirRel . $safeName,
                    ];
                } else {
                    $errors[] = 'Failed to move uploaded image: ' . htmlspecialchars($name);
                }
            } else {
                $errors[] = 'Error uploading image: ' . htmlspecialchars($name);
            }
        }
    }

    // New video uploads
    if (!empty($_FILES['video']['name']) && is_array($_FILES['video']['name'])) {
        foreach ($_FILES['video']['name'] as $idx => $name) {
            if (!$name) continue;

            if ($_FILES['video']['error'][$idx] === UPLOAD_ERR_OK) {
                $ext      = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                $safeName = uniqid('ctr_vid_', true) . '.' . $ext;
                $targetAbs = $uploadDirAbs . $safeName;

                if (move_uploaded_file($_FILES['video']['tmp_name'][$idx], $targetAbs)) {
                    $final_media[] = [
                        'type' => 'video',
                        'src'  => $uploadDirRel . $safeName,
                    ];
                } else {
                    $errors[] = 'Failed to move uploaded video: ' . htmlspecialchars($name);
                }
            } else {
                $errors[] = 'Error uploading video: ' . htmlspecialchars($name);
            }
        }
    }

    $media_json = json_encode($final_media, JSON_UNESCAPED_SLASHES);

    if (empty($errors)) {
        if ($mode === 'edit' && $editId > 0) {
            $stmt = $pdo->prepare("
                UPDATE contracts
                SET slug = :slug,
                    en_title = :en_title,
                    en_description = :en_description,
                    media_json = :media_json,
                    sort_order = :sort_order
                WHERE id = :id
            ");
            $stmt->execute([
                ':slug'           => $slug,
                ':en_title'       => $en_title,
                ':en_description' => $en_description,
                ':media_json'     => $media_json,
                ':sort_order'     => $sort_order,
                ':id'             => $editId,
            ]);
            $message = 'Contract updated successfully.';
        } else {
            $stmt = $pdo->prepare("
              INSERT INTO contracts (
                slug,
                en_title,
                en_description,
                image_path,
                media_json,
                sort_order
              ) VALUES (
                :slug,
                :en_title,
                :en_description,
                NULL,
                :media_json,
                :sort_order
              )
            ");
            $stmt->execute([
                ':slug'           => $slug,
                ':en_title'       => $en_title,
                ':en_description' => $en_description,
                ':media_json'     => $media_json,
                ':sort_order'     => $sort_order,
            ]);
            $message = 'Contract added successfully.';
        }
    }
}

// Load existing contracts
$stmt = $pdo->query("SELECT * FROM contracts ORDER BY sort_order, id");
$contracts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare data for JS
$contractsForJs = [];
foreach ($contracts as $c) {
    $mediaItems = [];
    if (!empty($c['media_json'])) {
        $decoded = json_decode($c['media_json'], true);
        if (is_array($decoded)) {
            $mediaItems = $decoded;
        }
    } elseif (!empty($c['image_path'])) {
        $parts = array_filter(array_map('trim', explode(',', $c['image_path'])));
        foreach ($parts as $p) {
            $mediaItems[] = ['type' => 'image', 'src' => $p];
        }
    }

    $contractsForJs[(int)$c['id']] = [
        'id'             => (int)$c['id'],
        'slug'           => $c['slug'],
        'en_title'       => $c['en_title'],
        'en_description' => $c['en_description'],
        'sort_order'     => (int)$c['sort_order'],
        'media'          => $mediaItems,
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/jpeg" href="maze.jpg">
  <meta charset="UTF-8">
  <title>Admin Contracts | Muadh Al Zadjali</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="admin-contracts.css">
  <link rel="stylesheet" href="admin-utilities.css">
</head>
<body>
<header>
  <div>Admin – Contracts</div>
  <div>
    <a href="admin-dashboard.php">Dashboard</a>
    <a href="admin-logout.php">Logout</a>
  </div>
</header>

<main>
  <h1>Manage Contracts</h1>

  <div class="section-card">
    <h2 class="admin-form-heading" id="form-title">Add New Contract</h2>
    <p class="admin-form-helper" id="form-helper">
      Enter the contract details in English. You can upload multiple images and videos; the first media item will be shown on the Contracts page.
    </p>

    <?php if ($message): ?>
      <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <div class="errors">
        <?php foreach ($errors as $e): ?>
          <div><?php echo htmlspecialchars($e); ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" id="contractForm">
      <input type="hidden" name="mode" id="mode" value="add">
      <input type="hidden" name="edit_id" id="edit_id" value="">
      <input type="hidden" name="existing_media_json" id="existing_media_json" value="[]">

      <label for="slug">Slug (unique key, e.g. fixed-price)</label>
      <input type="text" name="slug" id="slug" required>

      <label for="sort_order">Sort Order (lower appears first)</label>
      <input type="number" name="sort_order" id="sort_order" value="0">

      <label for="en_title">Title (English)</label>
      <input type="text" name="en_title" id="en_title" required>

      <label for="en_description">Description (English)</label>
      <textarea name="en_description" id="en_description" required></textarea>

      <div class="admin-existing-media-hidden" id="existingMediaWrapper">
        <label>Existing Media (uncheck to remove specific items):</label>
        <div class="media-existing-list" id="existingMediaList"></div>
      </div>

      <label for="image">Add Images (optional, you can select multiple)</label>
      <input type="file" name="image[]" id="image" accept="image/*" multiple>

      <label for="video">Add Videos (optional, you can select multiple)</label>
      <input type="file" name="video[]" id="video" accept="video/*" multiple>

      <p class="admin-media-upload-note">
        When editing: existing media is listed above; uncheck items to remove them. Newly uploaded files will be appended.
      </p>

      <button type="submit" id="submitBtn">Add Contract</button>
      <button class="admin-cancel-edit-hidden" type="button" id="cancelEditBtn">Cancel Edit</button>
    </form>
  </div>

  <div class="section-card">
    <h2 class="admin-form-heading">Existing Contracts</h2>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Slug</th>
          <th>Title (EN)</th>
          <th>Media</th>
          <th>Order</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (!$contracts): ?>
        <tr><td colspan="6">No contracts added yet.</td></tr>
      <?php else: ?>
        <?php foreach ($contracts as $c):
          $mediaPreview = [];
          if (!empty($c['media_json'])) {
              $mj = json_decode($c['media_json'], true);
              if (is_array($mj)) $mediaPreview = $mj;
          } elseif (!empty($c['image_path'])) {
              $parts = array_filter(array_map('trim', explode(',', $c['image_path'])));
              foreach ($parts as $p) {
                  $mediaPreview[] = ['type' => 'image', 'src' => $p];
              }
          }
        ?>
          <tr>
            <td><?php echo (int)$c['id']; ?></td>
            <td><?php echo htmlspecialchars($c['slug']); ?></td>
            <td><?php echo htmlspecialchars($c['en_title']); ?></td>
            <td>
              <?php if (empty($mediaPreview)): ?>
                —
              <?php else: ?>
                <?php foreach ($mediaPreview as $m): ?>
                  <?php if (($m['type'] ?? 'image') === 'video'): ?>
                    <span class="thumb-video">VIDEO</span>
                  <?php else: ?>
                    <img src="<?php echo htmlspecialchars($m['src']); ?>" class="thumb" alt="">
                  <?php endif; ?>
                <?php endforeach; ?>
              <?php endif; ?>
            </td>
            <td><?php echo (int)$c['sort_order']; ?></td>
            <td class="actions-cell">
              <button
                type="button"
                class="btn-small"
                data-edit-id="<?php echo (int)$c['id']; ?>"
              >Edit</button>

              <form class="admin-inline-form" method="post" data-confirm="Delete this contract?">
                <input type="hidden" name="delete_id" value="<?php echo (int)$c['id']; ?>">
                <button type="submit" class="btn-small btn-delete">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

<script type="application/json" id="pageData"><?php echo json_encode($contractsForJs, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?></script>
<script src="admin-contracts.js" defer></script>
</body>
</html>
