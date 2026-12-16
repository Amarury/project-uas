<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'do_to';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Fungsi mencatat aktivitas (Audit Log)
function logActivity($conn, $user_id, $role, $action) {
    $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, role, action) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $role, $action);
    $stmt->execute();
    $stmt->close();
}

// Cek autentikasi login
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}
?>
