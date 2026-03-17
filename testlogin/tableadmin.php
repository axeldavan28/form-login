<?php 
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin.php");
    exit;
}

// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "data"; 
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");

// ---------------- HANDLE TAMBAH USER ----------------
if (isset($_POST['tambah_user'])) {
    $new_username = trim($_POST['username']);
    $new_password = $_POST['password'];
    $role = $_POST['role'];

    if ($new_username && $new_password && in_array($role, ['admin','operator','pengguna','tamu'])) {
        $cek = $conn->prepare("SELECT id FROM users WHERE username=?");
        $cek->bind_param("s", $new_username);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $msg = "❌ Username sudah dipakai!";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?,?,?)");
            $stmt->bind_param("sss", $new_username, $new_password, $role);
            $stmt->execute();
            $msg = "✅ User has been successfully added!";
            $stmt->close();
        }
        $cek->close();
    } else {
        $msg = "⚠ Lengkapi data dengan benar!";
    }
}

// ---------------- HANDLE HAPUS USER ----------------
if (isset($_POST['hapus_user'])) {
    $id = intval($_POST['id']);
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $msg = "🗑 User has been successfully deleted!";
    }
}

// ---------------- HANDLE UBAH ROLE ----------------
if (isset($_POST['ubah_role'])) {
    $id = intval($_POST['id']);
    $role_baru = $_POST['role'];
    if ($id > 0 && in_array($role_baru, ['admin','operator','pengguna','tamu'])) {
        $stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
        $stmt->bind_param("si", $role_baru, $id);
        $stmt->execute();
        $stmt->close();
        $msg = "🔄 User role has been successfully changed!";
    }
}

// ---------------- HANDLE UBAH PASSWORD ----------------
if (isset($_POST['ubah_password'])) {
    $id = intval($_POST['id']);
    $password_baru = $_POST['password'];
    if ($id > 0 && !empty($password_baru)) {
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $password_baru, $id);
        $stmt->execute();
        $stmt->close();
        $msg = "🔑 Password has been successfully updated!";
    }
}


// Ambil semua user
$result = $conn->query("SELECT id, username, password, role FROM users ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Table Admin</title>
  <style>
    body { 
      font-family: 'Segoe UI', sans-serif; 
      background: linear-gradient(120deg, #525252ff, #525252ff); 
      padding:20px; 
      margin:0;
    }
    .container { 
      background:#fff; 
      padding:30px; 
      border-radius:15px; 
      box-shadow:0 8px 20px rgba(0,0,0,0.2); 
      max-width:1100px; 
      margin:auto; 
      animation: fadeIn 1s ease-in;
    }
    @keyframes fadeIn {
      from {opacity:0; transform: translateY(-10px);}
      to {opacity:1; transform: translateY(0);}
    }
    h1 { text-align:center; color:#2c3e50; margin-bottom:10px; }
    p { text-align:center; font-size: 16px; color:#555; }
    .msg { 
      text-align:center; 
      margin:15px; 
      padding:10px; 
      border-radius:8px; 
      font-weight:bold; 
      color:#fff;
      animation: pulse 1s infinite alternate;
    }
    @keyframes pulse {
      from { transform: scale(1); }
      to { transform: scale(1.03); }
    }
    table { width:100%; border-collapse:collapse; margin-top:20px; overflow:hidden; border-radius:10px;}
    th, td { padding:12px; text-align:center; }
    th { background:#3498db; color:#fff; }
    tr:nth-child(even) { background:#f9f9f9; }
    tr:hover { background:#f1f1f1; transition:0.3s; }
    .logout { margin-top:20px; display:block; text-align:center; text-decoration:none; background:#e74c3c; color:#fff; padding:10px 20px; border-radius:8px; transition:0.3s; }
    .logout:hover { background:#c0392b; }
    .btn { padding:6px 12px; border:none; border-radius:6px; cursor:pointer; transition:0.3s; }
    .btn-danger { background:#e74c3c; color:#fff; }
    .btn-danger:hover { background:#c0392b; }
    .btn-success { background:#2ecc71; color:#fff; }
    .btn-success:hover { background:#27ae60; }
    .btn-warning { background:#f39c12; color:#fff; }
    .btn-warning:hover { background:#d35400; }
    .form-box { margin-top:30px; padding:20px; border:2px dashed #3498db; border-radius:12px; background:#ecf6ff; }
    input, select { padding:8px; margin:5px; border-radius:6px; border:1px solid #ccc; }
    input:focus, select:focus { outline:none; border-color:#3498db; box-shadow:0 0 5px #3498db; }
    .form-box h2 { color:#2c3e50; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Database</h1>

    <?php if (isset($msg)) echo "<div class='msg' style='background:#2ecc71;'>$msg</div>"; ?>

   <h2>Information User</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Username</th>
    <th>Password</th>
    <th>Role</th>
    <th>Action</th>
  </tr>
  <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['username']) ?></td>
      <td><span style="padding:5px 10px; border-radius:6px; background:#ecf0f1;"><?= htmlspecialchars($row['password']) ?></span></td>
      <td>
        <span style="padding:5px 10px; border-radius:6px; background:#dfe6e9;"><?= htmlspecialchars($row['role']) ?></span>
      </td>
      <td>
        <!-- Hapus -->
        <form method="POST" style="display:inline;">
          <input type="hidden" name="id" value="<?= $row['id'] ?>">
          <button type="submit" name="hapus_user" class="btn btn-danger" onclick="return confirm('Yakin hapus user ini?')">Delete</button>
        </form>

        <!-- Ubah Role -->
        <form method="POST" style="display:inline;">
          <input type="hidden" name="id" value="<?= $row['id'] ?>">
          <select name="role">
            <option <?= $row['role']=='admin'?'selected':'' ?>>admin</option>
            <option <?= $row['role']=='operator'?'selected':'' ?>>operator</option>
            <option <?= $row['role']=='pengguna'?'selected':'' ?>>pengguna</option>
          </select>
          <button type="submit" name="ubah_role" class="btn btn-warning">Update</button>
        </form>

        <!-- Ubah Password -->
        <form method="POST" style="display:inline;">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="password" name="password" placeholder="New Password" required>
        <button type="submit" name="ubah_password" class="btn btn-success">Change Password</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
</table>


    <!-- Tambah User -->
    <div class="form-box">
      <h2>➕ Add New User</h2>
      <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role">
          <option value="admin">admin</option>
          <option value="operator">operator</option>
          <option value="pengguna">pengguna</option>
        </select>
        <button type="submit" name="tambah_user" class="btn btn-success">Add</button>
      </form>
    </div>

    <a class="logout" href="admin.php">🔒 Logout</a>
  </div>
</body>
</html>