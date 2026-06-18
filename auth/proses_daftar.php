<?php
require_once "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: daftar.php");
    exit;
}

$id_puskesmas = $_POST['id_puskesmas'];
$username     = trim($_POST['username']);
$password     = trim($_POST['password']);

// Validasi kosong
if ($id_puskesmas == "" || $username == "" || $password == "") {
    die("Semua field wajib diisi.");
}

// 1️⃣ CEK: apakah puskesmas ini sudah punya akun?
$cek = $conn->prepare("SELECT * FROM users WHERE id_puskesmas = ?");
$cek->bind_param("i", $id_puskesmas);
$cek->execute();
$result = $cek->get_result();

if ($result->num_rows > 0) {
    die("Puskesmas ini sudah memiliki akun. Tidak boleh mendaftar dua kali.");
}

// 2️⃣ CEK: username sudah dipakai atau belum
$cekUser = $conn->prepare("SELECT * FROM users WHERE username = ?");
$cekUser->bind_param("s", $username);
$cekUser->execute();
$resUser = $cekUser->get_result();

if ($resUser->num_rows > 0) {
    die("Username sudah digunakan. Silakan pilih username lain.");
}

// 3️⃣ SIMPAN AKUN BARU (ROLE FIX = Puskesmas)
$role = "Puskesmas";

// (Kalau mau aman, seharusnya pakai password_hash, tapi kita ikuti sistem kamu dulu)
$stmt = $conn->prepare("
    INSERT INTO users (username, password, role, id_puskesmas, created_at)
    VALUES (?, ?, ?, ?, NOW())
");

$stmt->bind_param("sssi", $username, $password, $role, $id_puskesmas);

if ($stmt->execute()) {
    header("Location: login.php?success=1");
    exit;
} else {
    echo "Gagal mendaftar: " . $conn->error;
}
