<?php
session_start();
$session_duration = 7200; // 2 jam

if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header('Location: login-admin.php?error=' . urlencode('Silakan login terlebih dahulu'));
    exit;
}

if (!isset($_SESSION['last_activity']) || (time() - $_SESSION['last_activity'] > $session_duration)) {
    session_unset();
    session_destroy();
    header('Location: login-admin.php?error=' . urlencode('Sesi habis, silakan login lagi'));
    exit;
}

$_SESSION['last_activity'] = time();
