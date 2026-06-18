<?php
session_start();
require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['user']);
    $password = trim($_POST['pass']);
    $role     = trim($_POST['role']);

    if ($username == "" || $password == "" || $role == "") {
        echo "<script>alert('Semua field wajib diisi!');window.location='login.php';</script>";
        exit;
    }

    $sql = "SELECT * FROM users WHERE username = ? AND role = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $data = $result->fetch_assoc();

        // CEK PASSWORD (sementara pakai plaintext dulu biar aman)
        if ($password == $data['password']) {

            // SET SESSION
            $_SESSION['login']    = true;
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role']    = $data['role'];

            // INI PENTING
            $_SESSION['id_puskesmas'] = $data['id_puskesmas'];  

            // REDIRECT SESUAI ROLE
            if ($data['role'] == 'Puskesmas') {
                header("Location: ../puskesmas/dashboard.php");
                exit;
            } else {
                header("Location: ../dinaskesehatan/dashboard.php");
                exit;
            }

        } else {
            echo "<script>alert('Password salah!');window.location='login.php';</script>";
            exit;
        }

    } else {
        echo "<script>alert('Username / Role tidak ditemukan!');window.location='login.php';</script>";
        exit;
    }
}
?>
