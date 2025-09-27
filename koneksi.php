<?php
$host = "localhost";
$user = "root";      // sesuaikan username MySQL Anda
$pass = "";          // sesuaikan password MySQL Anda
$db   = "pstswebpro8";  // nama database yang sudah dibuat

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>