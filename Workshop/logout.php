<?php
require 'session_config.php';

// Clear session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Expire the session cookie using the original cookie params
$params = session_get_cookie_params();
setcookie(
    session_name(),
    '',
    time() - 86400,
    $params['path'],
    $params['domain'],
    $params['secure'],
    $params['httponly']
);

// Redirect to login page and exit
header('Location: login.php');
exit;