<?php
require_once "../auth/cek_role_puskesmas.php";
require_once "../config/database.php";

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];

// Update status jadi 'sudah'
$conn->query("
    UPDATE pemeriksaan 
    SET status = 'sudah' 
    WHERE id_pemeriksaan = '$id'
");

// Kembali ke dashboard
header("Location: dashboard.php");
exit;
