<?php
include 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    logActivity($conn, $_SESSION['user_id'], $_SESSION['role'], "Logout dari sistem");
}

session_destroy();
header("Location: login.php");
exit;
?>