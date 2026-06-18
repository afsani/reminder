<?php
require_once "../config/database.php";

// Ambil daftar puskesmas dari database
$list = $conn->query("SELECT id_puskesmas, nama_puskesmas FROM puskesmas ORDER BY nama_puskesmas ASC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Daftar Akun Puskesmas</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="justify-content:center; align-items:center;">

<div style="width:100%; max-width:420px; margin:80px auto;">
  <h2 style="text-align:center;">Daftar Akun Puskesmas</h2>
  <p style="text-align:center; color:#666; margin-bottom:30px;">
    Hanya puskesmas yang dapat mendaftar akun
  </p>

  <div class="form-box">

    <!-- TAMPILKAN PESAN ERROR JIKA ADA -->
    <?php if (isset($_GET['error'])): ?>
      <div style="background:#fdecea; color:#c0392b; padding:10px 14px; border-radius:8px; margin-bottom:20px;">
        <?= htmlspecialchars($_GET['error']) ?>
      </div>
    <?php endif; ?>

    <form method="post" action="proses_daftar.php">

      <div class="form-group">
        <label>Pilih Puskesmas</label>
        <select name="id_puskesmas" required>
          <option value="">-- Pilih Puskesmas --</option>
          <?php while($row = $list->fetch_assoc()): ?>
            <option value="<?= $row['id_puskesmas'] ?>">
              <?= $row['nama_puskesmas'] ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" required>
      </div>

      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>

      <div class="form-group center">
        <button type="submit" class="btn">Daftar</button>
      </div>

      <div style="text-align:center; margin-top:15px;">
        Sudah punya akun? <a href="login.php">Login</a>
      </div>

    </form>
  </div>
</div>

</body>
</html>
