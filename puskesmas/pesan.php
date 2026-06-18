<?php
require_once "../auth/cek_role_puskesmas.php";
require_once "../config/database.php";

$id_puskesmas = $_SESSION['id_puskesmas'];

$q = $conn->query("
SELECT 
    p.*, 
    ps.nama_pasien,
    ps.no_hp AS no_hp_pasien
FROM pesan p
LEFT JOIN pasien ps ON p.id_pasien = ps.id_pasien
WHERE p.id_puskesmas = '$id_puskesmas'
ORDER BY p.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Log Pesan</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<div class="sidebar">
  <h3>HIPERCARE</h3>

  <a href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a>
  <a href="pasien.php"><i class="bi bi-people"></i> Data Pasien</a>
  <a class="active" href="pesan.php"><i class="bi bi-send"></i> Log Pesan</a>
  <a href="profil.php"><i class="bi bi-person-fill"></i> Profil</a>

  <a class="logout" href="../auth/logout.php">
    <i class="bi bi-box-arrow-right"></i> Keluar
  </a>
</div>

<div class="main">
  <h2>Log Pesan Reminder</h2>

  <div class="table-box">
    <table>
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Nama Pasien</th>
          <th>No WhatsApp</th>
          <th class="center">Status</th>
          <th class="center">Aksi</th>
        </tr>
      </thead>

      <tbody>
      <?php if ($q && $q->num_rows > 0): ?>
        <?php while($row = $q->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['created_at']) ?></td>

          <td><?= htmlspecialchars($row['nama_pasien'] ?? '-') ?></td>

          <td><?= htmlspecialchars($row['no_hp_pasien'] ?? $row['no_hp'] ?? '-') ?></td>

          <td class="center">
            <?php if ($row['status'] == 'terkirim'): ?>
              <span class="badge done">Terkirim</span>
            <?php else: ?>
              <span class="badge pending">Gagal</span>
            <?php endif; ?>
          </td>

          <td class="center">
            <?php if ($row['status'] == 'gagal'): ?>
              <a href="kirim_ulang.php?id=<?= $row['id_pesan'] ?>" 
                 class="btn"
                 onclick="return confirm('Kirim ulang pesan ini? Pastikan nomor pasien sudah benar.')">
                Kirim Ulang
              </a>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>

      <?php else: ?>
        <tr>
          <td colspan="5" style="text-align:center; padding:20px;">
            Belum ada data
          </td>
        </tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>