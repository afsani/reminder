<?php
$conn = new mysqli("localhost", "root", "", "reminderhipertensi");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
