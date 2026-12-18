<?php
require 'session_config.php';
require 'connect.php';

// If a logged-in user visits login.php, redirect to index.php
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // find the user
    $stmt = $pdo->prepare('SELECT * FROM Users_gyan_bahadur WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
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
            <li>
              <a href="logout.php" style="display: inline-flex; align-items: center; gap: 4px; padding: 0 8px;">Logout</a>
            </li>
          <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </header>
</div>

<div class="site-wrapper">
  <div class="page-content">
    <main id="main-content">
      <h1>Login</h1>

<?php if ($error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" class="crud-panel">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button type="submit" class="btn-primary">Login</button>
</form>
    </main>
  </div>
</div>
<br>
<div style="display: flex; justify-content: center; gap: 8px;">
  <span>Don't have an account?</span>
  <a href="register.php" class="secondary-btn">Register</a>
</div>
<?php include "footer.php"; ?>
</body>
</html>
