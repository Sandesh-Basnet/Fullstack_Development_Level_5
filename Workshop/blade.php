<?php
require __DIR__ . '/vendor/autoload.php';
$blade = new \eftec\bladeone\BladeOne([__DIR__ . '/views', __DIR__ . '/cache'], __DIR__ . '/cache', \eftec\bladeone\BladeOne::MODE_AUTO);
$username = $_SESSION['username'] ?? null;