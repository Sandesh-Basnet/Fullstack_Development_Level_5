<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$title = '';
$description = '';
$altText = '';
$lengthWeeks = '';
$levelId = false;
$thumbnailFile = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (empty($_FILES['file']['tmp_name'])) {
    $errors[] = 'No file uploaded.';
  } else {
    $fileName = $_FILES['file']['name'];
    $fileSize = $_FILES['file']['size'];
    $uploadError = $_FILES['file']['error'];

    $ok = true;
    if ($uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE) {
      $errors[] = 'File is too large (maximum 2 MB).';
      $ok = false;
    } elseif ($uploadError !== UPLOAD_ERR_OK) {
      $errors[] = 'The upload failed. Please try again.';
      $ok = false;
    } else {
      $finfo = finfo_open(FILEINFO_MIME_TYPE);
      $mimeType = finfo_file($finfo, $_FILES['file']['tmp_name']);
      finfo_close($finfo);

      $allowedTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
      if (!array_key_exists($mimeType, $allowedTypes)) {
        $errors[] = 'Invalid file type. Only JPEG, PNG, and WebP are allowed.';
        $ok = false;
      }

      if ($ok && $fileSize > 2 * 1024 * 1024) {
        $errors[] = 'File is too large (maximum 2 MB).';
        $ok = false;
      }

      if ($ok) {
        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        $newName = bin2hex(random_bytes(16)) . '.' . $ext;
        $uploadPath = __DIR__ . '/uploads/' . $newName;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadPath)) {
          $thumbnailFile = $newName;
        } else {
          $errors[] = 'Failed to upload the file.';
          $thumbnailFile = null;
        }
      }
    }
  }

  $title = trim($_POST['title'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $altText = trim($_POST['alt_text'] ?? '');
  $lengthWeeks = filter_var($_POST['length_weeks'] ?? '', FILTER_VALIDATE_INT);
  $levelId = filter_var($_POST['level_id'] ?? '', FILTER_VALIDATE_INT);

  if ($title === '' || mb_strlen($title) > 100) {
    $errors[] = 'Title is required and must be 100 characters or fewer.';
  }

  if ($description === '' || mb_strlen($description) > 255) {
    $errors[] = 'Description is required and must be 255 characters or fewer.';
  }

  if (mb_strlen($altText) > 255) {
    $errors[] = 'Image description must be 255 characters or fewer.';
  }

  if ($lengthWeeks === false || $lengthWeeks < 1) {
    $errors[] = 'Length must be a whole number of weeks, 1 or more.';
  }

  if ($levelId === false || $levelId < 1) {
    $errors[] = 'Please choose a valid level.';
  } else {
    $check = $pdo->prepare('SELECT COUNT(*) FROM CourseLevel_gyan_bahadur WHERE LevelID = :id');
    $check->execute(['id' => $levelId]);
    if (!$check->fetchColumn()) {
      $errors[] = 'Please choose an existing level.';
    }
  }

  if (!$errors) {
    try {
      $stmt = $pdo->prepare(
        'INSERT INTO Course_gyan_bahadur (Title, Description, AltText, LengthWeeks, LevelID, ThumbnailFile)
         VALUES (:title, :description, :alt, :weeks, :level, :thumbnail)'
      );
      $stmt->execute([
        'title' => $title,
        'description' => $description,
        'alt' => $altText === '' ? null : $altText,
        'weeks' => $lengthWeeks,
        'level' => $levelId,
        'thumbnail' => $thumbnailFile,
      ]);
      header('Location: index.php');
      exit;
    } catch (PDOException $e) {
      if ($thumbnailFile) {
        $uploadPath = __DIR__ . '/uploads/' . $thumbnailFile;
        if (file_exists($uploadPath)) {
          unlink($uploadPath);
        }
      }
      error_log($e->getMessage());
      exit('Something went wrong. Please try again.');
    }
  }
}

$levels = $pdo->query('SELECT LevelID, LevelName FROM CourseLevel_gyan_bahadur ORDER BY LevelID')->fetchAll();
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Gyan Bahadur - Add Course">
  <title>Gyan Bahadur - Add Course</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="site-wrapper">
  <div class="page-content">
    <main id="main-content">
      <section id="home">
        <article class="hero-banner">
          <h1 id="home-heading">Add Course</h1>
          <form method="post" enctype="multipart/form-data" style="max-width: 720px;">
            <div style="margin-bottom: 1rem;">
              <label>Title</label>
              <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" required>
            </div>
            <div style="margin-bottom: 1rem;">
              <label>Description</label>
              <textarea name="description"><?= htmlspecialchars($description) ?></textarea>
            </div>
            <div style="margin-bottom: 1rem;">
              <label>Alt text</label>
              <input type="text" name="alt_text" value="<?= htmlspecialchars($altText) ?>" maxlength="255">
            </div>
            <div style="margin-bottom: 1rem;">
              <label>Length (weeks)</label>
              <input type="number" name="length_weeks" value="<?= htmlspecialchars($lengthWeeks) ?>" min="1" required>
            </div>
            <div style="margin-bottom: 1rem;">
              <label>Level</label>
              <select name="level_id">
                <option value="">Select a level</option>
                <?php foreach ($levels as $lvl): ?>
                  <option value="<?= $lvl['LevelID'] ?>" <?= $levelId == $lvl['LevelID'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($lvl['LevelName']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div style="margin-bottom: 1rem;">
              <label>Thumbnail</label>
              <input type="file" name="file" accept="image/jpeg,image/png,image/webp">
              <small style="color: var(--text-muted);">Max 2 MB, JPEG/PNG/WebP only</small>
            </div>
            <?php if (!empty($errors)): ?>
              <ul class="errors">
                <?php foreach ($errors as $error): ?>
                  <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
            <div style="display: flex; gap: 12px;">
              <button type="submit" class="btn-primary">Add course</button>
              <a href="index.php" class="secondary-btn">Cancel</a>
            </div>
          </form>
        </article>
      </section>
    </main>
  </div>
</div>
<?php include "footer.php"; ?>
</body>
</html>
