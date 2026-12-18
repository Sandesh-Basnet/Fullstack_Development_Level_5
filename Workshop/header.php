<?php
if (in_array(basename($_SERVER['SCRIPT_NAME']), ['login.php', 'register.php']) && isset($_SESSION['user_id'])) {
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="assets/images/favicon.png">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <div class="site-wrapper header-inner">
      <div class="brand">
        <img src="assets/images/logo-horizontal-light-trimmed.png" alt="Kastra Offensive Defense logo" width="352" height="109">
        <span class="brand-tagline">Gyan Bahadur Learning Platform</span>
      </div>
      <nav>
        <ul>
          <li<?= basename($_SERVER['SCRIPT_NAME']) === 'index.php' ? ' class="active"' : '' ?>>
            <a href="index.php#home">Home</a>
          </li>
          <li<?= basename($_SERVER['SCRIPT_NAME']) !== 'login.php' && basename($_SERVER['SCRIPT_NAME']) !== 'register.php' ? ' class="active"' : '' ?>>
            <a href="index.php#resources">Resources</a>
          </li>
          <li<?= basename($_SERVER['SCRIPT_NAME']) !== 'login.php' && basename($_SERVER['SCRIPT_NAME']) !== 'register.php' ? ' class="active"' : '' ?>>
            <a href="index.php#challenges">Challenges</a>
          </li>
          <li<?= basename($_SERVER['SCRIPT_NAME']) !== 'login.php' && basename($_SERVER['SCRIPT_NAME']) !== 'register.php' ? ' class="active"' : '' ?>>
            <a href="index.php#tools">Tools</a>
          </li>
          <li<?= basename($_SERVER['SCRIPT_NAME']) !== 'login.php' && basename($_SERVER['SCRIPT_NAME']) !== 'register.php' ? ' class="active"' : '' ?>>
            <a href="index.php#tutorials">Tutorials</a>
          </li>
          <li<?= basename($_SERVER['SCRIPT_NAME']) !== 'login.php' && basename($_SERVER['SCRIPT_NAME']) !== 'register.php' ? ' class="active"' : '' ?>>
            <a href="index.php#multimedia">Multimedia</a>
          </li>
          <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="add.php">Add course</a></li>
            <li>
              <a href="logout.php" style="">Logout</a>
            </li>
          <?php else: ?>
            <li><a href="login.php">Login</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </header>