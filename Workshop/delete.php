<?php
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Gyan Bahadur - Delete Course">
  <title>Gyan Bahadur - Delete Course</title>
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
          <h1 id="home-heading">Delete Course</h1>
          <p>Are you sure you want to delete <strong><?= $title ?></strong>?</p>
          <form method="post" style="margin-top: 2rem;">
            <button type="submit" class="btn-primary">Yes, delete</button>
          </form>
          <a href="index.php" class="btn-primary" style="margin-left: 1rem;">Cancel</a>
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
</ul>
</div>
    </div>
    <div class="site-wrapper copyright-row">
      © 2025 Gyan Bahadur.
    </div>
  </footer>
</body>
</html>