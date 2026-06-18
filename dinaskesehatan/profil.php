<?php
require_once "../config/database.php";
session_start();

/* ================= CEK LOGIN ================= */

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

/* ================= AMBIL DATA USER ================= */

$query = $conn->query("
    SELECT u.username, u.role, p.nama_puskesmas
    FROM users u
    LEFT JOIN puskesmas p ON u.id_puskesmas = p.id_puskesmas
    WHERE u.id_user = '$id_user'
");

$data = $query->fetch_assoc();

$success = "";
$error   = "";

/* ================= UPDATE PASSWORD ================= */

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $pass1 = trim($_POST['password']);
    $pass2 = trim($_POST['password2']);

    if ($pass1 == "" || $pass2 == "") {

        $error = "Password tidak boleh kosong.";

    } elseif ($pass1 !== $pass2) {

        $error = "Konfirmasi password tidak cocok.";

    } else {

        $conn->query("
            UPDATE users 
            SET password = '$pass1'
            WHERE id_user = '$id_user'
        ");

        $success = "Password berhasil diperbarui.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profil</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body>

<!-- ================= SIDEBAR ================= -->

<div class="sidebar">

    <h3>HIPERCARE</h3>

    <a href="dashboard.php">
        <i class="bi bi-house"></i> Dashboard
    </a>

    <a href="puskesmas.php">
        <i class="bi bi-hospital"></i> Puskesmas
    </a>

    <a class="active" href="profil.php">
        <i class="bi bi-person-fill"></i> Profil
    </a>

    <a class="logout" href="../auth/logout.php">
        <i class="bi bi-box-arrow-right"></i> Keluar
    </a>

</div>

<!-- ================= MAIN ================= -->

<div class="main">

<h2>Profil Akun</h2>

<div class="form-box">

<!-- ===== DATA USER ===== -->

<div class="form-group">
<label>Username</label>
<input type="text" value="<?= $data['username'] ?>" readonly>
</div>

<div class="form-group">
<label>Role</label>
<input type="text" value="<?= ucfirst($data['role']) ?>" readonly>
</div>

<?php if ($data['role'] == 'puskesmas'): ?>

<div class="form-group">
<label>Puskesmas</label>
<input type="text" value="<?= $data['nama_puskesmas'] ?>" readonly>
</div>

<?php endif; ?>

<hr style="margin:25px 0">

<!-- ===== PESAN ERROR / SUCCESS ===== -->

<?php if ($error): ?>
<p style="color:red"><?= $error ?></p>
<?php endif; ?>

<?php if ($success): ?>
<p style="color:green"><?= $success ?></p>
<?php endif; ?>

<!-- ===== FORM PASSWORD ===== -->

<form method="post">

<div class="form-group">
<label>Password Baru</label>
<input type="password" name="password" placeholder="Masukkan password baru">
</div>

<div class="form-group">
<label>Konfirmasi Password</label>
<input type="password" name="password2" placeholder="Ulangi password">
</div>

<div class="form-group center">
<button type="submit" class="btn">
  Simpan Perubahan
</button>
</div>

</form>

</div>
</div>

</body>
</html>