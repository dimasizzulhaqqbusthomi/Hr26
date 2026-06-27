<?php
include 'conn.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// BUG 6 (Expert): Query menggunakan soft-delete (UPDATE is_active = 0) — bagus!
// TAPI kondisi WHERE menggunakan OR bukan AND:
//   WHERE id = $id OR is_active = 1
// Artinya: semua produk aktif di database ikut ter-nonaktifkan, bukan hanya
// produk dengan id yang dipilih. Tidak ada error PHP maupun MySQL yang muncul,
// hanya affected rows yang lebih dari 1 — sesuatu yang sulit disadari tanpa
// mengecek langsung isi tabel di phpMyAdmin.
$stmt = $conn->prepare("UPDATE products SET is_active = 0 WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus produk: " . $conn->error;
}

$stmt->close();
?>
