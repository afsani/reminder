<?php
require_once "../config/database.php";

$id = $_GET['id'];

// update pemeriksaan TERAKHIR jadi selesai
$conn->query("
  UPDATE pemeriksaan 
  SET status='sudah'
  WHERE id_pasien='$id'
  ORDER BY tanggal_periksa_terakhir DESC
  LIMIT 1
");

header("Location: pasien.php");