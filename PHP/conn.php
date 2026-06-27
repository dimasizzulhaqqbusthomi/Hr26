<?php
// BUG 1 (Expert): Variabel $db salah nama — seharusnya 'yolo2' tapi ditulis 'yupi2'.
// Tidak ada pesan error eksplisit karena mysqli tetap terhubung ke server,
// hanya saja database yang dipilih tidak ada. Semua query akan gagal dengan
// pesan "Table 'yupi2.products' doesn't exist" yang membingungkan pemula.
$host = "localhost";
$user = "root";
$pass = "";
$db   = "yupi";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

// Set charset untuk keamanan
$conn->set_charset("utf8mb4");
?>
