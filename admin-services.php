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
  DB CHANGE REQUIRED:

  ALTER TABLE services
    ADD COLUMN media_json TEXT NULL AFTER image_path;
*/

// Handle DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int)$_POST['delete_id'];

    // Remove files (images/videos) from disk
    $stmt = $pdo->prepare("SELECT image_path, media_json FROM services WHERE id = :id");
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
                    $p    = trim($m['src']);
                    $full = __DIR__ . '/' . $p;
                    if (is_file($full)) {
                        @unlink($full);
                    }
                }
            }
        }

        $del = $pdo->prepare("DELETE FROM services WHERE id = :id");
        $del->execute([':id' => $deleteId]);
        $message = 'Service deleted successfully.';
    }
}

// Handle ADD / UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST['delete_id'])) {

    $mode           = $_POST['mode'] ?? 'add'; // add | edit
    $editId         = isset($_POST['edit_id']) ? (int)$_POST['edit_id'] : 0;

    $slug           = trim($_POST['slug'] ?? '');
    $en_title       = trim($_POST['en_title'] ?? '');
    $en_description = trim($_POST['en_description'] ?? '');
    $sort_order     = (int)($_POST['sort_order'] ?? 0);

    // Existing media JSON string from form (for edit)
    $existing_media_json = $_POST['existing_media_json'] ?? '[]';
    $existing_media      = json_decode($existing_media_json, true);
    if (!is_array($existing_media)) {
        $existing_media = [];
    }

    // Flags for deleting existing items (array of indexes)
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
            // Try deleting file if present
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

    // New image uploads (optional)
    if (!empty($_FILES['image']['name']) && is_array($_FILES['image']['name'])) {
        foreach ($_FILES['image']['name'] as $idx => $name) {
            if (!$name) continue;

            if ($_FILES['image']['error'][$idx] === UPLOAD_ERR_OK) {
                $ext       = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                $safeName  = uniqid('svc_img_', true) . '.' . $ext;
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

    // New video uploads (optional)
    if (!empty($_FILES['video']['name']) && is_array($_FILES['video']['name'])) {
        foreach ($_FILES['video']['name'] as $idx => $name) {
            if (!$name) continue;

            if ($_FILES['video']['error'][$idx] === UPLOAD_ERR_OK) {
                $ext       = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                $safeName  = uniqid('svc_vid_', true) . '.' . $ext;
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
                UPDATE services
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
            $message = 'Service updated successfully.';
        } else {
            $stmt = $pdo->prepare("
              INSERT INTO services (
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
            $message = 'Service added successfully.';
        }
    }
}

// Load existing services
$stmt = $pdo->query("SELECT * FROM services ORDER BY sort_order, id");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare data for JS (for Edit button)
$servicesForJs = [];
foreach ($services as $s) {
    // Build media preview for admin: use media_json if available else image_path
    $mediaItems = [];
    if (!empty($s['media_json'])) {
        $decoded = json_decode($s['media_json'], true);
        if (is_array($decoded)) {
            $mediaItems = $decoded;
        }
    } elseif (!empty($s['image_path'])) {
        $parts = array_filter(array_map('trim', explode(',', $s['image_path'])));
        foreach ($parts as $p) {
            $mediaItems[] = ['type' => 'image', 'src' => $p];
        }
    }

    $servicesForJs[(int)$s['id']] = [
        'id'             => (int)$s['id'],
        'slug'           => $s['slug'],
        'en_title'       => $s['en_title'],
        'en_description' => $s['en_description'],
        'sort_order'     => (int)$s['sort_order'],
        'media'          => $mediaItems,
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/jpeg" href="maze.jpg">
  <meta charset="UTF-8">
  <title>Admin Services | Muadh Al Zadjali</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="admin-services.css">
  <link rel="stylesheet" href="admin-utilities.css">
</head>
<body>
<header>
  <div>Admin – Services</div>
  <div>
    <a href="admin-dashboard.php">Dashboard</a>
    <a href="admin-logout.php">Logout</a>
  </div>
</header>

<main>
  <h1>Manage Services</h1>

  <div class="section-card">
    <h2 class="admin-form-heading" id="form-title">Add New Service</h2>
    <p class="admin-form-helper" id="form-helper">
      Enter the service details in English. You can upload multiple images and videos; they will auto‑slide on the Services page.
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

    <form method="post" enctype="multipart/form-data" id="serviceForm">
      <input type="hidden" name="mode" id="mode" value="add">
      <input type="hidden" name="edit_id" id="edit_id" value="">
      <input type="hidden" name="existing_media_json" id="existing_media_json" value="[]">

      <label for="slug">Slug (unique key, e.g. residential)</label>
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

      <button type="submit" id="submitBtn">Add Service</button>
      <button class="admin-cancel-edit-hidden" type="button" id="cancelEditBtn">Cancel Edit</button>
    </form>
  </div>

  <div class="section-card">
    <h2 class="admin-form-heading">Existing Services</h2>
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
      <?php if (!$services): ?>
        <tr><td colspan="6">No services added yet.</td></tr>
      <?php else: ?>
        <?php foreach ($services as $s):
          $mediaPreview = [];
          if (!empty($s['media_json'])) {
              $mj = json_decode($s['media_json'], true);
              if (is_array($mj)) $mediaPreview = $mj;
          } elseif (!empty($s['image_path'])) {
              $parts = array_filter(array_map('trim', explode(',', $s['image_path'])));
              foreach ($parts as $p) {
                  $mediaPreview[] = ['type' => 'image', 'src' => $p];
              }
          }
        ?>
          <tr>
            <td><?php echo (int)$s['id']; ?></td>
            <td><?php echo htmlspecialchars($s['slug']); ?></td>
            <td><?php echo htmlspecialchars($s['en_title']); ?></td>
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
            <td><?php echo (int)$s['sort_order']; ?></td>
            <td class="actions-cell">
              <button
                type="button"
                class="btn-small"
                data-edit-id="<?php echo (int)$s['id']; ?>"
              >Edit</button>

              <form class="admin-inline-form" method="post" data-confirm="Delete this service?">
                <input type="hidden" name="delete_id" value="<?php echo (int)$s['id']; ?>">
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

<script type="application/json" id="pageData"><?php echo json_encode($servicesForJs, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?></script>
<script src="admin-services.js" defer></script>
</body>
</html>
