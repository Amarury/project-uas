<?php
require 'koneksi.php';
checkLogin();

$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'];

// Tambah Tugas Baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_todo'])) {
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $deadline    = $_POST['deadline'];
    // Admin bisa menugaskan ke user lain, User hanya untuk dirinya sendiri
    $target_user = ($role === 'admin' && !empty($_POST['target_user'])) ? (int)$_POST['target_user'] : $user_id;

    $stmt = $conn->prepare("INSERT INTO todos (user_id, title, description, deadline) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $target_user, $title, $description, $deadline);
    $stmt->execute();

    logActivity($conn, $user_id, $role, "Menambahkan tugas: '$title'");
    header("Location: index.php");
    exit;
}

// Update Status Progres
if (isset($_POST['update_status'])) {
    $todo_id = (int)$_POST['todo_id'];
    $status  = $_POST['status'];

    if ($role === 'admin') {
        $stmt = $conn->prepare("UPDATE todos SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $todo_id);
    } else {
        $stmt = $conn->prepare("UPDATE todos SET status = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("sii", $status, $todo_id, $user_id);
    }
    $stmt->execute();

    logActivity($conn, $user_id, $role, "Mengubah status tugas ID #$todo_id menjadi '$status'");
    header("Location: index.php");
    exit;
}

// Hapus Tugas
if (isset($_GET['delete'])) {
    $todo_id = (int)$_GET['delete'];
    if ($role === 'admin') {
        $stmt = $conn->prepare("DELETE FROM todos WHERE id = ?");
        $stmt->bind_param("i", $todo_id);
    } else {
        $stmt = $conn->prepare("DELETE FROM todos WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $todo_id, $user_id);
    }
    $stmt->execute();

    logActivity($conn, $user_id, $role, "Menghapus tugas ID #$todo_id");
    header("Location: index.php");
    exit;
}

// Ambil Daftar Tugas (Admin melihat semua tugas, User hanya melihat miliknya)
if ($role === 'admin') {
    $query = "SELECT todos.*, users.username FROM todos JOIN users ON todos.user_id = users.id ORDER BY todos.deadline ASC";
    $todos = $conn->query($query);
    $users_list = $conn->query("SELECT id, username, role FROM users");
} else {
    $stmt = $conn->prepare("SELECT todos.*, users.username FROM todos JOIN users ON todos.user_id = users.id WHERE todos.user_id = ? ORDER BY todos.deadline ASC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $todos = $stmt->get_result();
}