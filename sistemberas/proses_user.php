<?php
session_start();
include 'config.php';

// Pastikan hanya admin yang bisa memproses ini
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

if (isset($_POST['add_user'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Sesuai dengan existing login logic yang tidak di-hash
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    // Cek apakah username sudah ada
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        header("Location: index.php?page=manajemen_user&msg=exists");
        exit;
    }

    $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?page=manajemen_user&msg=add_success");
    } else {
        header("Location: index.php?page=manajemen_user&msg=error");
    }
    exit;
}

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    
    // Jangan izinkan aksi pada diri sendiri
    $check = mysqli_query($conn, "SELECT username FROM users WHERE id = $id");
    if ($row = mysqli_fetch_assoc($check)) {
        if ($row['username'] === $_SESSION['username']) {
            header("Location: index.php?page=manajemen_user&msg=error");
            exit;
        }
    }

    if ($action == 'soft_delete') {
        $query = "UPDATE users SET flag_active = 0 WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            header("Location: index.php?page=manajemen_user&msg=del_success");
        } else {
            header("Location: index.php?page=manajemen_user&msg=error");
        }
    } elseif ($action == 'restore') {
        $query = "UPDATE users SET flag_active = 1 WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            header("Location: index.php?page=manajemen_user&msg=add_success"); // Reuse success alert
        } else {
            header("Location: index.php?page=manajemen_user&msg=error");
        }
    } elseif ($action == 'hard_delete') {
        $query = "DELETE FROM users WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            header("Location: index.php?page=manajemen_user&msg=del_success");
        } else {
            header("Location: index.php?page=manajemen_user&msg=error");
        }
    }
    exit;
}

header("Location: index.php?page=manajemen_user");
?>
