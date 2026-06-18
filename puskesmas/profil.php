<?php
require_once "../auth/cek_role_puskesmas.php";
require_once "../config/database.php";

$id_user = $_SESSION['id_user'];

// Ambil data user + puskesmas
$q = $conn->query("
  SELECT u.username, p.nama_puskesmas
  FROM users u
  LEFT JOIN puskesmas p ON u.id_puskesmas = p.id_puskesmas
  WHERE u.id_user = '$id_user'
");

$data = $q->fetch_assoc();

// Proses update password
$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pass1 = $_POST['password'];
    $pass2 = $_POST['password2'];

    if ($pass1 == "" || $pass2 == "") {
        $error = "Password tidak boleh kosong.";
    } elseif ($pass1 != $pass2) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        // Simpan password baru (tanpa hash dulu, sesuai sistem kamu)
        $conn->query("UPDATE users SET password = '$pass1' WHERE id_user = '$id_user'");
        $success = "Password berhasil diperbarui.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Profil</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<div class="sidebar">
  <h3>HIPERCARE</h3>

  <a href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a>
  <a href="pasien.php"><i class="bi bi-people"></i> Data Pasien</a>
  <a href="pesan.php"><i class="bi bi-send"></i> Log Pesan</a>
  <a class="active" href="profil.php"><i class="bi bi-person-fill"></i> Profil</a>

  <a class="logout" href="../auth/logout.php">
    <i class="bi bi-box-arrow-right"></i> Keluar
  </a>
</div>

<div class="main">
  <h2>Profil Puskesmas</h2>

  <div class="form-wrapper">
    <div class="form-box">

      <div class="form-group">
        <label>Username</label>
        <input type="text" value="<?= $data['username'] ?>" readonly>
      </div>

      <div class="form-group">
        <label>Nama Puskesmas</label>
        <input type="text" value="<?= $data['nama_puskesmas'] ?>" readonly>
      </div>

      <hr style="margin:25px 0;">

      <?php if ($success): ?>
        <p style="color:green; font-weight:600;"><?= $success ?></p>
      <?php endif; ?>

      <?php if ($error): ?>
        <p style="color:red; font-weight:600;"><?= $error ?></p>
      <?php endif; ?>

      <form method="post">
        <div class="form-group">
          <label>Password Baru</label>
          <input type="password" name="password" placeholder="Masukkan password baru">
        </div>

        <div class="form-group">
          <label>Konfirmasi Password</label>
          <input type="password" name="password2" placeholder="Ulangi password">
        </div>

        <div class="form-group center">
          <button type="submit" class="btn">
            Simpan Perubahan
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

</body>
</html>
