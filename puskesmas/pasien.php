<?php
require_once "../auth/cek_role_puskesmas.php";
require_once "../config/database.php";

$id_puskesmas = $_SESSION['id_puskesmas'];

// SEARCH
$keyword = "";
if (isset($_GET['q'])) {
    $keyword = trim($_GET['q']);
}

// QUERY
$sql = "
SELECT 
  ps.id_pasien,
  ps.nama_pasien,
  ps.no_hp,
  pr.tanggal_periksa_terakhir,
  pr.tanggal_periksa_selanjutnya,
  pr.status
FROM pasien ps

LEFT JOIN pemeriksaan pr 
ON pr.id_pasien = ps.id_pasien
AND pr.tanggal_periksa_terakhir = (
    SELECT MAX(p2.tanggal_periksa_terakhir)
    FROM pemeriksaan p2
    WHERE p2.id_pasien = ps.id_pasien
)

WHERE ps.id_puskesmas = '$id_puskesmas'
";

if ($keyword != "") {
    $sql .= " AND ps.nama_pasien LIKE '%$keyword%'";
}

$sql .= " ORDER BY ps.id_pasien ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Data Pasien</title>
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

  <h2>Data Pasien</h2>

  <!-- TOP BAR -->
  <div class="top-bar">

  <a href="tambah_pasien.php" class="btn">
    + Data Pasien
  </a>

  <form method="get" class="search-box">
    <input 
      type="text" 
      name="q" 
      placeholder="Cari nama..." 
      value="<?= htmlspecialchars($keyword) ?>"
    >
  </form>
</div>

  <!-- TABLE -->
  <div class="table-box">
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Pasien</th>
          <th>No WhatsApp</th>
          <th>Periksa Terakhir</th>
          <th>Periksa Selanjutnya</th>
          <th class="center">Status</th>
          <th class="aksi-col">Aksi</th>
        </tr>
      </thead>

      <tbody>
      <?php 
      $no = 1;
      if ($result && $result->num_rows > 0): 
      ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $row['nama_pasien'] ?></td>
          <td><?= $row['no_hp'] ?></td>
          <td><?= $row['tanggal_periksa_terakhir'] ?? '-' ?></td>
          <td><?= $row['tanggal_periksa_selanjutnya'] ?? '-' ?></td>

          <td class="center">
            <?php if ($row['status'] == 'sudah'): ?>
              <span class="badge done">Selesai</span>
            <?php else: ?>
              <span class="badge pending">Menunggu</span>
            <?php endif; ?>
          </td>
          
          <td class="center aksi-col">
            <a href="detail_pasien.php?id=<?= $row['id_pasien'] ?>" class="icon-btn edit">
            
            <i class="bi bi-pencil"></i></a>

          <a href="hapus_pasien.php?id=<?= $row['id_pasien'] ?>" 
              class="icon-btn delete"
              onclick="return confirm('Yakin ingin menghapus pasien ini?')">
              <i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <?php endwhile; ?>

      <?php else: ?>
        <tr>
          <td colspan="7" class="empty-text">Data tidak ditemukan</td>
        </tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>

</div>

</body>
</html>