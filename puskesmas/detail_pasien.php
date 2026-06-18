<?php
require_once "../auth/cek_role_puskesmas.php";
require_once "../config/database.php";

$id = $_GET['id'] ?? 0;

// ambil data pasien
$pasien = $conn->query("
  SELECT * FROM pasien WHERE id_pasien = '$id'
")->fetch_assoc();

// ambil riwayat
$riwayat = $conn->query("
  SELECT * FROM pemeriksaan
  WHERE id_pasien = '$id'
  ORDER BY tanggal_periksa_terakhir DESC
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Detail Pasien</title>
  <link rel="stylesheet" href="/reminder/assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<!-- SIDEBAR -->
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

<!-- MAIN -->
<div class="main">

  <h2>Detail Pasien</h2>

  <!-- DATA PASIEN -->
  <div class="form-box detail-box">
    <p><b>Nama:</b> <?= $pasien['nama_pasien'] ?></p>
    <p><b>No HP:</b> <?= $pasien['no_hp'] ?></p>

    <a href="edit_pasien.php?id=<?= $id ?>" class="btn">
         Edit Pasien</a>
  </div>

  <!-- HEADER RIWAYAT -->
  <div class="top-bar" style="margin-top:20px;">
    <h3>Riwayat Pemeriksaan</h3>

    <a href="tambah_periksa.php?id=<?= $id ?>" class="btn">
      + Tambah Pemeriksaan
    </a>
  </div>

  <!-- TABLE -->
  <div class="table-box">
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Tanggal Periksa</th>
          <th>Jadwal Selanjutnya</th>
          <th class="center">Status</th>
          <th class="center">Aksi</th>
        </tr>
      </thead>

      <tbody>
        <?php if($riwayat->num_rows > 0): ?>
          <?php $no=1; while($r = $riwayat->fetch_assoc()): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $r['tanggal_periksa_terakhir'] ?></td>
            <td><?= $r['tanggal_periksa_selanjutnya'] ?></td>
            <td class="center">
                <?php if($r['status']=='sudah'): ?>
                    <span class="badge done">Selesai</span> <?php else: ?>
             <a href="ubah_status.php?id=<?= $r['id_pemeriksaan'] ?>&pasien=<?= $id ?>" 
             class="badge pending" onclick="return confirm('Tandai sebagai selesai?')"> Menunggu </a>
                <?php endif; ?>
            </td>
            
            <td class="center aksi-col">

            <a href="hapus_periksa.php?id=<?= $r['id_pemeriksaan'] ?>&pasien=<?= $id ?>" 
            class="icon-btn delete"
            onclick="return confirm('Yakin ingin menghapus riwayat ini?')">
            <i class="bi bi-trash"></i>
            </a>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" class="empty-text">Belum ada riwayat</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>