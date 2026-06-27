<?php
include 'conn.php';

$error   = '';
$success = '';

// Ambil daftar kategori
$cat_result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$categories = [];
if ($cat_result) {
    while ($row = $cat_result->fetch_assoc()) {
        $categories[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = $_POST['price'] ?? '';
    $stock       = $_POST['stock'] ?? '';
    $category_id = $_POST['category_id'] ?? '';
    $is_active   = isset($_POST['is_active']) ? 1 : 0;

    if (empty($name) || empty($category_id) || $price === '' || empty($stock)) {
        $error = "Nama, kategori, harga, dan stok wajib diisi!";
    } elseif (!is_numeric($price) || (float)$price < 0) {
        $error = "Harga tidak valid!";
    } else {
        $price_val = (float)$price;
        $stock_val = (int)$stock;
        $cat_val   = (int)$category_id;

        // BUG 4 FIX: Gunakan placeholder untuk is_active dan tipe 'd' untuk price_val
        $stmt = $conn->prepare(
            "INSERT INTO products (name, description, price, stock, category_id, is_active)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {
            $stmt->bind_param("ssdiii", $name, $description, $price_val, $stock_val, $cat_val, $is_active);
            if ($stmt->execute()) {
                $success = "Produk berhasil ditambahkan!";
                header("Location: index.php");
                exit;
            } else {
                $error = "Gagal menyimpan data: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Gagal menyiapkan query: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Yolo CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <header>
            <div>
                <h1>Tambah Produk</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.25rem;">Masukkan detail produk baru</p>
            </div>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </header>

        <div class="card">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= $error; ?></div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?= $success; ?></div>
            <?php endif; ?>

            <form action="create.php" method="POST">
                <div class="form-group">
                    <label for="name">Nama Produk <span style="color:red">*</span></label>
                    <input type="text" name="name" id="name" class="form-control"
                           value="<?= htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea name="description" id="description" class="form-control" rows="3"><?= htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="category_id">Kategori <span style="color:red">*</span></label>
                    <select name="category_id" id="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id']; ?>"
                                <?= (($_POST['category_id'] ?? '') == $cat['id']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="price">Harga (Rupiah) <span style="color:red">*</span></label>
                    <input type="number" name="price" id="price" class="form-control"
                           value="<?= htmlspecialchars($_POST['price'] ?? ''); ?>" step="0.01" min="0">
                </div>

                <div class="form-group">
                    <label for="stock">Stok Awal <span style="color:red">*</span></label>
                    <input type="number" name="stock" id="stock" class="form-control"
                           value="<?= htmlspecialchars($_POST['stock'] ?? ''); ?>" min="0" required>
                </div>

                <div class="form-group" style="display:flex; align-items:center; gap:0.75rem;">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           <?= isset($_POST['is_active']) ? 'checked' : 'checked'; ?>>
                    <label for="is_active" style="margin-bottom:0; font-weight:500;">Produk Aktif</label>
                </div>

                <div class="form-actions">
                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <button type="submit" class="btn btn-primary">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
