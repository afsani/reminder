<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'DinasKesehatan') {
    header("Location: ../auth/login.php");
    exit;
}
