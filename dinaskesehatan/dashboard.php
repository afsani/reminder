<?php
session_start();
require_once "../config/database.php";

// ================== FILTER ==================
$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

// ================== QUERY ==================

// TOTAL PUSKESMAS
$q1 = $conn->query("SELECT COUNT(*) as total FROM puskesmas");
$total_puskesmas = $q1->fetch_assoc()['total'];

// TOTAL PASIEN
$q2 = $conn->query("
    SELECT COUNT(*) as total 
    FROM pasien 
    WHERE MONTH(created_at) = '$bulan'
    AND YEAR(created_at) = '$tahun'
");
$total_pasien = $q2->fetch_assoc()['total'];

// TOTAL REMINDER
$q3 = $conn->query("
    SELECT COUNT(*) as total 
    FROM pesan 
    WHERE status='terkirim'
    AND MONTH(created_at) = '$bulan'
    AND YEAR(created_at) = '$tahun'
");
$total_reminder = $q3->fetch_assoc()['total'];

// TOTAL SELESAI
$q4 = $conn->query("
    SELECT COUNT(*) as total 
    FROM pemeriksaan 
    WHERE status='sudah'
    AND MONTH(tanggal_periksa_terakhir) = '$bulan'
    AND YEAR(tanggal_periksa_terakhir) = '$tahun'
");
$total_selesai = $q4->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard Dinas</title>

  <link rel="stylesheet" href="/reminder/assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <h3>HIPERCARE</h3>

  <a class="active" href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a>
  <a href="puskesmas.php"><i class="bi bi-hospital"></i> Puskesmas</a>
  <a href="profil.php"><i class="bi bi-person-fill"></i> Profil</a>

  <a class="logout" href="../auth/logout.php">
    <i class="bi bi-box-arrow-right"></i> Keluar
  </a>
</div>

<!-- MAIN -->
<div class="main">

  <h2>Dashboard Dinas Kesehatan</h2>
  <p>Selamat datang!</p>

  <!-- FILTER -->
  <form method="GET" class="filter-bar">

    <label>Bulan:</label>
    <select name="bulan">
      <?php for($i=1;$i<=12;$i++): ?>
        <option value="<?= $i ?>" <?= ($bulan==$i)?'selected':'' ?>>
          <?= date('F', mktime(0,0,0,$i,1)) ?>
        </option>
      <?php endfor; ?>
    </select>

    <label>Tahun:</label>
    <select name="tahun">
      <?php for($t=2024;$t<=2030;$t++): ?>
        <option value="<?= $t ?>" <?= ($tahun==$t)?'selected':'' ?>>
          <?= $t ?>
        </option>
      <?php endfor; ?>
    </select>

    <button type="submit" class="btn">
      Tampilkan
    </button>

  </form>

  <!-- STAT -->
  <div class="stat-box">

    <div class="stat">
      <h3><?= $total_puskesmas ?></h3>
      <p>Total Puskesmas</p>
    </div>

    <div class="stat">
      <h3><?= $total_pasien ?></h3>
      <p>Total Pasien</p>
    </div>

    <div class="stat">
      <h3><?= $total_reminder ?></h3>
      <p>Reminder Terkirim</p>
    </div>

    <div class="stat">
      <h3><?= $total_selesai ?></h3>
      <p>Pasien Selesai</p>
    </div>

  </div>

</div>

</body>
</html>