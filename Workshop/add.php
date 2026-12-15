<?php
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Gyan Bahadur - Add Course">
  <title>Gyan Bahadur - Add Course</title>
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
          <h1 id="home-heading">Offensive Security Fundamentals</h1>
          <p>Learn ethical exploitation techniques through structured beginner guides and modular CTF challenges.</p>
          <img class="hero-img" src="assets/images/hero-lab.png" alt="Person typing offensive security code on a laptop in a dim dark room" width="800" height="300">
          <a class="btn-primary" href="#challenges">Explore Challenges</a>
          <p class="safety-note">Practice only on systems you have permission to test.</p>
        </article>
      </section>
    </main>
  </div>
  <form method="post" enctype="multipart/form-data" style="max-width: 600px; margin: 2rem auto;">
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
      <small>Max 2 MB, JPEG/PNG/WebP only</small>
    </div>
    <?php if (!empty($errors)): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <button type="submit" class="btn-primary">Add course</button>
  </form>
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