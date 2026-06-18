<?php
require_once "../auth/cek_role_dinas.php";
require_once "../config/database.php";

$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=laporan_puskesmas_{$bulan}_{$tahun}.xls");

echo "Nama Puskesmas\tTotal Pasien\tPasien Selesai\tReminder Terkirim\n";

$q = $conn->query("
  SELECT 
    pk.nama_puskesmas,
    COUNT(DISTINCT ps.id_pasien) AS total_pasien,
    SUM(CASE WHEN pr.status='sudah'
      AND MONTH(pr.tanggal_periksa_terakhir)='$bulan'
      AND YEAR(pr.tanggal_periksa_terakhir)='$tahun'
      THEN 1 ELSE 0 END) AS selesai,
    SUM(CASE WHEN pe.status='terkirim'
      AND MONTH(pe.created_at)='$bulan'
      AND YEAR(pe.created_at)='$tahun'
      THEN 1 ELSE 0 END) AS reminder
  FROM puskesmas pk
  LEFT JOIN pasien ps ON pk.id_puskesmas = ps.id_puskesmas
  LEFT JOIN pemeriksaan pr ON ps.id_pasien = pr.id_pasien
  LEFT JOIN pesan pe ON ps.id_pasien = pe.id_pasien
  GROUP BY pk.id_puskesmas
");

while($r=$q->fetch_assoc()){
  echo "{$r['nama_puskesmas']}\t{$r['total_pasien']}\t{$r['selesai']}\t{$r['reminder']}\n";
}
