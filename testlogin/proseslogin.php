<?php
include 'koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = trim(strtolower($user['role']));

        // Redirect sesuai role
        if ($_SESSION['role'] === 'admin') {
            header("Location: admin.php");
        } elseif ($_SESSION['role'] === 'operator') {
            header("Location: operator.php");
        } elseif ($_SESSION['role'] === 'pengguna') {
            header("Location: pengguna.php");
        } elseif ($_SESSION['role'] === 'tamu') {
            header("Location: tamu.php");
        } else {
            header("Location: index.html");
        }
        exit;
    } else {
        header("Location: index.html?error=password");
        exit;
    }

    $stmt->close();
    $conn->close();
}
?>
