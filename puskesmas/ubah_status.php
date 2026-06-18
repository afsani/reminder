<?php
require_once "../config/database.php";

$id = $_GET['id'];
$id_pasien = $_GET['pasien'];

$conn->query("
  UPDATE pemeriksaan 
  SET status='sudah'
  WHERE id_pemeriksaan='$id'
");

header("Location: detail_pasien.php?id=$id_pasien");