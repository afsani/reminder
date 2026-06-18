<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Puskesmas') {
    header("Location: ../auth/login.php");
    exit;
}

// WAJIB ADA INI:
if (!isset($_SESSION['id_puskesmas'])) {
    die("ID Puskesmas belum tersimpan di session");
}

