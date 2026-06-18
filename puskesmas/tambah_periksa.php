<?php
require_once "../auth/cek_role_puskesmas.php";
require_once "../config/database.php";
require_once "../config/kirim_wa.php";

$token = "9SQw9PnAbtnX8L1uXmYA";
$id_pasien = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  $tgl_terakhir = $_POST['tgl_terakhir'];
  $tgl_selanjutnya = $_POST['tgl_selanjutnya'];

  $conn->query("
    INSERT INTO pemeriksaan 
    (id_pasien, tanggal_periksa_terakhir, tanggal_periksa_selanjutnya, status)
    VALUES ('$id_pasien', '$tgl_terakhir', '$tgl_selanjutnya', 'menunggu')
  ");

  // AMBIL DATA PASIEN
  $data = $conn->query("
    SELECT ps.nama_pasien, ps.no_hp, pk.nama_puskesmas
    FROM pasien ps
    JOIN puskesmas pk ON ps.id_puskesmas = pk.id_puskesmas
    WHERE ps.id_pasien = '$id_pasien'
  ")->fetch_assoc();

  $nama = $data['nama_pasien'];
  $no = $data['no_hp'];

  if(substr($no,0,2)=="08"){
      $no = "62".substr($no,1);
  }

  header("Location: detail_pasien.php?id=$id_pasien");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Pemeriksaan</title>
  <link rel="stylesheet" href="/reminder/assets/css/style.css">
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

  <h2>Tambah Pemeriksaan</h2>

  <form method="post" class="form-box">

    <div class="form-group">
      <label>Tanggal Periksa</label>
      <input type="date" name="tgl_terakhir" required>
    </div>

    <div class="form-group">
      <label>Tanggal Selanjutnya</label>
      <input type="date" name="tgl_selanjutnya" required>
    </div>

    <button type="submit" class="btn">Simpan</button>

  </form>

</div>

</body>
</html>