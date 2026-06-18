<?php
require_once "../auth/cek_role_puskesmas.php";
require_once "../config/database.php";

$id = $_GET['id'] ?? 0;

// Hapus dulu data pemeriksaan milik pasien ini (biar aman FK)
$conn->query("DELETE FROM pemeriksaan WHERE id_pasien = '$id'");

// Hapus pasien
$conn->query("DELETE FROM pasien WHERE id_pasien = '$id'");

header("Location: pasien.php");
exit;
