<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "pos_sistem";

try {
    $conn = mysqli_connect($host, $user, $pass, $db);
} catch (mysqli_sql_exception $e) {
    die("Kesalahan Koneksi: Database '$db' belum dibuat atau server MySQL mati. <br> Error: " . $e->getMessage());
}
