<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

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

$title = htmlspecialchars($course['Title']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare('DELETE FROM Resource_gyan_bahadur WHERE CourseID = :id');
        $stmt->execute(['id' => $id]);
        $stmt = $pdo->prepare('DELETE FROM Course_gyan_bahadur WHERE CourseID = :id');
        $stmt->execute(['id' => $id]);
        if ($course['ThumbnailFile']) {
            $uploadPath = __DIR__ . '/uploads/' . basename($course['ThumbnailFile']);
            if (file_exists($uploadPath)) {
                unlink($uploadPath);
            }
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        exit('This record could not be deleted. It may still be in use.');
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Gyan Bahadur - Delete Course">
  <title>Gyan Bahadur - Delete Course</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="site-wrapper">
  <div class="page-content">
    <main id="main-content">
      <section id="home">
        <article class="hero-banner">
          <h1 id="home-heading">Delete Course</h1>
          <p>Are you sure you want to delete <strong><?= $title ?></strong>?</p>
          <form method="post" style="margin-top: 2rem;">
            <button type="submit" class="btn-primary">Yes, delete</button>
            <a href="index.php" class="secondary-btn">Cancel</a>
          </form>
        </article>
      </section>
    </main>
  </div>
</div>
<?php include "footer.php"; ?>
</body>
</html>
