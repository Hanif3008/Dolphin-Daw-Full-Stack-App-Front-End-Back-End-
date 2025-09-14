<?php
session_start();
session_unset();
session_destroy();
header('Location: login-admin.php?error=' . urlencode('Anda telah logout'));
exit;
