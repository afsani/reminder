<?php
require_once "../config/database.php";

$id = $_GET['id'];
$id_pasien = $_GET['pasien'];

// hapus data pemeriksaan
$conn->query("
  DELETE FROM pemeriksaan 
  WHERE id_pemeriksaan = '$id'
");

// balik ke detail pasien
header("Location: detail_pasien.php?id=$id_pasien");