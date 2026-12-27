<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';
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
$username = $_SESSION['username'] ?? null;

echo $blade->run('add', ['title' => $title, 'description' => $description, 'altText' => $altText, 'lengthWeeks' => $lengthWeeks, 'levelId' => $levelId, 'thumbnailFile' => $thumbnailFile, 'errors' => $errors, 'levels' => $levels, 'username' => $username]);
