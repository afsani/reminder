<?php
require_once "../auth/cek_role_puskesmas.php";
require_once "../config/database.php";
require_once "../config/kirim_wa.php";

$token = "9SQw9PnAbtnX8L1uXmYA";
$id_puskesmas = $_SESSION['id_puskesmas'];

// ================= REMINDER H-3 =================
$reminder = $conn->query("
SELECT 
    ps.id_pasien, ps.nama_pasien, ps.no_hp,
    pr.tanggal_periksa_selanjutnya, pk.nama_puskesmas
FROM pasien ps
JOIN pemeriksaan pr ON ps.id_pasien = pr.id_pasien
JOIN puskesmas pk ON ps.id_puskesmas = pk.id_puskesmas
WHERE ps.id_puskesmas='$id_puskesmas'
AND DATE_SUB(pr.tanggal_periksa_selanjutnya, INTERVAL 3 DAY) = CURDATE()
");

while($r = $reminder->fetch_assoc()){

    $id_pasien = $r['id_pasien'];
    $tanggal = $r['tanggal_periksa_selanjutnya'];

    // CEK SUDAH DIKIRIM
    $cek = $conn->query("
    SELECT * FROM pesan 
    WHERE id_pasien='$id_pasien'
    AND tanggal_kontrol='$tanggal'
    ");

    if($cek->num_rows > 0){
        continue;
    }

    // FORMAT NOMOR
    $no = $r['no_hp'];
    if(substr($no,0,2)=="08"){
        $no = "62".substr($no,1);
    }

    // PESAN
    $pesan = "Halo Bapak/Ibu ".$r['nama_pasien'].", kami ingin menginformasikan bahwa Anda memiliki jadwal kontrol pada tanggal $tanggal di ".$r['nama_puskesmas'].". Mohon kehadiran tepat waktu.
Terima Kasih.";

    // KIRIM
    $res = kirimWA($no, $pesan, $token);

    $status = (strpos($res,'"status":true')!==false) ? 'terkirim' : 'gagal';

    // SIMPAN LOG
    $conn->query("
    INSERT INTO pesan 
    (id_pasien,no_hp,isi_pesan,status,response_api,id_puskesmas,tanggal_kontrol)
    VALUES
    ('$id_pasien','$no','$pesan','$status','$res','$id_puskesmas','$tanggal')
    ");

    sleep(1);
}

// Timezone WIB
date_default_timezone_set("Asia/Jakarta");
$today = date('Y-m-d');

// TOTAL PASIEN
$q1 = $conn->query("SELECT COUNT(*) AS total 
                    FROM pasien 
                    WHERE id_puskesmas = '$id_puskesmas'");
$total_pasien = $q1->fetch_assoc()['total'];

// JADWAL HARI INI
$q2 = $conn->query("
    SELECT COUNT(*) AS total 
    FROM pemeriksaan pr
    JOIN pasien ps ON pr.id_pasien = ps.id_pasien
    WHERE ps.id_puskesmas = '$id_puskesmas'
    AND pr.tanggal_periksa_selanjutnya = '$today'
");
$jadwal_hari_ini = $q2->fetch_assoc()['total'];

// SELESAI PERIKSA HARI INI
$q3 = $conn->query("
    SELECT COUNT(*) AS total 
    FROM pemeriksaan pr
    JOIN pasien ps ON pr.id_pasien = ps.id_pasien
    WHERE ps.id_puskesmas = '$id_puskesmas'
    AND pr.tanggal_periksa_selanjutnya = '$today'
    AND pr.status = 'sudah'
");
$selesai = $q3->fetch_assoc()['total'];

// LIST JADWAL HARI INI
$list = $conn->query("
    SELECT pr.id_pemeriksaan, ps.nama_pasien, ps.no_hp, pr.status
    FROM pemeriksaan pr
    JOIN pasien ps ON pr.id_pasien = ps.id_pasien
    WHERE ps.id_puskesmas = '$id_puskesmas'
    AND pr.tanggal_periksa_selanjutnya = '$today'
");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard Puskesmas</title>
  <link rel="stylesheet" href="../assets/css/style.css">

  <!-- FONT AWESOME -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<div class="sidebar">
  <h3>HIPERCARE</h3>

  <a class="active" href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a>
  <a href="pasien.php"><i class="bi bi-people"></i> Data Pasien</a>
  <a href="pesan.php"><i class="bi bi-send"></i> Log Pesan</a>
  <a href="profil.php"><i class="bi bi-person-fill"></i> Profil</a>

  <a class="logout" href="../auth/logout.php">
    <i class="bi bi-box-arrow-right"></i> Keluar
  </a>
</div>


<div class="main">
  <h2>Dashboard</h2>
  <p>Selamat datang, <b><?= $_SESSION['username'] ?></b></p>

  <!-- STAT BOX -->
  <div class="stat-box-puskesmas">

    <div class="stat">
      <h3><?= $total_pasien ?></h3>
      <p>Total Pasien</p>
    </div>

    <div class="stat">
      <h3><?= $jadwal_hari_ini ?></h3>
      <p>Jadwal Hari Ini</p>
    </div>

    <div class="stat">
      <h3><?= $selesai ?></h3>
      <p>Selesai Periksa</p>
    </div>

  </div>

  <!-- SECTION -->
  <h3 class="section-title">
    Jadwal Hari Ini (<?= $today ?>)
  </h3>

  <?php if ($list->num_rows == 0): ?>
    <p class="empty-text">Tidak ada jadwal hari ini.</p>
  <?php else: ?>
    <div class="table-box">
      <table>
        <thead>
          <tr>
            <th>Nama Pasien</th>
            <th>No WhatsApp</th>
            <th class="center">Status</th>
            <th class="center">Aksi</th>
          </tr>
        </thead>

        <tbody>
          <?php while($row = $list->fetch_assoc()): ?>
          <tr>
            <td><?= $row['nama_pasien'] ?></td>
            <td><?= $row['no_hp'] ?></td>

            <!-- STATUS -->
            <td class="center">
              <?php if ($row['status'] == 'sudah'): ?>
                <span class="badge done">Selesai</span>
              <?php else: ?>
                <span class="badge pending">Menunggu</span>
              <?php endif; ?>
            </td>

            <!-- AKSI -->
            <td class="center">
              <?php if ($row['status'] != 'sudah'): ?>
                <a href="tandai_selesai.php?id=<?= $row['id_pemeriksaan'] ?>" class="btn">
                  Tandai
                </a>
              <?php else: ?>
                -
              <?php endif; ?>
            </td>

          </tr>
          <?php endwhile; ?>
        </tbody>

      </table>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
