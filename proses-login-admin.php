<?php
session_start();
include 'db_connection.php'; // $conn = mysqli_connect...

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['login'])) {
    header('Location: login-admin.php');
    exit;
}

$username = trim($_POST['username_admin']);
$password = $_POST['password_admin'];

$sql = "SELECT id_admin, username_admin, password_admin FROM tb_admin WHERE username_admin = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    $hash = $row['password_admin'];
    if (password_verify($password, $hash)) {
        session_regenerate_id(true);
        $_SESSION['admin_login'] = true;
        $_SESSION['id_admin'] = $row['id_admin'];
        $_SESSION['username_admin'] = $row['username_admin'];
        $_SESSION['last_activity'] = time(); // simpan waktu terakhir aktif
        header('Location: admin.php');
        exit;
    }
}

header('Location: login-admin.php?error=' . urlencode('Username atau password salah'));
exit;
