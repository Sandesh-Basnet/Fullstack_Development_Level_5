<?php
require 'session_config.php';
require 'connect.php';

// If a logged-in user visits register.php, redirect to index.php
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare(
            'SELECT id FROM Users_gyan_bahadur WHERE username = ?'
        );
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO Users_gyan_bahadur (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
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
        </ul>
      </nav>
    </div>
  </header>
</div>

<div class="site-wrapper">
  <div class="page-content">
    <main id="main-content">
      <h1>Register</h1>

<?php if ($error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" class="crud-panel">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button type="submit" class="btn-primary">Register</button>
    <br>
    <span>Already have an account? </span>
    <a href="login.php" class="secondary-btn">Login</a>
</form>
  </div>
</div>
<?php include "footer.php"; ?>
</body>
</html>
