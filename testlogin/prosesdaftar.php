<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role'];
    $token    = isset($_POST['token']) ? trim($_POST['token']) : '';

    // Admin/Operator/User token
    $admin_token = "admin123";
    $operator_token = "operator123";

    //Cek Token
    if ($role === 'admin' && $token !== $admin_token) {
        header("Location: daftar.html?status=token_salah");
        exit;
    }
    if ($role === 'operator' && $token !== $operator_token) {
        header("Location: daftar.html?status=token_salah");
        exit;
    }

    // Cek username
    $cek_sql = "SELECT username FROM users WHERE username = ?";
    $cek_stmt = $conn->prepare($cek_sql);
    $cek_stmt->bind_param("s", $username);
    $cek_stmt->execute();
    $cek_stmt->store_result();

    if ($cek_stmt->num_rows > 0) {
        // Username sudah ada
        header("Location: daftar.html?status=duplikat");
        exit;
    }
    $cek_stmt->close();

    //Simpan token
    $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $password, $role);

    if ($stmt->execute()) {
        header("Location: index.html?status=sukses");
        exit;
    } else {
        header("Location: index.html?status=gagal");
        exit;
    }

    // Simpan ke database
    $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $password, $role);

    if ($stmt->execute()) {
        // login dengan pesan sukses
        header("Location: index.html?status=sukses");
        exit;
    } else {
        // login dengan pesan error
        header("Location: daftar.html?status=gagal");
        exit;
    }

    $stmt->close();
    $conn->close();
}
?>
