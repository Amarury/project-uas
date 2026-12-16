<?php
include 'koneksi.php';
checkLogin();

// Proteksi Halaman: Hanya Admin yang boleh mengakses
if ($_SESSION['role'] !== 'admin') {
    logActivity($conn, $_SESSION['user_id'], $_SESSION['role'], "Mencoba mengakses halaman terlarang (admin_users.php)");
    die("Akses Ditolak! Halaman ini hanya untuk Admin.");
}

// Tambah Akun Admin / User Baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $role);
    
    if ($stmt->execute()) {
        logActivity($conn, $_SESSION['user_id'], 'admin', "Menambahkan akun baru: $username ($role)");
    }
    header("Location: admin_users.php");
    exit;
}

// Hapus Akun
if (isset($_GET['delete'])) {
    $target_id = (int)$_GET['delete'];
    if ($target_id !== $_SESSION['user_id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $target_id);
        $stmt->execute();
        logActivity($conn, $_SESSION['user_id'], 'admin', "Menghapus user ID #$target_id");
    }
    header("Location: admin_users.php");
    exit;
}

$users = $conn->query("SELECT id, username, role, created_at FROM users ORDER BY id ASC");