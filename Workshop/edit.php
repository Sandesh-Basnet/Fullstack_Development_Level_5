<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM Course_gyan_bahadur WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    exit('Record not found.');
}

$errors = [];
$title = htmlspecialchars($course['Title']);
$description = htmlspecialchars($course['Description']);
$altText = htmlspecialchars($course['AltText'] ?? '');
$lengthWeeks = htmlspecialchars($course['LengthWeeks']);
$levelId = $course['LevelID'];
$thumbnailFile = $course['ThumbnailFile'] ?? null;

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
          if ($course['ThumbnailFile']) {
            $oldPath = __DIR__ . '/uploads/' . basename($course['ThumbnailFile']);
            if (file_exists($oldPath)) {
              unlink($oldPath);
            }
          }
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
        'UPDATE Course_gyan_bahadur SET Title = :title, Description = :description, AltText = :alt, LengthWeeks = :weeks, LevelID = :level, ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile) WHERE CourseID = :id'
      );
      $stmt->execute([
        'title' => $title,
        'description' => $description,
        'alt' => $altText === '' ? null : $altText,
        'weeks' => $lengthWeeks,
        'level' => $levelId,
        'thumbnail' => $thumbnailFile,
        'id' => $id,
      ]);
      header('Location: index.php');
      exit;
    } catch (PDOException $e) {
      error_log($e->getMessage());
      exit('This record could not be deleted. It may still be in use.');
    }
  }
}

$levels = $pdo->query('SELECT LevelID, LevelName FROM CourseLevel_gyan_bahadur ORDER BY LevelID')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Gyan Bahadur - Edit Course">
  <title>Gyan Bahadur - Edit Course</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Header -->
  <header>
    <div class="site-wrapper header-inner">
      <div class="brand">
        <img src="assets/images/logo-horizontal-light-trimmed.png" alt="Kastra Offensive Defense logo" width="352" height="109">
        <span class="brand-tagline">Gyan Bahadur Learning Platform</span>
      </div>
      <nav>
        <ul>
          <li><a class="active" href="#home">Home</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#challenges">Challenges</a></li>
          <li><a href="#tools">Tools</a></li>
          <li><a href="#tutorials">Tutorials</a></li>
          <li><a href="#multimedia">Multimedia</a></li>
          <li><a href="index.php">Back to courses</a></li>
        </ul>
      </nav>
    </div>
  </header>
  <!-- Page layout -->
  <div class="site-wrapper page-layout">
    <main id="main-content">
      <section id="home">
        <article class="hero-banner">
          <h1 id="home-heading">Edit Course</h1>
          <form method="post" style="max-width: 600px; margin: 2rem auto;">
            <div style="margin-bottom: 1rem;">
              <label>Title</label>
              <input type="text" name="title" value="<?= $title ?>" required>
            </div>
            <div style="margin-bottom: 1rem;">
              <label>Description</label>
              <textarea name="description"><?= $description ?></textarea>
            </div>
            <div style="margin-bottom: 1rem;">
              <label>Alt text</label>
              <input type="text" name="alt_text" value="<?= $altText ?>" maxlength="255">
            </div>
            <div style="margin-bottom: 1rem;">
              <label>Length (weeks)</label>
              <input type="number" name="length_weeks" value="<?= $lengthWeeks ?>" min="1" required>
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
              <small>Max 2 MB, JPEG/PNG/WebP only</small>
            </div>
            <?php if (!empty($errors)): ?>
              <ul class="errors">
                <?php foreach ($errors as $error): ?>
                  <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
            <button type="submit" class="btn-primary">Save changes</button>
            <a href="index.php" class="btn-primary" style="margin-left: 1rem;">Cancel</a>
          </form>
        </article>
      </section>
    </main>
  </div>
  <footer>
    <div class="site-wrapper footer-inner">
      <div class="footer-brand">
        <img src="assets/images/logo-shield.png" alt="Gyan Bahadir shield icon" width="48" height="48" loading="lazy">
        <p>Offensive security learning platform for students.</p>
      </div>
      <div class="footer-col">
        <h4>Sections</h4>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#challenges">Challenges</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Modules</h4>
        <ul>
          <li><a href="#tools">Tools</a></li>
          <li><a href="#tutorials">Tutorials</a></li>
          <li><a href="#multimedia">Multimedia</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Legal</h4>
        <ul>
          <li><a href="#">Ethics Policy</a></li>
          <li><a href="#">Academic Use</a></li>
          <li><a href="#">Terms of Service</a></li>
        </ul>
      </div>
    </div>
    <div class="site-wrapper copyright-row">
      © 2025 Gyan Bahadur.
    </div>
  </footer>
</body>
</html>