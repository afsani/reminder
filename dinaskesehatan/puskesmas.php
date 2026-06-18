<?php
require_once "../auth/cek_role_dinas.php";
require_once "../config/database.php";

// FILTER BULAN & TAHUN
$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

// QUERY DATA
$q = $conn->query("
  SELECT 
    pk.id_puskesmas,
    pk.nama_puskesmas,
    COUNT(DISTINCT ps.id_pasien) AS total_pasien,
    SUM(CASE WHEN pr.status='sudah'
      AND MONTH(pr.tanggal_periksa_selanjutnya)='$bulan'
      AND YEAR(pr.tanggal_periksa_selanjutnya)='$tahun'
    THEN 1 ELSE 0 END) AS pasien_selesai,
    SUM(CASE WHEN pe.status='terkirim'
      AND MONTH(pe.created_at)='$bulan'
      AND YEAR(pe.created_at)='$tahun'
    THEN 1 ELSE 0 END) AS reminder_terkirim
  FROM puskesmas pk
  LEFT JOIN pasien ps ON pk.id_puskesmas = ps.id_puskesmas
  LEFT JOIN pemeriksaan pr ON ps.id_pasien = pr.id_pasien
  LEFT JOIN pesan pe ON ps.id_pasien = pe.id_pasien
  GROUP BY pk.id_puskesmas
");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Data Puskesmas</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/puskesmas.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<div class="sidebar">
  <h3>HIPERCARE</h3>
  <a href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a>
  <a class="active" href="puskesmas.php"><i class="bi bi-hospital"></i> Puskesmas</a>
  <a href="profil.php"><i class="bi bi-person-fill"></i> Profil</a>
  <a class="logout" href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Keluar</a>
</div>

<div class="main">
  <h2>Data Puskesmas</h2>
  <p>Monitoring data puskesmas di Kota Bekasi</p>

  <!-- FILTER -->
  <form method="get" class="filter-bar">
    <div>
      <label>Bulan</label>
      <select name="bulan">
        <?php
        $bulan_list = [
          '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
          '05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
          '09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
        ];
        foreach ($bulan_list as $k=>$v){
          $sel = ($bulan==$k)?'selected':'';
          echo "<option value='$k' $sel>$v</option>";
        }
        ?>
      </select>
    </div>

    <div>
      <label>Tahun</label>
      <select name="tahun">
        <?php for($t=date('Y'); $t<=date('Y')+5; $t++): ?>
          <option value="<?= $t ?>" <?= ($tahun==$t)?'selected':'' ?>><?= $t ?></option>
        <?php endfor; ?>
      </select>
    </div>

    <button type="submit" class="btn">
      <i class=></i> Tampilkan
    </button>

    <a href="export_excel.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>" 
   class="btn">
   Export Excel
</a>
    </a>
  </form>

  <!-- TABEL -->
  <div class="table-box">
    <table class="table-puskesmas">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Puskesmas</th>
          <th>Total Pasien</th>
          <th>Pasien Selesai (bulan ini)</th>
          <th>Reminder Terkirim</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; while($r=$q->fetch_assoc()): ?>
        <tr>
          <td class="center"><?= $no++ ?></td>
          <td><?= $r['nama_puskesmas'] ?></td>
          <td class="center"><?= $r['total_pasien'] ?></td>
          <td class="center"><?= $r['pasien_selesai'] ?></td>
          <td class="center"><?= $r['reminder_terkirim'] ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
