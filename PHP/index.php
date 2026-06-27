<?php
include 'conn.php';

// Ambil semua kategori untuk filter
$cat_result = $conn->query("SELECT * FROM categories ORDER BY name ASC");

// BUG 2 (Expert): Logika filter kategori menggunakan casting yang salah.
// Jika user memilih category_id = "1" (string dari GET), kondisi WHERE akan
// dibandingkan dengan (int)$_GET['cat'] — namun operator yang dipakai di bawah
// adalah != bukan ==, sehingga filter justru menampilkan semua produk KECUALI
// yang dipilih. Bug ini sangat halus karena filter "terlihat bekerja" (daftar
// berubah) tapi menampilkan hasil yang berlawanan dari yang diharapkan.
$filter_cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

if ($filter_cat != 0) {
    $query = "SELECT p.*, c.name AS category_name 
              FROM products p 
              JOIN categories c ON p.category_id = c.id
              WHERE p.category_id != $filter_cat
              ORDER BY p.id DESC";
} else {
    $query = "SELECT p.*, c.name AS category_name 
              FROM products p 
              JOIN categories c ON p.category_id = c.id
              ORDER BY p.id DESC";
}

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk - Yolo CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <div>
                <h1>Yolo Inventory</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.25rem;">Praktik Debugging PHP Native - Level Expert</p>
            </div>
            <a href="create.php" class="btn btn-primary">+ Tambah Produk</a>
        </header>

        <!-- Filter Kategori -->
        <div class="card" style="margin-bottom: 1rem; padding: 1rem 1.5rem;">
            <form method="GET" action="index.php" style="display: flex; align-items: center; gap: 1rem;">
                <label for="cat" style="font-weight: 600; white-space: nowrap;">Filter Kategori:</label>
                <select name="cat" id="cat" class="form-control" style="max-width: 200px;">
                    <option value="0">-- Semua --</option>
                    <?php if ($cat_result): while ($cat = $cat_result->fetch_assoc()): ?>
                        <option value="<?= $cat['id']; ?>" <?= ($filter_cat == $cat['id']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endwhile; endif; ?>
                </select>
                <button type="submit" class="btn btn-secondary">Filter</button>
            </form>
        </div>

        <div class="card">
            <?php if (!$result): ?>
                <div class="alert alert-danger">
                    <strong>Gagal memuat data!</strong> Error: <?= $conn->error; ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Deskripsi</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no = 1;
                                while ($row = $result->fetch_assoc()):
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['name']); ?></td>
                                    <td style="max-width:200px; color: var(--text-muted); font-size:0.85rem;">
                                        <?= htmlspecialchars(mb_strimwidth($row['description'] ?? '', 0, 60, '...')); ?>
                                    </td>
                                    <td><span class="badge badge-info"><?= htmlspecialchars($row['category_name']); ?></span></td>
                                    <td>Rp <?= number_format($row['price'], 0, ',', '.'); ?></td>
                                    <td><?= $row['stock']; ?></td>
                                    <td>
                                        <?php if ($row['is_active']): ?>
                                            <span class="badge badge-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
                                           onclick="return confirm('Hapus produk ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if ($result->num_rows === 0): ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; color: var(--text-muted);">Belum ada data produk.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
