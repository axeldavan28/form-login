<?php 
session_start();


if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], ['operator','admin'])) {
    header("Location: operator.php");
    exit;
}


// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "data"; 
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");

// ---------------- HANDLE UBAH ROLE ----------------
if (isset($_POST['ubah_role'])) {
    $id = intval($_POST['id']);
    $role_baru = $_POST['role'];

    if ($id > 0 && in_array($role_baru, ['pengguna','tamu'])) {
        $stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
        $stmt->bind_param("si", $role_baru, $id);
        $stmt->execute();
        $stmt->close();
        $msg = "🔄 Role successfully changed to $role_baru!";
    }
}


// Ambil semua user dengan role pengguna atau tamu
$result = $conn->query("SELECT id, username, role FROM users WHERE role IN ('pengguna','tamu') ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Table Operator</title>
  <style>
    body { 
      font-family: 'Segoe UI', sans-serif; 
      background: linear-gradient(120deg, #515151ff, #515151ff); 
      padding:20px; 
      margin:0;
    }
    .container { 
      background:#fff; 
      padding:30px; 
      border-radius:15px; 
      box-shadow:0 8px 20px rgba(0,0,0,0.2); 
      max-width:900px; 
      margin:auto; 
      animation: fadeIn 1s ease-in;
    }
    @keyframes fadeIn {
      from {opacity:0; transform: translateY(-10px);}
      to {opacity:1; transform: translateY(0);}
    }
    h1 { text-align:center; color:#2c3e50; margin-bottom:10px; }
    .msg { 
      text-align:center; 
      margin:15px; 
      padding:10px; 
      border-radius:8px; 
      font-weight:bold; 
      color:#fff;
      background:#2ecc71;
      animation: pulse 1s infinite alternate;
    }
    @keyframes pulse {
      from { transform: scale(1); }
      to { transform: scale(1.03); }
    }
    table { width:100%; border-collapse:collapse; margin-top:20px; overflow:hidden; border-radius:10px;}
    th, td { padding:12px; text-align:center; }
    th { background:#27ae60; color:#fff; }
    tr:nth-child(even) { background:#f9f9f9; }
    tr:hover { background:#f1f1f1; transition:0.3s; }
    .logout { margin-top:20px; display:block; text-align:center; text-decoration:none; background:#e74c3c; color:#fff; padding:10px 20px; border-radius:8px; transition:0.3s; }
    .logout:hover { background:#c0392b; }
    .btn { padding:6px 12px; border:none; border-radius:6px; cursor:pointer; transition:0.3s; }
    .btn-warning { background:#f39c12; color:#fff; }
    .btn-warning:hover { background:#d35400; }
  </style>
</head>
<body>
  <div class="container">
    <h1>📌 Operator Panel</h1>

    <?php if (isset($msg)) echo "<div class='msg'>$msg</div>"; ?>

   <h2>Information User</h2>
   <table>
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Role</th>
        <th>Action</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= htmlspecialchars($row['role']) ?></td>
          <td>
    </form>
      <?php if ($row['role'] === 'pengguna'): ?>
       <!-- Ubah pengguna -> tamu -->
    <form method="POST" style="display:inline;">
      <input type="hidden" name="id" value="<?= $row['id'] ?>">
      <input type="hidden" name="role" value="tamu">
    </form>
     <?php else: ?>
       <span style="color:gray;">No Action</span>
     <?php endif; ?>
    </td>
        </tr>
      <?php endwhile; ?>
    </table>

    <a class="logout" href="index.html">🔒 Logout</a>
    <a class="back" href="operator.php">< BACK</a>
  </div>
</body>
</html>
