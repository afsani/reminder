<?php
require_once "../auth/cek_role_puskesmas.php";
require_once "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama_pasien']);
    $wa   = trim($_POST['no_hp']);
    $last = $_POST['tanggal_terakhir'];
    $next = $_POST['tanggal_selanjutnya'];
    $id_puskesmas = $_SESSION['id_puskesmas'];

    // Validasi nomor WhatsApp Indonesia
    // Boleh: 08xxxxxxxxx atau 628xxxxxxxxx
    // Tidak boleh: 62 selain 628, nomor pendek, atau nomor tanpa awalan 08/628
    if (!preg_match('/^(08[0-9]{9,11}|628[0-9]{8,11})$/', $wa)) {
        echo "<script>
            alert('Nomor WhatsApp harus diawali 08 atau 628 dan minimal 11 digit.');
            window.history.back();
        </script>";
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO pasien (id_puskesmas, nama_pasien, no_hp)
        VALUES (?, ?, ?)
    ");
    $stmt->bind_param("iss", $id_puskesmas, $nama, $wa);
    $stmt->execute();

    $id_pasien = $conn->insert_id;

    $status = "belum";
    $stmt2 = $conn->prepare("
        INSERT INTO pemeriksaan 
        (id_pasien, tanggal_periksa_terakhir, tanggal_periksa_selanjutnya, status)
        VALUES (?, ?, ?, ?)
    ");
    $stmt2->bind_param("isss", $id_pasien, $last, $next, $status);
    $stmt2->execute();

    header("Location: pasien.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Pasien</title>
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
  <h2>Tambah Pasien</h2>

  <div class="form-wrapper">
    <form method="post" class="form-box">

      <div class="form-group">
        <label>Nama Pasien</label>
        <input type="text" name="nama_pasien" required>
      </div>

      <div class="form-group">
        <label>No WhatsApp</label>
        <input type="text" 
               name="no_hp" 
               required
               pattern="^(08[0-9]{9,11}|628[0-9]{8,11})$"
               title="Nomor WhatsApp harus diawali 08 atau 628 dan minimal 11 digit"
               oninvalid="this.setCustomValidity('Nomor WhatsApp harus diawali 08 atau 628 dan minimal 11 digit')"
               oninput="this.setCustomValidity('')">
      </div>

      <div class="form-group">
        <label>Tanggal Periksa Terakhir</label>
        <input type="date" name="tanggal_terakhir" required>
      </div>

      <div class="form-group">
        <label>Tanggal Periksa Selanjutnya</label>
        <input type="date" name="tanggal_selanjutnya" required>
      </div>

      <div class="form-group center">
        <button type="submit" class="btn">Simpan</button>
      </div>

    </form>
  </div>
</div>

</body>
</html>