<?php 
if (PHP_SAPI === 'cli-server') { // php -S on your computer: through the tunnel
	$host = '127.0.0.1;port=3307';
} else {
	$host = 'localhost';
}


$db = '<username>'; 
$pass = '<pw>';
$user = '<username>';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";