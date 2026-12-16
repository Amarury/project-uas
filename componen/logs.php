<?php
include 'koneksi.php';
checkLogin();

$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'];

// Admin melihat seluruh log aktivitas sistem, User hanya melihat riwayat aktivitasnya sendiri
if ($role === 'admin') {
    $logs = $conn->query("SELECT activity_logs.*, users.username FROM activity_logs JOIN users ON activity_logs.user_id = users.id ORDER BY activity_logs.created_at DESC LIMIT 100");
} else {
    $stmt = $conn->prepare("SELECT activity_logs.*, users.username FROM activity_logs JOIN users ON activity_logs.user_id = users.id WHERE activity_logs.user_id = ? ORDER BY activity_logs.created_at DESC LIMIT 50");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $logs = $stmt->get_result();
}