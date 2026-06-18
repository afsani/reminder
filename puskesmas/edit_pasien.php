<?php
require_once "../auth/cek_role_puskesmas.php";
require_once "../config/database.php";

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM pasien WHERE id_pasien = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    echo "<script>
        alert('Data pasien tidak ditemukan.');
        window.location='pasien.php';
    </script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  $nama = trim($_POST['nama']);
  $hp   = trim($_POST['no_hp']);

  // Validasi nomor WhatsApp Indonesia
  if (!preg_match('/^(08[0-9]{9,11}|628[0-9]{8,11})$/', $hp)) {
      echo "<script>
          alert('Nomor WhatsApp harus diawali 08 atau 628 dan minimal 11 digit.');
          window.history.back();
      </script>";
      exit;
  }

  $stmtUpdate = $conn->prepare("
    UPDATE pasien 
    SET nama_pasien = ?, no_hp = ?
    WHERE id_pasien = ?
  ");
  $stmtUpdate->bind_param("ssi", $nama, $hp, $id);
  $stmtUpdate->execute();

  header("Location: detail_pasien.php?id=$id");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Pasien</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<div class="sidebar">
  <h3>HIPERCARE</h3>

  <a href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a>
  <a class="active" href="pasien.php"><i class="bi bi-people"></i> Data Pasien</a>
  <a href="pesan.php"><i class="bi bi-send"></i> Log Pesan</a>
  <a href="profil.php"><i class="bi bi-person-fill"></i> Profil</a>

  <a class="logout" href="../auth/logout.php">
    <i class="bi bi-box-arrow-right"></i> Keluar
  </a>
</div>

<div class="main">

  <h2>Edit Pasien</h2>

  <form method="post" class="form-box">

    <div class="form-group">
      <label>Nama Pasien</label>
      <input type="text" 
             name="nama" 
             value="<?= htmlspecialchars($data['nama_pasien']) ?>" 
             required>
    </div>

    <div class="form-group">
      <label>No WhatsApp</label>
      <input type="text" 
             name="no_hp" 
             value="<?= htmlspecialchars($data['no_hp']) ?>" 
             required
             pattern="^(08[0-9]{9,11}|628[0-9]{8,11})$"
             title="Nomor WhatsApp harus diawali 08 atau 628 dan minimal 11 digit"
             oninvalid="this.setCustomValidity('Nomor WhatsApp harus diawali 08 atau 628 dan minimal 11 digit')"
             oninput="this.setCustomValidity('')">
    </div>

    <button type="submit" class="btn">Simpan Perubahan</button>

  </form>

</div>

</body>
</html>