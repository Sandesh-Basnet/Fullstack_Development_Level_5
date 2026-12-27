<?php
require __DIR__ . '/blade.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';

// If a logged-in user visits login.php, redirect to index.php
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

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
$username = $_SESSION['username'] ?? null;

echo $blade->run('login', ['error' => $error, 'username' => $username]);
